<?php
    /*
        $nome_produto
            - string com pelo menos 2 caracteres (e no máximo 100, tamanho da coluna)

        $preco_produto
            - número maior que 0

        $quantidade_produto
            - inteiro maior que 0
    */

    function tratamento_nome_produto($nome_produto): bool {
        if (!is_string($nome_produto)) {
            return false;
        }

        $tamanho = mb_strlen(trim($nome_produto));

        return $tamanho >= 2 && $tamanho <= 100;
    }

    function tratamento_preco_produto($preco_produto): bool {
        if (!is_string($preco_produto)) {
            return false;
        }

        $preco = filter_var(str_replace(',', '.', $preco_produto), FILTER_VALIDATE_FLOAT);

        return $preco !== false && $preco > 0;
    }

    function tratamento_quantidade_produto($quantidade_produto): bool {
        if (!is_string($quantidade_produto)) {
            return false;
        }

        $quantidade = filter_var($quantidade_produto, FILTER_VALIDATE_INT);

        return $quantidade !== false && $quantidade > 0;
    }