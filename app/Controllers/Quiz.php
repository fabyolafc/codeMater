<?php

namespace App\Controllers;

use App\Libraries\Escopo;
use App\Models\QuizQuestaoModel;
use App\Models\QuizRespostaModel;
use App\Models\QuizTentativaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Quiz dinâmico: as questões vêm do banco (quiz_questao), cada aluno tem
 * suas tentativas (quiz_tentativa) e a correção é feita no servidor,
 * questão por questão (quiz_resposta).
 *
 * Todas as rotas deste controller passam pelo filtro 'auth'.
 */
class Quiz extends BaseController
{
    private QuizQuestaoModel $questoes;
    private QuizTentativaModel $tentativas;
    private QuizRespostaModel $respostas;

    public function __construct()
    {
        $this->questoes   = model(QuizQuestaoModel::class);
        $this->tentativas = model(QuizTentativaModel::class);
        $this->respostas  = model(QuizRespostaModel::class);
    }

    private function idUsuario(): int
    {
        return (int) session('id_usuario');
    }

    /** Tela inicial: quantas questões há, tentativa em andamento e histórico. */
    public function index()
    {
        $emAndamento = $this->tentativas->emAndamento($this->idUsuario());
        $historico   = $this->tentativas->finalizadas($this->idUsuario());

        $melhor = null;
        foreach ($historico as $t) {
            $pct = $t['total'] > 0 ? $t['acertos'] / $t['total'] : 0;
            if ($melhor === null || $pct > $melhor['pct']) {
                $melhor = $t + ['pct' => $pct];
            }
        }

        return view('quiz/index', [
            'totalQuestoes' => count(Escopo::questoesQuiz()),
            'turma'         => Escopo::ehProfessor() ? null : Escopo::turmaDoAluno(),
            'ehProfessor'   => Escopo::ehProfessor(),
            'emAndamento'   => $emAndamento,
            'respondidas'   => $emAndamento ? count($this->respostas->daTentativa((int) $emAndamento['id_tentativa'])) : 0,
            'historico'     => $historico,
            'melhor'        => $melhor,
        ]);
    }

    /** Começa uma tentativa (ou continua a que está aberta). */
    public function iniciar()
    {
        $idUsuario   = $this->idUsuario();
        $emAndamento = $this->tentativas->emAndamento($idUsuario);

        if ($emAndamento !== null) {
            if ($this->request->getPost('recomecar') === null) {
                return redirect()->to(base_url('quiz/jogar/' . $emAndamento['id_tentativa']));
            }
            // Aluno pediu para recomeçar: descarta a tentativa aberta
            $this->tentativas->delete($emAndamento['id_tentativa']);
        }

        $total = count(Escopo::questoesQuiz());
        if ($total === 0) {
            return redirect()->to(base_url('atividades/quiz'))
                ->with('msgErro', 'Ainda não há questões no quiz da sua turma.');
        }

        $turma = Escopo::ehProfessor() ? null : Escopo::turmaDoAluno();
        $id    = $this->tentativas->insert([
            'id_usuario' => $idUsuario,
            'total'      => $total,
            'id_turma'   => $turma['id_turma'] ?? null,
        ]);

        return redirect()->to(base_url('quiz/jogar/' . $id));
    }

    /** Tela do quiz, uma questão por vez. */
    public function jogar(int $idTentativa)
    {
        $tentativa = $this->buscarTentativa($idTentativa);
        if ($tentativa['finalizado_em'] !== null) {
            return redirect()->to(base_url('quiz/resultado/' . $idTentativa));
        }

        $questoes   = Escopo::questoesQuiz();
        $respondido = $this->respostas->daTentativa($idTentativa);

        // Para retomar de onde parou: o que já foi respondido volta com a correção
        $feitas = [];
        foreach ($questoes as $q) {
            $id = (int) $q['id_questao'];
            if (isset($respondido[$id])) {
                $feitas[$id] = $this->correcao($q, $respondido[$id]['resposta']);
            }
        }

        return view('quiz/jogar', [
            'idTentativa' => $idTentativa,
            'questoes'    => array_map([QuizQuestaoModel::class, 'paraAluno'], $questoes),
            'feitas'      => $feitas,
        ]);
    }

