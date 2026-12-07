
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('POST');

$usuarioId = exigirLogin();

require_once __DIR__ . '/../db.php';

$dados = lerEntrada();

$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    erro('ID da partida inválido.', 400);
}

try {
    $pdo->beginTransaction();

    $sql = "
        SELECT c.id, c.status
        FROM calendario c
        INNER JOIN temporadas t ON t.id = c.temporada_id
        INNER JOIN carreiras ca ON ca.id = t.carreira_id
        WHERE c.id = ?
          AND ca.usuario_id = ?
        FOR UPDATE
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id, $usuarioId]);

    $partida = $stmt->fetch();

    if (!$partida) {
        $pdo->rollBack();
        erro('Partida não encontrada.', 404);
    }

    if ($partida['status'] !== 'AGENDADA') {
        $pdo->rollBack();
        erro('Somente partidas agendadas podem ser iniciadas.', 409);
    }

    $sql = "
        UPDATE calendario
        SET status = 'EM_ANDAMENTO'
        WHERE id = ?
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Partida iniciada com sucesso.',
        'partida' => [
            'id' => $id,
            'status' => 'EM_ANDAMENTO'
        ]
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
