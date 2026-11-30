
<?php
require_once __DIR__ . '/conflitos.php';
require_once __DIR__ . '/../resposta.php';

exigirMetodo('POST');

$usuarioId = exigirLogin();
$dados = lerEntrada();

$temporadaId = filter_var($dados['temporada_id'] ?? null, FILTER_VALIDATE_INT);
$rodada = filter_var($dados['rodada'] ?? null, FILTER_VALIDATE_INT);
$clubeCasaId = filter_var($dados['clube_casa_id'] ?? null, FILTER_VALIDATE_INT);
$clubeForaId = filter_var($dados['clube_fora_id'] ?? null, FILTER_VALIDATE_INT);

$dataHora = trim($dados['data_hora'] ?? '');
$local = trim($dados['local_partida'] ?? '');

if (!$temporadaId || !$rodada || $rodada < 1 ||
    !$clubeCasaId || !$clubeForaId) {
    erro('Informe IDs válidos e uma rodada válida.', 400);
}

if ($clubeCasaId === $clubeForaId) {
    erro('Os clubes da partida devem ser diferentes.', 400);
}

// Aceita YYYY-MM-DD HH:MM:SS ou formato datetime-local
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

// Verifica se a temporada pertence a uma carreira do usuário
$sql = "SELECT t.id
        FROM temporadas t
        INNER JOIN carreiras c ON c.id = t.carreira_id
        WHERE t.id = ? AND c.usuario_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$temporadaId, $usuarioId]);

if (!$stmt->fetch()) {
    erro('Temporada não encontrada.', 404);
}

// Verifica se os dois clubes existem
$sql = "SELECT COUNT(*) FROM clubes WHERE id IN (?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$clubeCasaId, $clubeForaId]);

if ((int) $stmt->fetchColumn() !== 2) {
    erro('Um ou ambos os clubes não existem.', 404);
}

// Verifica conflito de horário para os dois clubes
$sql = "SELECT id
        FROM calendario
        WHERE data_hora = ?
          AND (
              clube_casa_id IN (?, ?)
              OR clube_fora_id IN (?, ?)
          )
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $dataHora,
    $clubeCasaId,
    $clubeForaId,
    $clubeCasaId,
    $clubeForaId
]);

if ($stmt->fetch()) {
    erro('Um dos clubes já possui partida marcada nesse horário.', 409);
}

// Cria a partida
$sql = "INSERT INTO calendario
        (temporada_id, rodada, clube_casa_id, clube_fora_id,
         data_hora, local_partida, status)
        VALUES (?, ?, ?, ?, ?, ?, 'AGENDADA')";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $temporadaId,
    $rodada,
    $clubeCasaId,
    $clubeForaId,
    $dataHora,
    $local !== '' ? $local : null
]);

responder([
    'sucesso' => true,
    'mensagem' => 'Partida agendada com sucesso!',
    'partida_id' => (int) $pdo->lastInsertId()
], 201);
