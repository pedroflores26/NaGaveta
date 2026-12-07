<?php
// Padrão da API (todas as rotas incluem este arquivo):
//   sucesso: { "sucesso": true,  "mensagem": "...", ...dados }
//   erro:    { "sucesso": false, "erro": "..." }
// Status HTTP: 200/201 ok · 400 dados inválidos · 401 não autenticado · 404 não achou
//              405 método errado · 409 conflito · 500 erro interno

ini_set('display_errors', '0');   // nunca vazar erro do PHP no JSON
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

function responder(array $dados, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

function erro(string $mensagem, int $status = 400): void
{
    responder(['sucesso' => false, 'erro' => $mensagem], $status);
}

function exigirMetodo(string ...$metodos): void
{
    if (!in_array($_SERVER['REQUEST_METHOD'], $metodos, true)) {
        header('Allow: ' . implode(', ', $metodos));
        erro('Método não permitido', 405);
    }
}

// Lê o corpo da requisição (JSON ou form-data)
function lerEntrada(): array
{
    $bruto = file_get_contents('php://input');
    if ($bruto !== '' && stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
        $json = json_decode($bruto, true);
        if (!is_array($json)) {
            erro('JSON inválido');
        }
        return $json;
    }
    return $_POST;
}

function iniciarSessao(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }
}

// Para rotas protegidas: devolve o id do usuário logado ou responde 401
function exigirLogin(): int
{
    iniciarSessao();
    if (empty($_SESSION['usuario_id'])) {
        erro('Não autenticado', 401);
    }
    return (int) $_SESSION['usuario_id'];
}

// ---- Tratamento global de erros: qualquer falha vira JSON 500 ----
set_error_handler(function (int $nivel, string $msg, string $arq, int $linha) {
    if (!(error_reporting() & $nivel)) {
        return false;
    }
    throw new ErrorException($msg, 0, $nivel, $arq, $linha);
});

set_exception_handler(function (Throwable $e) {
    error_log('[api] ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        erro('Erro interno do servidor', 500);
    }
});

register_shutdown_function(function () {
    $e = error_get_last();
    if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true) && !headers_sent()) {
        error_log('[api] fatal: ' . $e['message'] . ' em ' . $e['file'] . ':' . $e['line']);
        http_response_code(500);
        echo json_encode(['sucesso' => false, 'erro' => 'Erro interno do servidor'], JSON_UNESCAPED_UNICODE);
    }
});