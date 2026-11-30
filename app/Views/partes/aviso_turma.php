<?php
/**
 * Aviso exibido quando não há conteúdo para mostrar.
 * Variáveis: $ehProfessor (bool), $turma (array|null), $oQue ('questões' | 'atividades')
 */
?>
<?php if ($ehProfessor): ?>
    <div class="alert alert-info mb-0">
        Nenhuma <?= $oQue === 'questões' ? 'questão' : 'atividade' ?> está vinculada às suas turmas ainda.
        Vincule em <a href="<?= base_url('professor/' . ($oQue === 'questões' ? 'quiz' : 'atividades')) ?>">Área do Professor</a>.
    </div>
<?php elseif (! $turma): ?>
    <div class="text-center py-3">
        <i class="fa-solid fa-users-rectangle fa-3x text-gray-300 mb-3"></i>
        <h5 class="text-gray-800">Você ainda não está em uma turma</h5>
        <p class="text-muted">Peça o <strong>código da turma</strong> ao seu professor para ver as <?= $oQue ?>.</p>
        <a href="<?= base_url('turma') ?>" class="btn btn-primary"><i class="fa-solid fa-right-to-bracket"></i> Entrar em uma turma</a>
    </div>
<?php else: ?>
    <p class="mb-0 text-muted">
        Ainda não há <?= $oQue ?> na turma <strong><?= esc($turma['nome']) ?></strong>. Volte mais tarde!
    </p>
<?php endif; ?>
