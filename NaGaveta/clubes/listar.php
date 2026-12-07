
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('GET');

require_once __DIR__ . '/../db.php';

$sql = "SELECT id, nome, sigla
        FROM clubes
        ORDER BY nome ASC";

$stmt = $pdo->query($sql);

$clubes = $stmt->fetchAll();

responder([
    'sucesso' => true,
    'total' => count($clubes),
    'clubes' => $clubes
]);
