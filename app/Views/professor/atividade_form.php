<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<h1 class="h3 mb-3 text-gray-800">Área do Professor</h1>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $this->setVar('aba', 'atividades') ?>
<?= $this->include('professor/_topo') ?>
<?= $this->include('partes/editor_assets') ?>

<?php
$q     = $questao;
$novo  = $q['id_questao'] === null;
$valor = static fn (string $campo) => old($campo, $q[$campo] ?? '', false);
$acao  = base_url('professor/atividades/salvar' . ($novo ? '' : '/' . $q['id_questao']));
$ativo = old('_enviado') ? (bool) old('ativo') : (bool) $q['ativo'];

// Casos de teste: do formulário reenviado (se deu erro) ou do banco
if (old('_enviado')) {
    $e = (array) old('teste_entrada', [], false);
    $s = (array) old('teste_saida', [], false);
    $v = (array) old('teste_visivel', [], false);
    $testes = [];
    foreach ($s as $i => $saida) {
        $testes[] = ['entrada' => $e[$i] ?? '', 'saida_esperada' => $saida, 'visivel' => ($v[$i] ?? '0') === '1'];
    }
}
if (! $testes) {
    $testes = [['entrada' => '', 'saida_esperada' => '', 'visivel' => 1]];
}
?>

<h5 class="text-gray-800 mb-3"><?= $novo ? 'Nova atividade' : ($somenteLeitura ? 'Atividade do banco compartilhado' : 'Editar atividade') ?></h5>

<?php if ($somenteLeitura): ?>
    <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center">
        <span>Esta atividade é do <strong>banco compartilhado</strong>: você pode escolher em quais turmas ela aparece, mas não editar o conteúdo.</span>
        <form method="post" action="<?= base_url('professor/atividades/copiar/' . $q['id_questao']) ?>" class="mt-2 mt-md-0">
            <button class="btn btn-sm btn-primary"><i class="fa-regular fa-copy"></i> Fazer uma cópia para editar</button>
        </form>
    </div>
<?php endif; ?>

