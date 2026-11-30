<?php

namespace App\Controllers;

use App\Libraries\Escopo;
use App\Models\TurmaModel;

/**
 * "Minha turma" do aluno: ver a turma atual e entrar em outra pelo código.
 * Rotas protegidas pelo filtro 'auth'.
 */
class Turma extends BaseController
{
    public function index()
    {
        if (Escopo::ehProfessor()) {
            return redirect()->to(base_url('professor/turmas'));
        }

        return view('turma/index', ['turma' => Escopo::turmaDoAluno()]);
    }

    public function entrar()
    {
        if (Escopo::ehProfessor()) {
            return redirect()->to(base_url('professor/turmas'));
        }

        $turma = model(TurmaModel::class)->porCodigo((string) $this->request->getPost('codigo'));
        if ($turma === null) {
            return redirect()->to(base_url('turma'))
                ->with('erro', 'Código não encontrado. Confira com o seu professor (são 6 letras e números).');
        }

        model('UserModel')->update(Escopo::idUsuario(), ['id_turma' => $turma['id_turma']]);

        return redirect()->to(base_url('turma'))->with('sucesso', 'Você entrou na turma ' . $turma['nome'] . '!');
    }
}
