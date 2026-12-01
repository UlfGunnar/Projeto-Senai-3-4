<?php
require __DIR__ . '/../../API/conexao.php';
require __DIR__ . '/../../PDO/despesa/listar_despesas.php';

function e(?string $valor): string{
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

function formatarTipoDespesa(?string $tipo_despesa) {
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
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Despesas</title>
</head>
<body>
    <header>
        <h1>Sistema de Gestão do Salão</h1>
        <nav aria-label="Navegação principal">
            <ul>
                <li><a href="../html/home.html">Home</a></li>
                <li><a href="../html/cadastro.html">Cadastro</a></li>
                <li><a href="../html/agendamento.html">Criar Agendamento</a></li>
                <li><a href="../html/listagem.html">Listagem de Agendamentos</a></li>
                <li><a href="../html/Despesas.html">Criar Despesa</a></li>
                <li><a href="../../dashboard_jucelda/dist/index_dash.html">Dashboard</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Listagem de Despesas</h2>
        <table>
            <thead>
                <tr>
                    <th scope="col">Tipo</th>
                    <th scope="col">Produto</th>
                    <th scope="col">Valor</th>
                    <th scope="col">Data de criação</th>
                    <th scope="col">Data de pagamento</th>
                    <th scope="col">Pago</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($erro !== null): ?>
                    <tr>
                        <td colspan="6"><?= e($erro) ?></td>
                    </tr>
                <?php elseif (empty($despesas)): ?>
                    <tr>
                        <td colspan="6">Nenhuma despesa cadastrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($despesas as $d): ?>
                        <?php
                            $produto = $d['nome_produto'] ?? '—';
                        ?>
                        <tr>
                            <td><?= e(formatarTipoDespesa($d['tipo_despesa'])) ?></td>
                            <td><?= e($produto) ?></td>
                            <td>R$ <?= number_format((float) $d['valor_despesa'], 2, ',', '.') ?></td>
                            <td><?= formatarData($d['data_criacao']) ?></td>
                            <td><?= formatarData($d['data_pagamento']) ?></td>
                            <td><?= $d['pago'] ? 'Sim' : 'Não' ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>    
    </main>
</body>
</html>