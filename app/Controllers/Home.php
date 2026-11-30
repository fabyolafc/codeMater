<?php

namespace App\Controllers;
//use DateTime;
class Home extends BaseController
{
    public function sessaoall()
    {
        //inicializar a sessão

        // inicializando a sessão
        $session = session();
        //so posso a essa área se estiber logado

        $email = $session->get('email');

        //se não está logado
        // e exibir uma mensagem informando que não está logado
        if ($email == null) {
            $session->setFlashdata('msgErro', 'Faça o login primeiro!');
            return redirect()->to(base_url('/'));
        } else {
            return "ok";
        }
    }

    public function index()
    {

        // função
        $session = session();

        // se houver alguma mensagem de erro, ela deve ser passada para a view
        $msgErro = $session->getFlashdata('msgErro');
        $email = $session->get('email');

        //se existia e-mail,já estava logado
        if ($email != null) {
            return redirect()->to(base_url('base'));
        }

        //Dados a serem enviados para a view
        $dadosView = [
            'msgErro'    => $msgErro,
            'msgSucesso' => $session->getFlashdata('msgSucesso'),
        ];

        //pagina de login
        return view('login/login', $dadosView);
    }

    public function login()
    {
        return $this->index();
    }

    public function base()
    {
        // Inicializar a sessão
        $session = session();

        // Verificar se está logado
        $email = $session->get('email');

        if ($email == null) {
            $session->setFlashdata('msgErro', 'Faça o login primeiro!');
            return redirect()->to(base_url('/'));
        }

        return view('base');
    }

    // Conteúdo
    public function curso()
    {
        $log = $this->sessaoall();

        if ($log == 'ok')
            return view('conteudo/curso');
        else
            return $log;
    }
    // Fim Conteúdo

    // Quiz
    // Quiz: ver app/Controllers/Quiz.php


    // Atividades: ver app/Controllers/Atividades.php

    // Compilador: ver app/Controllers/Compilador.php

    // Fim Compilador

    // Material
    public function material()
    {
        $log = $this->sessaoall();

        $materialModel = new \App\Models\MaterialModel();
        $material = $materialModel->getMaterial();

        $dadosView = [
            'material' => $material
        ];

        if ($log == 'ok')
            return view('/material_complementar/material', $dadosView);
        else
            return $log;
    }

    public function inserirMaterial()
    {
        $log = $this->sessaoall();

        $nome_material = $this->request->getPost('nome_material');
        $link_material = $this->request->getPost('link_material');

        $dados = [
            'nome_material' => $nome_material,
            'link_material' => $link_material
        ];

        $materialModel = model('MaterialModel');

        $materialModel->insert($dados);

        if ($log == 'ok')
            return redirect()->to(base_url('/material_complementar/material'));
        else
            return $log;
    }

    public function verMaterial()
    {
        $log = $this->sessaoall();

        if ($log == 'ok') {

            $materialModel = new \App\Models\MaterialModel();
            $material = $materialModel->getMaterial();

            $dadosView = [
                'material' => $material
            ];

            return view('/material_complementar/vermaterial', $dadosView);
        } else {

            return $log;
        }
    }

    public function excluirMaterial()
    {
        $log = $this->sessaoall();

        $id = $this->request->getPost('id');

        $materialModel = model('MaterialModel');

        $materialModel->delete($id);


        if ($log == 'ok')
            return redirect()->to(base_url('/material_complementar/vermaterial'));
        else
            return $log;
    }

    public function editarMaterial($id)
    {

        $log = $this->sessaoall();

        $materialModel = model('MaterialModel');

        $material = $materialModel->find($id);

        if ($material == null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        } else {

            $dados = [
                'material' => $material
            ];

            if ($log == 'ok')
                return view('/material_complementar/editarMaterial', $dados);
            else
                return $log;
        }
    }

    public function alterarMaterial($id)
    {
        $log = $this->sessaoall();

        $nome_material = $this->request->getPost('nome_material');
        $link_material = $this->request->getPost('link_material');

        $dados = [
            'nome_material' => $nome_material,
            'link_material' => $link_material
        ];

        //$clienteModel = new \App\Models\ClienteModel();
        $materialModel = model('MaterialModel');

        $materialModel->update($id, $dados);

        if ($log == 'ok')
            return redirect()->to(base_url('/material_complementar/vermaterial'));
        else
            return $log;
    }
    // Fim Material




}




































