<?php

namespace App\Controllers;

use App\Libraries\CorretorSaida;
use App\Libraries\Escopo;
use App\Libraries\ExecutorCodigo;
use App\Models\AtividadeQuestaoModel;
use App\Models\AtividadeSubmissaoModel;
use App\Models\AtividadeTesteModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Atividades de programação com correção automática: o código do aluno é
 * executado com a entrada de cada caso de teste e a saída é comparada com
 * a esperada. Todas as rotas passam pelo filtro 'auth'.
 */
class Atividades extends BaseController
{
    private AtividadeQuestaoModel $questoes;
    private AtividadeTesteModel $testes;
    private AtividadeSubmissaoModel $submissoes;

    public function __construct()
    {
        $this->questoes   = model(AtividadeQuestaoModel::class);
        $this->testes     = model(AtividadeTesteModel::class);
        $this->submissoes = model(AtividadeSubmissaoModel::class);
    }

    private function idUsuario(): int
    {
        return (int) session('id_usuario');
    }

    /** Lista de atividades com o progresso do aluno. */
    public function index()
    {
        $questoes = Escopo::atividades();
        $situacao = $this->submissoes->situacaoDoUsuario($this->idUsuario());

        $concluidas = 0;
        foreach ($questoes as $q) {
            if (! empty($situacao[(int) $q['id_questao']]['aprovado'])) {
                $concluidas++;
            }
        }

        return view('atividades/lista', [
            'questoes'   => $questoes,
            'situacao'   => $situacao,
            'concluidas' => $concluidas,
            'turma'      => Escopo::ehProfessor() ? null : Escopo::turmaDoAluno(),
            'ehProfessor' => Escopo::ehProfessor(),
        ]);
    }

    /** Tela para resolver uma atividade. */
    public function resolver(int $idQuestao)
    {
        $questao = $this->buscarQuestao($idQuestao);
        $ultima  = $this->submissoes->ultima($this->idUsuario(), $idQuestao);

        // Navegação anterior/próxima
        $ids   = array_map('intval', array_column(Escopo::atividades(), 'id_questao'));
        $pos   = array_search($idQuestao, $ids, true);
        $situ  = $this->submissoes->situacaoDoUsuario($this->idUsuario());

        return view('atividades/resolver', [
            'questao'    => $questao,
            'numero'     => $pos + 1,
            'total'      => count($ids),
            'anterior'   => $ids[$pos - 1] ?? null,
            'proxima'    => $ids[$pos + 1] ?? null,
            'exemplos'   => $this->testes->daQuestao($idQuestao, true),
            'codigo'     => $ultima['codigo'] ?? ($questao['codigo_inicial'] ?? ''),
            'aprovado'   => ! empty($situ[$idQuestao]['aprovado']),
        ]);
    }

    /** AJAX: corrige o código do aluno contra todos os casos de teste. */
    public function enviar(int $idQuestao)
    {
        $questao = $this->buscarQuestao($idQuestao);
        $codigo  = (string) $this->request->getPost('codigo');

        if ($erro = Compilador::validar($codigo)) {
            return $this->response->setStatusCode(400)->setJSON(['erro' => $erro]);
        }
        if ($erro = Compilador::limiteDeUso()) {
            return $this->response->setStatusCode(429)->setJSON(['erro' => $erro]);
        }

        $testes = $this->testes->daQuestao($idQuestao);
        if ($testes === []) {
            return $this->response->setStatusCode(409)
                ->setJSON(['erro' => 'Esta atividade ainda não tem casos de teste cadastrados.']);
        }

        $executor   = new ExecutorCodigo();
        $resultados = [];
        $status     = 'aprovado';
        $ok         = 0;

        foreach ($testes as $i => $t) {
            $exec = $executor->executar($codigo, (string) $t['entrada']);

            if ($exec['status'] === ExecutorCodigo::INDISPONIVEL) {
                return $this->response->setStatusCode(503)->setJSON(['erro' => $exec['erro']]);
            }

            // Erro de compilação é igual para todos os testes: para logo no primeiro
            if ($exec['status'] === ExecutorCodigo::ERRO_COMPILACAO) {
                $status     = 'erro_compilacao';
                $resultados = [['numero' => 1, 'passou' => false, 'visivel' => true, 'erro' => $exec['erro']]];
                break;
            }

            $passou = $exec['status'] === ExecutorCodigo::OK
                && CorretorSaida::confere($exec['saida'], $t['saida_esperada']);

            if ($passou) {
                $ok++;
            } elseif ($status === 'aprovado') {
                $status = $exec['status'] === ExecutorCodigo::OK ? 'saida_incorreta' : $exec['status'];
            }

            $item = ['numero' => $i + 1, 'passou' => $passou, 'visivel' => (bool) $t['visivel']];
            if ($t['visivel'] || ! $passou) {
                // Teste oculto que falhou: mostra a entrada e o que o programa exibiu,
                // mas não a saída esperada (para o aluno raciocinar, não copiar)
                $item['entrada'] = (string) $t['entrada'];
                $item['obtida']  = $exec['saida'];
                $item['erro']    = $exec['erro'];
                if ($t['visivel']) {
                    $item['esperada'] = $t['saida_esperada'];
                }
            }
            $resultados[] = $item;
        }

        $this->submissoes->insert([
            'id_usuario'   => $this->idUsuario(),
            'id_questao'   => $idQuestao,
            'codigo'       => $codigo,
            'status'       => $status,
            'testes_ok'    => $ok,
            'testes_total' => count($testes),
        ]);

        return $this->response->setJSON([
            'status'     => $status,
            'testes_ok'  => $ok,
            'total'      => count($testes),
            'resultados' => $resultados,
            'aviso'      => $status === 'aprovado' ? null : self::diagnosticar($codigo, $testes),
        ]);
    }

    /**
     * Explica o erro mais comum de iniciante: não ler os valores de entrada
     * (usar valores fixos no código), e por isso exibir sempre o mesmo resultado.
     */
    private static function diagnosticar(string $codigo, array $testes): ?string
    {
        $temEntrada = false;
        foreach ($testes as $t) {
            if (trim((string) $t['entrada']) !== '') {
                $temEntrada = true;
                break;
            }
        }
        if (! $temEntrada) {
            return null;
        }

        // Ignora comentários para não confundir "// cin >> x" com leitura de verdade
        $semComentarios = preg_replace(['#//[^\n]*#', '#/\*.*?\*/#s'], '', $codigo);
        $leEntrada      = preg_match('/\bcin\s*>>|\b(scanf|getline|getchar|fgets|gets)\s*\(/', $semComentarios);

        if (! $leEntrada) {
            $exemplo = trim((string) $testes[0]['entrada']);

            return 'Seu programa não está lendo os valores de entrada. A correção testa o código com valores '
                . 'diferentes (por exemplo: ' . $exemplo . '), então os valores não podem ficar fixos no código. '
                . 'Declare as variáveis sem valor e leia com cin, assim: int a, b; cin >> a >> b;';
        }

        return null;
    }

    private function buscarQuestao(int $idQuestao): array
    {
        // Só atividades da turma do aluno (ou das turmas do professor)
        $questao = Escopo::podeVerAtividade($idQuestao) ? $this->questoes->find($idQuestao) : null;
        if ($questao === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $questao;
    }
}
