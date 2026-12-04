<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/conexao.php";

try {
    $sql = "SELECT YEAR(data_marcada) AS ano
            FROM agendamento
            WHERE data_marcada IS NOT NULL
            UNION
            SELECT YEAR(data_criacao) AS ano
            FROM despesa
            WHERE data_criacao IS NOT NULL
            ORDER BY ano DESC";

    $anos = $pdo->query($sql)->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode(array_map('intval', $anos)); //transforma os anos em inteiros
} catch (PDOException $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['erro' => 'Falha ao buscar dados']);
}