<?php

namespace App\Controllers;

use App\Libraries\Escopo;
use App\Libraries\VinculoTurmas;
use App\Models\QuizQuestaoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Cadastro das questões do quiz pelo professor.
 * Rotas protegidas pelo filtro 'auth:professor'.
 */
class ProfessorQuiz extends BaseController
{
    private const PASTA_IMAGENS = 'img/quiz/';
    private const VINCULO       = 'quiz_questao_turma';

    private QuizQuestaoModel $questoes;

    public function __construct()
    {
        $this->questoes = model(QuizQuestaoModel::class);
    }

    public function index()
    {
        // Minhas questões + banco compartilhado, com o % de acerto SÓ dos alunos das minhas turmas
        $minhas = array_keys(VinculoTurmas::minhasTurmas()) ?: [0];
        $in     = implode(',', array_map('intval', $minhas));
        $lista  = db_connect()->query("
            SELECT q.*,
                (SELECT COUNT(*) FROM quiz_resposta r JOIN quiz_tentativa t ON t.id_tentativa = r.id_tentativa
                  WHERE r.id_questao = q.id_questao AND t.id_turma IN ($in)) AS respostas,
                (SELECT AVG(r.correta) FROM quiz_resposta r JOIN quiz_tentativa t ON t.id_tentativa = r.id_tentativa
                  WHERE r.id_questao = q.id_questao AND t.id_turma IN ($in)) AS taxa_acerto
            FROM quiz_questao q
            WHERE q.id_professor = ? OR q.id_professor IS NULL
            ORDER BY (q.id_professor IS NULL), q.ordem, q.id_questao
        ", [Escopo::idUsuario()])->getResultArray();

        return view('professor/quiz_lista', [
            'questoes' => $lista,
            'vinculos' => VinculoTurmas::mapa(self::VINCULO),
            'turmas'   => VinculoTurmas::minhasTurmas(),
        ]);
    }

    public function nova()
    {
        $proxima = (int) $this->questoes->selectMax('ordem')->first()['ordem'] + 1;

        return view('professor/quiz_form', [
            'questao'     => ['id_questao' => null, 'ordem' => $proxima, 'ativo' => 1, 'imagem' => null, 'id_professor' => Escopo::idUsuario()],
            'turmas'      => VinculoTurmas::minhasTurmas(),
            'vinculadas'  => array_keys(VinculoTurmas::minhasTurmas()),
            'somenteLeitura' => false,
        ]);
    }

    public function editar(int $id)
    {
        $q = $this->buscar($id);

        return view('professor/quiz_form', [
            'questao'        => $q,
            'turmas'         => VinculoTurmas::minhasTurmas(),
            'vinculadas'     => VinculoTurmas::doItem(self::VINCULO, $id),
            'somenteLeitura' => ! Escopo::ehDono($q), // compartilhada: só escolhe as turmas
        ]);
    }

    public function salvar(?int $id = null)
    {
        $atual = $id !== null ? $this->buscar($id) : null;
        $turmasSelecionadas = (array) $this->request->getPost('turmas');

        // Questão do banco compartilhado: o professor só escolhe em quais turmas dele ela aparece
        if ($atual !== null && ! Escopo::ehDono($atual)) {
            VinculoTurmas::salvar(self::VINCULO, $id, $turmasSelecionadas);

            return redirect()->to(base_url('professor/quiz'))->with('sucesso', 'Turmas da questão atualizadas.');
        }

        $regras = [
            'enunciado'     => ['label' => 'Enunciado', 'rules' => 'required|max_length[5000]'],
            'alternativa_a' => ['label' => 'Alternativa A', 'rules' => 'required|max_length[2000]'],
            'alternativa_b' => ['label' => 'Alternativa B', 'rules' => 'required|max_length[2000]'],
            'alternativa_c' => ['label' => 'Alternativa C', 'rules' => 'required|max_length[2000]'],
            'alternativa_d' => ['label' => 'Alternativa D', 'rules' => 'required|max_length[2000]'],
            'correta'       => ['label' => 'Alternativa correta', 'rules' => 'required|in_list[A,B,C,D]'],
            'explicacao'    => ['label' => 'Explicação', 'rules' => 'permit_empty|max_length[5000]'],
            'ordem'         => ['label' => 'Ordem', 'rules' => 'required|integer'],
            // Sem permit_empty: com arquivos ele pularia as outras regras.
            // (As regras de arquivo já aceitam quando nenhum arquivo é enviado.)
            'imagem'        => ['label' => 'Imagem', 'rules' => 'is_image[imagem]|max_size[imagem,2048]|ext_in[imagem,png,jpg,jpeg,gif,webp]'],
        ];
        $mensagens = [
            'correta' => ['required' => 'Marque qual é a alternativa correta.'],
            'imagem'  => [
                'is_image' => 'O arquivo enviado não é uma imagem.',
                'max_size' => 'A imagem deve ter no máximo 2 MB.',
                'ext_in'   => 'Use uma imagem PNG, JPG, GIF ou WEBP.',
            ],
        ];

        // Regras de imagem só quando um arquivo foi realmente enviado
        $enviado = $this->request->getFile('imagem');
        if ($enviado === null || $enviado->getError() === UPLOAD_ERR_NO_FILE) {
            unset($regras['imagem']);
        }

        $voltar = base_url($id === null ? 'professor/quiz/nova' : 'professor/quiz/editar/' . $id);

        if (! $this->validate($regras, $mensagens)) {
            return redirect()->to($voltar)->withInput()->with('erros', $this->validator->getErrors());
        }

        // Segunda checagem da imagem pelo conteúdo real do arquivo (não pelo nome/tipo informados)
        $arquivo  = $this->request->getFile('imagem');
        $extensao = null;
        if ($arquivo !== null && $arquivo->getError() !== UPLOAD_ERR_NO_FILE) {
            $extensao = $arquivo->isValid() ? $this->extensaoSegura($arquivo->getTempName()) : null;
            if ($extensao === null) {
                return redirect()->to($voltar)->withInput()
                    ->with('erros', ['imagem' => 'O arquivo enviado não é uma imagem válida (PNG, JPG, GIF ou WEBP).']);
            }
        }

        $dados = [
            'enunciado'     => trim($this->request->getPost('enunciado')),
            'alternativa_a' => trim($this->request->getPost('alternativa_a')),
            'alternativa_b' => trim($this->request->getPost('alternativa_b')),
            'alternativa_c' => trim($this->request->getPost('alternativa_c')),
            'alternativa_d' => trim($this->request->getPost('alternativa_d')),
            'correta'       => $this->request->getPost('correta'),
            'explicacao'    => trim((string) $this->request->getPost('explicacao')) ?: null,
            'ordem'         => (int) $this->request->getPost('ordem'),
            'ativo'         => $this->request->getPost('ativo') ? 1 : 0,
        ];

        // Imagem: nova, removida ou mantida
        if ($extensao !== null) {
            // Nome aleatório com a extensão deduzida do conteúdo
            $nome = bin2hex(random_bytes(12)) . '.' . $extensao;
            $arquivo->move(FCPATH . self::PASTA_IMAGENS, $nome);
            $dados['imagem'] = self::PASTA_IMAGENS . $nome;
            $this->apagarImagem($atual['imagem'] ?? null);
        } elseif ($this->request->getPost('remover_imagem')) {
            $dados['imagem'] = null;
            $this->apagarImagem($atual['imagem'] ?? null);
        }

        if ($id === null) {
            $dados['id_professor'] = Escopo::idUsuario();
            $id  = (int) $this->questoes->insert($dados);
            $msg = 'Questão cadastrada.';
        } else {
            $this->questoes->update($id, $dados);
            $msg = 'Questão atualizada.';
        }
        VinculoTurmas::salvar(self::VINCULO, $id, $turmasSelecionadas);

        return redirect()->to(base_url('professor/quiz'))->with('sucesso', $msg);
    }

    /** Ativa/desativa a questão (desativada some do quiz, mas o histórico continua). */
    public function alternar(int $id)
    {
        $q = $this->buscarMinha($id);
        $this->questoes->update($id, ['ativo' => $q['ativo'] ? 0 : 1]);

        return redirect()->to(base_url('professor/quiz'))
            ->with('sucesso', $q['ativo'] ? 'Questão desativada.' : 'Questão ativada.');
    }

    /** Só exclui se ninguém respondeu; senão, orienta a desativar (para não apagar notas). */
    public function excluir(int $id)
    {
        $q = $this->buscarMinha($id);

        $respostas = db_connect()->table('quiz_resposta')->where('id_questao', $id)->countAllResults();
        if ($respostas > 0) {
            return redirect()->to(base_url('professor/quiz'))
                ->with('erro', "Esta questão já foi respondida {$respostas} vez(es). Para não alterar as notas dos alunos, desative-a em vez de excluir.");
        }

        $this->questoes->delete($id);
        $this->apagarImagem($q['imagem']);

        return redirect()->to(base_url('professor/quiz'))->with('sucesso', 'Questão excluída.');
    }

    /** Faz uma cópia (minha) de uma questão compartilhada, para poder editar. */
    public function copiar(int $id)
    {
        $original = $this->buscar($id);
        $campos   = ['enunciado', 'imagem', 'alternativa_a', 'alternativa_b', 'alternativa_c', 'alternativa_d', 'correta', 'explicacao', 'ordem', 'ativo'];
        $copia    = array_intersect_key($original, array_flip($campos));
        $copia['id_professor'] = Escopo::idUsuario();

        // A imagem também é copiada, para cada questão ter o seu arquivo
        if ($original['imagem'] && is_file(FCPATH . $original['imagem'])) {
            $novo = self::PASTA_IMAGENS . bin2hex(random_bytes(12)) . '.' . pathinfo($original['imagem'], PATHINFO_EXTENSION);
            $copia['imagem'] = copy(FCPATH . $original['imagem'], FCPATH . $novo) ? $novo : null;
        }

        $db = db_connect();
        $db->transStart();
        $novoId = (int) $this->questoes->insert($copia);
        VinculoTurmas::transferir(self::VINCULO, $id, $novoId); // a cópia substitui a original nas minhas turmas
        $db->transComplete();

        return redirect()->to(base_url('professor/quiz/editar/' . $novoId))
            ->with('sucesso', 'Cópia criada. Agora a questão é sua e pode ser editada; ela substituiu a original nas suas turmas.');
    }

    /** Questão minha ou do banco compartilhado (as de outros professores não aparecem). */
    private function buscar(int $id): array
    {
        $q = $this->questoes->find($id);
        if (! Escopo::podeUsar($q)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $q;
    }

    /** Só questões minhas (para editar, ativar/desativar e excluir). */
    private function buscarMinha(int $id): array
    {
        $q = $this->buscar($id);
        if (! Escopo::ehDono($q)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $q;
    }

    /** Extensão da imagem pelo conteúdo do arquivo, ou null se não for uma imagem permitida. */
    private function extensaoSegura(string $caminhoTemp): ?string
    {
        $info = @getimagesize($caminhoTemp);
        $tipos = [
            IMAGETYPE_PNG  => 'png',
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_GIF  => 'gif',
            IMAGETYPE_WEBP => 'webp',
        ];

        return ($info !== false && isset($tipos[$info[2]])) ? $tipos[$info[2]] : null;
    }

    private function apagarImagem(?string $caminho): void
    {
        // Só apaga arquivos dentro da pasta de imagens do quiz
        if ($caminho && str_starts_with($caminho, self::PASTA_IMAGENS) && is_file(FCPATH . $caminho)) {
            @unlink(FCPATH . $caminho);
        }
    }
}
