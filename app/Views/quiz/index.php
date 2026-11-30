<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Quiz de Algoritmos</h1>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('msgErro')): ?>
    <div class="alert alert-warning"><?= esc(session()->getFlashdata('msgErro')) ?></div>
<?php endif; ?>

<div class="row">
    <!-- Começar / continuar -->
    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-body">
                <h5 class="font-weight-bold text-primary mb-3">
                    <i class="fa-solid fa-circle-question"></i> Teste seus conhecimentos
                </h5>

                <?php if ($totalQuestoes === 0): ?>
                    <?php $this->setVar('oQue', 'questões') ?>
                    <?= $this->include('partes/aviso_turma') ?>
                <?php else: ?>
                    <p>
                        São <strong><?= $totalQuestoes ?> questões</strong> de múltipla escolha.
                        Você responde uma por vez e já descobre se acertou, com a explicação da resposta.
                        No final aparece a sua nota.
                    </p>

                    <?php if ($emAndamento): ?>
                        <div class="alert alert-info">
                            Você tem um quiz em andamento: <strong><?= $respondidas ?> de <?= $totalQuestoes ?></strong> questões respondidas.
                        </div>
                        <form method="post" action="<?= base_url('quiz/iniciar') ?>" class="d-inline">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-play"></i> Continuar de onde parei
                            </button>
                        </form>
                        <form method="post" action="<?= base_url('quiz/iniciar') ?>" class="d-inline"
                              onsubmit="return confirm('Começar de novo? As respostas deste quiz em andamento serão descartadas.')">
                            <input type="hidden" name="recomecar" value="1">
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="fa-solid fa-rotate-left"></i> Recomeçar
                            </button>
                        </form>
                    <?php else: ?>
                        <form method="post" action="<?= base_url('quiz/iniciar') ?>">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fa-solid fa-play"></i> <?= $historico ? 'Fazer de novo' : 'Começar quiz' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Melhor resultado -->
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100 border-left-success">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Seu melhor resultado</div>
                <?php if ($melhor): ?>
                    <div class="h2 mb-0 font-weight-bold text-gray-800">
                        <?= $melhor['acertos'] ?>/<?= $melhor['total'] ?>
                        <small class="text-muted">(<?= round($melhor['pct'] * 100) ?>%)</small>
                    </div>
                    <small class="text-muted">em <?= date('d/m/Y', strtotime($melhor['finalizado_em'])) ?> · <?= count($historico) ?> tentativa(s) no total</small>
                <?php else: ?>
                    <p class="mb-0 text-muted">Você ainda não terminou nenhum quiz.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($historico): ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Minhas tentativas</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Acertos</th>
                        <th style="width:40%">Desempenho</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historico as $t):
                        $pct = $t['total'] > 0 ? round($t['acertos'] / $t['total'] * 100) : 0;
                        $cor = $pct >= 70 ? 'success' : ($pct >= 50 ? 'warning' : 'danger'); ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($t['finalizado_em'])) ?></td>
                            <td><?= $t['acertos'] ?>/<?= $t['total'] ?></td>
                            <td class="align-middle">
                                <div class="progress" style="height:18px">
                                    <div class="progress-bar bg-<?= $cor ?>" style="width:<?= $pct ?>%"><?= $pct ?>%</div>
                                </div>
                            </td>
                            <td class="text-right">
                                <a href="<?= base_url('quiz/resultado/' . $t['id_tentativa']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-eye"></i> Revisar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
