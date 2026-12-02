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
    if ($tempo === null || $tempo === '') {
        return '—';
    }
    return substr($tempo, 0, 5);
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
    <link rel="stylesheet" href="../html/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="../html/index.html">
            <img src="../Images/logo_sem_fundo.png" alt="Logo do Salão Jucelda">
            <h1>Sistema de Gestão do Salão</h1>
        </a>
        <nav class="sidebar" aria-label="Navegação principal">
            <ul>
                <li><a href="../html/index.html">Login</a></li>
                <li><a href="../html/home.html">Home</a></li>
                <li><a href="../html/cadastro.html">Cadastro</a></li>
                <li><a href="../html/agendamento.html">Criar Agendamento</a></li>
                <li><a href="../html/listagem.html">Listagem de Agendamentos</a></li>
                <li><a href="../html/Despesas.html">Criar Despesa</a></li>
                <li><a href="listagem_despesas.php">Listagem de Despesas</a></li>
                <li><a href="../../dashboard_jucelda/dist/index_dash.html">Dashboard</a></li>
                <li><a href="listar_servico.php" aria-current="page">Servicos</a></li>
            </ul>
        </nav>
    </header>

    <main class="appointment-list data-list">
        <h2>Listagem de serviços</h2>
        <div class="table-wrapper">
        </table class="data-table">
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
                            <td class="empty-row" colspan="3"><?= e($erro) ?></td>
                        </tr>
                    <?php elseif (empty($servicos)): ?>
                        <tr>
                            <td class="empty-row" colspan="3">Nenhum serviço cadastrado.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($servicos as $s): ?>
                            <tr>
                                <td><?= e($s['nome_servico'] ?? '—') ?></td>
                                <td><?= e(formatarTempo($s['tempo'] ?? null)) ?></td>
                                <td class="num"><?= e(formatarMoeda($s['valor_servico'] ?? null)) ?></td>
                                <td>
                                    <form action="" method="post">
                                        <label for=""></label>
                                        <button type="submit"></button>
                                    </form>
                                    <form action="">
                                        
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>