document.addEventListener('DOMContentLoaded', () => {
    const campo = document.getElementById('busca');
    const tabela = document.getElementById('tabela-listagem');
    if (!campo || !tabela) return;
  
    const corpo = tabela.tBodies[0];
    const linhas = Array.from(corpo.rows);
    const totalColunas = tabela.tHead.rows[0].cells.length;
  
    const normalizar = (txt) =>
      txt.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  
    const indices = linhas.map((linha) => {
      const celulas = Array.from(linha.cells).filter(
        (td) => !td.classList.contains('acoes')
      );
      return normalizar(celulas.map((td) => td.textContent).join(' '));
    });
  
    const vazio = document.createElement('tr');
    vazio.innerHTML = `<td colspan="${totalColunas}" style="text-align:center">Nenhum resultado encontrado</td>`;
    vazio.hidden = true;
    corpo.appendChild(vazio);
  
    const filtrar = () => {
      const termos = normalizar(campo.value).trim().split(/\s+/).filter(Boolean);
      let visiveis = 0;
  
      linhas.forEach((linha, i) => {
        const mostra = termos.every((t) => indices[i].includes(t));
        linha.hidden = !mostra;
        if (mostra) visiveis++;
      });
  
      vazio.hidden = visiveis > 0;
    };
  
    campo.addEventListener('input', filtrar);
  });