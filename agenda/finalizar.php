
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('POST');

$usuarioId = exigirLogin();

require_once __DIR__ . '/../db.php';

$dados = lerEntrada();

$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);
$golsCasa = filter_var($dados['gols_casa'] ?? null, FILTER_VALIDATE_INT);
$golsFora = filter_var($dados['gols_fora'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    erro('ID da partida inválido.', 400);
}

if (
    $golsCasa === false || $golsCasa === null || $golsCasa < 0 ||
    $golsFora === false || $golsFora === null || $golsFora < 0
) {
    erro('Informe um placar válido.', 400);
}

try {
    $pdo->beginTransaction();

    // Verifica se a partida pertence a uma carreira do usuário.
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

    if ($partida['status'] === 'FINALIZADA') {
        $pdo->rollBack();
        erro('Esta partida já foi finalizada.', 409);
    }

    // Registra o placar e finaliza a partida.
    $sql = "
        UPDATE calendario
        SET gols_casa = ?,
            gols_fora = ?,
            status = 'FINALIZADA'
        WHERE id = ?
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$golsCasa, $golsFora, $id]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Partida finalizada com sucesso.',
        'partida' => [
            'id' => $id,
            'gols_casa' => $golsCasa,
            'gols_fora' => $golsFora,
            'status' => 'FINALIZADA'
        ]
    ], 200);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
