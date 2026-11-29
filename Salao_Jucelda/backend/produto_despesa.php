<?php 
    require "Functions/Tratamento_erros/tratamento_despesa.php";
    require "Functions/Tratamento_erros/tratamento_produto.php";
    require "classes.php";
    require "../PDO/despesa/salvar.php";
    require "../PDO/produtos/salvar.php";
    require '../API/conexao.php';

    $id_produto = null;

    $tipo_despesa       = isset($_POST['tipo_despesa']) ? $_POST['tipo_despesa'] : "";
    $valor_despesa      = isset($_POST['valor_despesa']) ? $_POST['valor_despesa'] : "";
    $data_criacao       = isset($_POST['data_criacao']) ? $_POST['data_criacao']  : "";
    
    $nome_produto       = isset($_POST['nome_produto']) ? $_POST['nome_produto'] : "";
    $preco_produto      = isset($_POST['preco']) ? $_POST['preco'] : "";
    $quantidade_produto = isset($_POST['quantidade']) ? $_POST['quantidade'] : "";

    $res_tipo_despesa = tratamento_tipo_despesa($tipo_despesa);
    $res_valor_despesa = tratamento_valor_despesa($valor_despesa);
    $res_data_criacao = tratamento_data_criacao($data_criacao);

    $res_nome_produto = tratamento_nome_produto($nome_produto);
    $res_preco_produto = tratamento_preco_produto($preco_produto);
    $res_quantidade_produto = tratamento_quantidade_produto($quantidade_produto);

    if ($res_nome_produto and $res_preco_produto and $res_quantidade_produto ) {
        $produto = new produtos();
        $produto->nome_produto = $nome_produto;
        $produto->preco = (float) $preco_produto;
        $produto->quantidade = (int) $quantidade_produto;

        $id_produto = salvarProdutosDAO($pdo, $produto);
    }

    if ($res_tipo_despesa and $res_valor_despesa and $res_data_criacao) {
        $despesa = new despesa();
        $despesa->tipo_despesa  = $tipo_despesa;
        $despesa->valor_produto = (float) str_replace(',', '.', $valor_despesa);
        $despesa->data_criacao  = new DateTime($data_criacao);
        $despesa->fk_produto    = $id_produto ?: null;

        salvarDespesaDAO($pdo, $despesa);
    }

    Header('Location: ../FrontEnd/html/Despesas.html');
    exit;
?>