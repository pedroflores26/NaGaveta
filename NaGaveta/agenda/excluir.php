
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('DELETE');

$usuarioId = exigirLogin();

require_once __DIR__ . '/../db.php';

$dados = lerEntrada();

$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    erro('ID da equipe inválido.', 400);
}

try {
    $pdo->beginTransaction();

    // Confere se a equipe pertence ao usuário e bloqueia sua linha.
    $sql = "
        SELECT id
        FROM equipes
        WHERE id = ?
          AND usuario_id = ?
        FOR UPDATE
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id, $usuarioId]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();
        erro('Equipe não encontrada.', 404);
    }

    // Verifica se existem dados relacionados à equipe.
    $sql = "
        SELECT
            EXISTS(
                SELECT 1 FROM elenco
                WHERE equipe_id = ?
            )
            OR EXISTS(
                SELECT 1 FROM carreiras
                WHERE equipe_id = ?
            )
            OR EXISTS(
                SELECT 1 FROM liga_participantes
                WHERE equipe_id = ?
            )
            OR EXISTS(
                SELECT 1 FROM partidas_online
                WHERE equipe_casa_id = ?
                   OR equipe_fora_id = ?
            ) AS possui_vinculos
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id, $id, $id, $id, $id]);

    $resultado = $stmt->fetch();

    if ($resultado['possui_vinculos']) {
        $pdo->rollBack();

        erro(
            'Não é possível excluir esta equipe porque ela possui dados relacionados.',
            409
        );
    }

    // Só exclui se não houver nenhum vínculo.
    $stmt = $pdo->prepare("
        DELETE FROM equipes
        WHERE id = ?
          AND usuario_id = ?
    ");

    $stmt->execute([$id, $usuarioId]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Equipe excluída com sucesso.'
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
