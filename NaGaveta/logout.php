<?php
require_once __DIR__ . '/resposta.php';

exigirMetodo('POST');

iniciarSessao();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $c = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $c['path'], $c['domain'], $c['secure'], $c['httponly']);
}
session_destroy();

responder(['sucesso' => true, 'mensagem' => 'Logout realizado']);