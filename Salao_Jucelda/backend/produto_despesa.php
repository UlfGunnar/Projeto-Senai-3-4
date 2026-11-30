<?php
    require __DIR__ . "/Functions/Tratamento_erros/tratamento_despesa.php";
    require __DIR__ . "/Functions/Tratamento_erros/tratamento_produto.php";
    require __DIR__ . "/classes.php";
    require __DIR__ . "/../PDO/despesa/salvar.php";
    require __DIR__ . "/../PDO/produtos/salvar.php";
    require __DIR__ . "/../API/conexao.php";  

    $tipo_despesa       = $_POST['tipo_despesa']  ?? "";
    $valor_despesa      = $_POST['valor_despesa'] ?? "";
    $data_criacao       = $_POST['data_criacao']  ?? "";

    $nome_produto       = $_POST['nome_produto']  ?? "";
    $preco_produto      = $_POST['preco']         ?? "";
    $quantidade_produto = $_POST['quantidade']    ?? "";

    $res_tipo_despesa  = tratamento_tipo_despesa($tipo_despesa);
    $res_valor_despesa = tratamento_valor_despesa($valor_despesa);
    $res_data_criacao  = tratamento_data_criacao($data_criacao);

    $res_nome_produto       = tratamento_nome_produto($nome_produto);
    $res_preco_produto      = tratamento_preco_produto($preco_produto);
    $res_quantidade_produto = tratamento_quantidade_produto($quantidade_produto);

    $tem_produto = $nome_produto !== "" || $preco_produto !== "" || $quantidade_produto !== ""; 
  
    $despesa_valida = $res_tipo_despesa && $res_valor_despesa && $res_data_criacao;
    $produto_valido = !$tem_produto || ($res_nome_produto && $res_preco_produto && $res_quantidade_produto);

    $sucesso    = false; //variável para mensagem de sucesso ou erro
    $id_produto = null;

    file_put_contents(
    __DIR__ . '/debug_despesa.log',
    date('c') . " | VALIDACAO: " . json_encode([
        'tipo'  => $res_tipo_despesa,
        'valor' => $res_valor_despesa,
        'data'  => $res_data_criacao,
        'nome'  => $res_nome_produto,
        'preco' => $res_preco_produto,
        'qtd'   => $res_quantidade_produto,
        'tem_produto' => $tem_produto,
        'post'  => $_POST,
    ]) . PHP_EOL,
    FILE_APPEND
);

    if ($despesa_valida && $produto_valido) {
        try {
            $pdo->beginTransaction(); //alterações em pendente

            if ($tem_produto) {
                $produto = new produtos();
                $produto->nome_produto = trim($nome_produto);
                $produto->preco        = (float) str_replace(',', '.', $preco_produto);
                $produto->quantidade   = (int) $quantidade_produto;

                $id_produto = salvarProdutosDAO($pdo, $produto);
            }

            $despesa = new despesa();
            $despesa->tipo_despesa  = $tipo_despesa;
            $despesa->valor_despesa = (float) str_replace(',', '.', $valor_despesa);
            $despesa->data_criacao  = new DateTime($data_criacao);
            $despesa->fk_produto    = $id_produto ?: null;

            salvarDespesaDAO($pdo, $despesa);

            $pdo->commit(); //alterações confirmadas
            $sucesso = true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $mensagem = "EXCECAO: " . $e->getMessage() . " em " . $e->getFile() . ":" . $e->getLine();
            file_put_contents(
                __DIR__ . '/debug_despesa.log',
                date('c') . " | " . $mensagem . PHP_EOL,
                FILE_APPEND
            );
        }
}

    header('Location: ../FrontEnd/html/Despesas.html?sucesso=' . ($sucesso ? '1' : '0'));
    exit;