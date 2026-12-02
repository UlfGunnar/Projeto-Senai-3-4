<?php
    function tratamento_nome_servico($nome) {
        $nome = trim($nome);
        return $nome !== "" && mb_strlen($nome) <= 100;
    }

    function tratamento_tempo_estimado($tempo) {
        return filter_var($tempo, FILTER_VALIDATE_INT) !== false && (int) $tempo > 0;
    }

    function tratamento_valor_servico($valor) {
        $valor = str_replace(',', '.', trim($valor));
        return is_numeric($valor) && (float) $valor >= 0;
    }
?>