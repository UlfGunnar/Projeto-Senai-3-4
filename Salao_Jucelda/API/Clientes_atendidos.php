<?php
    header("Content-Type: application/json; charset=utf-8");
    require __DIR__ . "/conexao.php";

    try {
        $ano = isset($_GET['ano']) && ctype_digit($_GET['ano']) ? (int) $_GET['ano'] : null; //se existir e tiver valores de 0 a 9 -> true

        $sql = "SELECT COUNT(pk_agendamento)             AS total_clientes,
                       DATE_FORMAT(data_marcada, '%Y/%m') AS ano_mes
                FROM agendamento
                WHERE status = 'Concluido'";

        $params = [];
        if ($ano !== null) {
            $sql .= " AND YEAR(data_marcada) = :ano";
            $params[':ano'] = $ano;
        }

        $sql .= " GROUP BY ano_mes
                  ORDER BY ano_mes";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_NUMERIC_CHECK);
    } catch (PDOException $e) {
        http_response_code(500);
        error_log($e->getMessage());
        echo json_encode(['erro' => 'Falha ao buscar dados']);
    }