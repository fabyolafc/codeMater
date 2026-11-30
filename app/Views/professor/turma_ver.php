<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<h1 class="h3 mb-3 text-gray-800">Área do Professor</h1>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $this->setVar('aba', 'turmas') ?>
<?= $this->include('professor/_topo') ?>

<a href="<?= base_url('professor/turmas') ?>" class="small"><i class="fa-solid fa-arrow-left"></i> Todas as turmas</a>
<h4 class="text-gray-800 mt-1 mb-3"><?= esc($turma['nome']) ?></h4>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow mb-3 border-left-primary">
            <div class="card-body text-center">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Código da turma</div>
                <div class="h2 font-weight-bold text-gray-800 mb-2" style="letter-spacing:6px" id="codigo"><?= esc($turma['codigo']) ?></div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-copiar"><i class="fa-regular fa-copy"></i> Copiar</button>
                <p class="small text-muted mt-2 mb-0">
                    O aluno digita este código no cadastro ou em <strong>Minha turma</strong>.
                </p>
            </div>
        </div>

        <div class="card shadow mb-3">
            <div class="card-body small">
                <div class="d-flex justify-content-between"><span>Questões do quiz</span><strong><?= $numQuestoes ?></strong></div>
                <div class="d-flex justify-content-between"><span>Atividades</span><strong><?= $numAtividades ?></strong></div>
                <div class="mt-2">
                    <a href="<?= base_url('professor/quiz') ?>">Gerenciar questões</a> ·
                    <a href="<?= base_url('professor/atividades') ?>">Gerenciar atividades</a> ·
                    <a href="<?= base_url('professor?turma=' . $turma['id_turma']) ?>">Desempenho</a>
                </div>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <form method="post" action="<?= base_url('professor/turmas/' . $turma['id_turma'] . '/renomear') ?>" class="mb-3">
                    <label class="small font-weight-bold">Nome da turma</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="nome" class="form-control" value="<?= esc($turma['nome']) ?>" maxlength="100" required>
                        <div class="input-group-append"><button class="btn btn-outline-primary">Salvar</button></div>
                    </div>
                </form>
                <form method="post" action="<?= base_url('professor/turmas/' . $turma['id_turma'] . '/novo-codigo') ?>" class="d-inline"
                      onsubmit="return confirm('Gerar um novo código? O código atual deixará de funcionar (quem já está na turma continua nela).')">
                    <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-rotate"></i> Gerar novo código</button>
                </form>
                <form method="post" action="<?= base_url('professor/turmas/' . $turma['id_turma'] . '/excluir') ?>" class="d-inline"
                      onsubmit="return confirm('Excluir a turma? Os alunos ficarão sem turma (as notas deles não são apagadas).')">
                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i> Excluir turma</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Alunos (<?= count($alunos) ?>)</h6></div>
            <?php if (! $alunos): ?>
                <div class="card-body text-muted">Nenhum aluno entrou ainda. Passe o código <strong><?= esc($turma['codigo']) ?></strong> para a turma.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <tbody>
                            <?php foreach ($alunos as $a): ?>
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-gray-800"><?= esc(trim($a['primeiro_nome'] . ' ' . $a['ultimo_nome'])) ?></div>
                                        <small class="text-muted"><?= esc($a['email']) ?></small>
                                    </td>
                                    <td class="text-right align-middle text-nowrap">
                                        <a href="<?= base_url('professor/aluno/' . $a['id_usuario']) ?>" class="btn btn-sm btn-outline-primary">Desempenho</a>
                                        <form method="post" class="d-inline"
                                              action="<?= base_url('professor/turmas/' . $turma['id_turma'] . '/remover/' . $a['id_usuario']) ?>"
                                              onsubmit="return confirm('Remover este aluno da turma?')">
                                            <button class="btn btn-sm btn-outline-danger" title="Remover da turma"><i class="fa-solid fa-user-minus"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-copiar').addEventListener('click', function () {
    const codigo = document.getElementById('codigo').textContent.trim();
    const pronto = () => { this.innerHTML = '<i class="fa-solid fa-check"></i> Copiado!'; };
    if (navigator.clipboard) navigator.clipboard.writeText(codigo).then(pronto, () => {});
});
</script>

<?= $this->endSection() ?>
