<?php

class anamnese {
    public ?int $pk_anamnese = null;
    public int $fk_cliente;
    public string $cabelo;
    public string $risco_saude;
}

class cliente {
    public ?int $pk_cliente = null;
    public ?int $fk_anamnese = null;
    public string $nome_cliente;
    public ?string $celular_cliente = null;
    public ?string $cpf = null;
    public ?DateTime $data_nascimento = null; 
}

class credito_cliente {
    public ?int $pk_credito = null;
    public int $fk_cliente;
    public float $valor;
}

class servico {
    public ?int $pk_servico = null;
    public string $nome_servico;
    public DateTime $tempo; 
    public float $valor_servico;
}

class produtos {
    public string $nome_produto;
    public float $preco;
    public int $quantidade;
}

class movimentacao_produto {
    public ?int $pk_movimentacao = null;
    public ?int $fk_produto = null;
    public string $tipo_movimentacao;
    public ?float $valor_gasto = null;
}

class funcionario {
    public ?int $pk_funcionario = null;
    public string $cpf_funcionario;
    public ?string $numero_celular = null;
    public string $nome_funcionario;
    public ?DateTime $data_nascimento = null; 
}

class agendamento {
    public ?int $pk_agendamento = null;
    public DateTime $data_marcada;
    public int $fk_cliente;
    public int $fk_servico;
    public string $pagamento;
    public ?string $observacao = null;
    public string $status = 'Agendado';
    public DateTime $hora_marcada;         
    public int $fk_funcionario;

    public function toArray(): array {
        $dados = [
            'data_marcada'   => $this->data_marcada->format('Y-m-d'),
            'fk_cliente'     => $this->fk_cliente,
            'fk_servico'     => $this->fk_servico,
            'pagamento'      => $this->pagamento,
            'observacao'     => $this->observacao,
            'hora_marcada'   => $this->hora_marcada->format('H:i:s'),
            'fk_funcionario' => $this->fk_funcionario,
        ];

        if ($this->pk_agendamento !== null) {
            $dados['pk_agendamento'] = $this->pk_agendamento;
        }

        return $dados;
    }
}

class cobranca {
    public ?int $pk_cobranca = null;
    public ?int $fk_cliente = null;
    public ?int $fk_servico = null;
    public ?DateTime $data_inicio = null;
    public ?DateTime $data_fim = null;
    public ?DateTime $hora_inicio = null;
    public ?DateTime $hora_fim = null;
    public ?float $saldo_devedor = null;
    public ?string $observacao = null;
    public string $status = 'Pendente';
    public ?float $total_pago = null;
}

class despesa {
    public string $tipo_despesa;
    public string $categoria;
    public float $valor_despesa;
    public DateTime $data_criacao;
    public bool $pago = false;
    public ?int $fk_produto = null;
    public ?DateTime $data_pagamento = null;
}

class servico_agendamento {
    public ?int $pk_servico_agendamento = null;
    public int $fk_agendamento;
    public int $fk_servico;
}

class produto_despesa {
    public ?int $pk_produto_despesa = null;
    public int $fk_produto;
    public int $fk_despesa;
}

class funcionario_agendamento {
    public ?int $pk_funcionario_agendamento = null;
    public int $fk_agendamento;
    public int $fk_funcionario;
}