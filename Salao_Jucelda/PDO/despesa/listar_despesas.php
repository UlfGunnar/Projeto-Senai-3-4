<?php

function listarDespesasDAO(PDO $pdo): array
{
    try {
        $sql = "SELECT 
                    d.*, 
                    p.nome_produto
                FROM despesa d
                LEFT JOIN produto p ON p.pk_produto = d.fk_produto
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