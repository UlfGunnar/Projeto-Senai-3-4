# Sistema de Gestão do Salão

Sistema web de agendamento e controle financeiro para o salão **Jucelda Cabeleireiro**, desenvolvido como Situação de Aprendizagem (SA) do 3º semestre do curso técnico de Desenvolvimento de Sistemas do SENAI Joinville.

O objetivo é ajudar no controle da agenda e do estoque, permitindo agendar serviços, acompanhar a movimentação de produtos e visualizar o desempenho do negócio em listagens e em um dashboard com gráficos e KPIs.

## Funcionalidades

- **Login:** acesso ao sistema com cadastro de usuários e senha criptografada (hash)
- **Agendamentos:** criação, listagem, edição, atualização de status e exclusão
- **Despesas:** controle de despesas fixas, regulares e parceladas
- **Dashboard:** KPIs e gráficos de desempenho do salão
- **Serviços e funcionários:** vinculados a cada agendamento

### Dashboard

| Indicador | Como é calculado |
|---|---|
| Valor a receber | Soma dos agendamentos com status `Agendado` |
| Receita bruta | Soma dos agendamentos com status `Concluido` |
| Valor de despesa | Soma dos valores de despesa |
| Lucro | Receita bruta menos valor de despesa |
| Gráfico de serviços | Quantidade de agendamentos agrupada pelo nome do serviço |
| Clientes atendidos | Agendamentos `Concluido`, agrupados por mês/ano |

## Regras de negócio

- O status do agendamento aceita apenas: `Agendado`, `Confirmado`, `Em Andamento`, `Concluido`, `Cancelado` e `Faltou`.
- Não é possível agendar em data anterior ao dia atual.
- Não é permitido agendar no horário de almoço do funcionário.
- A forma de pagamento pode ser alterada depois do agendamento.
- Um cliente pode ter vários agendamentos.
- Cada serviço aparece com uma cor própria nas telas em que é exibido.

## Requisitos não funcionais

| Requisito | Descrição |
|---|---|
| Desempenho | Ações no banco refletem na tela quase instantaneamente |
| Segurança | Senhas armazenadas com hash |
| Confiabilidade | Backup mensal dos dados em `.xlsx` |
| Usabilidade | Serviços identificados por cores diferentes |

## Arquitetura

O projeto segue o padrão **MVC**, o que facilita a manutenção e permite trocar ferramentas, já que os componentes são separados. O dashboard consome uma **API própria** em PHP.

## Modelo de dados

O banco `salaoju` (MySQL) possui as seguintes tabelas e relações:

| Tabela | Descrição | Relação |
|---|---|---|
| `cliente` | Dados do cliente | |
| `anamnese` | Ficha de anamnese | 1:1 com cliente |
| `credito_cliente` | Crédito do cliente | 1:1 com cliente |
| `cobranca` | Cobranças do cliente | N:1 com cliente |
| `servico` | Serviços, com tempo e valor | 1:N com agendamento |
| `funcionario` | Profissionais do salão | 1:N com agendamento |
| `agendamento` | Agendamentos (cliente, serviço e funcionário) | N:1 com cliente, serviço e funcionário |
| `produtos` | Produtos em estoque | 1:1 com despesa e movimentação |
| `movimentacao_produto` | Entradas (`E`) e saídas (`S`) de produtos | 1:1 com produtos |
| `despesa` | Despesas: `DF` fixa, `DR` regular, `DP` parcelada | 1:1 com produtos |

## Como executar

Caso queira rodar localmente, use este método:

1. Clone o repositório:
   ```bash
   git clone https://github.com/UlfGunnar/Projeto-Senai-3-4.git
   ```
2. Crie o banco de dados importando o script SQL do projeto (`BANCO.sql`).
3. Configure a conexão com o banco no arquivo `API/conexao.php`.
4. Coloque o projeto em um servidor com PHP (XAMPP, Laragon ou similar) e acesse pelo navegador.

ou acesse https://pedrolucasrodrigues.com.br/FrontEnd/html/index.html para ver o projeto na web.

## Equipe

| Integrante | GitHub | Função | Ferramentas |
|---|---|---|---|
| Igor Flores | [IgorFlores123](https://github.com/IgorFlores123) | Back-end | PHP | JavaScript |
| Lucas Batista | [LucasBatistaSB](https://github.com/LucasBatistaSB) | Front-end | HTML, CSS |
| Pedro Lucas | [pedrolucasrodri](https://github.com/pedrolucasrodri) | Banco de dados e DAO | MySQL, PHP (PDO) |
| Ulf Gunnar | [UlfGunnar](https://github.com/UlfGunnar) | Documentação, testes e2e, dashboard e APIs | React, Vite, Tailwind, Recharts, Lucide React, PHP | JavaScript |