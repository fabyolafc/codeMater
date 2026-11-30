<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');

// Páginas comuns a aluno e professor - exigem login
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('base', 'Home::base');
    $routes->get('conteudo/curso', 'Home::curso');

    // Resultado do quiz: o aluno vê o seu; o professor vê o dos alunos das turmas dele
    $routes->get('quiz/resultado/(:num)', 'Quiz::resultado/$1');

    // Material complementar
    $routes->get('material_complementar/material', 'Home::material');
    $routes->post('inserirMaterial', 'Home::inserirMaterial');
    $routes->get('material_complementar/vermaterial', 'Home::verMaterial');
    $routes->post('excluirMaterial', 'Home::excluirMaterial');
    $routes->get('material_complementar/editarMaterial/(:num)', 'Home::editarMaterial/$1');
    $routes->post('alterarMaterial/(:num)', 'Home::alterarMaterial/$1');
});

// Somente aluno: fazer quiz, resolver atividades, compilador livre, entrar em turma
// (professor que abrir estes endereços vai para a Área do Professor)
$routes->group('', ['filter' => 'auth:aluno'], static function ($routes) {
    // Compilador livre: para o aluno testar códigos fora das atividades
    // (o "Executar" da tela de atividade também usa compilador/executar)
    $routes->get('testaAlgoritmo/compilador', 'Compilador::index');
    $routes->post('compilador/executar', 'Compilador::executar');

    $routes->get('atividades/quiz', 'Quiz::index');
    $routes->post('quiz/iniciar', 'Quiz::iniciar');
    $routes->get('quiz/jogar/(:num)', 'Quiz::jogar/$1');
    $routes->post('quiz/responder', 'Quiz::responder');
    $routes->post('quiz/finalizar', 'Quiz::finalizar');

    $routes->get('atividades/atividade', 'Atividades::index');
    $routes->get('atividades/atividade/(:num)', 'Atividades::resolver/$1');
    $routes->post('atividades/enviar/(:num)', 'Atividades::enviar/$1');

    $routes->get('turma', 'Turma::index');
    $routes->post('turma/entrar', 'Turma::entrar');
});
// Endereço antigo da lista de quiz: agora o histórico fica na tela do quiz
$routes->addRedirect('atividades/verquiz', 'atividades/quiz');

// Área do professor - exige login com perfil professor
$routes->group('professor', ['filter' => 'auth:professor'], static function ($routes) {
    $routes->get('/', 'Professor::index');
    $routes->get('aluno/(:num)', 'Professor::aluno/$1');

    $routes->get('turmas', 'ProfessorTurmas::index');
    $routes->post('turmas/criar', 'ProfessorTurmas::criar');
    $routes->get('turmas/(:num)', 'ProfessorTurmas::ver/$1');
    $routes->post('turmas/(:num)/renomear', 'ProfessorTurmas::renomear/$1');
    $routes->post('turmas/(:num)/novo-codigo', 'ProfessorTurmas::novoCodigo/$1');
    $routes->post('turmas/(:num)/remover/(:num)', 'ProfessorTurmas::removerAluno/$1/$2');
    $routes->post('turmas/(:num)/excluir', 'ProfessorTurmas::excluir/$1');
    $routes->post('quiz/copiar/(:num)', 'ProfessorQuiz::copiar/$1');
    $routes->post('atividades/copiar/(:num)', 'ProfessorAtividades::copiar/$1');

    $routes->get('quiz', 'ProfessorQuiz::index');
    $routes->get('quiz/nova', 'ProfessorQuiz::nova');
    $routes->get('quiz/editar/(:num)', 'ProfessorQuiz::editar/$1');
    $routes->post('quiz/salvar', 'ProfessorQuiz::salvar');
    $routes->post('quiz/salvar/(:num)', 'ProfessorQuiz::salvar/$1');
    $routes->post('quiz/alternar/(:num)', 'ProfessorQuiz::alternar/$1');
    $routes->post('quiz/excluir/(:num)', 'ProfessorQuiz::excluir/$1');

    $routes->get('atividades', 'ProfessorAtividades::index');
    $routes->get('atividades/nova', 'ProfessorAtividades::nova');
    $routes->get('atividades/editar/(:num)', 'ProfessorAtividades::editar/$1');
    $routes->post('atividades/salvar', 'ProfessorAtividades::salvar');
    $routes->post('atividades/salvar/(:num)', 'ProfessorAtividades::salvar/$1');
    $routes->post('atividades/validar', 'ProfessorAtividades::validar');
    $routes->post('atividades/alternar/(:num)', 'ProfessorAtividades::alternar/$1');
    $routes->post('atividades/excluir/(:num)', 'ProfessorAtividades::excluir/$1');
});