<form method="post" action="<?= $acao ?>" id="form-atividade">
    <input type="hidden" name="_enviado" value="1">
    <fieldset <?= $somenteLeitura ? 'disabled' : '' ?>>

    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">1. Enunciado</h6></div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-9">
                    <label class="font-weight-bold" for="titulo">Título</label>
                    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="150" value="<?= esc($valor('titulo')) ?>" required placeholder="Ex.: Soma de dois números">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold" for="ordem">Ordem</label>
                    <input type="number" name="ordem" id="ordem" class="form-control" value="<?= esc($valor('ordem')) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label class="font-weight-bold" for="enunciado">O que o aluno deve fazer</label>
                <textarea name="enunciado" id="enunciado" class="form-control" rows="3" required
                          placeholder="Ex.: Leia dois números inteiros e exiba a soma deles."><?= esc($valor('enunciado')) ?></textarea>
                <small class="text-muted">Diga claramente o que o programa lê (cin) e o que deve exibir (cout).</small>
            </div>
            <div class="form-group">
                <label class="font-weight-bold" for="dica">Dica <small class="text-muted font-weight-normal">(opcional; o aluno vê ao clicar em "Ver dica")</small></label>
                <textarea name="dica" id="dica" class="form-control" rows="2"><?= esc($valor('dica')) ?></textarea>
            </div>
            <div class="form-group ec-editor mb-0">
                <label class="font-weight-bold">Código inicial <small class="text-muted font-weight-normal">(o que já aparece no editor do aluno)</small></label>
                <textarea name="codigo_inicial" id="codigo_inicial"><?= esc($valor('codigo_inicial')) ?></textarea>
            </div>
            <div class="custom-control custom-switch mt-3">
                <input type="checkbox" class="custom-control-input" id="ativo" name="ativo" value="1" <?= $ativo ? 'checked' : '' ?>>
                <label class="custom-control-label" for="ativo">Atividade ativa (aparece para os alunos)</label>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">2. Casos de teste</h6></div>
        <div class="card-body">
            <p class="small text-muted">
                O programa do aluno é executado uma vez para cada caso: recebe a <strong>entrada</strong> e precisa exibir a <strong>saída esperada</strong>
                (maiúsculas, acentos e espaços extras são ignorados). Deixe <strong>um caso visível</strong> como exemplo e os outros <strong>ocultos</strong>,
                para que o aluno não consiga "decorar" a resposta. Casos sem saída esperada são ignorados.
            </p>

            <div id="lista-testes">
                <?php foreach ($testes as $t): ?>
                    <div class="teste-linha border rounded p-2 mb-2 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="teste-titulo small">Caso</strong>
                            <div>
                                <select name="teste_visivel[]" class="custom-select custom-select-sm d-inline-block w-auto">
                                    <option value="1" <?= $t['visivel'] ? 'selected' : '' ?>>Visível (exemplo)</option>
                                    <option value="0" <?= $t['visivel'] ? '' : 'selected' ?>>Oculto</option>
                                </select>
                                <button type="button" class="btn btn-sm btn-link text-danger btn-remover" title="Remover caso"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-6 mb-1">
                                <small class="text-muted">Entrada (o que o cin vai ler)</small>
                                <textarea name="teste_entrada[]" class="form-control ec-entrada" rows="2"><?= esc($t['entrada']) ?></textarea>
                            </div>
                            <div class="col-md-6 mb-1">
                                <small class="text-muted">Saída esperada</small>
                                <textarea name="teste_saida[]" class="form-control ec-entrada" rows="2"><?= esc($t['saida_esperada']) ?></textarea>
                            </div>
                        </div>
                        <div class="teste-validacao small mt-1"></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" id="btn-add-teste" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-plus"></i> Adicionar caso de teste</button>
        </div>
    </div>
    </fieldset>

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-body">
            <?= $this->include('professor/_turmas_checkbox') ?>
        </div>
    </div>

    <div class="card shadow mb-4 border-left-info <?= $somenteLeitura ? 'd-none' : '' ?>">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-info">3. Conferir com uma solução <small class="text-muted font-weight-normal">(opcional, não é salva)</small></h6></div>
        <div class="card-body">
            <p class="small text-muted mb-2">
                Cole uma solução correta para confirmar que as saídas esperadas estão certas, ou para preenchê-las automaticamente.
            </p>
            <div class="ec-editor"><textarea id="solucao"></textarea></div>
            <div class="mt-2">
                <button type="button" id="btn-validar" class="btn btn-outline-info btn-sm"><i class="fa-solid fa-check-double"></i> Conferir saídas esperadas</button>
                <button type="button" id="btn-preencher" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-wand-magic-sparkles"></i> Preencher saídas com o resultado da solução</button>
            </div>
            <div id="validacao-msg" class="small mt-2"></div>
        </div>
    </div>

    <div class="text-right mb-4">
        <a href="<?= base_url('professor/atividades') ?>" class="btn btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Salvar atividade</button>
    </div>
</form>

