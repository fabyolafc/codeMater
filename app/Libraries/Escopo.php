<?php

namespace App\Libraries;

use App\Models\TurmaModel;

/**
 * Regras de "quem vê o quê" com turmas. Centralizado aqui para que
 * quiz, atividades e área do professor usem exatamente a mesma regra.
 *
 * - Aluno: vê o conteúdo vinculado à turma dele.
 * - Professor: vê o conteúdo vinculado a qualquer turma dele, e só
 *   os alunos das turmas dele.
 * - Conteúdo com id_professor NULL é do banco compartilhado.
 */
class Escopo
{
    public static function idUsuario(): int
    {
        return (int) session('id_usuario');
    }

    public static function ehProfessor(): bool
    {
        return session('perfil') === 'professor';
    }

    /** Turma do aluno logado (com o nome do professor), ou null. */
    public static function turmaDoAluno(?int $idAluno = null): ?array
    {
        $idAluno ??= self::idUsuario();

        return db_connect()->table('usuario u')
            ->select('t.*, p.primeiro_nome AS prof_nome, p.ultimo_nome AS prof_sobrenome')
            ->join('turma t', 't.id_turma = u.id_turma')
            ->join('usuario p', 'p.id_usuario = t.id_professor')
            ->where('u.id_usuario', $idAluno)
            ->get()->getRowArray();
    }

    /** IDs das turmas cujo conteúdo o usuário logado pode ver. */
    public static function turmasVisiveis(): array
    {
        if (self::ehProfessor()) {
            return array_map('intval', array_column(
                model(TurmaModel::class)->select('id_turma')->where('id_professor', self::idUsuario())->findAll(),
                'id_turma'
            ));
        }
        $turma = self::turmaDoAluno();

        return $turma ? [(int) $turma['id_turma']] : [];
    }

    /** Questões ativas do quiz visíveis ao usuário logado, em ordem. */
    public static function questoesQuiz(): array
    {
        return self::conteudo('quiz_questao', 'quiz_questao_turma');
    }

    /** Atividades ativas visíveis ao usuário logado, em ordem. */
    public static function atividades(): array
    {
        return self::conteudo('atividade_questao', 'atividade_turma');
    }

    public static function podeVerQuestaoQuiz(int $idQuestao): bool
    {
        return in_array($idQuestao, array_map('intval', array_column(self::questoesQuiz(), 'id_questao')), true);
    }

    public static function podeVerAtividade(int $idQuestao): bool
    {
        return in_array($idQuestao, array_map('intval', array_column(self::atividades(), 'id_questao')), true);
    }

    /** O aluno está numa turma do professor logado? */
    public static function alunoEhMeu(int $idAluno): bool
    {
        return db_connect()->table('usuario u')
            ->join('turma t', 't.id_turma = u.id_turma')
            ->where('u.id_usuario', $idAluno)
            ->where('t.id_professor', self::idUsuario())
            ->countAllResults() > 0;
    }

    /** Questão/atividade que o professor logado pode editar (só as dele). */
    public static function ehDono(?array $item): bool
    {
        return $item !== null && $item['id_professor'] !== null
            && (int) $item['id_professor'] === self::idUsuario();
    }

    /** Professor pode usar o item nas turmas dele: é dele ou é do banco compartilhado. */
    public static function podeUsar(?array $item): bool
    {
        return $item !== null && ($item['id_professor'] === null || self::ehDono($item));
    }

    private static function conteudo(string $tabela, string $vinculo): array
    {
        $turmas = self::turmasVisiveis();
        if ($turmas === []) {
            return [];
        }

        return db_connect()->table($tabela . ' q')
            ->select('q.*')
            ->distinct()
            ->join($vinculo . ' v', 'v.id_questao = q.id_questao')
            ->whereIn('v.id_turma', $turmas)
            ->where('q.ativo', 1)
            ->orderBy('q.ordem')->orderBy('q.id_questao')
            ->get()->getResultArray();
    }
}
