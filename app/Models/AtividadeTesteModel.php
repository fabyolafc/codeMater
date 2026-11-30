<?php

namespace App\Models;

use CodeIgniter\Model;

class AtividadeTesteModel extends Model
{
    protected $table         = 'atividade_teste';
    protected $primaryKey    = 'id_teste';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_questao', 'entrada', 'saida_esperada', 'visivel', 'ordem'];

    public function daQuestao(int $idQuestao, bool $somenteVisiveis = false): array
    {
        $this->where('id_questao', $idQuestao);
        if ($somenteVisiveis) {
            $this->where('visivel', 1);
        }

        return $this->orderBy('ordem')->orderBy('id_teste')->findAll();
    }
}
