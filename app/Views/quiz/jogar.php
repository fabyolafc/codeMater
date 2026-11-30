<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-3">
    <h1 class="h3 mb-0 text-gray-800">Quiz de Algoritmos</h1>
    <a href="<?= base_url('atividades/quiz') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-pause"></i> Pausar e sair
    </a>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    .quiz-wrap { max-width: 820px; }
    .quiz-alt {
        display: flex; align-items: flex-start; gap: 12px;
        width: 100%; text-align: left; white-space: normal;
        border: 2px solid #e3e6f0; border-radius: 8px; background: #fff;
        padding: 12px 14px; margin-bottom: 10px; color: #5a5c69; cursor: pointer;
        transition: border-color .15s, background .15s;
    }
    .quiz-alt:hover:not(:disabled) { border-color: #4e73df; background: #f5f7ff; }
    .quiz-alt.selecionada { border-color: #4e73df; background: #eef2ff; }
    .quiz-alt.certa  { border-color: #1cc88a; background: #e8f9f2; }
    .quiz-alt.errada { border-color: #e74a3b; background: #fdecea; }
    .quiz-alt:disabled { cursor: default; }
    .quiz-letra {
        flex: 0 0 30px; height: 30px; border-radius: 50%;
        background: #eaecf4; color: #4e73df; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
    }
    .quiz-alt.certa .quiz-letra  { background: #1cc88a; color: #fff; }
    .quiz-alt.errada .quiz-letra { background: #e74a3b; color: #fff; }
    .quiz-img { max-width: 100%; max-height: 320px; margin-bottom: 1rem; border-radius: 6px; }
    .quiz-pontos { display: flex; flex-wrap: wrap; gap: 6px; }
    .quiz-ponto { width: 14px; height: 14px; border-radius: 50%; background: #dddfeb; }
    .quiz-ponto.atual  { box-shadow: 0 0 0 2px #4e73df; }
    .quiz-ponto.certa  { background: #1cc88a; }
    .quiz-ponto.errada { background: #e74a3b; }
</style>

<div class="quiz-wrap">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="font-weight-bold text-primary" id="quiz-contador"></span>
        <span class="text-muted"><i class="fa-solid fa-check text-success"></i> <span id="quiz-acertos">0</span> acerto(s)</span>
    </div>
    <div class="quiz-pontos mb-3" id="quiz-pontos"></div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <h5 class="text-gray-900 mb-3" id="quiz-enunciado"></h5>
            <img id="quiz-imagem" class="quiz-img d-none" alt="Imagem da questão">
            <div id="quiz-alternativas"></div>

            <div id="quiz-feedback" class="alert d-none mt-3 mb-0"></div>
            <div id="quiz-erro" class="alert alert-danger d-none mt-3 mb-0"></div>
        </div>
        <div class="card-footer bg-white text-right">
            <button id="btn-confirmar" class="btn btn-primary" disabled>Confirmar resposta</button>
            <button id="btn-proxima" class="btn btn-success d-none">Próxima questão <i class="fa-solid fa-arrow-right"></i></button>
            <form id="form-finalizar" method="post" action="<?= base_url('quiz/finalizar') ?>" class="d-none">
                <input type="hidden" name="id_tentativa" value="<?= $idTentativa ?>">
                <button type="submit" class="btn btn-success"><i class="fa-solid fa-flag-checkered"></i> Ver meu resultado</button>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const QUESTOES   = <?= json_encode($questoes, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const FEITAS     = <?= json_encode((object) $feitas, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const TENTATIVA  = <?= (int) $idTentativa ?>;
    const URL_RESP   = <?= json_encode(base_url('quiz/responder')) ?>;

    const el = id => document.getElementById(id);
    let atual = QUESTOES.findIndex(q => !FEITAS[q.id]);
    let escolhida = null;

    function contarAcertos() {
        return Object.values(FEITAS).filter(f => f.acertou).length;
    }

    function desenharPontos() {
        el('quiz-pontos').innerHTML = '';
        QUESTOES.forEach((q, i) => {
            const p = document.createElement('span');
            p.className = 'quiz-ponto';
            if (FEITAS[q.id]) p.classList.add(FEITAS[q.id].acertou ? 'certa' : 'errada');
            if (i === atual) p.classList.add('atual');
            p.title = 'Questão ' + (i + 1);
            el('quiz-pontos').appendChild(p);
        });
        el('quiz-acertos').textContent = contarAcertos();
    }

    function mostrarQuestao() {
        if (atual === -1) { // tudo respondido
            el('quiz-contador').textContent = 'Todas as questões respondidas!';
            el('quiz-enunciado').textContent = 'Você respondeu todas as questões. Veja agora o seu resultado.';
            el('quiz-imagem').classList.add('d-none');
            el('quiz-alternativas').innerHTML = '';
            el('quiz-feedback').classList.add('d-none');
            el('btn-confirmar').classList.add('d-none');
            el('btn-proxima').classList.add('d-none');
            el('form-finalizar').classList.remove('d-none');
            desenharPontos();
            return;
        }

        const q = QUESTOES[atual];
        escolhida = null;
        el('quiz-contador').textContent = 'Questão ' + (atual + 1) + ' de ' + QUESTOES.length;
        el('quiz-enunciado').textContent = q.enunciado;

        if (q.imagem) { el('quiz-imagem').src = q.imagem; el('quiz-imagem').classList.remove('d-none'); }
        else { el('quiz-imagem').classList.add('d-none'); }

        const box = el('quiz-alternativas');
        box.innerHTML = '';
        Object.entries(q.alternativas).forEach(([letra, texto]) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'quiz-alt';
            b.dataset.letra = letra;
            const l = document.createElement('span'); l.className = 'quiz-letra'; l.textContent = letra;
            const t = document.createElement('span'); t.textContent = texto;
            b.append(l, t);
            b.addEventListener('click', () => selecionar(letra));
            box.appendChild(b);
        });

        el('quiz-feedback').classList.add('d-none');
        el('quiz-erro').classList.add('d-none');
        el('btn-confirmar').classList.remove('d-none');
        el('btn-confirmar').disabled = true;
        el('btn-proxima').classList.add('d-none');
        desenharPontos();
    }

    function selecionar(letra) {
        escolhida = letra;
        document.querySelectorAll('.quiz-alt').forEach(b =>
            b.classList.toggle('selecionada', b.dataset.letra === letra));
        el('btn-confirmar').disabled = false;
    }

    async function confirmar() {
        const q = QUESTOES[atual];
        el('btn-confirmar').disabled = true;
        el('quiz-erro').classList.add('d-none');

        const dados = new FormData();
        dados.append('id_tentativa', TENTATIVA);
        dados.append('id_questao', q.id);
        dados.append('resposta', escolhida);

        let r;
        try {
            const resp = await fetch(URL_RESP, {
                method: 'POST', body: dados,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            r = await resp.json();
            if (!resp.ok) throw new Error(r.erro || 'Erro ao enviar a resposta.');
        } catch (e) {
            el('quiz-erro').textContent = e.message || 'Sem conexão. Tente de novo.';
            el('quiz-erro').classList.remove('d-none');
            el('btn-confirmar').disabled = false;
            return;
        }

        FEITAS[q.id] = r;
        corrigir(r);
    }

    function corrigir(r) {
        document.querySelectorAll('.quiz-alt').forEach(b => {
            b.disabled = true;
            b.classList.remove('selecionada');
            if (b.dataset.letra === r.correta) b.classList.add('certa');
            else if (b.dataset.letra === r.resposta) b.classList.add('errada');
        });

        const fb = el('quiz-feedback');
        fb.className = 'alert mt-3 mb-0 ' + (r.acertou ? 'alert-success' : 'alert-danger');
        fb.innerHTML = '';
        const titulo = document.createElement('strong');
        titulo.textContent = r.acertou ? '✅ Correto!' : '❌ Não foi dessa vez. A resposta certa é a ' + r.correta + '.';
        fb.appendChild(titulo);
        if (r.explicacao) {
            const p = document.createElement('div');
            p.className = 'mt-2';
            p.textContent = r.explicacao;
            fb.appendChild(p);
        }

        el('btn-confirmar').classList.add('d-none');
        const proxima = QUESTOES.findIndex(q => !FEITAS[q.id]);
        if (proxima === -1) el('form-finalizar').classList.remove('d-none');
        else el('btn-proxima').classList.remove('d-none');
        desenharPontos();
    }

    el('btn-confirmar').addEventListener('click', confirmar);
    el('btn-proxima').addEventListener('click', () => {
        atual = QUESTOES.findIndex(q => !FEITAS[q.id]);
        mostrarQuestao();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    mostrarQuestao();
})();
</script>

<?= $this->endSection() ?>
