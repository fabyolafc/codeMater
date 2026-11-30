<?php

namespace App\Controllers;

use App\Libraries\ExecutorCodigo;

/**
 * Compilador livre (testar qualquer código C++) e o botão "Executar" das atividades.
 * Todas as rotas passam pelo filtro 'auth'.
 */
class Compilador extends BaseController
{
    public const LIMITE_CODIGO = 20000;  // caracteres
    public const LIMITE_ENTRADA = 5000;

    public function index()
    {
        return view('compilador/index');
    }

    /** AJAX: executa o código com a entrada digitada pelo aluno (sem correção). */
    public function executar()
    {
        $codigo  = (string) $this->request->getPost('codigo');
        $entrada = (string) $this->request->getPost('entrada');

        if ($erro = self::validar($codigo, $entrada)) {
            return $this->response->setStatusCode(400)->setJSON(['erro' => $erro]);
        }
        if ($erro = self::limiteDeUso()) {
            return $this->response->setStatusCode(429)->setJSON(['erro' => $erro]);
        }

        $resultado = (new ExecutorCodigo())->executar($codigo, $entrada);
        $status    = $resultado['status'] === ExecutorCodigo::INDISPONIVEL ? 503 : 200;

        return $this->response->setStatusCode($status)->setJSON($resultado);
    }

    /** Validação comum ao compilador e às atividades. */
    public static function validar(string $codigo, string $entrada = ''): ?string
    {
        if (trim($codigo) === '') {
            return 'Escreva algum código antes de executar.';
        }
        if (mb_strlen($codigo) > self::LIMITE_CODIGO) {
            return 'O código está muito grande (máximo de ' . self::LIMITE_CODIGO . ' caracteres).';
        }
        if (mb_strlen($entrada) > self::LIMITE_ENTRADA) {
            return 'A entrada está muito grande.';
        }

        return null;
    }

    /** Evita abuso do serviço gratuito de compilação: até 20 execuções por minuto por aluno. */
    public static function limiteDeUso(): ?string
    {
        $chave = 'executar_' . (int) session('id_usuario');
        if (! service('throttler')->check($chave, 20, MINUTE)) {
            return 'Muitas execuções seguidas. Aguarde alguns segundos e tente de novo.';
        }

        return null;
    }
}
