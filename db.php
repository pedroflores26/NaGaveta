
<?php

// =====================================================
// CONFIGURAÇÃO DO BANCO DE DADOS
// =====================================================

$cfg = [
    'host'    => 'localhost',
    'banco'   => 'jogo_futebol',
    'usuario' => 'root',
    'senha'   => '',
];

// Configuração local, fora do GitHub.
$arquivoLocal = __DIR__ . '/db.local.php';

if (is_file($arquivoLocal)) {
    $configLocal = require $arquivoLocal;

    if (!is_array($configLocal)) {
        error_log('[DB] Arquivo db.local.php inválido.');
        http_response_code(500);
        exit('Erro interno do servidor.');
    }

    $cfg = array_merge($cfg, $configLocal);
}

// =====================================================
// VALIDAÇÃO DAS CONFIGURAÇÕES
// =====================================================

$camposObrigatorios = [
    'host',
    'banco',
    'usuario',
    'senha'
];

foreach ($camposObrigatorios as $campo) {
    if (!array_key_exists($campo, $cfg)) {
        error_log("[DB] Configuração ausente: {$campo}");

        http_response_code(500);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'sucesso' => false,
            'erro' => 'Configuração do banco de dados inválida.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}

// =====================================================
// CONEXÃO PDO
// =====================================================

try {

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $cfg['host'],
        $cfg['banco']
    );

    $pdo = new PDO(
        $dsn,
        $cfg['usuario'],
        $cfg['senha'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false,

            PDO::ATTR_STRINGIFY_FETCHES => false,

            PDO::MYSQL_ATTR_INIT_COMMAND =>
                "SET NAMES utf8mb4 COLLATE utf8mb4_general_ci"
        ]
    );

} catch (PDOException $e) {

    error_log(
        '[DB] Falha na conexão: ' . $e->getMessage()
    );

    http_response_code(500);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'sucesso' => false,
        'erro' => 'Não foi possível conectar ao banco de dados.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}
