<?php

function nome_cliente_validado(string $nome_cliente): bool{
    $nome_cliente = trim($nome_cliente);
    
    if ($nome_cliente === "") {
        return false;
    }

    if (mb_strlen($nome_cliente) < 3) {
        return false;
    }
    
    if (mb_strlen($nome_cliente) > 150) {
        return false;
    }

    if (!preg_match("/^[\p{L}\s'-]+$/u", $nome_cliente)) {
        return false;
    }

    return true;
}

function nome_funcionario_validado(string $nome_funcionario): bool {
    if ($nome_funcionario === "") {
        return false;
    }

    if ($nome_funcionario !== "1" && $nome_funcionario !== "2") {
        return false;
    }

    return true;
    
}

function nome_servico_validado(string $nome_servico): bool {
    
    $servicos_permitidos = [
        "1", "2", "3", "4", "5", "6",
        "7", "8", "9", "10", "11"
    ];


    if ($nome_servico === "") {
        return false;
    }

    if (!in_array($nome_servico, $servicos_permitidos, true)) {
        return false;
    }

    return true;
}

function data_validada()
?>