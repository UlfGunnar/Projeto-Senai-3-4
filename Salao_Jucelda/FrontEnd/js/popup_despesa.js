(() => {
    const style = document.createElement('style');
    style.textContent = `
        .popup-despesa {
            border: none;
            border-radius: 10px;
            padding: 20px 24px;
            max-width: 440px;
            width: calc(100% - 32px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
            font-family: inherit;
        }
        .popup-despesa::backdrop {
            background: rgba(0, 0, 0, 0.5);
        }
        .popup-despesa.sucesso { border-top: 5px solid #1e8e3e; }
        .popup-despesa.erro { border-top: 5px solid #d93025; }
        .popup-despesa h3 { margin: 0 0 10px; }
        .popup-despesa p { margin: 0 0 14px; line-height: 1.45; }
        .popup-despesa ul { margin: 0 0 16px; padding-left: 20px; line-height: 1.5; }
        .popup-despesa-acoes {
            display: flex;
            justify-content: flex-end;
            margin-top: 12px;
        }
    `;
    document.head.appendChild(style);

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