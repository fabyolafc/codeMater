<?php

namespace App\Controllers;

use App\Libraries\CorretorSaida;
use App\Libraries\Escopo;
use App\Libraries\ExecutorCodigo;
use App\Libraries\VinculoTurmas;
use App\Models\AtividadeQuestaoModel;
use App\Models\AtividadeTesteModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Cadastro das atividades de programação e seus casos de teste.
 * Rotas protegidas pelo filtro 'auth:professor'.
 */
class ProfessorAtividades extends BaseController
{
    private const MAX_TESTES = 20;
    private const VINCULO    = 'atividade_turma';

    private AtividadeQuestaoModel $questoes;
    private AtividadeTesteModel $testes;

    public function __construct()
    {
        $this->questoes = model(AtividadeQuestaoModel::class);
        $this->testes   = model(AtividadeTesteModel::class);
    }

    public function index()
    {
        // Minhas atividades + banco compartilhado; contagens só dos alunos das minhas turmas
        $minhas = array_keys(VinculoTurmas::minhasTurmas()) ?: [0];
        $in     = implode(',', array_map('intval', $minhas));
        $lista  = db_connect()->query("
            SELECT q.*,
                (SELECT COUNT(*) FROM atividade_teste t WHERE t.id_questao = q.id_questao) AS num_testes,
                (SELECT COUNT(DISTINCT s.id_usuario) FROM atividade_submissao s
                   JOIN usuario u ON u.id_usuario = s.id_usuario AND u.id_turma IN ($in)
                  WHERE s.id_questao = q.id_questao) AS tentaram,
                (SELECT COUNT(DISTINCT s.id_usuario) FROM atividade_submissao s
                   JOIN usuario u ON u.id_usuario = s.id_usuario AND u.id_turma IN ($in)
                  WHERE s.id_questao = q.id_questao AND s.status = 'aprovado') AS aprovados
            FROM atividade_questao q
            WHERE q.id_professor = ? OR q.id_professor IS NULL
            ORDER BY (q.id_professor IS NULL), q.ordem, q.id_questao
        ", [Escopo::idUsuario()])->getResultArray();

        return view('professor/atividades_lista', [
            'atividades' => $lista,
            'vinculos'   => VinculoTurmas::mapa(self::VINCULO),
            'turmas'     => VinculoTurmas::minhasTurmas(),
        ]);
    }

    public function nova()
    {
        $proxima = (int) $this->questoes->selectMax('ordem')->first()['ordem'] + 1;

        return view('professor/atividade_form', [
            'questao' => [
                'id_questao'     => null,
                'ordem'          => $proxima,
                'ativo'          => 1,
                'codigo_inicial' => "#include <iostream>\nusing namespace std;\n\nint main() {\n    // Escreva seu código aqui\n\n    return 0;\n}\n",
                'id_professor'   => Escopo::idUsuario(),
            ],
            'testes'         => [['entrada' => '', 'saida_esperada' => '', 'visivel' => 1]],
            'turmas'         => VinculoTurmas::minhasTurmas(),
            'vinculadas'     => array_keys(VinculoTurmas::minhasTurmas()),
            'somenteLeitura' => false,
        ]);
    }

    public function editar(int $id)
    {
        $q = $this->buscar($id);

        return view('professor/atividade_form', [
            'questao'        => $q,
            'testes'         => $this->testes->daQuestao($id),
            'turmas'         => VinculoTurmas::minhasTurmas(),
            'vinculadas'     => VinculoTurmas::doItem(self::VINCULO, $id),
            'somenteLeitura' => ! Escopo::ehDono($q), // compartilhada: só escolhe as turmas
        ]);
    }

    public function salvar(?int $id = null)
    {
        $turmasSelecionadas = (array) $this->request->getPost('turmas');
        if ($id !== null) {
            $atual = $this->buscar($id);
            // Atividade do banco compartilhado: o professor só escolhe as turmas dele
            if (! Escopo::ehDono($atual)) {
                VinculoTurmas::salvar(self::VINCULO, $id, $turmasSelecionadas);

                return redirect()->to(base_url('professor/atividades'))->with('sucesso', 'Turmas da atividade atualizadas.');
            }
        }

        $regras = [
            'titulo'         => ['label' => 'Título', 'rules' => 'required|max_length[150]'],
            'enunciado'      => ['label' => 'Enunciado', 'rules' => 'required|max_length[10000]'],
            'dica'           => ['label' => 'Dica', 'rules' => 'permit_empty|max_length[5000]'],
            'codigo_inicial' => ['label' => 'Código inicial', 'rules' => 'permit_empty|max_length[20000]'],
            'ordem'          => ['label' => 'Ordem', 'rules' => 'required|integer'],
        ];
        $erros = $this->validate($regras) ? [] : $this->validator->getErrors();

        $testes = $this->testesDoFormulario();
        if ($testes === []) {
            $erros['testes'] = 'Cadastre pelo menos um caso de teste com a saída esperada preenchida.';
        } elseif (count($testes) > self::MAX_TESTES) {
            $erros['testes'] = 'Use no máximo ' . self::MAX_TESTES . ' casos de teste.';
        }

        $voltar = base_url($id === null ? 'professor/atividades/nova' : 'professor/atividades/editar/' . $id);

        if ($erros !== []) {
            return redirect()->to($voltar)->withInput()->with('erros', $erros);
        }

        $dados = [
            'titulo'         => trim($this->request->getPost('titulo')),
            'enunciado'      => trim($this->request->getPost('enunciado')),
            'dica'           => trim((string) $this->request->getPost('dica')) ?: null,
            'codigo_inicial' => (string) $this->request->getPost('codigo_inicial') ?: null,
            'ordem'          => (int) $this->request->getPost('ordem'),
            'ativo'          => $this->request->getPost('ativo') ? 1 : 0,
        ];

        $db = db_connect();
        $db->transStart();
        if ($id === null) {
            $dados['id_professor'] = Escopo::idUsuario();
            $id  = (int) $this->questoes->insert($dados);
            $msg = 'Atividade cadastrada.';
        } else {
            $this->questoes->update($id, $dados);
            $msg = 'Atividade atualizada.';
        }
        // Casos de teste: substitui todos pelos do formulário
        $this->testes->where('id_questao', $id)->delete();
        foreach ($testes as $i => $t) {
            $this->testes->insert($t + ['id_questao' => $id, 'ordem' => $i + 1]);
        }
        VinculoTurmas::salvar(self::VINCULO, $id, $turmasSelecionadas);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->to($voltar)->withInput()->with('erros', ['geral' => 'Não foi possível salvar. Tente novamente.']);
        }

        return redirect()->to(base_url('professor/atividades'))->with('sucesso', $msg);
    }

