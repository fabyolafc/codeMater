<?php
/** Abas da área do professor + mensagens de sucesso/erro. Uso: $this->setVar('aba', 'quiz') */
$aba  = $aba ?? '';
$abas = [
    'painel'     => ['professor', 'fa-chart-line', 'Desempenho'],
    'turmas'     => ['professor/turmas', 'fa-users-rectangle', 'Turmas'],
    'quiz'       => ['professor/quiz', 'fa-circle-question', 'Questões do quiz'],
    'atividades' => ['professor/atividades', 'fa-laptop-code', 'Atividades'],
];
?>
<ul class="nav nav-tabs mb-4">
    <?php foreach ($abas as $chave => [$url, $icone, $rotulo]): ?>
        <li class="nav-item">
            <a class="nav-link <?= $aba === $chave ? 'active font-weight-bold' : '' ?>" href="<?= base_url($url) ?>">
                <i class="fa-solid <?= $icone ?>"></i> <?= $rotulo ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<?php if (session()->getFlashdata('sucesso')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc(session()->getFlashdata('sucesso')) ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('erro')): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        <?= esc(session()->getFlashdata('erro')) ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>
<?php if ($erros = session()->getFlashdata('erros')): ?>
    <div class="alert alert-danger">
        <strong>Corrija os campos abaixo:</strong>
        <ul class="mb-0"><?php foreach ($erros as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