//     public function cadcontasapagar()
//     {
//         $log = $this->sessaoall();

//         //Listar fornecedor
//         $fornecedorModel = new \App\Models\FornecedorModel();

//         $listfornecedorcontaspagar = $fornecedorModel->getFornecedor();

//         //Lista caixa/banco
//         $bancoModel = new \App\Models\BancoModel();

//         $listcaixabancocontaspagar = $bancoModel->getBanco();

//         //Lista planno de contas
//         $planoModel = new \App\Models\PlanoModel();

//         $listplanodecontascontaspagar = $planoModel->getPlano();


//         $dadosView = [
//             'listfornecedorcontaspagar' => $listfornecedorcontaspagar,
//             'listcaixabancocontaspagar' => $listcaixabancocontaspagar,
//             'listplanodecontascontaspagar' => $listplanodecontascontaspagar
//         ];



//         if ($log == 'ok')
//             return view('/financeiro/cadcontasapagar', $dadosView);
//         else
//             return $log;
//     }

//     public function cadcontasareceber()
//     {
//         $log = $this->sessaoall();

//         //Listar cliente
//         $clienteModel = new \App\Models\ClienteModel();
        
//         $listclientecontaspagar = $clienteModel->getClientes();

//         //Lista caixa/banco
//         $bancoModel = new \App\Models\BancoModel();

//         $listcaixabancocontaspagar = $bancoModel->getBanco();

//         //Lista planno de contas
//         $planoModel = new \App\Models\PlanoModel();

//         $listplanodecontascontaspagar = $planoModel->getPlano();


//         $dadosView = [
//             'listclientecontaspagar' => $listclientecontaspagar,
//             'listcaixabancocontaspagar' => $listcaixabancocontaspagar,
//             'listplanodecontascontaspagar' => $listplanodecontascontaspagar
//         ];

//         if ($log == 'ok')
//             return view('financeiro/cadcontasareceber', $dadosView);
//         else
//             return $log;
//     }

//     public function cadmovimentocaixa()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok')
//             return view('financeiro/cadmovimentocaixa');
//         else
//             return $log;
//     }

//     public function cliente()
//     {

//         $log = $this->sessaoall();

//         if ($log == 'ok')
//             return view('cadastro/cliente');
//         else
//             return $log;
//     }

//     public function fornecedor()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok')
//             return view('cadastro/fornecedor');
//         else
//             return $log;
//     }

//     public function caixabanco()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok')
//             return view('cadastro/caixabanco');
//         else
//             return $log;
//     }

//     public function planodecontas()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok')
//             return view('cadastro/planodecontas');
//         else
//             return $log;
//     }

//     public function relcontaspagar()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok')
//             return view('relatorio/relcontaspagar');
//         else
//             return $log;
//     }

//     public function relcontasreceber()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok')
//             return view('relatorio/relcontasreceber');
//         else
//             return $log;
//     }

//     public function relextrato()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok')
//             return view('relatorio/relextrato');
//         else
//             return $log;
//     }


//     public function salvarcliente()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {


//             $nome = $this->request->getPost('nome');
//             $cnpjcpf = $this->request->getPost('cnpjcpf');
//             $email = $this->request->getPost('email');
//             $telefone = $this->request->getPost('telefone');
//             $rua = $this->request->getPost('rua');
//             $uf = $this->request->getPost('uf');
//             $cep = $this->request->getPost('cep');
//             $numero = $this->request->getPost('numero');
//             $sexo = $this->request->getPost('sexo');
//             $bairro = $this->request->getPost('bairro');
//             $cidade = $this->request->getPost('cidade');

//             $dados = [
//                 'cnpjcpf' => $cnpjcpf,
//                 'nome_cliente' => $nome,
//                 'rua' => $rua,
//                 'telefone' => $telefone,
//                 'email' => $email,
//                 'sexo' => $sexo,
//                 'bairro' => $bairro,
//                 'cidade' => $cidade,
//                 'uf' => $uf,
//                 'cep' => $cep,
//                 'numero' => $numero


