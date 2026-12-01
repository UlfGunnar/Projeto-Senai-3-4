CREATE DATABASE IF NOT EXISTS salaoju
DEFAULT CHARACTER SET utf8
DEFAULT COLLATE utf8_general_ci;

USE salaoju;

-- Cliente
CREATE TABLE IF NOT EXISTS cliente (
    pk_cliente INT AUTO_INCREMENT PRIMARY KEY,
    fk_anamnese INT UNIQUE,
    nome_cliente VARCHAR(150) NOT NULL,
    celular_cliente CHAR(11),
    cpf CHAR(11),
    data_nascimento DATE
)
DEFAULT CHARSET = utf8;

-- Anamnese 1:1 Cliente
CREATE TABLE IF NOT EXISTS anamnese (
    pk_anamnese INT AUTO_INCREMENT PRIMARY KEY,
    fk_cliente INT NOT NULL UNIQUE,
    cabelo VARCHAR(150) NOT NULL,
    risco_saude VARCHAR(150) NOT NULL,

    FOREIGN KEY (fk_cliente) REFERENCES cliente (pk_cliente)
)
DEFAULT CHARSET = utf8;

-- Cliente 1:1 Crédito
CREATE TABLE IF NOT EXISTS credito_cliente (
    pk_credito INT AUTO_INCREMENT PRIMARY KEY,
    fk_cliente INT NOT NULL UNIQUE,
    valor DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (fk_cliente) REFERENCES cliente (pk_cliente)
)
DEFAULT CHARSET = utf8;

CREATE TABLE IF NOT EXISTS servico (
    pk_servico INT AUTO_INCREMENT PRIMARY KEY,
    nome_servico VARCHAR(80) NOT NULL,
    tempo TIME NOT NULL,
    valor_servico DECIMAL(10,2) NOT NULL
)
DEFAULT CHARSET = utf8;

CREATE TABLE IF NOT EXISTS funcionario (
    pk_funcionario INT AUTO_INCREMENT PRIMARY KEY,
    cpf_funcionario CHAR(11) NOT NULL,
    numero_celular CHAR(11),
    nome_funcionario VARCHAR(150) NOT NULL,
    data_nascimento DATE
)
DEFAULT CHARSET = utf8;

-- Agendamento: Cliente 1:N, Serviço 1:N, Funcionário 1:N
CREATE TABLE IF NOT EXISTS agendamento (
    pk_agendamento INT AUTO_INCREMENT PRIMARY KEY,
    data_marcada DATE NOT NULL,
    fk_cliente INT,
    fk_servico INT,
    pagamento ENUM('Credito', 'Debito', 'Pix', 'Dinheiro', 'Boleto', 'Gratis') NOT NULL,
    observacao VARCHAR(150),
    status ENUM('Agendado', 'Confirmado', 'Em Andamento', 'Concluido', 'Cancelado', 'Faltou') NOT NULL DEFAULT 'Agendado',
    hora_marcada TIME,
    fk_funcionario INT,

    FOREIGN KEY (fk_cliente) REFERENCES cliente (pk_cliente),
    FOREIGN KEY (fk_servico) REFERENCES servico (pk_servico),
    FOREIGN KEY (fk_funcionario) REFERENCES funcionario (pk_funcionario)
)
DEFAULT CHARSET = utf8;

-- Cobrança N:1 Cliente
CREATE TABLE IF NOT EXISTS cobranca (
    pk_cobranca INT AUTO_INCREMENT PRIMARY KEY,
    fk_cliente INT,
    data_inicio DATE,
    data_fim DATE,
    hora_inicio TIME,
    hora_fim TIME,
    saldo_devedor DECIMAL(10,2),
    observacao VARCHAR(150),
    status ENUM('Pendente', 'Parcial', 'Pago', 'Vencido', 'Cancelado') NOT NULL DEFAULT 'Pendente',
    total_pago DECIMAL(10,2),

    FOREIGN KEY (fk_cliente) REFERENCES cliente (pk_cliente)
)
DEFAULT CHARSET = utf8;

CREATE TABLE IF NOT EXISTS produtos (
    pk_produto INT AUTO_INCREMENT PRIMARY KEY,
    nome_produto VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL
)
DEFAULT CHARSET = utf8;

-- Movimentação 1:1 Produtos
CREATE TABLE IF NOT EXISTS movimentacao_produto (
    pk_movimentacao INT AUTO_INCREMENT PRIMARY KEY,
    fk_produto INT UNIQUE,
    tipo_movimentacao ENUM('E', 'S') NOT NULL,
    valor_gasto DECIMAL(10,2),

    FOREIGN KEY (fk_produto) REFERENCES produtos (pk_produto)
)
DEFAULT CHARSET = utf8;

-- Produtos 1:1 Despesas
CREATE TABLE IF NOT EXISTS despesa (
    pk_despesa INT AUTO_INCREMENT PRIMARY KEY,
    tipo_despesa ENUM('DF', 'DR', 'DP') NOT NULL,
-- DF = Despesa Fixa, DR = Despesa Regular, DP = Despesa Parcelada
    pago BOOLEAN DEFAULT FALSE NOT NULL,
    fk_produto INT UNIQUE,
    valor_despesa DECIMAL(10,2) NOT NULL,
    data_criacao DATE NOT NULL,
    data_pagamento DATE,
    categoria VARCHAR(100) NOT NULL,

    FOREIGN KEY (fk_produto) REFERENCES produtos (pk_produto)
)
DEFAULT CHARSET = utf8;