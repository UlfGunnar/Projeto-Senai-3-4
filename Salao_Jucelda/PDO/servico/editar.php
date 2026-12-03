<?php

require_once '../../API/conexao.php';

function editarServicosDAO(PDO $pdo, int $id, string $nome, string $tempo, float $valor): bool
{
    $sql = "UPDATE servico
            SET nome_servico = ?,
                tempo = ?,
                valor_servico = ?
            WHERE pk_servico = ?";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$nome, $tempo, $valor, $id]);
}

?>