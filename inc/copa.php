<?php
// Copa do Brasil jogável: cada fase vira rodada de uma "temporada da copa" (numero negativo) da mesma carreira,
// então as partidas são jogadas ao vivo igual ao Brasileirão. Fases sem o seu clube são decididas automaticamente.
require_once __DIR__ . '/sim.php';

const COPA_FASES = ['QUARTAS', 'SEMIFINAL', 'FINAL'];
const COPA_NOMES = ['QUARTAS' => 'Quartas de final', 'SEMIFINAL' => 'Semifinal', 'FINAL' => 'Final'];

/** Id da temporada que guarda as partidas da copa (numero = -numero da liga). Cria se não existir. */
function copaTemporada(PDO $pdo, int $carreiraId, int $tempLigaId): int {
    $s = $pdo->prepare("SELECT numero, ano FROM temporadas WHERE id = ?");
    $s->execute([$tempLigaId]);
    $t = $s->fetch();
    $num = -((int) $t['numero']);
    $s = $pdo->prepare("SELECT id FROM temporadas WHERE carreira_id = ? AND numero = ? LIMIT 1");
    $s->execute([$carreiraId, $num]);
    $id = $s->fetchColumn();
    if ($id) return (int) $id;
    $pdo->prepare("INSERT INTO temporadas (carreira_id, numero, ano, status) VALUES (?, ?, ?, 'EM_ANDAMENTO')")
        ->execute([$carreiraId, $num, (int) $t['ano']]);
    return (int) $pdo->lastInsertId();
}

/**
 * Atualiza a copa: resolve confrontos já jogados, abre a próxima fase, cria as partidas na agenda
 * e simula sozinho as fases em que o seu clube não está (ou tudo, se $tudo = true).
 * Deve rodar dentro de uma transação.
 */
