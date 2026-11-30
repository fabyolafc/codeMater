<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<h1 class="h3 mb-3 text-gray-800">Área do Professor</h1>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $this->setVar('aba', 'quiz') ?>
<?= $this->include('professor/_topo') ?>

<?php
$q     = $questao;
$novo  = $q['id_questao'] === null;
$valor = static fn (string $campo) => old($campo, $q[$campo] ?? '', false);
$acao  = base_url('professor/quiz/salvar' . ($novo ? '' : '/' . $q['id_questao']));
$correta = old('correta', $q['correta'] ?? '', false);
$ativo   = old('_enviado') ? (bool) old('ativo') : (bool) $q['ativo'];
?>

<h5 class="text-gray-800 mb-3"><?= $novo ? 'Nova questão' : ($somenteLeitura ? 'Questão do banco compartilhado' : 'Editar questão') ?></h5>

<?php if ($somenteLeitura): ?>
    <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center">
        <span>Esta questão é do <strong>banco compartilhado</strong>: você pode escolher em quais turmas ela aparece, mas não editar o conteúdo.</span>
        <form method="post" action="<?= base_url('professor/quiz/copiar/' . $q['id_questao']) ?>" class="mt-2 mt-md-0">
            <button class="btn btn-sm btn-primary"><i class="fa-regular fa-copy"></i> Fazer uma cópia para editar</button>
        </form>
    </div>
<?php endif; ?>

<form method="post" action="<?= $acao ?>" enctype="multipart/form-data" class="card shadow mb-4">
    <input type="hidden" name="_enviado" value="1">
    <div class="card-body">
        <fieldset <?= $somenteLeitura ? 'disabled' : '' ?>>
        <div class="form-group">
            <label class="font-weight-bold" for="enunciado">Enunciado</label>
            <textarea name="enunciado" id="enunciado" class="form-control" rows="3" required><?= esc($valor('enunciado')) ?></textarea>
        </div>

        <div class="form-group">
            <label class="font-weight-bold">Imagem <small class="text-muted font-weight-normal">(opcional: fluxograma, trecho de código...)</small></label>
            <?php if (! empty($q['imagem'])): ?>
                <div class="mb-2">
                    <img src="<?= base_url($q['imagem']) ?>" alt="" style="max-height:160px;max-width:100%" class="border rounded">
                    <div class="custom-control custom-checkbox mt-1">
                        <input type="checkbox" class="custom-control-input" id="remover_imagem" name="remover_imagem" value="1">
                        <label class="custom-control-label" for="remover_imagem">Remover esta imagem</label>
                    </div>
                </div>
            <?php endif; ?>
            <input type="file" name="imagem" class="form-control-file" accept="image/png,image/jpeg,image/gif,image/webp">
            <small class="text-muted">PNG, JPG, GIF ou WEBP, até 2 MB.<?= ! empty($q['imagem']) ? ' Enviar uma nova substitui a atual.' : '' ?></small>
        </div>

        <label class="font-weight-bold mb-1">Alternativas <small class="text-muted font-weight-normal">— marque a correta</small></label>
        <?php foreach (['A', 'B', 'C', 'D'] as $letra): $campo = 'alternativa_' . strtolower($letra); ?>
            <div class="input-group mb-2">
                <div class="input-group-prepend">
                    <label class="input-group-text mb-0" title="Marcar como correta" style="cursor:pointer">
                        <input type="radio" name="correta" value="<?= $letra ?>" class="mr-2" <?= $correta === $letra ? 'checked' : '' ?> required>
                        <strong><?= $letra ?></strong>
                    </label>
                </div>
                <input type="text" name="<?= $campo ?>" class="form-control" value="<?= esc($valor($campo)) ?>" required>
            </div>
        <?php endforeach; ?>

        <div class="form-group mt-3">
            <label class="font-weight-bold" for="explicacao">Explicação da resposta <small class="text-muted font-weight-normal">(aparece para o aluno depois que ele responde)</small></label>
            <textarea name="explicacao" id="explicacao" class="form-control" rows="3"
                      placeholder="Ex.: Um algoritmo precisa ser finito (terminar) e não ambíguo (cada passo tem um único significado)."><?= esc($valor('explicacao')) ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-sm-3">
                <label class="font-weight-bold" for="ordem">Ordem no quiz</label>
                <input type="number" name="ordem" id="ordem" class="form-control" value="<?= esc($valor('ordem')) ?>" required>
            </div>
            <div class="form-group col-sm-9 d-flex align-items-end">
                <div class="custom-control custom-switch mb-2">
                    <input type="checkbox" class="custom-control-input" id="ativo" name="ativo" value="1" <?= $ativo ? 'checked' : '' ?>>
                    <label class="custom-control-label" for="ativo">Questão ativa (aparece no quiz dos alunos)</label>
                </div>
            </div>
        </div>
        </fieldset>

        <hr>
        <?= $this->include('professor/_turmas_checkbox') ?>
    </div>
    <div class="card-footer bg-white text-right">
        <a href="<?= base_url('professor/quiz') ?>" class="btn btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Salvar</button>
    </div>
</form>

<?= $this->endSection() ?>
