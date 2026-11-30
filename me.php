<?php
// Quem está logado? Útil para o front checar a sessão (e para proteger outras rotas).
require_once __DIR__ . '/resposta.php';

exigirMetodo('GET');

$id = exigirLogin();

require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->prepare('SELECT id, nome, email FROM usuarios WHERE id = ?');
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {   // usuário apagado com sessão ainda aberta
    $_SESSION = [];
    session_destroy();
    erro('Não autenticado', 401);
}

responder(['sucesso' => true, 'usuario' => $usuario]);