//             ];



//             $clienteModel = new \App\Models\ClienteModel();
//             //$clienteModel
//             $clienteModel->insert($dados);

//             return redirect()->to(base_url('/cadastro/cliente'));
//         } else {

//             return $log;
//         }
//     }

//     public function viewclientes()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {

//             $clienteModel = new \App\Models\ClienteModel();
//             $cliente = $clienteModel->getClientes();

//             $dadosView = [
//                 'cliente' => $cliente
//             ];

//             return view('cadastro/viewclientes', $dadosView);
//         } else {

//             return $log;
//         }
//     }


//     public function excluircliente()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {


//             $id = $this->request->getPost('id');
//             $clienteModel = model('ClienteModel');
//             $clienteModel->delete($id);

//             return redirect()->to(base_url('cadastro/viewclientes'));
//         } else {
//             return $log;
//         }
//     }

//     // função de fabiola 
//     public function vizaltclientes($id)
//     {

//         $log = $this->sessaoall();

//         if ($log == 'ok') {


//             $clienteModel = model('ClienteModel');

//             $cliente = $clienteModel->find($id);


//             if ($cliente == null) {
//                 throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//             } else {

//                 $dados = [
//                     'cliente' => $cliente
//                 ];

//                 /*$clienteModel->update($id, $dados);*/

//                 return view('cadastro/vizaltclientes', $dados);
//             }
//         } else
//             return $log;
//     }


//     public function atualizarcliente($id)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {

//             $nome = $this->request->getPost('nome');
//             $cnpjcpf = $this->request->getPost('cnpjcpf');
//             $email = $this->request->getPost('email');
//             $telefone = $this->request->getPost('telefone');
//             $rua = $this->request->getPost('rua');
//             $uf = $this->request->getPost('uf');
//             $cep = $this->request->getPost('cep');
//             $numero = $this->request->getPost('numero');
//             $sexo = $this->request->getPost('sexo');
//             $bairro = $this->request->getPost('bairro');
//             $cidade = $this->request->getPost('cidade');

//             $dados = [
//                 'cnpjcpf' => $cnpjcpf,
//                 'nome_cliente' => $nome,
//                 'rua' => $rua,
//                 'telefone' => $telefone,
//                 'email' => $email,
//                 'sexo' => $sexo,
//                 'bairro' => $bairro,
//                 'cidade' => $cidade,
//                 'uf' => $uf,
//                 'cep' => $cep,
//                 'numero' => $numero


//             ];


//             //$clienteModel = new \App\Models\ClienteModel();
//             $clienteModel = model('ClienteModel');

//             $clienteModel->update($id, $dados);

//             return redirect()->to(base_url('/cadastro/viewclientes'));
//         } else
//             return $log;
//     }

//     public function salvarfornecedor()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {


//             $nome_fornecedor = $this->request->getPost('nome_fornecedor');
//             $cnpjcpf = $this->request->getPost('cnpjcpf');
//             $email = $this->request->getPost('email');
//             $telefone = $this->request->getPost('telefone');
//             $rua = $this->request->getPost('rua');
//             $uf = $this->request->getPost('uf');
//             $cep = $this->request->getPost('cep');
//             $numero = $this->request->getPost('numero');
//             $sexo = $this->request->getPost('sexo');
//             $bairro = $this->request->getPost('bairro');
//             $cidade = $this->request->getPost('cidade');

//             $dados = [
//                 'cnpjcpf' => $cnpjcpf,
//                 'nome_fornecedor' => $nome_fornecedor,
//                 'rua' => $rua,
//                 'telefone' => $telefone,
//                 'email' => $email,
//                 'sexo' => $sexo,
//                 'bairro' => $bairro,
//                 'cidade' => $cidade,
//                 'uf' => $uf,
//                 'cep' => $cep,
//                 'numero' => $numero


//             ];

//             $fornecedorModel = new \App\Models\FornecedorModel();
//             $fornecedorModel->insert($dados);

