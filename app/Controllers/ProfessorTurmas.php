<?php

namespace App\Controllers;

use App\Libraries\Escopo;
use App\Models\TurmaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Turmas do professor: criar, renomear, trocar código, ver e remover alunos.
 * Rotas protegidas pelo filtro 'auth:professor'.
 */
class ProfessorTurmas extends BaseController
{
    private TurmaModel $turmas;

    public function __construct()
    {
        $this->turmas = model(TurmaModel::class);
    }

    public function index()
    {
        return view('professor/turmas_lista', [
            'turmas' => $this->turmas->doProfessor(Escopo::idUsuario()),
        ]);
    }

    public function criar()
    {
        $nome = trim((string) $this->request->getPost('nome'));
        if ($nome === '' || mb_strlen($nome) > 100) {
            return redirect()->to(base_url('professor/turmas'))
                ->with('erro', 'Informe o nome da turma (até 100 caracteres).');
        }

        $db = db_connect();
        $db->transStart();
        $id = (int) $this->turmas->insert([
            'nome'         => $nome,
            'codigo'       => $this->turmas->novoCodigo(),
            'id_professor' => Escopo::idUsuario(),
        ]);

        // Já inclui o conteúdo do banco compartilhado, para não começar do zero
        if ($this->request->getPost('incluir_padrao')) {
            $db->query('INSERT INTO quiz_questao_turma (id_questao, id_turma)
                        SELECT id_questao, ? FROM quiz_questao WHERE id_professor IS NULL AND ativo = 1', [$id]);
            $db->query('INSERT INTO atividade_turma (id_questao, id_turma)
                        SELECT id_questao, ? FROM atividade_questao WHERE id_professor IS NULL AND ativo = 1', [$id]);
        }
        $db->transComplete();

        return redirect()->to(base_url('professor/turmas/' . $id))
            ->with('sucesso', 'Turma criada! Passe o código abaixo para os seus alunos.');
    }

    public function ver(int $id)
    {
        $turma = $this->buscar($id);
        $db    = db_connect();

        $alunos = $db->table('usuario')
            ->select('id_usuario, primeiro_nome, ultimo_nome, email')
            ->where('id_turma', $id)
            ->orderBy('primeiro_nome')->orderBy('ultimo_nome')
            ->get()->getResultArray();

        return view('professor/turma_ver', [
            'turma'          => $turma,
            'alunos'         => $alunos,
            'numQuestoes'    => $db->table('quiz_questao_turma')->where('id_turma', $id)->countAllResults(),
            'numAtividades'  => $db->table('atividade_turma')->where('id_turma', $id)->countAllResults(),
        ]);
    }

    public function renomear(int $id)
    {
        $this->buscar($id);
        $nome = trim((string) $this->request->getPost('nome'));
        if ($nome === '' || mb_strlen($nome) > 100) {
            return redirect()->to(base_url('professor/turmas/' . $id))->with('erro', 'Nome inválido.');
        }
        $this->turmas->update($id, ['nome' => $nome]);

        return redirect()->to(base_url('professor/turmas/' . $id))->with('sucesso', 'Nome atualizado.');
    }

    /** Gera outro código (ex.: o antigo vazou). Quem já está na turma continua nela. */
    public function novoCodigo(int $id)
    {
        $this->buscar($id);
        $this->turmas->update($id, ['codigo' => $this->turmas->novoCodigo()]);

        return redirect()->to(base_url('professor/turmas/' . $id))
            ->with('sucesso', 'Novo código gerado. O código antigo não funciona mais.');
    }

    public function removerAluno(int $id, int $idAluno)
    {
        $this->buscar($id);
        db_connect()->table('usuario')
            ->where(['id_usuario' => $idAluno, 'id_turma' => $id])
            ->update(['id_turma' => null]);

        return redirect()->to(base_url('professor/turmas/' . $id))->with('sucesso', 'Aluno removido da turma.');
    }

    public function excluir(int $id)
    {
        $turma = $this->buscar($id);
        // Alunos ficam sem turma (ON DELETE SET NULL); vínculos de conteúdo saem junto
        $this->turmas->delete($id);

        return redirect()->to(base_url('professor/turmas'))
            ->with('sucesso', 'Turma "' . $turma['nome'] . '" excluída. Os alunos dela ficaram sem turma.');
    }

    private function buscar(int $id): array
    {
        $turma = $this->turmas->where('id_professor', Escopo::idUsuario())->find($id);
        if ($turma === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $turma;
    }
}
