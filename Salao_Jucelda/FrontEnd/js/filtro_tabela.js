document.addEventListener('DOMContentLoaded', () => {
	const campo = document.getElementById('busca');
	const tabela = document.getElementById('tabela-listagem');
	if (!campo || !tabela || !tabela.tBodies[0]) return;

	const corpo = tabela.tBodies[0];

	// Linhas de dados (ignora linhas de aviso, como "Nenhum registro", que usam colspan)
	const linhas = Array.from(corpo.rows).filter(
		(linha) => !linha.querySelector('td[colspan]')
	);

	const totalColunas = tabela.tHead
		? tabela.tHead.rows[0].cells.length
		: (linhas[0] ? linhas[0].cells.length : 1);

	// Remove acentos e deixa minúsculo: "Corte Feminino" casa com "corte"
	const normalizar = (txt) =>
		txt.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

	// Guarda o texto de cada linha uma vez só.
	// Células com botão, formulário ou link (coluna de ações) ficam de fora.
	const indices = linhas.map((linha) => {
		const celulas = Array.from(linha.cells).filter(
			(td) => !td.querySelector('button, form, a')
		);
		return normalizar(celulas.map((td) => td.textContent).join(' '));
	});

	// Linha "Nenhum resultado encontrado" (o estilo vem do style.css)
	const vazio = document.createElement('tr');
	vazio.innerHTML = `<td colspan="${totalColunas}">Nenhum resultado encontrado</td>`;
	vazio.hidden = true;
	corpo.appendChild(vazio);

	const filtrar = () => {
		const termos = normalizar(campo.value).trim().split(/\s+/).filter(Boolean);
		let visiveis = 0;

		linhas.forEach((linha, i) => {
			// Todas as palavras digitadas precisam aparecer na linha
			const mostra = termos.every((t) => indices[i].includes(t));
			linha.hidden = !mostra;
			if (mostra) visiveis++;
		});

		// Só mostra o aviso se existem linhas e nenhuma combinou
		vazio.hidden = visiveis > 0 || linhas.length === 0;
	};

	campo.addEventListener('input', filtrar);
});
