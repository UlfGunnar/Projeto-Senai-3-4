<?php

require_once 'config.php';

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/debug_servicos.log');
error_reporting(E_ALL);

try {

    $pdo = new PDO(
        "mysql:host=" . DB_HOST .
        ";dbname=" . DB_NAME .
        ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
            PDO::ATTR_EMULATE_PREPARES   => false, // vai devolver valores inteiros como númericos
        ]
    );
} catch (Throwable $e) {   
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['erro' => 'Falha ao buscar dados']);
}