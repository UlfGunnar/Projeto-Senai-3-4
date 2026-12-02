<?php

require_once __DIR__ . '/../../API/conexao.php';

function listarServicosDAO(PDO $pdo): array
{
    $sql = "SELECT
                pk_servico,
                nome_servico,
                tempo,
                valor_servico
            FROM servico
            ORDER BY nome_servico";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}