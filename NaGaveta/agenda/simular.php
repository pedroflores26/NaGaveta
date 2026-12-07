<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/conflitos.php';
require_once __DIR__ . '/../inc/sim.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$dados = lerEntrada();
$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) erro('ID da partida inválido.');
require_once __DIR__ . '/../db.php';

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("
        SELECT ca.id, ca.status, ca.clube_casa_id, ca.clube_fora_id, c.clube_id AS meu_clube, c.equipe_id
        FROM calendario ca
        INNER JOIN temporadas t ON t.id = ca.temporada_id
        INNER JOIN carreiras c ON c.id = t.carreira_id
        WHERE ca.id = ? AND c.usuario_id = ?
        FOR UPDATE
    ");
    $stmt->execute([$id, $usuarioId]);
    $p = $stmt->fetch();
    if (!$p) throw new AgendaException('Partida não encontrada.', 404);
    if (!in_array($p['status'], ['AGENDADA', 'EM_ANDAMENTO'], true)) {
        throw new AgendaException('Partida já finalizada.', 409);
    }
    $fc = forcaClube($pdo, (int) $p['clube_casa_id'], (int) $p['meu_clube'], (int) $p['equipe_id']);
    $ff = forcaClube($pdo, (int) $p['clube_fora_id'], (int) $p['meu_clube'], (int) $p['equipe_id']);
    [$gc, $gf] = placar($fc, $ff);
    $pdo->prepare("UPDATE calendario SET gols_casa = ?, gols_fora = ?, status = 'FINALIZADA' WHERE id = ?")->execute([$gc, $gf, $id]);
    $pdo->commit();
    responder(['sucesso' => true, 'partida' => ['id' => $id, 'gols_casa' => $gc, 'gols_fora' => $gf, 'status' => 'FINALIZADA']]);
} catch (AgendaException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    erro($e->getMessage(), $e->httpStatus);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $e;
}