// Endereço antigo da lista de atividades enviadas
$routes->addRedirect('atividades/veratividade', 'atividades/atividade');





// $routes->get('/financeiro/cadcontasapagar', 'Home::cadcontasapagar');
// $routes->get('/financeiro/cadcontasareceber', 'Home::cadcontasareceber');
// $routes->get('/financeiro/cadmovimentocaixa', 'Home::cadmovimentocaixa');
// $routes->get('/cadastro/caixabanco', 'Home::caixabanco');
// $routes->get('/cadastro/planodecontas', 'Home::planodecontas');
// $routes->get('/cadastro/fornecedor', 'Home::fornecedor');
// $routes->get('relatorio/relcontaspagar', 'Home::relcontaspagar');
// $routes->get('relatorio/relcontasreceber', 'Home::relcontaspagar');
// $routes->get('relatorio/relextrato', 'Home::relextrato');


//rotas do formulário de clientes
// $routes->post('salvarcliente', 'Home::salvarcliente');
// $routes->get('cadastro/viewclientes','Home::viewclientes');
// $routes->post('excluircliente', 'Home::excluircliente');


//rotas para fazer alteração no cadastro de clientes
// $routes->get('cadastro/viewclientes/vizaltclientes/(:num)', 'Home::vizaltclientes/$1');

// $routes->post('atualizarcliente/(:num)', 'Home::atualizarcliente/$1');



//rotas dos formularios do fornecedor
// $routes->post('salvarfornecedor', 'Home::salvarfornecedor');
// $routes->get('cadastro/listarfornecedor', 'Home::listarfornecedor');
// $routes->get('cadastro/listarfornecedor/editarfornecedor/(:num)', 'Home::editarfornecedor/$1');
// $routes->post('excluirfornecedor', 'Home::excluirfornecedor');
// $routes->post('alterarfornecedor/(:num)', 'Home::alterarfornecedor/$1');


//rotas do cadastro de bancos
// $routes->post('salvarbanco', 'Home::salvarbanco');
// $routes->get('/cadastro/listarcaixabanco', 'Home::listarcaixabanco');
//rotas para fazer alteração no cadastro de bancos
// $routes->post('atualizarbanco/(:num)', 'Home::atualizarbanco/$1');
// $routes->get('/cadastro/listarcaixabanco/alterarbanco/(:num)', 'Home::alterarbanco/$1');
// $routes->post('excluirbanco', 'Home::excluirbanco');

//rotas do plano de contas
// $routes->post('salvarplano', 'Home::salvarplano');
// $routes->get('/cadastro/listarplanodecontas', 'Home::listarplanodecontas');
//rotas para fazer alteração no cadastro de bancos
// $routes->post('atualizarplano/(:num)', 'Home::atualizarplano/$1');
// $routes->get('/cadastro/listarplanodecontas/alterarplano/(:num)', 'Home::alterarplano/$1');
// $routes->post('excluirplano', 'Home::excluirplano');

//rotas do formulário de contas a pagar
// $routes->post('salvarcontaspagar', 'Home::salvarcontaspagar');
// $routes->get('/financeiro/listarcontaspagar', 'Home::listarcontaspagar');
// $routes->post('excluircontaspagar', 'Home::excluircontaspagar');
// $routes->get('/financeiro/listarcontaspagar/editarcontaspagar/(:num)', 'Home::editarcontaspagar/$1');
// $routes->post('alterarcontaspagar/(:num)', 'Home::alterarcontaspagar/$1');

//rotas do formulário de contas a receber
// $routes->post('salvarcontasreceber', 'Home::salvarcontasreceber');
// $routes->get('/financeiro/listarcontasreceber', 'Home::listarcontasreceber');
// $routes->post('excluircontasreceber', 'Home::excluircontasreceber');
// $routes->get('/financeiro/listarcontasreceber/editarcontasreceber/(:num)', 'Home::editarcontasreceber/$1');
// $routes->post('alterarcontasreceber/(:num)', 'Home::alterarcontasreceber/$1');

//login
$routes->get('login', 'Home::login');
$routes->post('dadoslogin', 'Login::dadoslogin');
$routes->get('logout', 'Login::logout');
$routes->get('newuser', 'Login::newuser');
$routes->post('novousuario', 'Login::novousuario');

//recuperação de senha
$routes->get('/resetuser/resetsenha', 'Reset::resetsenha');
$routes->post('enviaEmail', 'Reset::enviaEmail');
$routes->get('/resetuser/resetsenhatoken/(:segment)', 'Reset::newPassword/$1');
$routes->post('processaRedefinicao', 'Reset::processaRedefinicao');
$routes->get('/resetuser/resetsenhasucesso', 'Reset::resetsenhasucesso');
$routes->get('/resetuser/resetsenhafalha', 'Reset::resetsenhafalha');

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
