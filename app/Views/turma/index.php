<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<h1 class="h3 mb-4 text-gray-800">Minha turma</h1>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('sucesso')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('sucesso')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('erro')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('erro')) ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow h-100 border-left-primary">
            <div class="card-body">
                <?php if ($turma): ?>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Você está na turma</div>
                    <div class="h4 font-weight-bold text-gray-800 mb-1"><?= esc($turma['nome']) ?></div>
                    <div class="text-muted mb-3">
                        Professor(a): <?= esc(trim($turma['prof_nome'] . ' ' . $turma['prof_sobrenome'])) ?>
                    </div>
                    <a href="<?= base_url('atividades/quiz') ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-question"></i> Quiz</a>
                    <a href="<?= base_url('atividades/atividade') ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-laptop-code"></i> Atividades</a>
                <?php else: ?>
                    <i class="fa-solid fa-users-rectangle fa-2x text-gray-300 mb-2"></i>
                    <h5 class="text-gray-800">Você ainda não está em uma turma</h5>
                    <p class="text-muted mb-0">
                        O quiz e as atividades aparecem depois que você entra na turma do seu professor.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-body">
                <h6 class="font-weight-bold text-gray-800"><?= $turma ? 'Trocar de turma' : 'Entrar em uma turma' ?></h6>
                <p class="small text-muted">Digite o código de 6 caracteres que o professor passou.</p>
                <form method="post" action="<?= base_url('turma/entrar') ?>"
                      <?= $turma ? 'onsubmit="return confirm(\'Trocar de turma? Você passará a ver o conteúdo da nova turma.\')"' : '' ?>>
                    <div class="input-group">
                        <input type="text" name="codigo" class="form-control text-uppercase font-weight-bold"
                               style="letter-spacing:3px" maxlength="8" placeholder="EX.: K7P2QX" required autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">Entrar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