//             return redirect()->to(base_url('/cadastro/fornecedor'));
//         } else {
//             return $log;
//         }
//     }

//     public function listarfornecedor()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {



//             $fornecedorModel = new \App\Models\FornecedorModel();

//             $listarfornecedor = $fornecedorModel->getFornecedor();

//             $dadosView = [
//                 'listarfornecedor' => $listarfornecedor
//             ];

//             return view('/cadastro/listarfornecedor', $dadosView);
//         } else
//             return $log;
//     }

//     public function excluirfornecedor()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {


//             $id = $this->request->getPost('id');

//             $fornecedorModel = model('FornecedorModel');

//             $fornecedorModel->delete($id);

//             return redirect()->to(base_url('cadastro/listarfornecedor'));
//         } else
//             return $log;
//     }

//     public function editarfornecedor($id)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {



//             $fornecedorModel = model('FornecedorModel');

//             $fornecedor = $fornecedorModel->find($id);


//             if ($fornecedor == null) {
//                 throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//             } else {

//                 $dados = [
//                     'fornecedor' => $fornecedor
//                 ];

//                 return view('/cadastro/editarfornecedor', $dados);
//             }
//         } else
//             return $log;
//     }

//     public function alterarfornecedor($id)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {


//             $nome_fornecedor = $this->request->getPost('nome_fornecedor');
//             $cnpjcpf = $this->request->getPost('cnpjcpf');
//             $email = $this->request->getPost('email');
//             $telefone = $this->request->getPost('telefone');
//             $rua = $this->request->getPost('rua');
//             $uf = $this->request->getPost('uf');
//             $cep = $this->request->getPost('cep');
//             $numero = $this->request->getPost('numero');
//             $sexo = $this->request->getPost('sexo');
//             $bairro = $this->request->getPost('bairro');
//             $cidade = $this->request->getPost('cidade');

//             $dados = [
//                 'cnpjcpf' => $cnpjcpf,
//                 'nome_fornecedor' => $nome_fornecedor,
//                 'rua' => $rua,
//                 'telefone' => $telefone,
//                 'email' => $email,
//                 'sexo' => $sexo,
//                 'bairro' => $bairro,
//                 'cidade' => $cidade,
//                 'uf' => $uf,
//                 'cep' => $cep,
//                 'numero' => $numero


//             ];


//             $fornecedorModel = model('FornecedorModel');

//             $fornecedorModel->update($id, $dados);

//             return redirect()->to(base_url('/cadastro/listarfornecedor'));
//         } else
//             return $log;
//     }
    




//     public function base()
//     {
//         // Inicializar a sessão
//         $session = session();
    
//         // Verificar se está logado
//         $email = $session->get('email');
    
//         if ($email == null) {
//             $session->setFlashdata('msgErro', 'Faça o login primeiro!');
//             return redirect()->to(base_url('/'));
//         }
    
//         // Obter os valores totais por mês dos títulos a pagar nos últimos três meses
//         $contasPagarModel = new \App\Models\ContasPagarModel();
//         $valoresPorMesVencimento = $contasPagarModel->valoresTotaisUltimosSeisMeses();
//         $valoresPorMesEmissao = $contasPagarModel->valoresTotaisUltimosSeisMesesDataEmissao();
    
//         // Adicionando as duas funções do ContasReceberModel
//         $contasReceberModel = new \App\Models\ContasReceberModel();
//         $valoresPorMesEmitidos = $contasReceberModel->valoresTotaisUltimosSeisMesesEmitidos();
//         $valoresPorMesVencidos = $contasReceberModel->valoresTotaisUltimosSeisMesesVencidos();
    
//         // Dados a serem enviados para a view
//         $dadosView = [
//             'valoresPorMesVencimento' => $valoresPorMesVencimento,
//             'valoresPorMesEmissao' => $valoresPorMesEmissao,
//             'valoresPorMesEmitidos' => $valoresPorMesEmitidos, // Adicionando os valores totais por mês emitidos
//             'valoresPorMesVencidos' => $valoresPorMesVencidos // Adicionando os valores totais por mês vencidos
//         ];
    
//         return view('base', $dadosView);
//     }
    
    
    

