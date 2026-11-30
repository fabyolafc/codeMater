<?php

namespace App\Models;

use CodeIgniter\Model;

class QuizQuestaoModel extends Model
{
    protected $table         = 'quiz_questao';
    protected $primaryKey    = 'id_questao';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'enunciado', 'imagem', 'alternativa_a', 'alternativa_b', 'alternativa_c',
        'alternativa_d', 'correta', 'explicacao', 'ordem', 'ativo', 'id_professor',
    ];

    /** Versão segura para mandar ao navegador: sem a alternativa correta nem a explicação. */
    public static function paraAluno(array $q): array
    {
        return [
            'id'           => (int) $q['id_questao'],
            'enunciado'    => $q['enunciado'],
            'imagem'       => $q['imagem'] ? base_url($q['imagem']) : null,
            'alternativas' => [
                'A' => $q['alternativa_a'],
                'B' => $q['alternativa_b'],
                'C' => $q['alternativa_c'],
                'D' => $q['alternativa_d'],
            ],
        ];
    }
}
