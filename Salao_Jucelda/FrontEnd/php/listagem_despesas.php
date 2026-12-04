<?php
require __DIR__ . '/../../API/conexao.php';
require __DIR__ . '/../../PDO/despesa/listar_despesas.php';

function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function formatarData(?string $data): string
{
    if ($data === null || $data === '') {
        return '—';
    }
    $d = DateTime::createFromFormat('Y-m-d', $data);
    return $d ? $d->format('d/m/Y') : e($data);
}

function formatarMoeda($valor): string
{
    if ($valor === null || $valor === '') {
        return '—';
    }
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function formatarTipoDespesa(?string $tipo_despesa): string
{
    return match ($tipo_despesa) {
        'DF'    => 'Despesa fixa',
        'DR'    => 'Despesa regular',
        'DP'    => 'Despesa parcelada',
        default => '—',
    };
}

$despesas = [];
$erro     = null;

try {
    $despesas = listarDespesasDAO($pdo);
} catch (Throwable $ex) {
    $erro = 'Não foi possível carregar as despesas.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de despesas | Sistema de Gestão do Salão</title>
    <link rel="stylesheet" href="../html/style.css?v=2">
    <style>
        .data-table th,
        .data-table td {
            text-align: left !important;
        }
</style>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="../html/index.html">
            <img src="../Images/fundo_novinho.png" alt="Logo do Salão Jucelda">
            <h1>Sistema de Gestão do Salão</h1>
        </a>
        <nav class="sidebar" aria-label="Navegação principal">
            <ul>
                <li><a href="../html/index.html">Home</a></li>
                <li><a href="agendamento.php">Criar Agendamento</a></li>
                <li><a href="../html/listagem.html">Listagem de Agendamentos</a></li>
                <li><a href="../html/Despesas.html">Criar Despesa</a></li>
                <li><a href="listagem_despesas.php">Listagem de Despesas</a></li>
                <li><a href="../html/criar_servico.html">Criar Serviço</a></li>
                <li><a href="listar_servico.php">Listagem de Serviços</a></li>
                <li><a href="../../dashboard_jucelda/dist/index_dash.html">Dashboard</a></li>
            </ul>
        </nav>
    </header>

    <main class="appointment-list data-list">
        <h2>Listagem de despesas</h2>
        <div class="table-wrapper">
        <input type="search" id="busca" class="campo-busca" placeholder="Pesquisar..." autocomplete="off">

            <table class="data-table" id="tabela-listagem">
                <thead>
                    <tr>
                        <th scope="col">Tipo</th>
                        <th scope="col">Categoria</th>
                        <th scope="col">Produto</th>
                        <th scope="col">Preço do produto</th>
                        <th scope="col">Quantidade</th>
                        <th scope="col">Valor</th>
                        <th scope="col">Data de criação</th>
                        <th scope="col">Data de pagamento</th>
                        <th scope="col">Pago</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($erro !== null): ?>
                        <tr>
                            <td class="empty-row" colspan="10"><?= e($erro) ?></td>
                        </tr>
                    <?php elseif (empty($despesas)): ?>
                        <tr>
                            <td class="empty-row" colspan="10">Nenhuma despesa cadastrada.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($despesas as $d): ?>
                            <?php
                                $categoria  = $d['categoria'] ?? '—';
                                $produto    = $d['nome_produto'] ?? '—';
                                $preco      = formatarMoeda($d['preco'] ?? null);
                                $quantidade = $d['quantidade'] ?? '—';
                                $valorFmt   = formatarMoeda($d['valor_despesa'] ?? 0);
                                $pago       = !empty($d['pago']);
                            ?>
                            <tr>
                                <td><?= e(formatarTipoDespesa($d['tipo_despesa'] ?? null)) ?></td>
                                <td><?= e($categoria) ?></td>
                                <td><?= e($produto) ?></td>
                                <td class="num"><?= e($preco) ?></td>
                                <td class="num"><?= e((string) $quantidade) ?></td>
                                <td class="num"><?= e($valorFmt) ?></td>
                                <td><?= formatarData($d['data_criacao'] ?? null) ?></td>
                                <td><?= formatarData($d['data_pagamento'] ?? null) ?></td>
                                <td><span class="status-badge <?= $pago ? 'pago' : 'pendente' ?>"><?= $pago ? 'Sim' : 'Não' ?></span></td>
                                <td class="acoes">
                                    <div class="table-actions">
                                        <button
                                            type="button"
                                            class="btn-editar button-secondary"
                                            data-id="<?= (int) ($d['pk_despesa'] ?? 0) ?>"
                                            data-tipo="<?= e($d['tipo_despesa'] ?? 'DF') ?>"
                                            data-categoria="<?= e($d['categoria'] ?? '') ?>"
                                            data-valor="<?= e((string) ($d['valor_despesa'] ?? '')) ?>"
                                            data-data="<?= e($d['data_criacao'] ?? '') ?>"
                                            data-produto="<?= e($d['nome_produto'] ?? '') ?>"
                                            data-preco="<?= e((string) ($d['preco'] ?? '')) ?>"
                                            data-quantidade="<?= e((string) ($d['quantidade'] ?? '')) ?>"
                                        >Editar</button>

                                        <?php if (!$pago): ?>
                                            <form
                                                action="../../backend/Actions/pagar_despesa.php"
                                                method="post"
                                            >
                                                <input type="hidden" name="pk_despesa" value="<?= (int) ($d['pk_despesa'] ?? 0) ?>">
                                                <button type="submit">Pagar</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <dialog id="modal-editar-despesa" class="modal-editar" aria-labelledby="titulo-editar">
        <h3 id="titulo-editar">Editar Despesa</h3>
        <form id="form-editar-despesa" action="../../backend/Actions/atualizar_despesa.php" method="post">
            <input type="hidden" name="pk_despesa" id="edit-pk_despesa">

            <div>
                <label for="edit-tipo_despesa">Tipo de Despesa:</label>
                <select name="tipo_despesa" id="edit-tipo_despesa" required>
                    <option value="DF">Despesa fixa</option>
                    <option value="DR">Despesa regular</option>
                    <option value="DP">Despesa parcelada</option>
                </select>
            </div>

            <div>
                <label for="edit-categoria">Categoria:</label>
                <input type="text" name="categoria" id="edit-categoria" maxlength="100" required>
            </div>

            <div>
                <label for="edit-valor_despesa">Valor Despesa: R$</label>
                <input type="number" name="valor_despesa" id="edit-valor_despesa" min="0.01" step="0.01" required>
            </div>

            <div>
                <label for="edit-data_criacao">Data da Despesa:</label>
                <input type="date" name="data_criacao" id="edit-data_criacao" required>
            </div>

            <hr>
            <h4>Produto (opcional)</h4>

            <div>
                <label for="edit-nome_produto">Nome do Produto:</label>
                <input type="text" name="nome_produto" id="edit-nome_produto">
            </div>

            <div>
                <label for="edit-preco">Preço por item: R$</label>
                <input type="number" name="preco" id="edit-preco" min="0.01" step="0.01">
            </div>

            <div>
                <label for="edit-quantidade">Quantidade:</label>
                <input type="number" name="quantidade" id="edit-quantidade" min="1" step="1">
            </div>

            <div class="acoes-modal">
                <button class="button-secondary" type="button" id="btn-fechar-editar">Cancelar</button>
                <button type="submit">Salvar alterações</button>
            </div>
        </form>
    </dialog>

    <script src="../js/filtro_tabela.js?v=<?= filemtime(__DIR__ . '/../js/filtro_tabela.js') ?>"></script>
    <script src="../js/popup_despesa.js"></script>
    <script>
        const modalEditar = document.getElementById('modal-editar-despesa');
        const formEditar = document.getElementById('form-editar-despesa');

        //abre o modal com os dados da linha selecionada
        document.querySelectorAll('.btn-editar').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('edit-pk_despesa').value    = btn.dataset.id;
                document.getElementById('edit-tipo_despesa').value  = btn.dataset.tipo;
                document.getElementById('edit-categoria').value     = btn.dataset.categoria;
                document.getElementById('edit-valor_despesa').value = btn.dataset.valor;
                document.getElementById('edit-data_criacao').value  = btn.dataset.data;
                document.getElementById('edit-nome_produto').value  = btn.dataset.produto;
                document.getElementById('edit-preco').value         = btn.dataset.preco;
                document.getElementById('edit-quantidade').value    = btn.dataset.quantidade;
                modalEditar.showModal();
            });
        });

        document.getElementById('btn-fechar-editar').addEventListener('click', () => {
            modalEditar.close();
        });

        //validações antes de enviar os dados para atualzar
        formEditar.addEventListener('submit', (evento) => {
            const nome  = document.getElementById('edit-nome_produto').value.trim();
            const preco = document.getElementById('edit-preco').value.trim();
            const qtd   = document.getElementById('edit-quantidade').value.trim();

            const algum = nome !== '' || preco !== '' || qtd !== '';
            const todos = nome !== '' && preco !== '' && qtd !== '';

            if (algum && !todos) {
                evento.preventDefault();
                PopupDespesa.erro(
                    'Para manter ou vincular um produto, preencha nome, preço e quantidade (ou limpe os três campos para desvincular).',
                    'Dados do produto incompletos'
                );
            }
        });
    </script>
</body>
</html>
