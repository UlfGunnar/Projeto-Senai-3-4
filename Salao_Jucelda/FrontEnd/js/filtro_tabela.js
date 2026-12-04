document.addEventListener('DOMContentLoaded', () => { //só executa após do HTML for lido
	//confere a existencia do input e da table 
	const campo = document.getElementById('busca');
	const tabela = document.getElementById('tabela-listagem');
	if (!campo || !tabela || !tabela.tBodies[0]) return; 

	const corpo = tabela.tBodies[0];

	//converte as linhas em um array, menos a de padrão do php caso esteja vazia
	const linhas = Array.from(corpo.rows).filter(
		(linha) => !linha.querySelector('td[colspan]')
	);

	//ve o qnts colunas tem para depois usar de medida para centralizar a mensagem de não houver linhas 
	const totalColunas = tabela.tHead
		? tabela.tHead.rows[0].cells.length
		: (linhas[0] ? linhas[0].cells.length : 1);

	const normalizar = (txt) => txt.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); //deixa minúsculo e tira acentos para comparação com o input

	const indices = linhas.map((linha) => { //monta o array batendo com o que tiver na pesquisa
		const celulas = Array.from(linha.cells).filter(
			(td) => !td.querySelector('button, form, a')
		);
		return normalizar(celulas.map((td) => td.textContent).join(' '));
	});

	const vazio = document.createElement('tr'); //msg se não achar nadaaaaaaa
	vazio.innerHTML = `<td colspan="${totalColunas}">Nenhum resultado encontrado</td>`;
	vazio.hidden = true;
	corpo.appendChild(vazio);

	const filtrar = () => { //função rodada a cada atualização do input
		const termos = normalizar(campo.value).trim().split(/\s+/).filter(Boolean);
		let visiveis = 0;

		linhas.forEach((linha, i) => {
			const mostra = termos.every((t) => indices[i].includes(t));
			linha.hidden = !mostra; //se não achar a linha ele fica escondido
			el.style.display = mostra ? '' : 'none';
			if (mostra) visiveis++;
		});

		vazio.hidden = visiveis > 0 || linhas.length === 0; //se tiver 0 linhas no contador, ele fica visivel e mostra a mensgem
	};

	campo.addEventListener('input', filtrar);
});
