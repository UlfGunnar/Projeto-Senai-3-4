<?php
    /*
        $nome_produto
            - se o valor é um caracter e te mais de 1 letra

        $preco_produto
            - se o valor é um float e maior que 0

        $quantidade_produto
            - se o valor é int e maior que 1
    */

    function tratamento_nome_produto($nome_produto):bool {
        $resultado = true;

        if ($nome_produto == "" or $nome_produto == false) {
            $resultado = false;
        }

        else if (is_string($nome_produto) or mb_strlen(trim($nome_produto)) > 1) {
            $resultado = false;
        }

        return $resultado;
    }

    function tratamento_preco_produto($preco_produto): bool {
        $resultado = true;
        $preco_produto = filter_var($preco_produto, FILTER_VALIDATE_FLOAT);

        if ($preco_produto == false) {
            $resultado = false;
        }

        else if ($preco_produto < 0) {
            $resultado = false;
        }

        return $resultado;
    }

    function tratamento_quantidade_produto($quantidade_produto): bool {
        $resultado = true;
        $preco_produto = filter_var($preco_produto, FILTER_VALIDATE_INT);

        if ($preco_produto == false) {
            $resultado = false;
        }

        else if ($preco_produto <= 0) {
            $resultado = false;
        }

        return $resultado;
    }
?>