//     //Funções de Bárbara
//     public function salvarbanco()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $codigo = $this->request->getPost('codigo');
//             $numero = $this->request->getPost('numero');
//             $agencia = $this->request->getPost('agencia');
//             $caixabanco = $this->request->getPost('caixabanco');
//             $conta = $this->request->getPost('conta');
//             $saldo_inicial = $this->request->getPost('saldo_inicial');
//             $uf = $this->request->getPost('uf');

//             $dadosB = [
//                 'codigo' => $codigo,
//                 'numero' => $numero,
//                 'agencia' => $agencia,
//                 'caixabanco' => $caixabanco,
//                 'conta' => $conta,
//                 'saldo_inicial' => $saldo_inicial,
//                 'uf' => $uf
//             ];

//             $bancoModel = new \App\Models\BancoModel();
//             $bancoModel->insert($dadosB);

//             return redirect()->to(base_url('/cadastro/caixabanco'));
//         } else
//             return $log;
//     }

//     public function atualizarbanco($idbanco)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $codigo = $this->request->getPost('codigo');
//             $numero = $this->request->getPost('numero');
//             $agencia = $this->request->getPost('agencia');
//             $caixabanco = $this->request->getPost('caixabanco');
//             $conta = $this->request->getPost('conta');
//             $saldo_inicial = $this->request->getPost('saldo_inicial');
//             $uf = $this->request->getPost('uf');

//             $dadosB = [
//                 'codigo' => $codigo,
//                 'numero' => $numero,
//                 'agencia' => $agencia,
//                 'caixabanco' => $caixabanco,
//                 'conta' => $conta,
//                 'saldo_inicial' => $saldo_inicial,
//                 'uf' => $uf
//             ];


//             //$bancoModel = new \App\Models\BancoModel();
//             $bancoModel = model('BancoModel');
//             $bancoModel->update($idbanco, $dadosB);

//             return redirect()->to(base_url('/cadastro/listarcaixabanco'));
//         } else
//             return $log;
//     }

//     public function alterarbanco($id)
//     {

//         $log = $this->sessaoall();

//         if ($log == 'ok') {

//             $bancoModel = model('BancoModel');
//             $listarcaixabanco = $bancoModel->find($id);

//             if ($listarcaixabanco == null) {
//                 throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//             } else {

//                 $dados = [
//                     'listarcaixabanco' => $listarcaixabanco
//                 ];

//                 //$bancoModel->update($id, $dados);

//                 return view('cadastro/alterarbanco', $dados);
//             }
//         } else
//             return $log;
//     }

//     public function listarcaixabanco()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $bancoModel = new \App\Models\BancoModel();

//             $listarcaixabanco = $bancoModel->getBanco();

//             $dadosView = [
//                 'listarcaixabanco' => $listarcaixabanco
//             ];

//             return view('/cadastro/listarcaixabanco', $dadosView);
//         } else
//             return $log;
//     }

//     public function excluirbanco()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $id = $this->request->getPost('idbanco');
//             $bancoModel = model('BancoModel');
//             $bancoModel->delete($id);

//             return redirect()->to(base_url('cadastro/listarcaixabanco'));
//         } else
//             return $log;
//     }

//     //Funções do Plano de Contas
//     public function salvarplano()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $codigo = $this->request->getPost('codigo');
//             $descricao = $this->request->getPost('descricao');
//             $tipo_titulo = $this->request->getPost('tipo_titulo');
//             $classificacao = $this->request->getPost('classificacao');

//             $dadosP = [
//                 'codigo' => $codigo,
//                 'descricao' => $descricao,
//                 'tipo_titulo' => $tipo_titulo,
//                 'classificacao' => $classificacao
//             ];

//             $planoModel = new \App\Models\PlanoModel();
//             $planoModel->insert($dadosP);

//             return redirect()->to(base_url('/cadastro/planodecontas'));
//         } else
//             return $log;
//     }

//     public function atualizarplano($idplano)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $codigo = $this->request->getPost('codigo');
//             $descricao = $this->request->getPost('descricao');
//             $tipo_titulo = $this->request->getPost('tipo_titulo');
//             $classificacao = $this->request->getPost('classificacao');