<script>
(function () {
    const URL_VALIDAR = <?= json_encode(base_url('professor/atividades/validar')) ?>;
    const lista = document.getElementById('lista-testes');

    const editorInicial = EditorCodigo.criar(document.getElementById('codigo_inicial'));
    const editorSolucao = EditorCodigo.criar(document.getElementById('solucao'));
    editorInicial.setSize(null, 220);
    editorSolucao.setSize(null, 220);
    editorSolucao.setValue(editorInicial.getValue());
    <?php if ($somenteLeitura): ?>editorInicial.setOption('readOnly', true);<?php endif; ?>
    document.getElementById('form-atividade').addEventListener('submit', () => editorInicial.save());

    function renumerar() {
        lista.querySelectorAll('.teste-linha').forEach((linha, i) => {
            linha.querySelector('.teste-titulo').textContent = 'Caso ' + (i + 1);
        });
    }

    lista.addEventListener('click', e => {
        const btn = e.target.closest('.btn-remover');
        if (!btn) return;
        if (lista.querySelectorAll('.teste-linha').length === 1) { alert('A atividade precisa de pelo menos um caso de teste.'); return; }
        btn.closest('.teste-linha').remove();
        renumerar();
    });

    document.getElementById('btn-add-teste').addEventListener('click', () => {
        const nova = lista.querySelector('.teste-linha').cloneNode(true);
        nova.querySelectorAll('textarea').forEach(t => t.value = '');
        nova.querySelector('select').value = '0';
        nova.querySelector('.teste-validacao').innerHTML = '';
        lista.appendChild(nova);
        renumerar();
        nova.querySelector('textarea').focus();
    });

    async function rodarSolucao(botao) {
        const linhas = [...lista.querySelectorAll('.teste-linha')];
        const campos = { codigo: editorSolucao.getValue() };
        const dados = new FormData();
        dados.append('codigo', campos.codigo);
        linhas.forEach(l => {
            dados.append('entrada[]', l.querySelector('[name="teste_entrada[]"]').value);
            dados.append('saida[]', l.querySelector('[name="teste_saida[]"]').value);
        });

        const msg = document.getElementById('validacao-msg');
        msg.textContent = '';
        const pronto = EditorCodigo.carregando(botao, 'Executando...');
        try {
            const resp = await fetch(URL_VALIDAR, { method: 'POST', body: dados, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const json = await resp.json().catch(() => ({}));
            if (!resp.ok) throw new Error(json.erro || 'Erro ao executar a solução.');
            return { linhas, resultados: json.resultados };
        } catch (e) {
            msg.className = 'small mt-2 text-danger';
            msg.textContent = e.message;
            return null;
        } finally {
            pronto();
        }
    }

    function mostrarErroSolucao(r) {
        const msg = document.getElementById('validacao-msg');
        msg.className = 'small mt-2 text-danger';
        msg.innerHTML = '';
        msg.appendChild(document.createTextNode('A solução não rodou: '));
        msg.appendChild(EditorCodigo.bloco(r.erro || r.status));
    }

    document.getElementById('btn-validar').addEventListener('click', async function () {
        const res = await rodarSolucao(this);
        if (!res) return;
        if (res.resultados[0] && res.resultados[0].status === 'erro_compilacao') return mostrarErroSolucao(res.resultados[0]);

        let ok = 0;
        res.linhas.forEach((l, i) => {
            const r = res.resultados[i];
            const box = l.querySelector('.teste-validacao');
            box.innerHTML = '';
            if (!r) return;
            if (r.confere) { ok++; box.className = 'teste-validacao small mt-1 text-success'; box.textContent = '✅ A solução exibe exatamente a saída esperada.'; return; }
            box.className = 'teste-validacao small mt-1 text-danger';
            box.appendChild(document.createTextNode(r.status === 'ok' ? '❌ A solução exibiu algo diferente:' : '❌ ' + (r.erro || r.status)));
            if (r.status === 'ok') box.appendChild(EditorCodigo.bloco(r.saida === '' ? '(nada)' : r.saida));
        });
        const msg = document.getElementById('validacao-msg');
        msg.className = 'small mt-2 ' + (ok === res.linhas.length ? 'text-success' : 'text-warning');
        msg.textContent = ok + ' de ' + res.linhas.length + ' caso(s) conferem com a solução.';
    });

    document.getElementById('btn-preencher').addEventListener('click', async function () {
        const preenchidas = [...lista.querySelectorAll('[name="teste_saida[]"]')].some(t => t.value.trim() !== '');
        if (preenchidas && !confirm('Substituir as saídas esperadas pelo que a solução exibir?')) return;
        const res = await rodarSolucao(this);
        if (!res) return;
        if (res.resultados[0] && res.resultados[0].status === 'erro_compilacao') return mostrarErroSolucao(res.resultados[0]);

        let n = 0;
        res.linhas.forEach((l, i) => {
            const r = res.resultados[i];
            const box = l.querySelector('.teste-validacao');
            if (r && r.status === 'ok') {
                l.querySelector('[name="teste_saida[]"]').value = r.saida.replace(/\s+$/, '');
                box.className = 'teste-validacao small mt-1 text-info';
                box.textContent = 'Preenchido pela solução.';
                n++;
            } else if (r) {
                box.className = 'teste-validacao small mt-1 text-danger';
                box.textContent = '❌ ' + (r.erro || r.status);
            }
        });
        const msg = document.getElementById('validacao-msg');
        msg.className = 'small mt-2 text-info';
        msg.textContent = n + ' saída(s) preenchida(s). Confira e clique em Salvar.';
    });

    renumerar();
})();
</script>

<?= $this->endSection() ?>
