const PopupServico = (() => {
    const MENSAGENS = {
        criar:     { ok: 'Serviço cadastrado com sucesso!',  erro: 'Não foi possível cadastrar o serviço. Confira os dados e tente novamente.' },
        atualizar: { ok: 'Serviço atualizado com sucesso!',  erro: 'Não foi possível atualizar o serviço. Confira os dados e tente novamente.' },
        excluir:   { ok: 'Serviço excluído com sucesso!',    erro: 'Não foi possível excluir o serviço.' },
    };

    const MOTIVOS = {
        vinculado: 'Este serviço já possui agendamentos e não pode ser excluído.',
    };

    function criar(tipo, titulo, mensagem, botoes) {
        const dialogo = document.createElement('dialog');
        dialogo.className = `popup-despesa ${tipo}`;

        const h3 = document.createElement('h3');
        h3.textContent = titulo;

        const p = document.createElement('p');
        p.textContent = mensagem;

        const acoes = document.createElement('div');
        acoes.className = 'popup-despesa-acoes acoes-modal';

        botoes.forEach(({ texto, secundario, aoClicar }) => {
            const botao = document.createElement('button');
            botao.type = 'button';
            botao.textContent = texto;
            if (secundario) botao.className = 'button-secondary';
            botao.addEventListener('click', () => {
                dialogo.close();
                if (aoClicar) aoClicar();
            });
            acoes.appendChild(botao);
        });

        dialogo.append(h3, p, acoes);
        dialogo.addEventListener('close', () => dialogo.remove());
        document.body.appendChild(dialogo);
        dialogo.showModal();
    }

    function sucesso(mensagem, titulo = 'Tudo certo') {
        criar('sucesso', titulo, mensagem, [{ texto: 'OK' }]);
    }

    function erro(mensagem, titulo = 'Algo deu errado') {
        criar('erro', titulo, mensagem, [{ texto: 'OK' }]);
    }

    function confirmar(mensagem, aoConfirmar, titulo = 'Confirmar exclusão') {
        criar('erro', titulo, mensagem, [
            { texto: 'Cancelar', secundario: true },
            { texto: 'Excluir', aoClicar: aoConfirmar },
        ]);
    }

    // Lê ?sucesso=1|0 (e opcionalmente &acao= e &motivo=) e abre o popup certo
    function tratarUrl(acaoPadrao) {
        const params = new URLSearchParams(window.location.search);
        if (!params.has('sucesso')) return;

        const acao   = params.get('acao') || acaoPadrao;
        const motivo = params.get('motivo');
        const textos = MENSAGENS[acao] || MENSAGENS.criar;

        if (params.get('sucesso') === '1') {
            sucesso(textos.ok);
        } else {
            erro(MOTIVOS[motivo] || textos.erro);
        }

        // limpa a URL para o popup não reaparecer ao recarregar
        window.history.replaceState(null, '', window.location.pathname);
    }

    return { sucesso, erro, confirmar, tratarUrl };
})();