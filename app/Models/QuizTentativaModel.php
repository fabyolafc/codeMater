<?php

namespace App\Models;

use CodeIgniter\Model;

class QuizTentativaModel extends Model
{
    protected $table         = 'quiz_tentativa';
    protected $primaryKey    = 'id_tentativa';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_usuario', 'total', 'acertos', 'iniciado_em', 'finalizado_em', 'id_turma'];

    /** Tentativa do próprio usuário (null se não existir ou for de outra pessoa). */
    public function doUsuario(int $idTentativa, int $idUsuario): ?array
    {
        return $this->where('id_tentativa', $idTentativa)
            ->where('id_usuario', $idUsuario)
            ->first();
    }

    /** Tentativa ainda não finalizada do usuário, se houver. */
    public function emAndamento(int $idUsuario): ?array
    {
        return $this->where('id_usuario', $idUsuario)
            ->where('finalizado_em', null)
            ->orderBy('id_tentativa', 'DESC')
            ->first();
    }

    public function finalizadas(int $idUsuario): array
    {
        return $this->where('id_usuario', $idUsuario)
            ->where('finalizado_em IS NOT NULL')
            ->orderBy('finalizado_em', 'DESC')
            ->findAll();
    }
}
