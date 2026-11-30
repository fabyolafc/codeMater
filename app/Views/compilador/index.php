<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Compilador C++</h1>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= $this->include('partes/editor_assets') ?>

<p class="text-gray-700">
    Escreva e teste qualquer programa em C++. Se o seu programa usa <code>cin</code>,
    digite os valores no campo <strong>Entrada</strong> antes de executar.
</p>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fa-solid fa-code"></i> Código</h6>
                <button type="button" id="btn-limpar" class="btn btn-sm btn-link text-muted">Restaurar exemplo</button>
            </div>
            <div class="card-body ec-editor ec-grande">
                <textarea id="codigo"><?= esc(<<<'CPP'
#include <iostream>
using namespace std;

int main() {
    int idade;
    cin >> idade;

    if (idade >= 18) {
        cout << "Maior de idade" << endl;
    } else {
        cout << "Menor de idade" << endl;
    }
    return 0;
}

CPP) ?></textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card shadow mb-3">
            <div class="card-body">
                <label for="entrada" class="font-weight-bold text-gray-800 mb-1">Entrada <small class="text-muted">(valores lidos pelo cin)</small></label>
                <textarea id="entrada" class="form-control ec-entrada" rows="3" placeholder="Ex.: 20">20</textarea>
                <small class="text-muted">Separe os valores com espaço ou quebra de linha.</small>
                <button type="button" id="btn-executar" class="btn btn-success btn-block mt-3">
                    <i class="fa-solid fa-play"></i> Executar <small class="ml-1 opacity-75">(Ctrl + Enter)</small>
                </button>
            </div>
        </div>

        <h6 class="font-weight-bold text-gray-800">Saída</h6>
        <div id="saida" class="ec-terminal">
            <span class="ec-terminal-placeholder">O resultado do programa vai aparecer aqui.</span>
        </div>
    </div>
</div>

<script>
(function () {
    const URL_EXECUTAR = <?= json_encode(base_url('compilador/executar')) ?>;
    const exemplo = document.getElementById('codigo').value;
    const editor  = EditorCodigo.criar(document.getElementById('codigo'), 'codemaster_compilador');
    const btn     = document.getElementById('btn-executar');
    const saida   = document.getElementById('saida');

    async function executar() {
        if (btn.disabled) return;
        const pronto = EditorCodigo.carregando(btn, 'Executando...');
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

    btn.addEventListener('click', executar);
    editor.setOption('extraKeys', Object.assign({}, editor.getOption('extraKeys'), { 'Ctrl-Enter': executar }));
    document.getElementById('btn-limpar').addEventListener('click', () => {
        if (confirm('Substituir o seu código pelo exemplo?')) editor.setValue(exemplo);
    });
})();
</script>

<?= $this->endSection() ?>
