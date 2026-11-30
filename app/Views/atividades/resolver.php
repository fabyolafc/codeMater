<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
    <div>
        <a href="<?= base_url('atividades/atividade') ?>" class="small"><i class="fa-solid fa-arrow-left"></i> Todas as atividades</a>
        <h1 class="h3 mb-0 text-gray-800">
            <?= $numero ?>. <?= esc($questao['titulo']) ?>
            <span id="selo-concluida" class="badge badge-success align-middle <?= $aprovado ? '' : 'd-none' ?>" style="font-size:.9rem">
                <i class="fa-solid fa-check"></i> Concluída
            </span>
        </h1>
    </div>
    <div class="mt-2">
        <a class="btn btn-sm btn-outline-secondary <?= $anterior ? '' : 'disabled' ?>"
           href="<?= $anterior ? base_url('atividades/atividade/' . $anterior) : '#' ?>"><i class="fa-solid fa-chevron-left"></i> Anterior</a>
        <span class="mx-2 text-muted small"><?= $numero ?> / <?= $total ?></span>
        <a class="btn btn-sm btn-outline-secondary <?= $proxima ? '' : 'disabled' ?>"
           href="<?= $proxima ? base_url('atividades/atividade/' . $proxima) : '#' ?>">Próxima <i class="fa-solid fa-chevron-right"></i></a>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= $this->include('partes/editor_assets') ?>

<div class="row">
    <!-- Enunciado -->
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-body">
                <h6 class="font-weight-bold text-primary">O que fazer</h6>
                <p class="text-gray-800" style="white-space:pre-line"><?= esc($questao['enunciado']) ?></p>

                <?php foreach ($exemplos as $k => $ex): ?>
                    <h6 class="font-weight-bold text-primary mt-3">Exemplo<?= count($exemplos) > 1 ? ' ' . ($k + 1) : '' ?></h6>
                    <div class="row ec-exemplo">
                        <div class="col-6">
                            <small class="text-muted">Se o programa receber (cin):</small>
                            <pre><?= esc($ex['entrada'] !== '' && $ex['entrada'] !== null ? $ex['entrada'] : '(nenhuma)') ?></pre>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Deve exibir (cout):</small>
                            <pre><?= esc($ex['saida_esperada']) ?></pre>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="alert alert-light border small mt-3 mb-2">
                    <strong><i class="fa-solid fa-circle-info text-info"></i> Como a correção funciona:</strong>
                    o sistema executa seu programa <strong>várias vezes, com valores diferentes</strong>, e confere o resultado.
                    <ul class="mb-0 pl-3 mt-1">
                        <li><strong>Leia os valores com <code>cin</code></strong>; não deixe valores fixos no código (como <code>int a = 10;</code>).</li>
                        <li>Pode escrever um texto antes do resultado (ex.: <code>A soma é: 5</code>), desde que o resultado venha <strong>por último</strong>.</li>
                        <li>Maiúsculas, acentos e espaços extras não fazem diferença.</li>
                    </ul>
                </div>

                <?php if (! empty($questao['dica'])): ?>
                    <button class="btn btn-sm btn-outline-warning" type="button" data-toggle="collapse" data-target="#dica">
                        <i class="fa-solid fa-lightbulb"></i> Ver dica
                    </button>
                    <div id="dica" class="collapse mt-2">
                        <div class="alert alert-warning small mb-0" style="white-space:pre-line"><?= esc($questao['dica']) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Editor -->
    <div class="col-lg-7 mb-4">
        <div class="card shadow mb-3">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fa-solid fa-code"></i> Seu código</h6>
                <button type="button" id="btn-restaurar" class="btn btn-sm btn-link text-muted">Recomeçar do zero</button>
            </div>
            <div class="card-body ec-editor">
                <textarea id="codigo"><?= esc($codigo) ?></textarea>

                <div class="form-row mt-3 align-items-end">
                    <div class="col-sm-5 mb-2">
                        <label for="entrada" class="small font-weight-bold text-gray-800 mb-1">Entrada para testar</label>
                        <textarea id="entrada" class="form-control ec-entrada" rows="1"><?= esc($exemplos[0]['entrada'] ?? '') ?></textarea>
                    </div>
                    <div class="col-sm-7 mb-2 text-sm-right">
                        <button type="button" id="btn-executar" class="btn btn-outline-success" title="Ctrl + Enter">
                            <i class="fa-solid fa-play"></i> Executar
                        </button>
                        <button type="button" id="btn-enviar" class="btn btn-primary">
                            <i class="fa-solid fa-paper-plane"></i> Enviar para correção
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resultado -->
        <div id="painel-correcao" class="card shadow mb-3 d-none">
            <div class="card-body" id="correcao"></div>
        </div>
        <div id="saida" class="ec-terminal">
            <span class="ec-terminal-placeholder">Clique em <strong>Executar</strong> para ver o que seu programa exibe.</span>
        </div>
    </div>
</div>