    /**
     * AJAX: roda uma solução de referência com as entradas dos testes,
     * para o professor conferir (ou preencher) as saídas esperadas.
     */
    public function validar()
    {
        $codigo = (string) $this->request->getPost('codigo');
        if ($erro = Compilador::validar($codigo)) {
            return $this->response->setStatusCode(400)->setJSON(['erro' => $erro]);
        }
        if ($erro = Compilador::limiteDeUso()) {
            return $this->response->setStatusCode(429)->setJSON(['erro' => $erro]);
        }

        $entradas = (array) $this->request->getPost('entrada');
        $saidas   = (array) $this->request->getPost('saida');
        if (count($entradas) > self::MAX_TESTES) {
            return $this->response->setStatusCode(400)->setJSON(['erro' => 'Casos de teste demais.']);
        }

        $executor   = new ExecutorCodigo();
        $resultados = [];
        foreach ($entradas as $i => $entrada) {
            $exec = $executor->executar($codigo, (string) $entrada);
            if ($exec['status'] === ExecutorCodigo::INDISPONIVEL) {
                return $this->response->setStatusCode(503)->setJSON(['erro' => $exec['erro']]);
            }
            $esperada     = (string) ($saidas[$i] ?? '');
            $resultados[] = [
                'status' => $exec['status'],
                'saida'  => $exec['saida'],
                'erro'   => $exec['erro'],
                'confere' => $exec['status'] === ExecutorCodigo::OK && trim($esperada) !== ''
                    && CorretorSaida::confere($exec['saida'], $esperada),
            ];
            if ($exec['status'] === ExecutorCodigo::ERRO_COMPILACAO) {
                break; // o mesmo erro se repetiria em todos
            }
        }

        return $this->response->setJSON(['resultados' => $resultados]);
    }

