<?php

require_once __DIR__ . '/config.php';

ini_set('display_errors', 0); //não mostra o erro na tela
ini_set('log_errors', 1); //aceita gravação de logs
ini_set('error_log', __DIR__ . '/debug_servicos.log'); // aonde serão gravados os logs
error_reporting(E_ALL); //captura todo o tipo de erro 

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