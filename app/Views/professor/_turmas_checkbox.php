<?php
/** Checkboxes "Aparece nas turmas". Variáveis: $turmas [id => nome], $vinculadas [ids] */
$marcadas = old('_enviado') ? array_map('intval', (array) old('turmas', [], false)) : array_map('intval', $vinculadas);
?>
<div class="form-group mb-0">
    <label class="font-weight-bold d-block">Aparece nas turmas</label>
    <?php if (! $turmas): ?>
        <small class="text-muted">
            Você ainda não tem turmas. <a href="<?= base_url('professor/turmas') ?>">Crie uma turma</a> para os alunos verem este conteúdo.
        </small>
    <?php else: ?>
        <?php foreach ($turmas as $idTurma => $nome): ?>
            <div class="custom-control custom-checkbox custom-control-inline">
                <input type="checkbox" class="custom-control-input" id="turma-<?= $idTurma ?>" name="turmas[]" value="<?= $idTurma ?>"
                    <?= in_array((int) $idTurma, $marcadas, true) ? 'checked' : '' ?>>
                <label class="custom-control-label" for="turma-<?= $idTurma ?>"><?= esc($nome) ?></label>
            </div>
        <?php endforeach; ?>
        <small class="text-muted d-block">Só os alunos das turmas marcadas veem este item.</small>
    <?php endif; ?>
</div>
