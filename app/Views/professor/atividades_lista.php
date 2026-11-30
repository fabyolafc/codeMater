<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<h1 class="h3 mb-3 text-gray-800">Área do Professor</h1>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $this->setVar('aba', 'atividades') ?>
<?= $this->include('professor/_topo') ?>

<?php if (! $turmas): ?>
    <div class="alert alert-warning">
        Você ainda não tem turmas. <a href="<?= base_url('professor/turmas') ?>">Crie uma turma</a> para escolher onde cada atividade aparece.
    </div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <p class="text-muted mb-2 small">
        <span class="badge badge-primary">Minha</span> atividades criadas por você (pode editar) ·
        <span class="badge badge-secondary">Compartilhada</span> banco padrão (pode usar nas suas turmas ou copiar para editar).<br>
        <strong>Concluíram</strong> considera só os alunos das suas turmas.
    </p>
    <a href="<?= base_url('professor/atividades/nova') ?>" class="btn btn-primary mb-2"><i class="fa-solid fa-plus"></i> Nova atividade</a>
</div>

<div class="card shadow mb-4">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Atividade</th>
                    <th style="width:200px">Aparece nas turmas</th>
                    <th style="width:70px">Testes</th>
                    <th style="width:140px">Concluíram</th>
                    <th style="width:200px"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($atividades as $a):
                    $minha = $a['id_professor'] !== null;
                    $nas   = $vinculos[(int) $a['id_questao']] ?? []; ?>
                    <tr class="<?= $a['ativo'] ? '' : 'text-muted' ?>">
                        <td class="align-middle">
                            <span class="badge badge-<?= $minha ? 'primary' : 'secondary' ?>"><?= $minha ? 'Minha' : 'Compartilhada' ?></span>
                            <?php if (! $a['ativo']): ?><span class="badge badge-light border">desativada</span><?php endif; ?>
                            <strong><?= esc($a['titulo']) ?></strong><br>
                            <small class="text-muted"><?= esc(mb_strimwidth($a['enunciado'], 0, 90, '…')) ?></small>
                        </td>
                        <td class="align-middle">
                            <?php foreach ($nas as $nome): ?>
                                <span class="badge badge-info"><?= esc($nome) ?></span>
                            <?php endforeach; ?>
                            <?php if (! $nas): ?><small class="text-muted">nenhuma</small><?php endif; ?>
                        </td>
                        <td class="align-middle"><?= $a['num_testes'] ?></td>
                        <td class="align-middle">
                            <?php if ($a['tentaram'] == 0): ?>
                                <small class="text-muted">ninguém tentou</small>
                            <?php else: ?>
                                <?= $a['aprovados'] ?> de <?= $a['tentaram'] ?> aluno(s)
                            <?php endif; ?>
                        </td>
                        <td class="align-middle text-right text-nowrap">
                            <?php if ($minha): ?>
                                <a href="<?= base_url('professor/atividades/editar/' . $a['id_questao']) ?>" class="btn btn-sm btn-outline-primary" title="Editar"><i class="fa-solid fa-pen"></i></a>
                                <form method="post" action="<?= base_url('professor/atividades/alternar/' . $a['id_questao']) ?>" class="d-inline">
                                    <button class="btn btn-sm btn-outline-secondary"><?= $a['ativo'] ? 'Desativar' : 'Ativar' ?></button>
                                </form>
                                <form method="post" action="<?= base_url('professor/atividades/excluir/' . $a['id_questao']) ?>" class="d-inline"
                                      onsubmit="return confirm('Excluir esta atividade definitivamente?')">
                                    <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            <?php else: ?>
                                <a href="<?= base_url('professor/atividades/editar/' . $a['id_questao']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-users-rectangle"></i> Turmas
                                </a>
                                <form method="post" action="<?= base_url('professor/atividades/copiar/' . $a['id_questao']) ?>" class="d-inline">
                                    <button class="btn btn-sm btn-outline-secondary" title="Criar uma cópia sua para editar"><i class="fa-regular fa-copy"></i> Copiar</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (! $atividades): ?>
                    <tr><td colspan="5" class="text-center text-muted">Nenhuma atividade cadastrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
