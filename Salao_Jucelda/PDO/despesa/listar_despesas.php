<?php

function listarDespesasDAO(PDO $pdo): array
{
    try {
        $sql = "SELECT
                    d.pk_despesa,
                    d.data_criacao,
                    d.data_pagamento,
                    d.fk_produto,
                    d.pago,
                    d.tipo_despesa,
                    d.categoria,
                    d.valor_despesa,
                    p.nome_produto,
                    p.preco,
                    p.quantidade
                FROM despesa as d
                LEFT JOIN produtos as p ON p.pk_produto = d.fk_produto
                ORDER BY d.data_criacao DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    } catch (PDOException $e) {
        $mensagem = "EXCECAO: " . $e->getMessage() . " em " . $e->getFile() . ":" . $e->getLine();
        throw new RuntimeException("Erro ao listar despesas.");
    }
}

?>