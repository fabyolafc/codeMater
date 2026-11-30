<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<h1 class="h3 mb-3 text-gray-800">Área do Professor</h1>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $this->setVar('aba', 'turmas') ?>
<?= $this->include('professor/_topo') ?>

<div class="row">
    <div class="col-lg-8 mb-4">
        <?php if (! $turmas): ?>
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fa-solid fa-users-rectangle fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-800">Você ainda não tem turmas</h5>
                    <p class="text-muted mb-0">Crie a primeira ao lado. Cada turma ganha um código para os alunos entrarem.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php foreach ($turmas as $t): ?>
                <div class="col-md-6 mb-3">
                    <a href="<?= base_url('professor/turmas/' . $t['id_turma']) ?>" class="card shadow-sm h-100 atv-card text-decoration-none">
                        <div class="card-body">
                            <div class="font-weight-bold text-gray-900 h6 mb-1"><?= esc($t['nome']) ?></div>
                            <div class="small text-muted mb-2"><i class="fa-solid fa-user-graduate"></i> <?= $t['num_alunos'] ?> aluno(s)</div>
                            <span class="badge badge-light border" style="font-size:1rem;letter-spacing:2px"><?= esc($t['codigo']) ?></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Nova turma</h6></div>
            <form class="card-body" method="post" action="<?= base_url('professor/turmas/criar') ?>">
                <div class="form-group">
                    <label for="nome" class="small font-weight-bold">Nome da turma</label>
                    <input type="text" name="nome" id="nome" class="form-control" maxlength="100" required placeholder="Ex.: Algoritmos 2026 - Manhã">
                </div>
                <div class="custom-control custom-checkbox mb-3">
                    <input type="checkbox" class="custom-control-input" id="incluir_padrao" name="incluir_padrao" value="1" checked>
                    <label class="custom-control-label small" for="incluir_padrao">
                        Já incluir o conteúdo padrão (questões e atividades do banco compartilhado)
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-plus"></i> Criar turma</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
