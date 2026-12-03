<?php
require_once __DIR__ . '/../../API/conexao.php';

$servicos = [];
$erroServicos = false;

try {
	$stmt = $pdo->query(
		'SELECT pk_servico, nome_servico
		   FROM servico
		  ORDER BY nome_servico'
	);
	$servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
	$erroServicos = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Criar agendamento | Sistema de Gestão do Salão</title>
	<link rel="stylesheet" href="style.css">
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

	<main class="agendamento">
		<h2>Criar agendamento</h2>
		<p id="mensagem-retorno" role="status" aria-live="polite" hidden></p>

		<form action="../../backend/agendamento.php" method="POST">
			<div>
				<label for="nome-cliente">Nome do cliente</label>
				<input type="text" id="nome-cliente" name="nome-cliente" autocomplete="name" required>
			</div>
			<div>
				<label for="servico">Tipo de serviço</label>
				<select id="servico" name="servico" required<?= ($erroServicos || !$servicos) ? ' disabled' : '' ?>>
					<?php if ($erroServicos): ?>
						<option value="">Erro ao carregar serviços</option>
					<?php elseif (!$servicos): ?>
						<option value="">Nenhum serviço cadastrado</option>
					<?php else: ?>
						<option value="">Selecione um serviço</option>
						<?php foreach ($servicos as $servico): ?>
							<option value="<?= (int) $servico['pk_servico'] ?>"><?= htmlspecialchars($servico['nome_servico'], ENT_QUOTES, 'UTF-8') ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<div>
				<label for="funcionario">Funcionário que irá atender</label>
				<select id="funcionario" name="funcionario" required>
					<option value="">Selecione um funcionário</option>
					<option value="1">Mãe do Igor</option>
					<option value="2">Pai do Igor</option>
				</select>
			</div>
			<div>
				<label for="data-agendamento">Data do agendamento</label>
				<input type="date" id="data-agendamento" name="data-agendamento" required>
			</div>
			<div>
				<label for="horario">Horário</label>
				<input type="time" id="horario" name="horario" required>
			</div>
			<div>
				<label for="forma-pagamento">Forma de pagamento</label>
				<select id="forma-pagamento" name="forma-pagamento" required>
					<option value="">Selecione uma forma de pagamento</option>
					<option value="credito">Crédito</option>
					<option value="debito">Débito</option>
					<option value="pix">Pix</option>
					<option value="dinheiro">Dinheiro</option>
					<option value="boleto">Boleto</option>
					<option value="gratis">Grátis</option>
				</select>
			</div>
			<div class="agendamento-actions">
				<button type="submit">Criar agendamento</button>
				<button class="button-secondary" type="reset">Limpar formulário</button>
				<a href="../html/index.html">Cancelar</a>
			</div>
		</form>
	</main>

	<script>
		const params = new URLSearchParams(window.location.search);
		const aviso = document.getElementById('mensagem-retorno');

		if (params.get('sucesso') === '1') {
			aviso.textContent = 'Agendamento criado com sucesso!';
			aviso.className = 'mensagem-sucesso';
			aviso.hidden = false;
		} else if (params.get('sucesso') === '0') {
			const erro = params.get('erro') || 'Verifique os dados informados.';
			aviso.textContent = 'Erro ao salvar agendamento: ' + erro;
			aviso.className = 'mensagem-erro';
			aviso.hidden = false;
		}
	</script>
</body>
</html>