    public function alternar(int $id)
    {
        $q = $this->buscarMinha($id);
        $this->questoes->update($id, ['ativo' => $q['ativo'] ? 0 : 1]);

        return redirect()->to(base_url('professor/atividades'))
            ->with('sucesso', $q['ativo'] ? 'Atividade desativada.' : 'Atividade ativada.');
    }

    public function excluir(int $id)
    {
        $this->buscarMinha($id);

        $envios = db_connect()->table('atividade_submissao')->where('id_questao', $id)->countAllResults();
        if ($envios > 0) {
            return redirect()->to(base_url('professor/atividades'))
                ->with('erro', "Esta atividade já recebeu {$envios} envio(s) de alunos. Para não apagar o progresso deles, desative-a em vez de excluir.");
        }

        $this->questoes->delete($id); // testes saem junto (ON DELETE CASCADE)

        return redirect()->to(base_url('professor/atividades'))->with('sucesso', 'Atividade excluída.');
    }

    // ------------------------------------------------------------------

    /** Lê os casos de teste do formulário, ignorando linhas sem saída esperada. */
    private function testesDoFormulario(): array
    {
        $entradas = (array) $this->request->getPost('teste_entrada');
        $saidas   = (array) $this->request->getPost('teste_saida');
        $visiveis = (array) $this->request->getPost('teste_visivel');

        $testes = [];
        foreach ($saidas as $i => $saida) {
            $saida = rtrim(str_replace("\r\n", "\n", (string) $saida));
            if (trim($saida) === '') {
                continue;
            }
            $testes[] = [
                'entrada'        => rtrim(str_replace("\r\n", "\n", (string) ($entradas[$i] ?? ''))),
                'saida_esperada' => $saida,
                'visivel'        => ($visiveis[$i] ?? '0') === '1' ? 1 : 0,
            ];
        }

        return $testes;
    }

    /** Faz uma cópia (minha) de uma atividade, com os casos de teste, para poder editar. */
    public function copiar(int $id)
    {
        $original = $this->buscar($id);
        $campos   = ['titulo', 'enunciado', 'codigo_inicial', 'dica', 'ordem', 'ativo'];
        $copia    = array_intersect_key($original, array_flip($campos));
        $copia['id_professor'] = Escopo::idUsuario();

        $db = db_connect();
        $db->transStart();
        $novoId = (int) $this->questoes->insert($copia);
        foreach ($this->testes->daQuestao($id) as $t) {
            $this->testes->insert([
                'id_questao'     => $novoId,
                'entrada'        => $t['entrada'],
                'saida_esperada' => $t['saida_esperada'],
                'visivel'        => $t['visivel'],
                'ordem'          => $t['ordem'],
            ]);
        }
        VinculoTurmas::transferir(self::VINCULO, $id, $novoId); // a cópia substitui a original nas minhas turmas
        $db->transComplete();

        return redirect()->to(base_url('professor/atividades/editar/' . $novoId))
            ->with('sucesso', 'Cópia criada. Agora a atividade é sua e pode ser editada; ela substituiu a original nas suas turmas.');
    }

    /** Atividade minha ou do banco compartilhado (as de outros professores não aparecem). */
    private function buscar(int $id): array
    {
        $q = $this->questoes->find($id);
        if (! Escopo::podeUsar($q)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $q;
    }

    /** Só atividades minhas (para editar, ativar/desativar e excluir). */
    private function buscarMinha(int $id): array
    {
        $q = $this->buscar($id);
        if (! Escopo::ehDono($q)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $q;
    }
}
