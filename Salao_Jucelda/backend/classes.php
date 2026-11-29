<?php
#especificar quais DateTime são date ou time (kkkkk)

# Retirar as PK das classes

class anamnese {
    public int $anamnese; #i
    public int $cliente; #i
    public string $cabelo; # i
    public string $risco_saude; #i 

}

class cliente {
    public int $cliente; #i
    public int $anamnese; #i
    public string $nome_cliente; #i
    public string $celular_cliente; #i
    public string $cpf; #i
    public DateTime $data_nascimento; #i #pegar só a data
}

class credito_cliente {
    public int $credito; #i
    public int $cliente; #i
    public float $valor; #i
}

class servico {
    public int $servico; #i
    public string $nome_servico; #i
    public DateTime $tempo; #i #pegar só o horário
    public float $valor_servico; #i
}

class produtos{
    public string $nome_produto; #i
    public float $preco; #i
    public int $quantidade; #i
}

class movimentacao_produto {
    public int $movimentacao; #i
    public int $produto; #i
    public string $tipo_movimentacao; #i
    public float $valor_gasto; #i
}

class funcionario {
    public int $funcionario; #i
    public string $cpf_funcionario; #i
    public string $numero_celular; #i
    public string $nome_funcionario; #i
    public DateTime $data_nascimento; #i #pegar só a data
}

class agendamento {
    public int $agendamento; #i
    public DateTime $data_marcada; #i #pegar só a data
    public int $cliente; #i
    public int $servico; #i
    public string $pagamento; #i
    public string $observacao; #i
    public string $status; #i
    public DateTime $hora_marcada; # #pegar só o horário
    public int $funcionario; #i
}
class cobranca {
    public int $cobranca; #i
    public int $cliente; #i
    public int $servico; #i
    public DateTime $data_inicio; #i #pegar só a data
    public DateTime $data_fim; #i #pegar só a data
    public DateTime $hora_inicio; #i #pegar só a hora
    public DateTime $hora_fim; #i #pegar só a hora
    public float $saldo_devedor; #i
    public string $observacao; #i
    public string $status; #i
    public float $total_pago; #i
}

class despesa {
    public string $tipo_despesa;
    public float $valor_produto;
    public DateTime $data_criacao;

    public bool $pago = false;
    public string $categoria = '';
    public ?int $produto = null;
    public ?DateTime $data_pagamento = null;
}

class servico_agendamento {
    public int $servico_agendamento; #i
    public int $agendamento; #i
    public int $servico; #i
}

class produto_despesa {
    public int $produto_despesa; #i
    public int $produto; #i
    public int $despesa; #i
}

class funcionario_agendamento {
    public int $funcionario_agendamento; #i
    public int $agendamento; #i
    public int $funcionario; #i
}
?>