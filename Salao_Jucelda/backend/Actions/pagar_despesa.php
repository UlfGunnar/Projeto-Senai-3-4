<?php
require __DIR__ . '/../../API/conexao.php';

function redirecionarListagem(bool $sucesso, string $msg): void
{
    $query = http_build_query([
        'sucesso' => $sucesso ? '1' : '0',
        'msg'     => $msg,
    ]);
    header('Location: ../../FrontEnd/php/listagem_despesas.php?' . $query);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    redirecionarListagem(false, 'Não foi possível realizar o pagamento: método de requisição inválido.');
}

$pk_despesa = filter_input(INPUT_POST, 'pk_despesa', FILTER_VALIDATE_INT);
if (!$pk_despesa || $pk_despesa <= 0) {
    redirecionarListagem(false, 'Não foi possível realizar o pagamento: ID da despesa inválido.');
}

try {
    $stmt = $pdo->prepare(
        'UPDATE despesa
         SET pago = 1,
             data_pagamento = CURDATE()
         WHERE pk_despesa = ?
           AND pago = 0'
    );
    $stmt->execute([$pk_despesa]);

    if ($stmt->rowCount() === 0) {
        redirecionarListagem(false, 'Não foi possível realizar o pagamento: despesa não encontrada ou já está paga.');
    }

    redirecionarListagem(true, 'Pagamento feito com sucesso!');
} catch (Throwable $e) {
    file_put_contents(
        __DIR__ . '/../debug_despesa.log',
        date('c') . ' | EXCECAO PAGAR: ' . $e->getMessage() . PHP_EOL,
        FILE_APPEND
    );
    redirecionarListagem(false, 'Não foi possível realizar o pagamento: ' . $e->getMessage());
}