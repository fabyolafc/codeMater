<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Atividades de Programação</h1>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('css/editor-codigo.css') ?>">

<?php $total = count($questoes);
$pct = $total ? round($concluidas / $total * 100) : 0; ?>

<?php if ($total > 0): ?>
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-1">
            <span class="font-weight-bold text-gray-800">Seu progresso</span>
            <span class="text-muted"><?= $concluidas ?> de <?= $total ?> concluídas</span>
        </div>
        <div class="progress" style="height:12px">
            <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
        </div>
        <small class="text-muted d-block mt-2">
            Escreva o programa, teste com o botão <strong>Executar</strong> e, quando estiver pronto,
            clique em <strong>Enviar para correção</strong>. O sistema testa seu código com vários valores diferentes.
        </small>
    </div>
</div>
<?php endif; ?>

<?php if ($total === 0): ?>
    <div class="card shadow mb-4"><div class="card-body">
        <?php $this->setVar('oQue', 'atividades') ?>
        <?= $this->include('partes/aviso_turma') ?>
    </div></div>
<?php endif; ?>

<div class="row">
    <?php foreach ($questoes as $i => $q):
        $s = $situacao[(int) $q['id_questao']] ?? null;
        if ($s && $s['aprovado']) {
            [$classe, $rotulo, $badge] = ['feita', 'Concluída', 'success'];
        } elseif ($s) {
            [$classe, $rotulo, $badge] = ['tentou', 'Em andamento', 'warning'];
        } else {
            [$classe, $rotulo, $badge] = ['', 'Não iniciada', 'light'];
        } ?>
        <div class="col-md-6 col-xl-4 mb-3">
            <a href="<?= base_url('atividades/atividade/' . $q['id_questao']) ?>" class="card shadow-sm h-100 atv-card">
                <div class="card-body d-flex align-items-start">
                    <div class="atv-numero <?= $classe ?> mr-3">
                        <?= $classe === 'feita' ? '<i class="fa-solid fa-check"></i>' : $i + 1 ?>
                    </div>
                    <div class="flex-grow-1">
                        <div class="font-weight-bold text-gray-900"><?= esc($q['titulo']) ?></div>
                        <div class="small text-gray-600 mb-2"><?= esc(mb_strimwidth($q['enunciado'], 0, 90, '…')) ?></div>
                        <span class="badge badge-<?= $badge ?>"><?= $rotulo ?></span>
                        <?php if ($s): ?><small class="text-muted ml-1"><?= $s['envios'] ?> envio(s)</small><?php endif; ?>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
