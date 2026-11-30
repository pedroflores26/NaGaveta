
<?php

require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/conflitos.php';
exigirMetodo('PUT');

$usuarioId = exigirLogin();
$dados = lerEntrada();

$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);
$temporadaId = filter_var($dados['temporada_id'] ?? null, FILTER_VALIDATE_INT);
$rodada = filter_var($dados['rodada'] ?? null, FILTER_VALIDATE_INT);
$clubeCasaId = filter_var($dados['clube_casa_id'] ?? null, FILTER_VALIDATE_INT);
$clubeForaId = filter_var($dados['clube_fora_id'] ?? null, FILTER_VALIDATE_INT);

$dataHora = trim($dados['data_hora'] ?? '');
$local = trim($dados['local_partida'] ?? '');

if (!$id || !$temporadaId || !$rodada || $rodada < 1 ||
    !$clubeCasaId || !$clubeForaId) {
    erro('Dados inválidos.', 400);
}

if ($clubeCasaId === $clubeForaId) {
    erro('Os clubes devem ser diferentes.', 400);
}

$dataHora = str_replace('T', ' ', $dataHora);

if (strlen($dataHora) === 16) {
    $dataHora .= ':00';
}

$dataValidada = DateTime::createFromFormat('!Y-m-d H:i:s', $dataHora);

if (!$dataValidada || $dataValidada->format('Y-m-d H:i:s') !== $dataHora) {
    erro('Data e horário inválidos.', 400);
}

if (mb_strlen($local) > 150) {
    erro('O local deve ter no máximo 150 caracteres.', 400);
}

require_once __DIR__ . '/../db.php';

// Confere se a partida pertence a uma carreira do usuário
$sql = "SELECT ca.id
        FROM calendario ca
        INNER JOIN temporadas t ON t.id = ca.temporada_id
        INNER JOIN carreiras c ON c.id = t.carreira_id
        WHERE ca.id = ? AND c.usuario_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id, $usuarioId]);

if (!$stmt->fetch()) {
    erro('Partida não encontrada.', 404);
}

// Confere se a nova temporada pertence ao usuário
$sql = "SELECT t.id
        FROM temporadas t
        INNER JOIN carreiras c ON c.id = t.carreira_id
        WHERE t.id = ? AND c.usuario_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$temporadaId, $usuarioId]);

if (!$stmt->fetch()) {
    erro('Temporada não encontrada.', 404);
}

// Confere a existência dos clubes
$sql = "SELECT COUNT(*) FROM clubes WHERE id IN (?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$clubeCasaId, $clubeForaId]);

if ((int) $stmt->fetchColumn() !== 2) {
    erro('Um ou ambos os clubes não existem.', 404);
}

// Verifica conflitos, excluindo a própria partida
$sql = "SELECT id
        FROM calendario
        WHERE data_hora = ?
          AND id <> ?
          AND (
              clube_casa_id IN (?, ?)
              OR clube_fora_id IN (?, ?)
          )
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $dataHora,
    $id,
    $clubeCasaId,
    $clubeForaId,
    $clubeCasaId,
    $clubeForaId
]);

if ($stmt->fetch()) {
    erro('Um dos clubes já possui partida marcada nesse horário.', 409);
}

// Atualiza a partida
$sql = "UPDATE calendario
        SET temporada_id = ?,
            rodada = ?,
            clube_casa_id = ?,
            clube_fora_id = ?,
            data_hora = ?,
            local_partida = ?
        WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $temporadaId,
    $rodada,
    $clubeCasaId,
    $clubeForaId,
    $dataHora,
    $local !== '' ? $local : null,
    $id
]);

responder([
    'sucesso' => true,
    'mensagem' => 'Partida atualizada com sucesso!'
]);
