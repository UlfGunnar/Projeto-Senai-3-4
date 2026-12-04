document.addEventListener('DOMContentLoaded', () => { // só executa depois que o HTML foi lido
	// confere a existência do input e da tabela
	const campo = document.getElementById('busca');
	const tabela = document.getElementById('tabela-listagem');
	if (!campo || !tabela || !tabela.tBodies[0]) return;

	const corpo = tabela.tBodies[0];

	// converte as linhas em array, ignorando a linha padrão do PHP (colspan) quando a lista está vazia
	const linhas = Array.from(corpo.rows).filter(
		(linha) => !linha.querySelector('td[colspan]')
	);

	// nº de colunas, usado para centralizar a mensagem de "nenhum resultado"
	const totalColunas = tabela.tHead
		? tabela.tHead.rows[0].cells.length
		: (linhas[0] ? linhas[0].cells.length : 1);

	// minúsculo e sem acentos, para comparar com o que foi digitado
	const normalizar = (txt) =>
		String(txt || '')
			.toLowerCase()
			.normalize('NFD')
			.replace(/[\u0300-\u036f]/g, '');

	// monta o texto pesquisável de cada linha
	const indices = linhas.map((linha) => {
		// 1) texto visível das células (menos a coluna de ações)
		const textos = Array.from(linha.cells)
			.filter((td) => !td.querySelector('button, form, a'))
			.map((td) => td.textContent);

		// 2) valores crus guardados nos data-* do botão Editar (ex.: 50.00 e 2026-11-04),
		//    assim a busca também acha "50.00" ou "2026-11", não só "R$ 50,00" e "04/11/2026"
		const botaoEditar = linha.querySelector('.btn-editar');
		if (botaoEditar) {
			textos.push(...Object.values(botaoEditar.dataset));
		}

		return normalizar(textos.join(' '));
	});

	// mensagem exibida quando nenhuma linha bate com a pesquisa
	const vazio = document.createElement('tr');
	vazio.innerHTML = `<td class="empty-row" colspan="${totalColunas}">Nenhum resultado encontrado</td>`;
	vazio.hidden = true;
	corpo.appendChild(vazio);

	// roda a cada alteração do input
	const filtrar = () => {
		const termos = normalizar(campo.value).trim().split(/\s+/).filter(Boolean);
		let visiveis = 0;

		linhas.forEach((linha, i) => {
			// todas as palavras digitadas precisam aparecer na linha
			const mostra = termos.every((t) => indices[i].includes(t));
			linha.hidden = !mostra; // o CSS já esconde tr[hidden]
			if (mostra) visiveis++;
		});

		// sem linhas visíveis (e com dados na tabela): mostra a mensagem
		vazio.hidden = visiveis > 0 || linhas.length === 0;
	};

	campo.addEventListener('input', filtrar);

	// se o navegador restaurou algum texto no campo ao voltar para a página
	filtrar();
});
