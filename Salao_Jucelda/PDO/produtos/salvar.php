<?php

function salvarProdutosDAO(PDO $pdo, produtos $produto): int|false
{
    $sql = "INSERT INTO produtos (
                nome_produto,
                preco,
                quantidade
            )
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([
        $produto->nome_produto,
        $produto->preco,
        $produto->quantidade,
    ])) {
        return (int) $pdo->lastInsertId();
    }

    return false;
}