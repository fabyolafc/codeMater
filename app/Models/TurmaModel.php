<?php

namespace App\Models;

use CodeIgniter\Model;

class TurmaModel extends Model
{
    protected $table         = 'turma';
    protected $primaryKey    = 'id_turma';
    protected $returnType    = 'array';
    protected $allowedFields = ['nome', 'codigo', 'id_professor'];

    // Sem letras/números que se confundem (O/0, I/1, L)
    private const ALFABETO = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    public function doProfessor(int $idProfessor): array
    {
        return $this->select('turma.*, (SELECT COUNT(*) FROM usuario u WHERE u.id_turma = turma.id_turma) AS num_alunos')
            ->where('id_professor', $idProfessor)
            ->orderBy('nome')
            ->findAll();
    }

    public function porCodigo(string $codigo): ?array
    {
        $codigo = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $codigo));

        return $codigo === '' ? null : $this->where('codigo', $codigo)->first();
    }

    /** Gera um código de 6 caracteres que ainda não existe. */
    public function novoCodigo(): string
    {
        do {
            $codigo = '';
            for ($i = 0; $i < 6; $i++) {
                $codigo .= self::ALFABETO[random_int(0, strlen(self::ALFABETO) - 1)];
            }
        } while ($this->where('codigo', $codigo)->countAllResults() > 0);

        return $codigo;
    }
}
