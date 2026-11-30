<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<a href="<?= base_url('professor') ?>" class="small"><i class="fa-solid fa-arrow-left"></i> Voltar para a turma</a>
<h1 class="h3 mb-0 text-gray-800"><?= esc(trim($aluno['primeiro_nome'] . ' ' . $aluno['ultimo_nome'])) ?></h1>
<p class="text-muted"><?= esc($aluno['email']) ?><?php if ($turma): ?> · Turma <a href="<?= base_url('professor/turmas/' . $turma['id_turma']) ?>"><?= esc($turma['nome']) ?></a><?php endif; ?></p>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$rotulos = [
    'aprovado'        => ['success', 'Aprovado'],
    'saida_incorreta' => ['warning', 'Saída incorreta'],
    'erro_compilacao' => ['danger', 'Erro de compilação'],
    'erro_execucao'   => ['danger', 'Erro de execução'],
    'tempo_excedido'  => ['danger', 'Tempo excedido'],
];
?>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Quiz</h6></div>
            <div class="card-body p-0">
                <?php if (! $tentativas): ?>
                    <p class="text-muted p-3 mb-0">O aluno ainda não terminou nenhum quiz.</p>
                <?php else: ?>
                    <table class="table mb-0">
                        <thead><tr><th>Data</th><th>Nota</th><th></th></tr></thead>
                        <tbody>
                            <?php foreach ($tentativas as $t):
                                $pct = $t['total'] ? round($t['acertos'] / $t['total'] * 100) : 0; ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($t['finalizado_em'])) ?></td>
                                    <td>
                                        <?= $t['acertos'] ?>/<?= $t['total'] ?>
                                        <span class="badge badge-<?= $pct >= 70 ? 'success' : ($pct >= 50 ? 'warning' : 'danger') ?>"><?= $pct ?>%</span>
                                    </td>
                                    <td class="text-right">
                                        <a href="<?= base_url('quiz/resultado/' . $t['id_tentativa']) ?>" class="btn btn-sm btn-link">Ver respostas</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Atividades</h6></div>
            <div class="list-group list-group-flush">
                <?php foreach ($atividades as $i => $a): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <strong><?= $i + 1 ?>. <?= esc($a['titulo']) ?></strong><br>
                                <?php if ($a['envios'] == 0): ?>
                                    <small class="text-muted">Não iniciada</small>
                                <?php else: ?>
                                    <?php if ($a['aprovado']): ?>
                                        <span class="badge badge-success">Concluída</span>
                                    <?php else: [$cor, $txt] = $rotulos[$a['ultimo_status']] ?? ['secondary', $a['ultimo_status']]; ?>
                                        <span class="badge badge-<?= $cor ?>">Último envio: <?= $txt ?></span>
                                    <?php endif; ?>
                                    <small class="text-muted ml-1"><?= $a['envios'] ?> envio(s) · <?= date('d/m/Y H:i', strtotime($a['ultimo_envio'])) ?></small>
                                <?php endif; ?>
                            </div>
                            <?php if ($a['ultimo_codigo'] !== null): ?>
                                <button class="btn btn-sm btn-outline-secondary mt-1" type="button" data-toggle="collapse" data-target="#codigo-<?= $a['id_questao'] ?>">
                                    <i class="fa-solid fa-code"></i> Último código
                                </button>
                            <?php endif; ?>
                        </div>
                        <?php if ($a['ultimo_codigo'] !== null): ?>
                            <div class="collapse mt-2" id="codigo-<?= $a['id_questao'] ?>">
                                <pre class="bg-dark text-light p-3 rounded mb-0" style="white-space:pre-wrap;font-size:13px"><?= esc($a['ultimo_codigo']) ?></pre>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
