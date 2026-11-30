<?php

namespace App\Models;

use CodeIgniter\Model;

class QuizRespostaModel extends Model
{
    protected $table         = 'quiz_resposta';
    protected $primaryKey    = 'id_resposta';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_tentativa', 'id_questao', 'resposta', 'correta'];

    /** Respostas de uma tentativa, indexadas pelo id da questão. */
    public function daTentativa(int $idTentativa): array
    {
        $porQuestao = [];
        foreach ($this->where('id_tentativa', $idTentativa)->findAll() as $r) {
            $porQuestao[(int) $r['id_questao']] = $r;
        }

        return $porQuestao;
    }
}
