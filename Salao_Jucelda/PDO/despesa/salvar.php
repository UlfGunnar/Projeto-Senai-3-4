<?php

function salvarDespesaDAO(PDO $pdo, despesa $despesa): int|false
{
    $sql = "INSERT INTO despesa (
                tipo_despesa,
                pago,
                fk_produto,
                valor_despesa,
                data_criacao,
                data_pagamento
            )
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([
        $despesa->tipo_despesa,
        (int) $despesa->pago,                              
        $despesa->fk_produto,                              
        $despesa->valor_produto,
        $despesa->data_criacao->format('Y-m-d'),           
        $despesa->data_pagamento?->format('Y-m-d'),        
    ])) {
        return (int) $pdo->lastInsertId();
    }

    return false;
}
