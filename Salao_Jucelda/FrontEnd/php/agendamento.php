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
	<link rel="stylesheet" href="../html/style.css">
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
					<option value="1">Jucelda Maria da Silva</option>
					<option value="2">Rodinei Doartes Flores</option>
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
			</div>
		</form>
	</main>

<script>
		const form = document.querySelector('form');
		const aviso = document.getElementById('mensagem-retorno');
		const btnSubmit = form.querySelector('button[type="submit"]');

		const mensagensPorCodigo = {
			conflito: 'Já existe um agendamento marcado para esta data e horário.',
			invalidos: 'Verifique os dados informados.',
			erro: 'Erro ao salvar o agendamento. Tente novamente.'
		};

		function mostrarAviso(sucesso, texto) {
			aviso.textContent = texto;
			aviso.className = sucesso ? 'mensagem-sucesso' : 'mensagem-erro';
			aviso.hidden = false;
			aviso.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
		}

		form.addEventListener('submit', async (evento) => { 
			evento.preventDefault();
			aviso.hidden = true;
			btnSubmit.disabled = true; //desabilita o botão para evitar botão duplo

			try {
				const resposta = await fetch(form.action, {
					method: 'POST',
					headers: {
						'Accept': 'application/json',
						'X-Requested-With': 'XMLHttpRequest'
					},
					body: new FormData(form)
				});

				const textoBruto = await resposta.text();
				let dados;

				try {
					dados = JSON.parse(textoBruto);
				} catch {
					mostrarAviso(false, 'Erro inesperado no servidor (HTTP ' + resposta.status + ').');
					return;
				}

				if (dados.sucesso) {
					mostrarAviso(true, dados.mensagem || 'Agendamento criado com sucesso!');
					form.reset();
				} else {
					mostrarAviso(false, 'Erro ao salvar agendamento: ' + (dados.erro || 'Verifique os dados informados.'));
				}
			} catch (erro) {
				mostrarAviso(false, 'Não foi possível conectar ao servidor.');
			} finally {
				btnSubmit.disabled = false;
			}
		});

		//exibe msg de acordo com a variável sucesso da URL
		const params = new URLSearchParams(window.location.search);
		if (params.get('sucesso') === '1') {
			mostrarAviso(true, 'Agendamento criado com sucesso!');
		} else if (params.get('sucesso') === '0') {
			const codigo = params.get('codigo');
			const erro = mensagensPorCodigo[codigo] || params.get('erro') || 'Verifique os dados informados.';
			mostrarAviso(false, 'Erro ao salvar agendamento: ' + erro);
		}
	</script>
</body>
</html>
