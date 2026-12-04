<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/conexao.php";

try {
    $ano = isset($_GET['ano']) && ctype_digit($_GET['ano']) ? (int)$_GET['ano'] : null;

    $sql = "SELECT
                DATE_FORMAT(a.data_marcada, '%Y/%m') AS mes_ano,
                SUM(s.valor_servico)                 AS total_receita_bruta
            FROM agendamento AS a
            INNER JOIN servico AS s ON s.pk_servico = a.fk_servico
            WHERE Status = 'Concluido'";

    $params = [];
    if ($ano !== null) {
        $sql .= " AND YEAR(a.data_marcada) = :ano";
        $params[':ano'] = $ano;
    }

    $sql .= " GROUP BY mes_ano ORDER BY mes_ano";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode($stmt->fetchAll(), JSON_NUMERIC_CHECK);
} catch (PDOException $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['erro' => 'Falha ao buscar dados']);
}