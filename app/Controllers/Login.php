<?php

namespace App\Controllers;

class Login extends BaseController
{





    public function dadoslogin2 () {
        //inicializar a sessão
        $session=session();
        //faz o login
        $email =$this->request->getPost('email');
        $senha =$this->request->getPost('senha');
    
        //verificar se os dados estão ok
        if($email =='fabyola@gmail.com' &&
        $senha == '1234'){

            //gravas os dados na sessão
            $dadosSessao=[
                'email'=> 'fabyola@gmail.com',
                'nome'=> 'fabyola'
            
            ];
            $session->set($dadosSessao);
         // redicioncionar para area restrita 
         return redirect()->to(base_url('/base'));

        }else{
            //redicionar para a tela de login, informando que houve um erro
            $session->setFlashdata('msgErro','Usuário ou senha inválidos!');
            return redirect()->to(base_url('/'));
            
        }

      
    }

    public function dadoslogin()
    {
        // Inicializar a sessão
        $session = session();

        // Faz o login
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        // Carregar o model de usuário

        $UserModel = new \App\Models\UserModel();

        // Verificar os dados de login no banco de dados
        $user = $UserModel->verificarLogin($email, $senha);

        if ($user) {
            // Gravar os dados na sessão
            $dadosSessao = [
                'id_usuario' => (int) $user['id_usuario'],
                'email'      => $user['email'],
                'nome'       => $user['primeiro_nome'] . ' ' . $user['ultimo_nome'],
                'perfil'     => $user['perfil'] ?? 'aluno',
            ];
            // Novo ID de sessão a cada login (evita reaproveitar a sessão de outra pessoa)
            $session->regenerate(true);
            $session->set($dadosSessao);

            // Redirecionar para a área restrita
            return redirect()->to(base_url('/base'));
        } else {
            // Redirecionar para a tela de login, informando que houve um erro
            $session->setFlashdata('msgErro', 'Usuário ou senha inválidos!');
            return redirect()->to(base_url('/'));
        }
    }





    




    public function logout(){
        //faz o logout
        $session = session();
        $session->remove(['email', 'nome', 'id_usuario', 'perfil']);
        //redirecionar para tela de login
        return redirect()->to(base_url('/'));
    }

    public function newuser(){

        // Abrir o cadastro estando logado: sai da conta atual primeiro
        if (session('email') !== null) {
            self::encerrarSessao();

            return redirect()->to(base_url('newuser'));
        }

        return view('login/newuser');
    }

    private static function encerrarSessao(): void
    {
        session()->remove(['email', 'nome', 'id_usuario', 'perfil']);
        session()->regenerate(true);
    }

    public function novousuario(){
        $regras = [
            'primeiro_nome' => ['label' => 'Primeiro nome', 'rules' => 'required|max_length[50]'],
            'ultimo_nome'   => ['label' => 'Último nome', 'rules' => 'required|max_length[50]'],
            'email_user'    => ['label' => 'E-mail', 'rules' => 'required|valid_email|max_length[50]|is_unique[usuario.email]'],
            'senha'         => ['label' => 'Senha', 'rules' => 'required|min_length[6]|max_length[20]'],
            'senha_conf'    => ['label' => 'Repetir senha', 'rules' => 'required|matches[senha]'],
            'perfil'        => ['label' => 'Tipo de conta', 'rules' => 'required|in_list[aluno,professor]'],
        ];
        $mensagens = [
            'email_user' => ['is_unique' => 'Já existe uma conta com este e-mail. Use "Esqueceu a senha?" se não lembrar a senha.'],
            'senha_conf' => ['matches' => 'As senhas digitadas não são iguais.'],
            'perfil'     => ['required' => 'Escolha se você é aluno ou professor.'],
        ];

        $erros = $this->validate($regras, $mensagens) ? [] : $this->validator->getErrors();

        $perfil = $this->request->getPost('perfil');

        // Código da turma (opcional, só para aluno)
        $idTurma = null;
        $codigo  = trim((string) $this->request->getPost('codigo_turma'));
        if ($perfil === 'aluno' && $codigo !== '') {
            $turma = model(\App\Models\TurmaModel::class)->porCodigo($codigo);
            if ($turma === null) {
                $erros['codigo_turma'] = 'Código da turma não encontrado. Confira com o professor ou deixe em branco para entrar depois.';
            } else {
                $idTurma = (int) $turma['id_turma'];
            }
        }

        if ($erros !== []) {
            return redirect()->to(base_url('newuser'))->withInput()->with('erros', $erros);
        }

        $UserModel = new \App\Models\UserModel();
        $UserModel->insert([
            'primeiro_nome' => trim($this->request->getPost('primeiro_nome')),
            'ultimo_nome'   => trim($this->request->getPost('ultimo_nome')),
            'email'         => trim($this->request->getPost('email_user')),
            'senha'         => $this->request->getPost('senha'),
            'perfil'        => $perfil,
            'id_turma'      => $idTurma,
            'token'         => '',
        ]);

        // Encerra qualquer sessão aberta antes (ex.: professor logado criando conta de aluno),
        // para a pessoa entrar com a conta nova e não continuar na anterior
        self::encerrarSessao();
        session()->setFlashdata('msgSucesso', 'Conta de ' . ($perfil === 'professor' ? 'professor' : 'aluno') . ' criada com sucesso! Faça o login.');

        return redirect()->to(base_url('/'));
    }

    

}