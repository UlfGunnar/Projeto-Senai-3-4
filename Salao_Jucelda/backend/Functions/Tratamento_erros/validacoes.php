<?php

function nome_cliente_validado(string $nome_cliente): bool {
    $nome_cliente = trim($nome_cliente);

    if ($nome_cliente === "" || mb_strlen($nome_cliente) < 3 || mb_strlen($nome_cliente) > 150) {
        return false;
    }

    if (!preg_match("/^[\p{L}\s'-]+$/u", $nome_cliente)) { //checa se o nome possui apenas letras, espaços e se possui algum caracter usando a UTF-8
        return false;
    }

    return true;
}

function nome_funcionario_validado(string $nome_funcionario): bool {
    $id = filter_var(trim($nome_funcionario), FILTER_VALIDATE_INT);
    return $id !== false && $id > 0;
}

/*
function nome_servico_validado(string $nome_servico): bool {
    $servicos_permitidos = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11"];
    return in_array(trim($nome_servico), $servicos_permitidos, true);
}
*/

function data_validada(string $data_marcada, bool $bloquear_passado = true): bool {
    $data_marcada = trim($data_marcada);
    if ($data_marcada === "") {
        return false;
    }

    $data = DateTime::createFromFormat('Y-m-d', $data_marcada);
    $erros = DateTime::getLastErrors();

    if (!$data || $data->format('Y-m-d') !== $data_marcada) {
        return false;
    }

    if (is_array($erros) && ($erros['warning_count'] > 0 || $erros['error_count'] > 0)) {
        return false;
    }

    if ($bloquear_passado && $data < new DateTime('today')) {
        return false;
    }

    return true;
}

function hora_validada(string $hora_marcada): bool {
    $hora_marcada = trim($hora_marcada);
    if ($hora_marcada === "") {
        return false;
    }

    foreach (['H:i', 'H:i:s'] as $formato) {
        $hora = DateTime::createFromFormat($formato, $hora_marcada);
        if ($hora && $hora->format($formato) === $hora_marcada) {
            return true;
        }
    }

    return false;
}

function normalizar_pagamento(string $pagamento): ?string {
    $chave = mb_strtolower(trim($pagamento), 'UTF-8');

    $mapa = [
        'credito'  => 'Credito',
        'crédito'  => 'Credito',
        'debito'   => 'Debito',
        'débito'   => 'Debito',
        'pix'      => 'Pix',
        'dinheiro' => 'Dinheiro',
        'boleto'   => 'Boleto',
        'gratis'   => 'Gratis',
        'grátis'   => 'Gratis',
    ];

    return $mapa[$chave] ?? null;
}

function pagamento_validado(string $pagamento): bool {
    return normalizar_pagamento($pagamento) !== null;
}

function status_validado(string $status, bool $obrigatorio = false): bool {
    $status = trim($status);
    if ($status === "") {
        return !$obrigatorio;
    }

    $permitidos = ['Agendado', 'Confirmado', 'Em Andamento', 'Concluido', 'Cancelado', 'Faltou'];
    return in_array($status, $permitidos, true);
}

function observacao_validada(string $observacao): bool {
    return mb_strlen(trim($observacao)) <= 150;
}

function pk_validada($id): bool {
    $int = filter_var($id, FILTER_VALIDATE_INT);
    return $int !== false && $int > 0;
}