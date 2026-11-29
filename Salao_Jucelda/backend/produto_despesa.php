<?php 
    require "Functions/Tratamento_erros/tratamento_despesa.php";
    require "Functions/Tratamento_erros/tratamento_produto.php";
    require "classes.php";
    require "../PDO/despesa/salvar.php";
    require "../PDO/produtos/salvar.php";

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

    if ($res_tipo_despesa == true and $res_valor_despesa == true and $res_data_criacao == true) {
        $despesa = new despesa(
            
        );
        salvarDespesaDAO($despesa);
    }

    if ($res_nome_produto == true and $res_preco_produto == true and $res_quantidade_produto == true) {
        $produto = new produtos();
        salvarProdutosDAO($produto);
    }
?>