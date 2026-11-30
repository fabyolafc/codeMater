/*
 * Editor de código C++ (CodeMirror) + execução via AJAX.
 * Usado em: Compilador e Atividades.
 */
window.EditorCodigo = (function () {

    /** Transforma um <textarea> em editor com cores, números de linha e Tab = 4 espaços. */
    function criar(textarea, chaveRascunho) {
        const editor = CodeMirror.fromTextArea(textarea, {
            mode: 'text/x-c++src',
            lineNumbers: true,
            indentUnit: 4,
            tabSize: 4,
            matchBrackets: true,
            autoCloseBrackets: true,
            extraKeys: {
                Tab: cm => cm.somethingSelected() ? cm.indentSelection('add') : cm.replaceSelection('    ', 'end'),
            },
        });

        // Rascunho no navegador: não perde o que digitou se fechar a aba sem enviar
        if (chaveRascunho) {
            try {
                const salvo = localStorage.getItem(chaveRascunho);
                if (salvo !== null && salvo.trim() !== '') editor.setValue(salvo);
            } catch (e) { /* navegador sem localStorage */ }

            editor.on('change', () => {
                try { localStorage.setItem(chaveRascunho, editor.getValue()); } catch (e) { }
            });
        }
        return editor;
    }

    function limparRascunho(chave) {
        try { localStorage.removeItem(chave); } catch (e) { }
    }

    /** POST com FormData; devolve o JSON ou lança Error com a mensagem do servidor. */
    async function postar(url, campos) {
        const dados = new FormData();
        Object.entries(campos).forEach(([k, v]) => dados.append(k, v));

        let resp;
        try {
            resp = await fetch(url, {
                method: 'POST',
                body: dados,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
        } catch (e) {
            throw new Error('Sem conexão com o servidor. Verifique sua internet.');
        }

        let json = {};
        try { json = await resp.json(); } catch (e) { }

        if (resp.status === 401) {
            throw new Error('Sua sessão expirou. Faça o login novamente.');
        }
        if (!resp.ok && json.erro) throw new Error(json.erro);
        if (!resp.ok && resp.status !== 503) throw new Error('Erro inesperado (' + resp.status + '). Tente de novo.');
        return json;
    }

    /** Coloca o botão em estado "carregando". Devolve função que restaura. */
    function carregando(botao, texto) {
        const original = botao.innerHTML;
        botao.disabled = true;
        botao.innerHTML = '<span class="spinner-border spinner-border-sm mr-1"></span>' + texto;
        return () => { botao.disabled = false; botao.innerHTML = original; };
    }

    const TITULOS = {
        ok: ['✅ Executado com sucesso', 'sucesso'],
        erro_compilacao: ['❌ Erro de compilação', 'erro'],
        erro_execucao: ['⚠️ Erro durante a execução', 'erro'],
        tempo_excedido: ['⏱️ Tempo excedido', 'erro'],
        indisponivel: ['🔌 Serviço indisponível', 'erro'],
    };

    /** Mostra o resultado de uma execução livre no painel "terminal". */
    function mostrarExecucao(painel, r) {
        const [titulo, tipo] = TITULOS[r.status] || ['Resultado', 'sucesso'];
        painel.innerHTML = '';
        painel.className = 'ec-terminal ec-' + tipo;

        const h = document.createElement('div');
        h.className = 'ec-terminal-titulo';
        h.textContent = titulo;
        painel.appendChild(h);

        if (r.saida) painel.appendChild(bloco(r.saida));
        if (r.status === 'ok' && !r.saida) painel.appendChild(bloco('(o programa não exibiu nada)', 'ec-vazio'));
        if (r.erro) painel.appendChild(bloco(r.erro, 'ec-msg-erro'));
    }

    function mostrarErro(painel, mensagem) {
        painel.className = 'ec-terminal ec-erro';
        painel.innerHTML = '';
        painel.appendChild(bloco(mensagem, 'ec-msg-erro'));
    }

    function bloco(texto, classe) {
        const pre = document.createElement('pre');
        if (classe) pre.className = classe;
        pre.textContent = texto;
        return pre;
    }

    return { criar, limparRascunho, postar, carregando, mostrarExecucao, mostrarErro, bloco };
})();
