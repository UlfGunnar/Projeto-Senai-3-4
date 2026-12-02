(() => {
    const dialog = document.createElement('dialog');
    dialog.className = 'popup-despesa';
    dialog.innerHTML = `
        <h3 data-titulo></h3>
        <div data-corpo></div>
        <div class="popup-despesa-acoes">
            <button type="button" data-ok>OK</button>
        </div>
    `;
    document.body.appendChild(dialog);

    dialog.querySelector('[data-ok]').addEventListener('click', () => {
        dialog.close();
    });

    function mostrarPopup(tipo, titulo, mensagem) {
        dialog.classList.remove('sucesso', 'erro');
        dialog.classList.add(tipo);
        dialog.querySelector('[data-titulo]').textContent = titulo;

        const corpo = dialog.querySelector('[data-corpo]');
        corpo.innerHTML = '';

        const itens = String(mensagem || '')
            .split('|')
            .map((t) => t.trim())
            .filter(Boolean);

        if (itens.length > 1) {
            const ul = document.createElement('ul');
            itens.forEach((texto) => {
                const li = document.createElement('li');
                li.textContent = texto;
                ul.appendChild(li);
            });
            corpo.appendChild(ul);
        } else {
            const p = document.createElement('p');
            p.textContent = itens[0] || (tipo === 'sucesso'
                ? 'Operação concluída com sucesso!'
                : 'Ocorreu um erro ao processar a solicitação.');
            corpo.appendChild(p);
        }

        dialog.showModal();
    }

    window.PopupDespesa = {
        sucesso: (msg, titulo = 'Sucesso') => mostrarPopup('sucesso', titulo, msg),
        erro: (msg, titulo = 'Não foi possível concluir') => mostrarPopup('erro', titulo, msg)
    };

    const params = new URLSearchParams(window.location.search);
    const sucesso = params.get('sucesso');
    const msg = params.get('msg');

    if (sucesso === '1') {
        mostrarPopup('sucesso', 'Sucesso', msg || 'Operação realizada com sucesso!');
        window.history.replaceState({}, document.title, window.location.pathname);
    } else if (sucesso === '0') {
        mostrarPopup('erro', 'Erro na operação', msg || 'Verifique os dados informados.');
        window.history.replaceState({}, document.title, window.location.pathname);
    }
})();