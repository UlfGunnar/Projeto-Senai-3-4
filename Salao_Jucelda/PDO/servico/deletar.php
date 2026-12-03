<?php

require_once '../../API/conexao.php';

function excluirServicoDAO(PDO $pdo, int $id): bool
{
    $sql = "DELETE FROM servico WHERE pk_servico = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}

?>