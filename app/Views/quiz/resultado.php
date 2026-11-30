<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <?php if ($aluno): ?>
        <h1 class="h3 mb-0 text-gray-800">Quiz de <?= esc(trim($aluno['primeiro_nome'] . ' ' . $aluno['ultimo_nome'])) ?></h1>
        <a href="<?= base_url('professor/aluno/' . $aluno['id_usuario']) ?>" class="btn btn-sm btn-outline-primary">
            <i class="fa-solid fa-arrow-left"></i> Voltar ao aluno
        </a>
    <?php else: ?>
        <h1 class="h3 mb-0 text-gray-800">Resultado do Quiz</h1>
        <a href="<?= base_url('atividades/quiz') ?>" class="btn btn-sm btn-outline-primary">
            <i class="fa-solid fa-arrow-left"></i> Voltar ao quiz
        </a>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$pct = $tentativa['total'] > 0 ? round($tentativa['acertos'] / $tentativa['total'] * 100) : 0;
if ($pct >= 70) {
    [$cor, $mensagem] = ['success', 'Mandou muito bem! 🎉'];
} elseif ($pct >= 50) {
    [$cor, $mensagem] = ['warning', 'Bom caminho! Revise as questões que errou e tente de novo.'];
} else {
    [$cor, $mensagem] = ['danger', 'Que tal revisar o conteúdo do curso e tentar outra vez?'];
}
$alt = static fn (array $q, string $letra) => $q['alternativa_' . strtolower($letra)];
?>

<div class="card shadow mb-4 border-left-<?= $cor ?>">
    <div class="card-body d-flex flex-wrap align-items-center justify-content-between">
        <div class="mb-2">
            <div class="h1 font-weight-bold text-gray-800 mb-0">
                <?= $tentativa['acertos'] ?>/<?= $tentativa['total'] ?>
                <small class="text-<?= $cor ?>">(<?= $pct ?>%)</small>
            </div>
            <div class="text-gray-700"><?= esc($mensagem) ?></div>
            <small class="text-muted">Finalizado em <?= date('d/m/Y \à\s H:i', strtotime($tentativa['finalizado_em'])) ?></small>
        </div>
        <?php if (! $aluno): ?>
            <form method="post" action="<?= base_url('quiz/iniciar') ?>">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-rotate-right"></i> Fazer de novo</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<h5 class="text-gray-800 mb-3">Revisão das questões</h5>

<?php foreach ($revisao as $i => $r): $q = $r['questao']; ?>
    <div class="card mb-3 border-left-<?= $r['acertou'] ? 'success' : 'danger' ?>">
        <div class="card-body">
            <p class="font-weight-bold text-gray-900 mb-2">
                <?= $r['acertou'] ? '✅' : '❌' ?> <?= $i + 1 ?>. <?= esc($q['enunciado']) ?>
            </p>
            <?php if ($q['imagem']): ?>
                <img src="<?= base_url($q['imagem']) ?>" alt="" style="max-width:100%;max-height:220px" class="mb-2">
            <?php endif; ?>

            <?php if (! $r['acertou']): ?>
                <div class="text-danger mb-1">
                    Sua resposta: <strong><?= esc($r['resposta']) ?>.</strong> <?= esc($alt($q, $r['resposta'])) ?>
                </div>
            <?php endif; ?>
            <div class="text-success">
                Resposta certa: <strong><?= esc($r['correta']) ?>.</strong> <?= esc($r['texto_correta']) ?>
            </div>

            <?php if ($r['explicacao']): ?>
                <div class="bg-light rounded p-2 mt-2 small"><i class="fa-solid fa-lightbulb text-warning"></i> <?= esc($r['explicacao']) ?></div>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>

<?php if ($revisao === []): ?>
    <p class="text-muted">Nenhuma questão foi respondida nesta tentativa.</p>
<?php endif; ?>

<?= $this->endSection() ?>
