<?= $this->extend('layout') ?>

<?= $this->section('pageheading') ?>
<h1 class="h3 mb-3 text-gray-800">Área do Professor</h1>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $this->setVar('aba', 'quiz') ?>
<?= $this->include('professor/_topo') ?>

<?php if (! $turmas): ?>
    <div class="alert alert-warning">
        Você ainda não tem turmas. <a href="<?= base_url('professor/turmas') ?>">Crie uma turma</a> para escolher onde cada questão aparece.
    </div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <p class="text-muted mb-2 small">
        <span class="badge badge-primary">Minha</span> questões criadas por você (pode editar) ·
        <span class="badge badge-secondary">Compartilhada</span> banco padrão (pode usar nas suas turmas ou copiar para editar).<br>
        <strong>Acertos</strong> considera só os alunos das suas turmas.
    </p>
    <a href="<?= base_url('professor/quiz/nova') ?>" class="btn btn-primary mb-2"><i class="fa-solid fa-plus"></i> Nova questão</a>
</div>

<div class="card shadow mb-4">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Questão</th>
                    <th style="width:200px">Aparece nas turmas</th>
                    <th style="width:120px">Acertos</th>
                    <th style="width:200px"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($questoes as $q):
                    $minha   = $q['id_professor'] !== null;
                    $taxa    = $q['taxa_acerto'] !== null ? round($q['taxa_acerto'] * 100) : null;
                    $nas     = $vinculos[(int) $q['id_questao']] ?? []; ?>
                    <tr class="<?= $q['ativo'] ? '' : 'text-muted' ?>">
                        <td class="align-middle">
                            <span class="badge badge-<?= $minha ? 'primary' : 'secondary' ?>"><?= $minha ? 'Minha' : 'Compartilhada' ?></span>
                            <?php if (! $q['ativo']): ?><span class="badge badge-light border">desativada</span><?php endif; ?>
                            <?= esc(mb_strimwidth($q['enunciado'], 0, 100, '…')) ?>
                            <?php if ($q['imagem']): ?><i class="fa-regular fa-image text-info ml-1" title="Tem imagem"></i><?php endif; ?>
                            <?php if (! $q['explicacao']): ?><span class="badge badge-light border ml-1" title="Os alunos não verão explicação ao errar">sem explicação</span><?php endif; ?>
                        </td>
                        <td class="align-middle">
                            <?php foreach ($nas as $nome): ?>
                                <span class="badge badge-info"><?= esc($nome) ?></span>
                            <?php endforeach; ?>
                            <?php if (! $nas): ?><small class="text-muted">nenhuma</small><?php endif; ?>
                        </td>
                        <td class="align-middle">
                            <?php if ($taxa === null): ?>
                                <small class="text-muted">sem respostas</small>
                            <?php else: ?>
                                <span class="badge badge-<?= $taxa >= 70 ? 'success' : ($taxa >= 40 ? 'warning' : 'danger') ?>"><?= $taxa ?>%</span>
                                <small class="text-muted">(<?= $q['respostas'] ?>)</small>
                            <?php endif; ?>
                        </td>
                        <td class="align-middle text-right text-nowrap">
                            <?php if ($minha): ?>
                                <a href="<?= base_url('professor/quiz/editar/' . $q['id_questao']) ?>" class="btn btn-sm btn-outline-primary" title="Editar"><i class="fa-solid fa-pen"></i></a>
                                <form method="post" action="<?= base_url('professor/quiz/alternar/' . $q['id_questao']) ?>" class="d-inline">
                                    <button class="btn btn-sm btn-outline-secondary"><?= $q['ativo'] ? 'Desativar' : 'Ativar' ?></button>
                                </form>
                                <form method="post" action="<?= base_url('professor/quiz/excluir/' . $q['id_questao']) ?>" class="d-inline"
                                      onsubmit="return confirm('Excluir esta questão definitivamente?')">
                                    <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            <?php else: ?>
                                <a href="<?= base_url('professor/quiz/editar/' . $q['id_questao']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-users-rectangle"></i> Turmas
                                </a>
                                <form method="post" action="<?= base_url('professor/quiz/copiar/' . $q['id_questao']) ?>" class="d-inline">
                                    <button class="btn btn-sm btn-outline-secondary" title="Criar uma cópia sua para editar"><i class="fa-regular fa-copy"></i> Copiar</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (! $questoes): ?>
                    <tr><td colspan="4" class="text-center text-muted">Nenhuma questão cadastrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
