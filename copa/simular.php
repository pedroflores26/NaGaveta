<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/sim.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$temporadaId = filter_var($d['temporada_id'] ?? null, FILTER_VALIDATE_INT);
if (!$temporadaId || $temporadaId <= 0) erro('ID da temporada inválido.');
require_once __DIR__ . '/../db.php';

try {
    $pdo->beginTransaction();
    $car = carreiraDaTemporada($pdo, $temporadaId, $usuarioId);
    if (!$car) { $pdo->rollBack(); erro('Temporada não encontrada.', 404); }

    $s = $pdo->prepare("SELECT id, status FROM copas WHERE temporada_id = ? LIMIT 1 FOR UPDATE");
    $s->execute([$temporadaId]);
    $copa = $s->fetch();
    if (!$copa) { $pdo->rollBack(); erro('Copa não encontrada.', 404); }
    if ($copa['status'] === 'FINALIZADA') { $pdo->rollBack(); erro('A copa já foi finalizada.', 409); }
    $copaId = (int) $copa['id'];

    $s = $pdo->prepare("SELECT fase FROM copa_confrontos WHERE copa_id = ? AND status = 'AGENDADO'
                        ORDER BY FIELD(fase, 'QUARTAS', 'SEMIFINAL', 'FINAL') LIMIT 1");
    $s->execute([$copaId]);
    $fase = $s->fetchColumn();
    if (!$fase) { $pdo->rollBack(); erro('Não há confrontos para simular.', 409); }

    $s = $pdo->prepare("SELECT id, clube_casa_id, clube_fora_id FROM copa_confrontos
                        WHERE copa_id = ? AND fase = ? AND status = 'AGENDADO' ORDER BY jogo FOR UPDATE");
    $s->execute([$copaId, $fase]);
    $up = $pdo->prepare("UPDATE copa_confrontos SET gols_casa = ?, gols_fora = ?, penaltis_casa = ?, penaltis_fora = ?, vencedor_id = ?, status = 'FINALIZADO' WHERE id = ?");
    foreach ($s->fetchAll() as $c) {
        $fc = forcaClube($pdo, (int) $c['clube_casa_id'], (int) $car['clube_id'], (int) $car['equipe_id']);
        $ff = forcaClube($pdo, (int) $c['clube_fora_id'], (int) $car['clube_id'], (int) $car['equipe_id']);
        [$gc, $gf] = placar($fc, $ff);
        $pc = $pf = null;
        if ($gc === $gf) { [$pc, $pf] = penaltis(); $venc = $pc > $pf ? $c['clube_casa_id'] : $c['clube_fora_id']; }
        else $venc = $gc > $gf ? $c['clube_casa_id'] : $c['clube_fora_id'];
        $up->execute([$gc, $gf, $pc, $pf, (int) $venc, $c['id']]);
    }

    // Avança os vencedores para a próxima fase
    $s = $pdo->prepare("SELECT vencedor_id FROM copa_confrontos WHERE copa_id = ? AND fase = ? ORDER BY jogo");
    $s->execute([$copaId, $fase]);
    $venc = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
    if ($fase === 'FINAL') {
        $pdo->prepare("UPDATE copas SET status = 'FINALIZADA', campeao_id = ? WHERE id = ?")->execute([$venc[0], $copaId]);
    } else {
        $prox = $fase === 'QUARTAS' ? 'SEMIFINAL' : 'FINAL';
        $ins = $pdo->prepare("INSERT INTO copa_confrontos (copa_id, fase, jogo, clube_casa_id, clube_fora_id) VALUES (?, ?, ?, ?, ?)");
        for ($i = 0; $i + 1 < count($venc); $i += 2) $ins->execute([$copaId, $prox, intdiv($i, 2) + 1, $venc[$i], $venc[$i + 1]]);
    }
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $e;
}
responder(['sucesso' => true, 'mensagem' => "Fase $fase simulada.", 'fase' => $fase]);
