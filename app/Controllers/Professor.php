<?php

namespace App\Controllers;

use App\Libraries\Escopo;
use App\Models\TurmaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Painel do professor: desempenho dos alunos DAS TURMAS DELE.
 * Rotas protegidas pelo filtro 'auth:professor'.
 */
class Professor extends BaseController
{
    public function index()
    {
        $turmas   = model(TurmaModel::class)->doProfessor(Escopo::idUsuario());
        $idsTurma = array_map('intval', array_column($turmas, 'id_turma'));

        // Filtro opcional por turma (?turma=ID), só entre as turmas do professor
        $filtro = (int) $this->request->getGet('turma');
        if ($filtro && ! in_array($filtro, $idsTurma, true)) {
            $filtro = 0;
        }
        $consultar = $filtro ? [$filtro] : $idsTurma;

        $alunos = [];
        if ($consultar !== []) {
            $marcadores = implode(',', array_fill(0, count($consultar), '?'));
            $alunos     = db_connect()->query("
                SELECT u.id_usuario, u.primeiro_nome, u.ultimo_nome, u.email, t.nome AS turma,
                    (SELECT COUNT(*) FROM quiz_tentativa qt
                      WHERE qt.id_usuario = u.id_usuario AND qt.finalizado_em IS NOT NULL
                        AND (qt.id_turma = u.id_turma OR qt.id_turma IS NULL)) AS tentativas,
                    (SELECT MAX(qt.acertos / qt.total) FROM quiz_tentativa qt
                      WHERE qt.id_usuario = u.id_usuario AND qt.finalizado_em IS NOT NULL AND qt.total > 0
                        AND (qt.id_turma = u.id_turma OR qt.id_turma IS NULL)) AS melhor_quiz,
                    (SELECT COUNT(DISTINCT s.id_questao) FROM atividade_submissao s
                       JOIN atividade_turma atu ON atu.id_questao = s.id_questao AND atu.id_turma = u.id_turma
                       JOIN atividade_questao q ON q.id_questao = s.id_questao AND q.ativo = 1
                      WHERE s.id_usuario = u.id_usuario AND s.status = 'aprovado') AS atividades_ok,
                    (SELECT COUNT(*) FROM atividade_turma atu
                       JOIN atividade_questao q ON q.id_questao = atu.id_questao AND q.ativo = 1
                      WHERE atu.id_turma = u.id_turma) AS atividades_total,
                    NULLIF(GREATEST(
                        COALESCE((SELECT MAX(qt.iniciado_em) FROM quiz_tentativa qt WHERE qt.id_usuario = u.id_usuario), '1000-01-01'),
                        COALESCE((SELECT MAX(s.enviado_em) FROM atividade_submissao s WHERE s.id_usuario = u.id_usuario), '1000-01-01')
                    ), '1000-01-01') AS ultima_atividade
                FROM usuario u
                JOIN turma t ON t.id_turma = u.id_turma
                WHERE u.perfil = 'aluno' AND u.id_turma IN ($marcadores)
                ORDER BY t.nome, u.primeiro_nome, u.ultimo_nome
            ", $consultar)->getResultArray();
        }

        // Resumo
        $ativos7d = 0;
        $somaQuiz = 0;
        $comQuiz  = 0;
        $somaPct  = 0;
        $comAtv   = 0;
        foreach ($alunos as $a) {
            if ($a['ultima_atividade'] && strtotime($a['ultima_atividade']) >= strtotime('-7 days')) {
                $ativos7d++;
            }
            if ($a['melhor_quiz'] !== null) {
                $somaQuiz += (float) $a['melhor_quiz'];
                $comQuiz++;
            }
            if ($a['atividades_total'] > 0) {
                $somaPct += $a['atividades_ok'] / $a['atividades_total'];
                $comAtv++;
            }
        }

        return view('professor/painel', [
            'turmas'          => $turmas,
            'filtro'          => $filtro,
            'alunos'          => $alunos,
            'ativos7d'        => $ativos7d,
            'mediaQuiz'       => $comQuiz ? round($somaQuiz / $comQuiz * 100) : null,
            'mediaAtividades' => $comAtv ? round($somaPct / $comAtv * 100) : null,
        ]);
    }

    /** Desempenho detalhado de um aluno (somente das turmas do professor). */
    public function aluno(int $idUsuario)
    {
        $aluno = model('UserModel')->find($idUsuario);
        if ($aluno === null || ! Escopo::alunoEhMeu($idUsuario)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tentativas = db_connect()->table('quiz_tentativa')
            ->where('id_usuario', $idUsuario)
            ->where('finalizado_em IS NOT NULL')
            ->groupStart()->where('id_turma', $aluno['id_turma'])->orWhere('id_turma', null)->groupEnd()
            ->orderBy('finalizado_em', 'DESC')
            ->get()->getResultArray();

        // Situação em cada atividade da turma do aluno + último código enviado
        $atividades = db_connect()->query("
            SELECT q.id_questao, q.titulo,
                   COUNT(s.id_submissao)      AS envios,
                   MAX(s.status = 'aprovado') AS aprovado,
                   MAX(s.enviado_em)          AS ultimo_envio,
                   (SELECT s2.codigo FROM atividade_submissao s2
                     WHERE s2.id_usuario = ? AND s2.id_questao = q.id_questao
                     ORDER BY s2.id_submissao DESC LIMIT 1) AS ultimo_codigo,
                   (SELECT s2.status FROM atividade_submissao s2
                     WHERE s2.id_usuario = ? AND s2.id_questao = q.id_questao
                     ORDER BY s2.id_submissao DESC LIMIT 1) AS ultimo_status
            FROM atividade_questao q
            JOIN atividade_turma atu ON atu.id_questao = q.id_questao AND atu.id_turma = ?
            LEFT JOIN atividade_submissao s ON s.id_questao = q.id_questao AND s.id_usuario = ?
            WHERE q.ativo = 1
            GROUP BY q.id_questao, q.titulo
            ORDER BY q.ordem, q.id_questao
        ", [$idUsuario, $idUsuario, $aluno['id_turma'], $idUsuario])->getResultArray();

        return view('professor/aluno', [
            'aluno'      => $aluno,
            'turma'      => model(TurmaModel::class)->find($aluno['id_turma']),
            'tentativas' => $tentativas,
            'atividades' => $atividades,
        ]);
    }
}
