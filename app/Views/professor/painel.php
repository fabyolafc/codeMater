<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<h1 class="h3 mb-3 text-gray-800">Área do Professor</h1>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $this->setVar('aba', 'painel') ?>
<?= $this->include('professor/_topo') ?>

<?php
$cartoes = [
    ['primary', 'Alunos nas turmas', count($alunos), 'fa-users'],
    ['info', 'Ativos nos últimos 7 dias', $ativos7d, 'fa-user-clock'],
    ['success', 'Média do melhor quiz', $mediaQuiz !== null ? $mediaQuiz . '%' : '—', 'fa-circle-question'],
    ['warning', 'Atividades concluídas (média)', $mediaAtividades !== null ? $mediaAtividades . '%' : '—', 'fa-laptop-code'],
];
?>
<div class="row">
    <?php foreach ($cartoes as [$cor, $rotulo, $valor, $icone]): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-<?= $cor ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-<?= $cor ?> text-uppercase mb-1"><?= $rotulo ?></div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $valor ?></div>
                        </div>
                        <div class="col-auto"><i class="fa-solid <?= $icone ?> fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Alunos</h6>
        <div class="d-flex flex-wrap" style="gap:8px">
            <form method="get" action="<?= base_url('professor') ?>">
                <select name="turma" class="custom-select custom-select-sm" onchange="this.form.submit()">
                    <option value="">Todas as minhas turmas</option>
                    <?php foreach ($turmas as $t): ?>
                        <option value="<?= $t['id_turma'] ?>" <?= $filtro === (int) $t['id_turma'] ? 'selected' : '' ?>><?= esc($t['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            <input type="search" id="filtro" class="form-control form-control-sm" style="max-width:240px" placeholder="Buscar por nome ou e-mail...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="tabela-alunos">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Turma</th>
                    <th>Melhor quiz</th>
                    <th>Atividades concluídas</th>
                    <th>Última atividade</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alunos as $a):
                    $quiz = $a['melhor_quiz'] !== null ? round($a['melhor_quiz'] * 100) : null;
                    $atv  = $a['atividades_total'] ? round($a['atividades_ok'] / $a['atividades_total'] * 100) : 0; ?>
                    <tr>
                        <td>
                            <div class="font-weight-bold text-gray-800"><?= esc(trim($a['primeiro_nome'] . ' ' . $a['ultimo_nome'])) ?></div>
                            <small class="text-muted"><?= esc($a['email']) ?></small>
                        </td>
                        <td class="align-middle"><small><?= esc($a['turma']) ?></small></td>
                        <td class="align-middle">
                            <?php if ($quiz === null): ?>
                                <span class="text-muted">não fez</span>
                            <?php else: ?>
                                <span class="badge badge-<?= $quiz >= 70 ? 'success' : ($quiz >= 50 ? 'warning' : 'danger') ?>"><?= $quiz ?>%</span>
                                <small class="text-muted"><?= $a['tentativas'] ?> tentativa(s)</small>
                            <?php endif; ?>
                        </td>
                        <td class="align-middle" style="min-width:180px">
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1 mr-2" style="height:10px">
                                    <div class="progress-bar bg-success" style="width:<?= $atv ?>%"></div>
                                </div>
                                <small><?= $a['atividades_ok'] ?>/<?= $a['atividades_total'] ?></small>
                            </div>
                        </td>
                        <td class="align-middle">
                            <?= $a['ultima_atividade'] ? date('d/m/Y H:i', strtotime($a['ultima_atividade'])) : '<span class="text-muted">nunca</span>' ?>
                        </td>
                        <td class="align-middle text-right">
                            <a href="<?= base_url('professor/aluno/' . $a['id_usuario']) ?>" class="btn btn-sm btn-outline-primary">Ver detalhes</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (! $alunos): ?>
                    <tr><td colspan="6" class="text-muted text-center py-4">
                        <?php if (! $turmas): ?>
                            Você ainda não tem turmas. <a href="<?= base_url('professor/turmas') ?>">Crie uma turma</a> e passe o código para os alunos.
                        <?php else: ?>
                            Nenhum aluno entrou <?= $filtro ? 'nesta turma' : 'nas suas turmas' ?> ainda. Passe o código da turma para os alunos.
                        <?php endif; ?>
                    </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('filtro').addEventListener('input', function () {
    const termo = this.value.toLowerCase();
    document.querySelectorAll('#tabela-alunos tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(termo) ? '' : 'none';
    });
});
</script>

<?= $this->endSection() ?>
