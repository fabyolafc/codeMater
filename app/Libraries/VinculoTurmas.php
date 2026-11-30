<?php

namespace App\Libraries;

use App\Models\TurmaModel;

/**
 * Vínculo entre questões/atividades e as turmas do professor logado.
 * $tabela é 'quiz_questao_turma' ou 'atividade_turma'.
 *
 * O professor só lê e altera os vínculos com as turmas DELE: o vínculo de
 * um item compartilhado com a turma de outro professor nunca é tocado.
 */
class VinculoTurmas
{
    /** Turmas do professor logado: [id_turma => nome] */
    public static function minhasTurmas(): array
    {
        $lista = model(TurmaModel::class)->select('id_turma, nome')
            ->where('id_professor', Escopo::idUsuario())->orderBy('nome')->findAll();

        return array_column($lista, 'nome', 'id_turma');
    }

    /** IDs das minhas turmas em que o item aparece. */
    public static function doItem(string $tabela, int $idQuestao): array
    {
        $minhas = array_keys(self::minhasTurmas());
        if ($minhas === []) {
            return [];
        }

        return array_map('intval', array_column(
            db_connect()->table($tabela)->select('id_turma')
                ->where('id_questao', $idQuestao)->whereIn('id_turma', $minhas)
                ->get()->getResultArray(),
            'id_turma'
        ));
    }

    /** Mapa para listas: [id_questao => [nome da turma, ...]] (só minhas turmas). */
    public static function mapa(string $tabela): array
    {
        $minhas = self::minhasTurmas();
        if ($minhas === []) {
            return [];
        }

        $mapa = [];
        $linhas = db_connect()->table($tabela)->whereIn('id_turma', array_keys($minhas))->get()->getResultArray();
        foreach ($linhas as $l) {
            $mapa[(int) $l['id_questao']][] = $minhas[$l['id_turma']];
        }

        return $mapa;
    }

    /** Substitui os vínculos do item com as minhas turmas pelos selecionados. */
    public static function salvar(string $tabela, int $idQuestao, array $selecionadas): void
    {
        $minhas = array_map('intval', array_keys(self::minhasTurmas()));
        if ($minhas === []) {
            return;
        }
        $selecionadas = array_values(array_intersect(array_map('intval', $selecionadas), $minhas));

        $db = db_connect();
        $db->table($tabela)->where('id_questao', $idQuestao)->whereIn('id_turma', $minhas)->delete();
        foreach ($selecionadas as $idTurma) {
            $db->table($tabela)->insert(['id_questao' => $idQuestao, 'id_turma' => $idTurma]);
        }
    }

    /** Passa os vínculos (das minhas turmas) de um item para outro — usado ao copiar. */
    public static function transferir(string $tabela, int $deId, int $paraId): void
    {
        $turmas = self::doItem($tabela, $deId);
        self::salvar($tabela, $deId, []);
        self::salvar($tabela, $paraId, $turmas);
    }
}
