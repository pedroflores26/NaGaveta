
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

if (!$equipeId || $equipeId <= 0) {
    erro('ID da equipe inválido.', 400);
}

if (!$jogadorId || $jogadorId <= 0) {
    erro('ID do jogador inválido.', 400);
}

require_once __DIR__ . '/../db.php';

try {
    $pdo->beginTransaction();

    // Verifica a equipe e bloqueia sua linha
    $sql = "SELECT id, saldo
            FROM equipes
            WHERE id = ? AND usuario_id = ?
            FOR UPDATE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$equipeId, $usuarioId]);

    $equipe = $stmt->fetch();

    if (!$equipe) {
        erro('Equipe não encontrada.', 404);
    }

    // Busca o jogador
    $sql = "SELECT id, nome, preco_base, ativo
            FROM jogadores
            WHERE id = ?
            FOR UPDATE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$jogadorId]);

    $jogador = $stmt->fetch();

    if (!$jogador || (int) $jogador['ativo'] !== 1) {
        erro('Jogador indisponível.', 404);
    }

    // Verifica se já existe registro no elenco
    $sql = "SELECT id, ativo
            FROM elenco
            WHERE equipe_id = ? AND jogador_id = ?
            FOR UPDATE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$equipeId, $jogadorId]);

    $contratacaoAnterior = $stmt->fetch();

    if ($contratacaoAnterior && (int) $contratacaoAnterior['ativo'] === 1) {
        erro('Esse jogador já pertence ao elenco.', 409);
    }

    $preco = $jogador['preco_base'];

    if ($equipe['saldo'] < $preco) {
        erro('Saldo insuficiente.', 400);
    }

    // Atualiza o saldo da equipe
    $sql = "UPDATE equipes
            SET saldo = saldo - ?
            WHERE id = ? AND usuario_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$preco, $equipeId, $usuarioId]);

    if ($contratacaoAnterior) {

        // Reativa o registro antigo
        $sql = "UPDATE elenco
                SET preco_compra = ?,
                    ativo = 1,
                    contratado_em = CURRENT_TIMESTAMP
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $preco,
            $contratacaoAnterior['id']
        ]);

    } else {

        // Cria um novo registro
        $sql = "INSERT INTO elenco
                (equipe_id, jogador_id, preco_compra, ativo)
                VALUES (?, ?, ?, 1)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $equipeId,
            $jogadorId,
            $preco
        ]);
    }

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Jogador contratado com sucesso!',
        'contratacao' => [
            'equipe_id' => (int) $equipeId,
            'jogador_id' => (int) $jogadorId,
            'jogador' => $jogador['nome'],
            'preco_compra' => $preco
        ]
    ], 201);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