<script>
(function () {
    const URL_EXECUTAR = <?= json_encode(base_url('compilador/executar')) ?>;
    const URL_ENVIAR   = <?= json_encode(base_url('atividades/enviar/' . $questao['id_questao'])) ?>;
    const URL_PROXIMA  = <?= json_encode($proxima ? base_url('atividades/atividade/' . $proxima) : null) ?>;
    const INICIAL      = <?= json_encode($questao['codigo_inicial'] ?? '', JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
    const RASCUNHO     = 'codemaster_atividade_<?= (int) $questao['id_questao'] ?>_<?= (int) session('id_usuario') ?>';

    const editor   = EditorCodigo.criar(document.getElementById('codigo'), RASCUNHO);
    const saida    = document.getElementById('saida');
    const painel   = document.getElementById('painel-correcao');
    const correcao = document.getElementById('correcao');
    const btnExec  = document.getElementById('btn-executar');
    const btnEnv   = document.getElementById('btn-enviar');

    async function executar() {
        if (btnExec.disabled) return;
        const pronto = EditorCodigo.carregando(btnExec, 'Executando...');
        try {
            const r = await EditorCodigo.postar(URL_EXECUTAR, {
                codigo: editor.getValue(),
                entrada: document.getElementById('entrada').value,
            });
            EditorCodigo.mostrarExecucao(saida, r);
        } catch (e) {
            EditorCodigo.mostrarErro(saida, e.message);
        } finally {
            pronto();
        }
    }

    const MENSAGENS = {
        aprovado: ['success', '🎉 Parabéns! Seu programa passou em todos os testes.'],
        saida_incorreta: ['warning', 'Quase lá! O programa rodou, mas a saída não está certa em alguns testes.'],
        erro_compilacao: ['danger', '❌ O código tem erro de compilação. Leia a mensagem abaixo para achar a linha com problema.'],
        erro_execucao: ['danger', '⚠️ O programa parou com erro durante a execução.'],
        tempo_excedido: ['danger', '⏱️ O programa demorou demais. Algum laço pode estar rodando para sempre.'],
    };

    async function enviar() {
        if (btnEnv.disabled) return;
        const pronto = EditorCodigo.carregando(btnEnv, 'Corrigindo...');
        try {
            const r = await EditorCodigo.postar(URL_ENVIAR, { codigo: editor.getValue() });
            mostrarCorrecao(r);
        } catch (e) {
            painel.classList.remove('d-none');
            correcao.innerHTML = '';
            const a = document.createElement('div');
            a.className = 'alert alert-danger mb-0';
            a.textContent = e.message;
            correcao.appendChild(a);
        } finally {
            pronto();
        }
    }

    function mostrarCorrecao(r) {
        const [cor, msg] = MENSAGENS[r.status] || ['info', 'Resultado'];
        painel.classList.remove('d-none');
        correcao.innerHTML = '';

        const topo = document.createElement('div');
        topo.className = 'alert alert-' + cor + ' d-flex justify-content-between align-items-center flex-wrap';
        const t = document.createElement('span'); t.textContent = msg;
        const n = document.createElement('strong');
        n.textContent = r.status === 'erro_compilacao' ? '' : r.testes_ok + '/' + r.total + ' testes';
        topo.append(t, n);
        correcao.appendChild(topo);

        if (r.aviso) {
            const av = document.createElement('div');
            av.className = 'alert alert-info';
            const b = document.createElement('strong'); b.textContent = '💡 Dica: ';
            av.append(b, document.createTextNode(r.aviso));
            correcao.appendChild(av);
        }

        r.resultados.forEach(res => correcao.appendChild(cartaoTeste(res, r.status)));

        if (r.status === 'aprovado') {
            document.getElementById('selo-concluida').classList.remove('d-none');
            EditorCodigo.limparRascunho(RASCUNHO); // código já está salvo no servidor
            if (URL_PROXIMA) {
                const a = document.createElement('a');
                a.href = URL_PROXIMA;
                a.className = 'btn btn-success mt-2';
                a.innerHTML = 'Próxima atividade <i class="fa-solid fa-arrow-right"></i>';
                correcao.appendChild(a);
            }
        }
        painel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function cartaoTeste(res, status) {
        const d = document.createElement('div');
        d.className = 'ec-teste ' + (res.passou ? 'ok' : 'falhou');

        const titulo = document.createElement('div');
        titulo.className = 'font-weight-bold';
        if (status === 'erro_compilacao') titulo.textContent = 'Mensagem do compilador';
        else titulo.textContent = (res.passou ? '✅' : '❌') + ' Teste ' + res.numero + (res.visivel ? ' (exemplo)' : ' (oculto)');
        d.appendChild(titulo);

        const linha = (rotulo, texto) => {
            const s = document.createElement('small'); s.className = 'text-muted d-block mt-1'; s.textContent = rotulo;
            d.append(s, EditorCodigo.bloco(texto === '' ? '(vazio)' : texto));
        };
        if (res.entrada !== undefined && status !== 'erro_compilacao') linha('Entrada:', res.entrada);
        if (res.esperada !== undefined && !res.passou) linha('Esperado:', res.esperada);
        if (res.obtida !== undefined && !res.passou) linha('Seu programa exibiu:', res.obtida);
        if (res.erro) linha(status === 'erro_compilacao' ? '' : 'Erro:', res.erro);
        return d;
    }

    btnExec.addEventListener('click', executar);
    btnEnv.addEventListener('click', enviar);
    editor.setOption('extraKeys', Object.assign({}, editor.getOption('extraKeys'), { 'Ctrl-Enter': executar }));
    document.getElementById('btn-restaurar').addEventListener('click', () => {
        if (confirm('Apagar o seu código e começar do zero?')) editor.setValue(INICIAL);
    });
})();
</script>

<?= $this->endSection() ?>
