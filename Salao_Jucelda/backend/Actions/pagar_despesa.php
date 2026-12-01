<?php
require __DIR__ . '/../../API/conexao.php';
require __DIR__ . '/../../PDO/despesa/atualizar_despesa.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pk = filter_input(INPUT_POST, 'pk_despesa', FILTER_VALIDATE_INT);

    if ($pk) {
        try {
            pagarDespesa($pdo, $pk);
        } catch (RuntimeException $e) {
            header('Location: ../../FrontEnd/php/listagem_despesas.php');
        }
    }
}

header('Location: ../../FrontEnd/php/listagem_despesas.php');
exit;