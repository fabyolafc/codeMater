<?php

namespace App\Models;

use CodeIgniter\Model;

class AtividadeSubmissaoModel extends Model
{
    protected $table         = 'atividade_submissao';
    protected $primaryKey    = 'id_submissao';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_usuario', 'id_questao', 'codigo', 'status', 'testes_ok', 'testes_total'];

    /**
     * Situação do aluno em cada atividade: [id_questao => ['aprovado' => bool, 'envios' => int]]
     */
    public function situacaoDoUsuario(int $idUsuario): array
    {
        $linhas = $this->select("id_questao, COUNT(*) AS envios, MAX(status = 'aprovado') AS aprovado")
            ->where('id_usuario', $idUsuario)
            ->groupBy('id_questao')
            ->findAll();

        $situacao = [];
        foreach ($linhas as $l) {
            $situacao[(int) $l['id_questao']] = [
                'aprovado' => (bool) $l['aprovado'],
                'envios'   => (int) $l['envios'],
            ];
        }

        return $situacao;
    }

    public function ultima(int $idUsuario, int $idQuestao): ?array
    {
        return $this->where(['id_usuario' => $idUsuario, 'id_questao' => $idQuestao])
            ->orderBy('id_submissao', 'DESC')
            ->first();
    }
}
