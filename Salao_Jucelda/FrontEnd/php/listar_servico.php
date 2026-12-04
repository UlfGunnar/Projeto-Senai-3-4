<?php
require __DIR__ . '/../../API/conexao.php';
require __DIR__ . '/../../PDO/servico/listar.php';

function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function formatarMoeda($valor): string
{
    if ($valor === null || $valor === '') {
        return '—';
    }
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function formatarTempo(?string $tempo): string
{
    return ($tempo === null || $tempo === '') ? '—' : substr($tempo, 0, 5);
}

$servicos = [];
$erro     = null;

try {
    $servicos = listarServicosDAO($pdo);
} catch (Throwable $ex) {
    $erro = 'Não foi possível carregar os serviços.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de serviços | Sistema de Gestão do Salão</title>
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
        <h2>Listagem de serviços</h2>
        <div class="table-wrapper">
            <input type="search" id="busca" class="campo-busca" placeholder="Pesquisar..." autocomplete="off">

            <table class="data-table" id="tabela-listagem">
                <thead>
                    <tr>
                        <th scope="col">Serviço</th>
                        <th scope="col">Tempo estimado</th>
                        <th scope="col">Valor</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($erro !== null): ?>
                        <tr>
                            <td class="empty-row" colspan="4"><?= e($erro) ?></td>
                        </tr>
                    <?php elseif (empty($servicos)): ?>
                        <tr>
                            <td class="empty-row" colspan="4">Nenhum serviço cadastrado.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($servicos as $s): ?>
                            <tr>
                                <td><?= e($s['nome_servico'] ?? '—') ?></td>
                                <td class="num"><?= e(formatarTempo($s['tempo_estimado'] ?? null)) ?></td>
                                <td class="num"><?= e(formatarMoeda($s['valor'] ?? null)) ?></td>
                                <td class="acoes">
                                    <div class="table-actions">
                                        <button
                                            type="button"
                                            class="btn-editar button-secondary"
                                            data-id="<?= (int) ($s['pk_servico'] ?? 0) ?>"
                                            data-nome="<?= e($s['nome_servico'] ?? '') ?>"
                                            data-tempo="<?= e(formatarTempo($s['tempo_estimado'] ?? null)) ?>"
                                            data-valor="<?= e((string) ($s['valor'] ?? '')) ?>"
                                        >Editar</button>

                                        <form
                                            class="form-excluir"
                                            action="../../backend/Actions/deletar_servico.php"
                                            method="post"
                                            data-nome="<?= e($s['nome_servico'] ?? '') ?>"
                                        >
                                            <input type="hidden" name="pk_servico" value="<?= (int) ($s['pk_servico'] ?? 0) ?>">
                                            <button type="submit">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <dialog id="modal-editar-servico" class="modal-editar" aria-labelledby="titulo-editar">
        <h3 id="titulo-editar">Editar Serviço</h3>
        <form id="form-editar-servico" action="../../backend/Actions/atualizar_servico.php" method="post">
            <input type="hidden" name="pk_servico" id="edit-pk_servico">

            <div>
                <label for="edit-nome_servico">Nome do serviço:</label>
                <input type="text" name="nome_servico" id="edit-nome_servico" maxlength="100" required>
            </div>

            <div>
                <label for="edit-tempo_estimado">Tempo estimado:</label>
                <input type="time" name="tempo_estimado" id="edit-tempo_estimado" required>
            </div>

            <div>
                <label for="edit-valor">Valor (R$):</label>
                <input type="number" name="valor" id="edit-valor" min="0" step="0.01" required>
            </div>

            <div class="acoes-modal">
                <button class="button-secondary" type="button" id="btn-fechar-editar">Cancelar</button>
                <button type="submit">Salvar alterações</button>
            </div>
        </form>
    </dialog>

    <script src="../js/filtro_tabela.js?v=<?= filemtime(__DIR__ . '/../js/filtro_tabela.js') ?>"></script>
    <script src="../js/popup_servico.js"></script>
    <script>
        const modalEditar = document.getElementById('modal-editar-servico');

        //modal de edição
        document.querySelectorAll('.btn-editar').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('edit-pk_servico').value     = btn.dataset.id;
                document.getElementById('edit-nome_servico').value   = btn.dataset.nome;
                document.getElementById('edit-tempo_estimado').value = btn.dataset.tempo;
                document.getElementById('edit-valor').value          = btn.dataset.valor;
                modalEditar.showModal();
            });
        });

        document.getElementById('btn-fechar-editar').addEventListener('click', () => {
            modalEditar.close();
        });

        // Confirmação antes de excluir
        document.querySelectorAll('.form-excluir').forEach((form) => {
            form.addEventListener('submit', (evento) => {
                evento.preventDefault();
                PopupServico.confirmar(
                    `Deseja realmente excluir o serviço "${form.dataset.nome}"?`,
                    () => form.submit()
                );
            });
        });

        // Popup conforme ?sucesso= na URL
        PopupServico.tratarUrl('atualizar');
    </script>
</body>
</html>
