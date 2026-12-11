<?php
// Encerra a temporada atual (simula o que faltar) e cria a próxima: ano + 1, novo calendário e nova copa.
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/sim.php';
require_once __DIR__ . '/../inc/copa.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
require_once __DIR__ . '/../db.php';

try {
    $pdo->beginTransaction();

    $s = $pdo->prepare("SELECT c.id AS carreira_id, c.clube_id, c.equipe_id, t.id AS temporada_id, t.numero, t.ano
        FROM carreiras c INNER JOIN temporadas t ON t.carreira_id = c.id
        WHERE c.usuario_id = ? AND c.status = 'ATIVA'
        ORDER BY c.id DESC, t.numero DESC LIMIT 1 FOR UPDATE");
    $s->execute([$usuarioId]);
    $c = $s->fetch();
    if (!$c) { $pdo->rollBack(); erro('Nenhuma carreira ativa.', 404); }
    $tempId = (int) $c['temporada_id'];

    // 1) simula as partidas que ainda faltam
    $s = $pdo->prepare("SELECT id, clube_casa_id, clube_fora_id FROM calendario
        WHERE temporada_id = ? AND status IN ('AGENDADA','EM_ANDAMENTO') FOR UPDATE");
    $s->execute([$tempId]);
    $forca = [];
    $f = function (int $id) use (&$forca, $pdo, $c) {
        if (!isset($forca[$id])) $forca[$id] = forcaClube($pdo, $id, (int) $c['clube_id'], (int) $c['equipe_id']);
        return $forca[$id];
    };
    $up = $pdo->prepare("UPDATE calendario SET gols_casa = ?, gols_fora = ?, status = 'FINALIZADA' WHERE id = ?");
    foreach ($s->fetchAll() as $p) {
        [$gc, $gf] = placar($f((int) $p['clube_casa_id']), $f((int) $p['clube_fora_id']));
        $up->execute([$gc, $gf, $p['id']]);
    }

    // 2) termina a copa (simula o que faltar) e fecha as temporadas (liga e copa)
    copaSincronizar($pdo, $tempId, (int) $c['carreira_id'], (int) $c['clube_id'], (int) $c['equipe_id'], true);
    $pdo->prepare("UPDATE temporadas SET status = 'FINALIZADA' WHERE carreira_id = ? AND numero IN (?, ?)")
        ->execute([$c['carreira_id'], (int) $c['numero'], -((int) $c['numero'])]);

    // 3) nova temporada
    $numero = (int) $c['numero'] + 1;
    $ano = (int) $c['ano'] + 1;
    $pdo->prepare("INSERT INTO temporadas (carreira_id, numero, ano, status) VALUES (?, ?, ?, 'EM_ANDAMENTO')")
        ->execute([$c['carreira_id'], $numero, $ano]);
    $novaId = (int) $pdo->lastInsertId();
    $pdo->prepare("UPDATE carreiras SET temporada_atual = ? WHERE id = ?")->execute([$numero, $c['carreira_id']]);

    $clubes = $pdo->query("SELECT id, nome FROM clubes ORDER BY id")->fetchAll();
    $ids = array_map(fn($x) => (int) $x['id'], $clubes);
    $nomes = array_column($clubes, 'nome', 'id');
    $n = count($ids);

    // a temporada nova começa no 1º sábado de janeiro do novo ano
    $inicio = new DateTime("first saturday of january $ano 16:00");

    // calendário: turno e returno (método do círculo)
    $rod = []; $lista = $ids;
    for ($r = 0; $r < $n - 1; $r++) {
        $jogos = [];
        for ($i = 0; $i < $n / 2; $i++) {
            $a = $lista[$i]; $b = $lista[$n - 1 - $i];
            $jogos[] = ($r % 2 === 0) ? [$a, $b] : [$b, $a];
        }
        $rod[] = $jogos;
        $ult = array_pop($lista);
        array_splice($lista, 1, 0, [$ult]);
    }
    $returno = array_map(fn($j) => array_map(fn($p) => [$p[1], $p[0]], $j), $rod);
    $todas = array_merge($rod, $returno);
    $ins = $pdo->prepare("INSERT INTO calendario (temporada_id, rodada, clube_casa_id, clube_fora_id, data_hora, local_partida, status)
                          VALUES (?, ?, ?, ?, ?, ?, 'AGENDADA')");
    $horas = ['16:00', '18:30', '21:00'];
    foreach ($todas as $k => $jogos) {
        $dia = (clone $inicio)->modify('+' . (7 * $k) . ' days')->format('Y-m-d');
        foreach ($jogos as $i => [$casa, $fora]) {
            $ins->execute([$novaId, $k + 1, $casa, $fora, $dia . ' ' . $horas[$i % 3] . ':00', 'Estádio do ' . $nomes[$casa]]);
        }
    }

    // copa: seu clube + 7 sorteados
    $meu = (int) $c['clube_id'];
    $outros = array_values(array_diff($ids, [$meu]));
    shuffle($outros);
    $copaClubes = array_merge([$meu], array_slice($outros, 0, 7));
    shuffle($copaClubes);
    $pdo->prepare("INSERT INTO copas (temporada_id, status) VALUES (?, 'EM_ANDAMENTO')")->execute([$novaId]);
    $copaId = (int) $pdo->lastInsertId();
    $pp = $pdo->prepare("INSERT INTO copa_participantes (copa_id, clube_id) VALUES (?, ?)");
    foreach ($copaClubes as $x) $pp->execute([$copaId, $x]);
    $cc = $pdo->prepare("INSERT INTO copa_confrontos (copa_id, fase, jogo, clube_casa_id, clube_fora_id) VALUES (?, 'QUARTAS', ?, ?, ?)");
    for ($j = 0; $j < 4; $j++) $cc->execute([$copaId, $j + 1, $copaClubes[$j * 2], $copaClubes[$j * 2 + 1]]);

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[nova_temporada] ' . $e->getMessage());
    erro('Erro ao iniciar a nova temporada.', 500);
}

responder(['sucesso' => true, 'mensagem' => "Temporada $ano começou!", 'temporada' => ['id' => $novaId, 'numero' => $numero, 'ano' => $ano]], 201);