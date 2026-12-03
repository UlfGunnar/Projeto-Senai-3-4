<?php

require_once __DIR__ . '/../../API/conexao.php';

function salvarServicoDAO(PDO $pdo, servico $servico): int|false
{
    $sql = "INSERT INTO servico (
                nome_servico,
                tempo,
                valor_servico
            )
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([
        $servico->nome_servico,
        $servico->tempo_estimado,
        $servico->valor
    ])) {
        return (int) $pdo->lastInsertId();
    }

    return false;
}