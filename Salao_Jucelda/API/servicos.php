<?php
header("Content-Type: application/json; charset=utf-8");
require "conexao.php";

try {
    $ano = isset($_GET['ano']) && ctype_digit($_GET['ano']) ? (int)$_GET['ano'] : null;

    $sql = "SELECT s.pk_servico,
                   s.nome_servico,
                   COUNT(a.fk_servico) AS quantidade_servico
            FROM servico AS s
            INNER JOIN agendamento AS a ON a.fk_servico = s.pk_servico";

    $params = [];
    if ($ano !== null) {
        $sql .= " WHERE YEAR(a.data_agendamento) = :ano";
        $params[':ano'] = $ano;
    }

    $sql .= " GROUP BY s.pk_servico, s.nome_servico";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode($stmt->fetchAll(), JSON_NUMERIC_CHECK);
} catch (PDOException $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['erro' => 'Falha ao buscar dados']);
}