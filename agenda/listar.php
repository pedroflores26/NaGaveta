
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('GET');

$usuarioId = exigirLogin();

$temporadaId = filter_var(
    $_GET['temporada_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$temporadaId || $temporadaId <= 0) {
    erro('ID da temporada inválido.', 400);
}

require_once __DIR__ . '/../db.php';

// Confere a propriedade da temporada
$sql = "SELECT t.id
        FROM temporadas t
        INNER JOIN carreiras c ON c.id = t.carreira_id
        WHERE t.id = ? AND c.usuario_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$temporadaId, $usuarioId]);

if (!$stmt->fetch()) {
    erro('Temporada não encontrada.', 404);
}

// Busca as partidas
$sql = "SELECT
            ca.id,
            ca.temporada_id,
            ca.rodada,
            ca.data_hora,
            ca.local_partida,
            ca.gols_casa,
            ca.gols_fora,
            ca.status,
            casa.id AS clube_casa_id,
            casa.nome AS clube_casa,
            fora.id AS clube_fora_id,
            fora.nome AS clube_fora
        FROM calendario ca
        INNER JOIN clubes casa ON casa.id = ca.clube_casa_id
        INNER JOIN clubes fora ON fora.id = ca.clube_fora_id
        WHERE ca.temporada_id = ?
        ORDER BY ca.rodada ASC, ca.data_hora ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$temporadaId]);

$partidas = $stmt->fetchAll();

responder([
    'sucesso' => true,
    'total' => count($partidas),
    'partidas' => $partidas
]);
