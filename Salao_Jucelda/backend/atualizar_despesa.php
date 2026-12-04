<?php
// Salvar em: backend/Actions/atualizar_despesa.php
// É o destino do <form id="form-editar-despesa"> da listagem_despesas.php

require_once __DIR__ . '/../../API/conexao.php';
require_once __DIR__ . '/../Functions/Tratamento_erros/tratamento_despesa.php';
require_once __DIR__ . '/../Functions/Tratamento_erros/tratamento_produto.php';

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
    redirecionarListagem(false, 'Não foi possível atualizar: método de requisição inválido.');
}

$pk_despesa = filter_input(INPUT_POST, 'pk_despesa', FILTER_VALIDATE_INT);
if (!$pk_despesa || $pk_despesa <= 0) {
    redirecionarListagem(false, 'Não foi possível atualizar: ID da despesa inválido.');
}

$tipo_despesa       = $_POST['tipo_despesa']  ?? '';
$categoria          = $_POST['categoria']     ?? '';
$valor_despesa      = $_POST['valor_despesa'] ?? '';
$data_criacao       = $_POST['data_criacao']  ?? '';

$nome_produto       = $_POST['nome_produto']  ?? '';
$preco_produto      = $_POST['preco']         ?? '';
$quantidade_produto = $_POST['quantidade']    ?? '';

// Mesmas validações do cadastro
$tem_produto = $nome_produto !== '' || $preco_produto !== '' || $quantidade_produto !== '';

$despesa_valida = tratamento_tipo_despesa($tipo_despesa)
    && tratamento_categoria($categoria)
    && tratamento_valor_despesa($valor_despesa)
    && tratamento_data_criacao($data_criacao);

$produto_valido = !$tem_produto || (
    tratamento_nome_produto($nome_produto)
    && tratamento_preco_produto($preco_produto)
    && tratamento_quantidade_produto($quantidade_produto)
);

if (!$despesa_valida || !$produto_valido) {
    redirecionarListagem(false, 'Não foi possível atualizar: verifique os dados informados.');
}

try {
    $pdo->beginTransaction();

    // Descobre no banco qual produto já está ligado a essa despesa (não confia no formulário)
    $stmt = $pdo->prepare('SELECT fk_produto FROM despesa WHERE pk_despesa = ?');
    $stmt->execute([$pk_despesa]);
    $linha = $stmt->fetch();

    // Não usa rowCount() do UPDATE para saber se existe: no MySQL ele devolve 0 quando nada mudou
    if ($linha === false) {
        $pdo->rollBack();
        redirecionarListagem(false, 'Não foi possível atualizar: despesa não encontrada.');
    }

    $fk_produto = $linha['fk_produto'] !== null ? (int) $linha['fk_produto'] : null;

    $nome  = trim($nome_produto);
    $preco = (float) str_replace(',', '.', $preco_produto);
    $qtd   = (int) $quantidade_produto;

    if ($tem_produto && $fk_produto !== null) {
        // Já tinha produto: atualiza o mesmo registro
        $stmt = $pdo->prepare(
            'UPDATE produtos SET nome_produto = ?, preco = ?, quantidade = ? WHERE pk_produto = ?'
        );
        $stmt->execute([$nome, $preco, $qtd, $fk_produto]);
    } elseif ($tem_produto) {
        // Não tinha produto e agora tem: cria e liga na despesa
        $stmt = $pdo->prepare(
            'INSERT INTO produtos (nome_produto, preco, quantidade) VALUES (?, ?, ?)'
        );
        $stmt->execute([$nome, $preco, $qtd]);
        $fk_produto = (int) $pdo->lastInsertId();
    } else {
        // Campos de produto vazios: só desliga o produto da despesa (o registro em produtos é mantido)
        $fk_produto = null;
    }

    $stmt = $pdo->prepare(
        'UPDATE despesa
         SET tipo_despesa = ?,
             categoria = ?,
             valor_despesa = ?,
             data_criacao = ?,
             fk_produto = ?
         WHERE pk_despesa = ?'
    );
    $stmt->execute([
        $tipo_despesa,
        trim($categoria),
        (float) str_replace(',', '.', $valor_despesa),
        $data_criacao,
        $fk_produto,
        $pk_despesa,
    ]);

    $pdo->commit();
    redirecionarListagem(true, 'Despesa atualizada com sucesso!');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    file_put_contents(
        __DIR__ . '/../debug_despesa.log',
        date('c') . ' | EXCECAO ATUALIZAR: ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL,
        FILE_APPEND
    );
    redirecionarListagem(false, 'Não foi possível atualizar a despesa.');
}