    /** AJAX: corrige uma resposta e devolve se acertou + explicação. */
    public function responder()
    {
        $idTentativa = (int) $this->request->getPost('id_tentativa');
        $idQuestao   = (int) $this->request->getPost('id_questao');
        $resposta    = strtoupper((string) $this->request->getPost('resposta'));

        if (! in_array($resposta, ['A', 'B', 'C', 'D'], true)) {
            return $this->erroJson('Escolha uma das alternativas.');
        }

        $tentativa = $this->tentativas->doUsuario($idTentativa, $this->idUsuario());
        if ($tentativa === null || $tentativa['finalizado_em'] !== null) {
            return $this->erroJson('Esta tentativa não está mais aberta.', 409);
        }

        // Só questões da turma do aluno
        $questao = Escopo::podeVerQuestaoQuiz($idQuestao) ? $this->questoes->find($idQuestao) : null;
        if ($questao === null) {
            return $this->erroJson('Questão não encontrada.', 404);
        }

        // Se já respondeu (ex.: clique duplo), devolve a correção original sem trocar a resposta
        $existente = $this->respostas->where(['id_tentativa' => $idTentativa, 'id_questao' => $idQuestao])->first();
        if ($existente !== null) {
            return $this->response->setJSON($this->correcao($questao, $existente['resposta']));
        }

        $this->respostas->insert([
            'id_tentativa' => $idTentativa,
            'id_questao'   => $idQuestao,
            'resposta'     => $resposta,
            'correta'      => $resposta === $questao['correta'] ? 1 : 0,
        ]);

        return $this->response->setJSON($this->correcao($questao, $resposta));
    }

    /** Fecha a tentativa e calcula a nota. */
    public function finalizar()
    {
        $idTentativa = (int) $this->request->getPost('id_tentativa');
        $tentativa   = $this->buscarTentativa($idTentativa);

        if ($tentativa['finalizado_em'] === null) {
            $acertos = $this->respostas->where(['id_tentativa' => $idTentativa, 'correta' => 1])->countAllResults();
            $this->tentativas->update($idTentativa, [
                'acertos'       => $acertos,
                'total'         => max(count(Escopo::questoesQuiz()), $acertos),
                'finalizado_em' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to(base_url('quiz/resultado/' . $idTentativa));
    }

    /** Nota final e revisão de cada questão. */
    public function resultado(int $idTentativa)
    {
        // O professor pode abrir o resultado dos alunos das turmas dele (link no painel)
        if (Escopo::ehProfessor()) {
            $tentativa = $this->tentativas->find($idTentativa);
            $permitido = $tentativa !== null && ((int) $tentativa['id_usuario'] === $this->idUsuario()
                || Escopo::alunoEhMeu((int) $tentativa['id_usuario']));
            if (! $permitido || $tentativa['finalizado_em'] === null) {
                throw PageNotFoundException::forPageNotFound();
            }
        } else {
            $tentativa = $this->buscarTentativa($idTentativa);
        }
        $deOutroAluno = (int) $tentativa['id_usuario'] !== $this->idUsuario();

        if ($tentativa['finalizado_em'] === null) {
            return redirect()->to(base_url('quiz/jogar/' . $idTentativa));
        }

        $respostas = $this->respostas->daTentativa($idTentativa);
        $revisao   = [];
        if ($respostas !== []) {
            $questoes = $this->questoes->whereIn('id_questao', array_keys($respostas))
                ->orderBy('ordem')->orderBy('id_questao')->findAll();
            foreach ($questoes as $q) {
                $revisao[] = ['questao' => $q] + $this->correcao($q, $respostas[(int) $q['id_questao']]['resposta']);
            }
        }

        return view('quiz/resultado', [
            'tentativa' => $tentativa,
            'revisao'   => $revisao,
            'aluno'     => $deOutroAluno ? model('UserModel')->find($tentativa['id_usuario']) : null,
        ]);
    }

    // ------------------------------------------------------------------

    private function buscarTentativa(int $idTentativa): array
    {
        $tentativa = $this->tentativas->doUsuario($idTentativa, $this->idUsuario());
        if ($tentativa === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $tentativa;
    }

    private function correcao(array $questao, string $resposta): array
    {
        return [
            'resposta'      => $resposta,
            'acertou'       => $resposta === $questao['correta'],
            'correta'       => $questao['correta'],
            'texto_correta' => $questao['alternativa_' . strtolower($questao['correta'])],
            'explicacao'    => $questao['explicacao'],
        ];
    }

    private function erroJson(string $mensagem, int $status = 400)
    {
        return $this->response->setStatusCode($status)->setJSON(['erro' => $mensagem]);
    }
}
