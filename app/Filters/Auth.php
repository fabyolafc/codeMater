<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Exige usuário logado. Uso nas rotas:
 *   ['filter' => 'auth']            -> qualquer usuário logado
 *   ['filter' => 'auth:professor']  -> somente professor
 */
class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $email   = $session->get('email');

        if ($email === null) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)
                    ->setJSON(['erro' => 'Sessão expirada. Faça o login novamente.']);
            }
            $session->setFlashdata('msgErro', 'Faça o login primeiro!');

            return redirect()->to(base_url('/'));
        }

        // Confere a conta no banco a cada requisição: se o perfil mudou (ex.: professor
        // virou aluno) ou a conta foi apagada, vale na hora, sem esperar novo login.
        $model = model('UserModel');
        $user  = $session->get('id_usuario') !== null
            ? $model->find((int) $session->get('id_usuario'))
            : $model->where('email', $email)->first(); // sessões antigas, sem id
        if ($user === null) {
            $session->remove(['email', 'nome', 'id_usuario', 'perfil']);
            $session->setFlashdata('msgErro', 'Sua conta não foi encontrada. Faça o login novamente.');

            return redirect()->to(base_url('/'));
        }
        $session->set([
            'id_usuario' => (int) $user['id_usuario'],
            'perfil'     => $user['perfil'] ?? 'aluno',
        ]);

        if (! empty($arguments) && in_array('professor', $arguments, true)
            && $session->get('perfil') !== 'professor') {
            $session->setFlashdata('msgErro', 'Acesso permitido somente para professores.');

            return redirect()->to(base_url('base'));
        }

        // Páginas de aluno (fazer quiz, atividades, entrar em turma): professor vai para a área dele
        if (! empty($arguments) && in_array('aluno', $arguments, true)
            && $session->get('perfil') === 'professor') {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)->setJSON(['erro' => 'Disponível somente para alunos.']);
            }

            return redirect()->to(base_url('professor'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
