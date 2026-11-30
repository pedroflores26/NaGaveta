
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('POST');

$usuarioId = exigirLogin();

$dados = lerEntrada();

$equipeId = filter_var(
    $dados['equipe_id'] ?? null,
    FILTER_VALIDATE_INT
);

$jogadorId = filter_var(
    $dados['jogador_id'] ?? null,
    FILTER_VALIDATE_INT
);

// Valida os IDs
if (!$equipeId || $equipeId <= 0) {
    erro('ID da equipe inválido.', 400);
}

if (!$jogadorId || $jogadorId <= 0) {
    erro('ID do jogador inválido.', 400);
}

require_once __DIR__ . '/../db.php';

try {
    $pdo->beginTransaction();

    // Verifica se a equipe pertence ao usuário
    $sql = "SELECT id
            FROM equipes
            WHERE id = ? AND usuario_id = ?
            FOR UPDATE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$equipeId, $usuarioId]);

    if (!$stmt->fetch()) {
        erro('Equipe não encontrada.', 404);
    }

    // Verifica se o jogador está no elenco
    $sql = "SELECT id
            FROM elenco
            WHERE equipe_id = ?
              AND jogador_id = ?
              AND ativo = 1
            FOR UPDATE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$equipeId, $jogadorId]);

    $contratacao = $stmt->fetch();

    if (!$contratacao) {
        erro('Jogador não encontrado no elenco.', 404);
    }

    // Desativa o jogador sem devolver dinheiro
    $sql = "UPDATE elenco
            SET ativo = 0
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$contratacao['id']]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Jogador dispensado com sucesso!',
        'jogador_id' => (int) $jogadorId
    ]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
