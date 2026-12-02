<?php
// Conexão com o MySQL via PDO. Nas outras páginas: require_once 'conexao.php'; e use $pdo.

$config = require __DIR__ . '/config.php';

$dsn = sprintf(
    'mysql:host=127.0.0.1;port=3308;dbname=base_rpg;charset=utf8mb4',
    $config['host'],
    $config['porta'],
    $config['banco']
);

try {
    $pdo = new PDO($dsn, $config['usuario'], $config['senha'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // erros de SQL viram exceções
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // resultados como array associativo
        PDO::ATTR_EMULATE_PREPARES   => false,                    // prepared statements de verdade
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Não foi possível conectar ao banco de dados.');
}