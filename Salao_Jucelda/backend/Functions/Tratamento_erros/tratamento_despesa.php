<?php
    /*
        * tipo_despesa:
            - tem que ser exatamente DF, DR ou DP (ENUM do banco)

        * categoria:
            - obrigatória (NOT NULL), texto entre 1 e 100 caracteres

        * valor_despesa:
            - tem que ser número e maior que 0

        * data_criacao:
            - tem que ser uma data válida no formato Y-m-d (o que o input type="date" envia)
    */

    function tratamento_tipo_despesa($tipo_despesa): bool {
        return is_string($tipo_despesa)
            && in_array($tipo_despesa, ['DF', 'DR', 'DP'], true);
    }

    function tratamento_categoria($categoria): bool {
        if (!is_string($categoria)) {
            return false;
        }

        $texto = trim($categoria);
        $tamanho = function_exists('mb_strlen')  
            ? mb_strlen($texto, 'UTF-8')
            : strlen($texto); //Plano B caso a função deixe de existir, mas irá conta palavras com ascento como 2 bytes

        return $tamanho >= 1 && $tamanho <= 100;
    }

    function tratamento_valor_despesa($valor_despesa): bool {
        if (!is_string($valor_despesa)) {
            return false;
        }

        $valor = filter_var(str_replace(',', '.', $valor_despesa), FILTER_VALIDATE_FLOAT);

        return $valor !== false && $valor > 0;
    }

    function tratamento_data_criacao($data_criacao): bool {
        if (!is_string($data_criacao)) {
            return false;
        }

        $data = DateTime::createFromFormat('Y-m-d', $data_criacao);

        return $data !== false && $data->format('Y-m-d') === $data_criacao;
    }