function copaSincronizar(PDO $pdo, int $tempLigaId, int $carreiraId, int $meuClube, int $equipeId, bool $tudo = false): void {
    $s = $pdo->prepare("SELECT id, status FROM copas WHERE temporada_id = ? LIMIT 1 FOR UPDATE");
    $s->execute([$tempLigaId]);
    $copa = $s->fetch();
    if (!$copa || $copa['status'] === 'FINALIZADA') return;
    $copaId = (int) $copa['id'];
    $tc = copaTemporada($pdo, $carreiraId, $tempLigaId);

    $s = $pdo->prepare("SELECT MIN(data_hora) FROM calendario WHERE temporada_id = ?");
    $s->execute([$tempLigaId]);
    $base = $s->fetchColumn() ?: date('Y-m-d H:i:s');

    $forca = [];
    $f = function (int $id) use (&$forca, $pdo, $meuClube, $equipeId) {
        if (!isset($forca[$id])) $forca[$id] = forcaClube($pdo, $id, $meuClube, $equipeId);
        return $forca[$id];
    };
    $rod = "FIELD(cc.fase, 'QUARTAS', 'SEMIFINAL', 'FINAL')";

    for ($volta = 0; $volta < 8; $volta++) {
        // 1) resolve confrontos cuja partida já terminou (empate vai para os pênaltis)
        $s = $pdo->prepare("SELECT cc.id, cc.clube_casa_id, cc.clube_fora_id, ca.gols_casa, ca.gols_fora
            FROM copa_confrontos cc
            INNER JOIN calendario ca ON ca.temporada_id = ? AND ca.rodada = $rod
                AND ca.clube_casa_id = cc.clube_casa_id AND ca.clube_fora_id = cc.clube_fora_id
            WHERE cc.copa_id = ? AND cc.status = 'AGENDADO' AND ca.status = 'FINALIZADA'
              AND ca.gols_casa IS NOT NULL AND ca.gols_fora IS NOT NULL");
        $s->execute([$tc, $copaId]);
        $up = $pdo->prepare("UPDATE copa_confrontos SET gols_casa = ?, gols_fora = ?, penaltis_casa = ?, penaltis_fora = ?, vencedor_id = ?, status = 'FINALIZADO' WHERE id = ?");
        foreach ($s->fetchAll() as $c) {
            $gc = (int) $c['gols_casa']; $gf = (int) $c['gols_fora']; $pc = $pf = null;
            if ($gc === $gf) { [$pc, $pf] = penaltis(); $v = $pc > $pf ? $c['clube_casa_id'] : $c['clube_fora_id']; }
            else $v = $gc > $gf ? $c['clube_casa_id'] : $c['clube_fora_id'];
            $up->execute([$gc, $gf, $pc, $pf, (int) $v, $c['id']]);
        }

        // 2) fase concluída: abre a próxima (ou define o campeão)
        foreach (COPA_FASES as $i => $fase) {
            $s = $pdo->prepare("SELECT COUNT(*) AS n, SUM(status = 'FINALIZADO') AS ok FROM copa_confrontos WHERE copa_id = ? AND fase = ?");
            $s->execute([$copaId, $fase]);
            $r = $s->fetch();
            if ((int) $r['n'] === 0 || (int) $r['n'] !== (int) $r['ok']) continue;
            $s = $pdo->prepare("SELECT vencedor_id FROM copa_confrontos WHERE copa_id = ? AND fase = ? ORDER BY jogo");
            $s->execute([$copaId, $fase]);
            $venc = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
            if ($fase === 'FINAL') {
                $pdo->prepare("UPDATE copas SET status = 'FINALIZADA', campeao_id = ? WHERE id = ?")->execute([$venc[0], $copaId]);
                return;
            }
            $prox = COPA_FASES[$i + 1];
            $s = $pdo->prepare("SELECT COUNT(*) FROM copa_confrontos WHERE copa_id = ? AND fase = ?");
            $s->execute([$copaId, $prox]);
            if ((int) $s->fetchColumn() === 0) {
                $ins = $pdo->prepare("INSERT INTO copa_confrontos (copa_id, fase, jogo, clube_casa_id, clube_fora_id) VALUES (?, ?, ?, ?, ?)");
                for ($k = 0; $k + 1 < count($venc); $k += 2) $ins->execute([$copaId, $prox, intdiv($k, 2) + 1, $venc[$k], $venc[$k + 1]]);
            }
        }

        // 3) cria na agenda as partidas dos confrontos que ainda não têm jogo
        $s = $pdo->prepare("SELECT cc.id, cc.fase, cc.clube_casa_id, cc.clube_fora_id, cl.nome AS casa
            FROM copa_confrontos cc INNER JOIN clubes cl ON cl.id = cc.clube_casa_id
            WHERE cc.copa_id = ? AND cc.status = 'AGENDADO'
              AND NOT EXISTS (SELECT 1 FROM calendario ca WHERE ca.temporada_id = ? AND ca.rodada = $rod
                  AND ca.clube_casa_id = cc.clube_casa_id AND ca.clube_fora_id = cc.clube_fora_id)");
        $s->execute([$copaId, $tc]);
        $ins = $pdo->prepare("INSERT INTO calendario (temporada_id, rodada, clube_casa_id, clube_fora_id, data_hora, local_partida, status)
            VALUES (?, ?, ?, ?, ?, ?, 'AGENDADA')");
        foreach ($s->fetchAll() as $c) {
            $i = array_search($c['fase'], COPA_FASES, true);
            $data = (new DateTime($base))->modify('+' . (8 + 10 * $i) . ' weeks')->modify('+3 days')->format('Y-m-d') . ' 21:30:00';
            $ins->execute([$tc, $i + 1, $c['clube_casa_id'], $c['clube_fora_id'], $data, 'Copa do Brasil · Estádio do ' . $c['casa']]);
        }

        // 4) fase atual: se o seu clube não joga nela, decide automaticamente
        $s = $pdo->prepare("SELECT fase FROM copa_confrontos cc WHERE copa_id = ? AND status = 'AGENDADO' ORDER BY $rod LIMIT 1");
        $s->execute([$copaId]);
        $fase = $s->fetchColumn();
        if (!$fase) return;
        $s = $pdo->prepare("SELECT COUNT(*) FROM copa_confrontos WHERE copa_id = ? AND fase = ? AND status = 'AGENDADO'
            AND (clube_casa_id = ? OR clube_fora_id = ?)");
        $s->execute([$copaId, $fase, $meuClube, $meuClube]);
        if (!$tudo && (int) $s->fetchColumn() > 0) return; // aguardando você jogar
        $i = array_search($fase, COPA_FASES, true);
        $s = $pdo->prepare("SELECT id, clube_casa_id, clube_fora_id FROM calendario WHERE temporada_id = ? AND rodada = ? AND status <> 'FINALIZADA' FOR UPDATE");
        $s->execute([$tc, $i + 1]);
        $upc = $pdo->prepare("UPDATE calendario SET gols_casa = ?, gols_fora = ?, status = 'FINALIZADA' WHERE id = ?");
        foreach ($s->fetchAll() as $p) {
            [$gc, $gf] = placar($f((int) $p['clube_casa_id']), $f((int) $p['clube_fora_id']));
            $upc->execute([$gc, $gf, $p['id']]);
        }
    }
}