//             $dadosP = [
//                 'codigo' => $codigo,
//                 'descricao' => $descricao,
//                 'tipo_titulo' => $tipo_titulo,
//                 'classificacao' => $classificacao
//             ];

//             //$bancoModel = new \App\Models\BancoModel();
//             $planoModel = model('PlanoModel');
//             $planoModel->update($idplano, $dadosP);

//             return redirect()->to(base_url('/cadastro/listarplanodecontas'));
//         } else
//             return $log;
//     }

//     public function alterarplano($id)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {

//             $planoModel = model('PlanoModel');
//             $listarplanodecontas = $planoModel->find($id);

//             if ($listarplanodecontas == null) {
//                 throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//             } else {

//                 $dados = [
//                     'listarplanodecontas' => $listarplanodecontas
//                 ];

//                 return view('cadastro/alterarplano', $dados);
//             }
//         } else
//             return $log;
//     }

//     public function listarplanodecontas()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $planoModel = new \App\Models\PlanoModel();

//             $listarplanodecontas = $planoModel->getPlano();

//             $dadosView = [
//                 'listarplanodecontas' => $listarplanodecontas
//             ];

//             return view('/cadastro/listarplanodecontas', $dadosView);
//         } else
//             return $log;
//     }

//     public function excluirplano()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $id = $this->request->getPost('idplano');
//             $planoModel = model('PlanoModel');
//             $planoModel->where('id_plano', $id)->delete();

//             return redirect()->to(base_url('cadastro/listarplanodecontas'));
//         } else
//             return $log;
//     }
//     //Fim das funções de Bárbara

//     public function salvarcontaspagar()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $nfe = $this->request->getPost('nfe');
//             $data_emissao = $this->request->getPost('data_emissao');
//             $data_venc = $this->request->getPost('data_venc');
//             $cod_fornecedor = $this->request->getPost('cod_fornecedor');
//             $id_fornecedor = $this->request->getPost('id_fornecedor');
//             $valor_bruto = $this->request->getPost('valor_bruto');
//             $id_plano = $this->request->getPost('id_plano');
//             $id_banco = $this->request->getPost('id_banco');
//             $cod_barras = $this->request->getPost('cod_barras');
//             $historico = $this->request->getPost('historico');

//             /* Formatar a data usando a classe DateTime
//             $data_emissao_formatada = (new DateTime($data_emissao))->format('Y-m-d H:i:s');*/
            
//             $dados = [
//                 'nfe' => $nfe,
//                 'data_emissao' => $data_emissao,
//                 'data_venc' => $data_venc,
//                 'cod_fornecedor' => $cod_fornecedor,
//                 'id_fornecedor' => $id_fornecedor,
//                 'valor_bruto' => $valor_bruto,
//                 'id_plano' => $id_plano,
//                 'id_banco' => $id_banco,
//                 'cod_barras' => $cod_barras,
//                 'historico' => $historico
//             ];
      

//             $contasPagarModel = new \App\Models\ContasPagarModel();
//             $contasPagarModel->insert($dados);

//             return redirect()->to(base_url('/financeiro/cadcontasapagar'));
//         } else
//             return $log;
//     }
    
    

//     public function listarcontaspagar()
//     {

//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $contasPagarModel = new \App\Models\ContasPagarModel();

//             $listarcontaspagar = $contasPagarModel->getContasPagar();

//             $dadosView = [
//                 'listarcontaspagar' => $listarcontaspagar
//             ];

//             return view('/financeiro/listarcontaspagar', $dadosView);
//         } else
//             return $log;
//     }

//     public function excluircontaspagar()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $id = $this->request->getPost('id');

//             $contasPagarModel = model('ContasPagarModel');

//             $contasPagarModel->delete($id);

//             return redirect()->to(base_url('financeiro/listarcontaspagar'));
//         } else
//             return $log;
//     }

//     public function editarcontaspagar($id)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {

//             $contasPagarModel = model('ContasPagarModel');

//             $contaspagar = $contasPagarModel->find($id);


