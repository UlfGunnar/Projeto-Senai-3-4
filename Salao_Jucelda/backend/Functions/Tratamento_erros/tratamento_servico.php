<?php
    function tratamento_nome_servico($nome) {
        $nome = trim($nome);
        return $nome !== "" && mb_strlen($nome) <= 100;
    }

    function tratamento_tempo_estimado($tempo) {
        $tempo = trim($tempo);
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $tempo)) { //checa se está no formato hh:mm ou hh:mm:ss
            return false;
        }
        return !in_array($tempo, ['00:00', '00:00:00'], true);
    }

    function tratamento_valor_servico($valor) {
        $valor = str_replace(',', '.', trim($valor));
        return is_numeric($valor) && (float) $valor >= 0;
    }

    function tratamento_pk_servico($pk) {
        return filter_var($pk, FILTER_VALIDATE_INT) !== false && (int) $pk > 0;
    }