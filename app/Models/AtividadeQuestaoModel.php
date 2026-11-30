<?php

namespace App\Models;

use CodeIgniter\Model;

class AtividadeQuestaoModel extends Model
{
    protected $table         = 'atividade_questao';
    protected $primaryKey    = 'id_questao';
    protected $returnType    = 'array';
    protected $allowedFields = ['titulo', 'enunciado', 'codigo_inicial', 'dica', 'ordem', 'ativo', 'id_professor'];
}