//             //Model fornecedor
//             $fornecedorModel = model('FornecedorModel');
//             $fornecedor = $fornecedorModel->find($id);

//             //Listar do fornecedor
//             $fornecedorModel = new \App\Models\FornecedorModel();
//             $listfornecedorcontaspagar = $fornecedorModel->getFornecedor();


//             //Model caixa/banco
//             $bancoModel = model('BancoModel');
//             $caixa_banco = $bancoModel->find($id);
    
//             //Lista caixa/banco
//             $bancoModel = new \App\Models\BancoModel();
//             $listcaixabancocontaspagar = $bancoModel->getBanco();


//             //Model plano de contas
//             $planoModel = model('PlanoModel');
//             $plano_contas = $planoModel->find($id);

//             //Lista planno de contas
//             $planoModel = new \App\Models\PlanoModel();
//             $listplanodecontascontaspagar = $planoModel->getPlano();
    

//             if ($contaspagar == null) {
//                 throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//             } else {

//                 $dados = [
//                     'contaspagar' => $contaspagar,
//                     'fornecedor' => $fornecedor,
//                     'listfornecedorcontaspagar' => $listfornecedorcontaspagar,
//                     'caixa_banco' => $caixa_banco,
//                     'listcaixabancocontaspagar' => $listcaixabancocontaspagar,
//                     'plano_contas' => $plano_contas,
//                     'listplanodecontascontaspagar' => $listplanodecontascontaspagar
//                 ];

                
//                 return view('financeiro/editarcontaspagar', $dados);
//             }
//         } else
//             return $log;
//     }

//     public function alterarcontaspagar($id)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $nfe = $this->request->getPost('nfe');
//             $data_emissao = $this->request->getPost('data_emissao');
//             $data_venc = $this->request->getPost('data_venc');
//             $cod_fornecedor = $this->request->getPost('cod_fornecedor');
//             $id_fornecedor = $this->request->getPost('id_fornecedor');
//             $valor_bruto = $this->request->getPost('valor_bruto');
//             $id_plano = $this->request->getPost('id_plano');
//             $id_banco = $this->request->getPost('id_banco');
//             $cod_barras = $this->request->getPost('cod_barras');
//             $historico = $this->request->getPost('historico');


//             $dados = [
//                 'nfe' => $nfe,
//                 'data_emissao' => $data_emissao,
//                 'data_venc' => $data_venc,
//                 'cod_fornecedor' => $cod_fornecedor,
//                 'id_fornecedor' => $id_fornecedor,
//                 'valor_bruto' => $valor_bruto,
//                 'id_plano' => $id_plano,
//                 'id_banco' => $id_banco,
//                 'cod_barras' => $cod_barras,
//                 'historico' => $historico
//             ];


//             $contasPagarModel = model('ContasPagarModel');

//             $contasPagarModel->update($id, $dados);

//             return redirect()->to(base_url('/financeiro/listarcontaspagar'));
//         } else
//             return $log;
//     }




//     public function salvarcontasreceber()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $nfe = $this->request->getPost('nfe');
//             $data_emissao = $this->request->getPost('data_emissao');
//             $data_venc = $this->request->getPost('data_venc');
//             $cod_cliente = $this->request->getPost('cod_cliente');
//             $id_cliente = $this->request->getPost('id_cliente');
//             $valor_bruto = $this->request->getPost('valor_bruto');
//             $id_plano = $this->request->getPost('id_plano');
//             $id_banco = $this->request->getPost('id_banco');
//             $cod_barras = $this->request->getPost('cod_barras');
//             $historico = $this->request->getPost('historico');

//             /* Formatar a data usando a classe DateTime
//             $data_emissao_formatada = (new DateTime($data_emissao))->format('Y-m-d H:i:s');*/
            
//             $dados = [
//                 'nfe' => $nfe,
//                 'data_emissao' => $data_emissao,
//                 'data_venc' => $data_venc,
//                 'cod_cliente' => $cod_cliente,
//                 'id_cliente' => $id_cliente,
//                 'valor_bruto' => $valor_bruto,
//                 'id_plano' => $id_plano,
//                 'id_banco' => $id_banco,
//                 'cod_barras' => $cod_barras,
//                 'historico' => $historico
//             ];
      

