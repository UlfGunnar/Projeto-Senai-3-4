<?php

function listarDespesasDAO(PDO $pdo): array
{
    try {
        $sql = "SELECT
                pk_despesa,
                tipo_despesa,
                pago,
                fk_produto,
                valor_despesa,
                data_criacao,
                data_pagamento
            FROM despesa
            ORDER BY data_criacao DESC, pk_despesa DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(); 
    } catch (PDOException $e) {
        $mensagem = "EXCECAO: " . $e->getMessage() . " em " . $e->getFile() . ":" . $e->getLine();
        throw new RuntimeException("Erro ao listar despesas.");
    }
}

?>