//             $contasReceberModel = new \App\Models\ContasReceberModel();
//             $contasReceberModel->insert($dados);

//             return redirect()->to(base_url('/financeiro/cadcontasareceber'));
//         } else
//             return $log;
//     }

//     public function listarcontasreceber()
//     {

//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $contasReceberModel = new \App\Models\ContasReceberModel();

//             $listarcontasreceber = $contasReceberModel->getContasReceber();

//             $dadosView = [
//                 'listarcontasreceber' => $listarcontasreceber
//             ];

//             return view('/financeiro/listarcontasreceber', $dadosView);
//         } else
//             return $log;
//     }

//     public function excluircontasreceber()
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $id = $this->request->getPost('id');

//             $contasReceberModel = model('ContasReceberModel');

//             $contasReceberModel->delete($id);

//             return redirect()->to(base_url('financeiro/listarcontasreceber'));
//         } else
//             return $log;
//     }

//     public function editarcontasreceber($id)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {

//             $contasReceberModel = model('ContasReceberModel');

//             $contasreceber = $contasReceberModel->find($id);


//             //Model cliente
//             $clienteModel = model('ClienteModel');
//             $cliente = $clienteModel->find($id);

//             //Listar cliente
//             $clienteModel = new \App\Models\ClienteModel();
//             $listclientecontaspagar = $clienteModel->getClientes();


//             //Model caixa/banco
//             $bancoModel = model('BancoModel');
//             $caixa_banco = $bancoModel->find($id);
    
//             //Lista caixa/banco
//             $bancoModel = new \App\Models\BancoModel();
//             $listcaixabancocontaspagar = $bancoModel->getBanco();


//             //Model plano de contas
//             $planoModel = model('PlanoModel');
//             $plano_contas = $planoModel->find($id);

//             //Lista planno de contas
//             $planoModel = new \App\Models\PlanoModel();
//             $listplanodecontascontaspagar = $planoModel->getPlano();
    

//             if ($contasreceber == null) {
//                 throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//             } else {

//                 $dados = [
//                     'contasreceber' => $contasreceber,
//                     'cliente' => $cliente,
//                     'listclientecontaspagar' => $listclientecontaspagar,
//                     'caixa_banco' => $caixa_banco,
//                     'listcaixabancocontaspagar' => $listcaixabancocontaspagar,
//                     'plano_contas' => $plano_contas,
//                     'listplanodecontascontaspagar' => $listplanodecontascontaspagar
//                 ];

                
//                 return view('financeiro/editarcontasreceber', $dados);
//             }
//         } else
//             return $log;
//     }

//     public function alterarcontasreceber($id)
//     {
//         $log = $this->sessaoall();

//         if ($log == 'ok') {
//             $nfe = $this->request->getPost('nfe');
//             $data_emissao = $this->request->getPost('data_emissao');
//             $data_venc = $this->request->getPost('data_venc');
//             $cod_cliente = $this->request->getPost('cod_cliente');
//             $id_cliente = $this->request->getPost('id_cliente');
//             $valor_bruto = $this->request->getPost('valor_bruto');
//             $id_plano = $this->request->getPost('id_plano');
//             $id_banco = $this->request->getPost('id_banco');
//             $cod_barras = $this->request->getPost('cod_barras');
//             $historico = $this->request->getPost('historico');


//             $dados = [
//                 'nfe' => $nfe,
//                 'data_emissao' => $data_emissao,
//                 'data_venc' => $data_venc,
//                 'cod_cliente' => $cod_cliente,
//                 'id_cliente' => $id_cliente,
//                 'valor_bruto' => $valor_bruto,
//                 'id_plano' => $id_plano,
//                 'id_banco' => $id_banco,
//                 'cod_barras' => $cod_barras,
//                 'historico' => $historico
//             ];


//             $contasReceberModel = model('ContasReceberModel');

//             $contasReceberModel->update($id, $dados);

//             return redirect()->to(base_url('/financeiro/listarcontasreceber'));
//         } else
//             return $log;
//     }




//     public function login()
//     {
//         return $this->index();
//     }
// }
