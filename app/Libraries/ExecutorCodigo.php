<?php

namespace App\Libraries;

/**
 * Compila e executa código C++ num serviço externo, para que nada rode
 * no nosso servidor (a hospedagem não tem g++ e executar código de aluno
 * localmente seria inseguro).
 *
 * 1º Judge0 CE (tem limite de tempo: loop infinito é cortado em ~2s)
 * 2º Wandbox   (reserva, usada se o Judge0 estiver fora do ar)
 *
 * Endereços podem ser trocados no .env:
 *   executor.judge0Url  = https://ce.judge0.com
 *   executor.wandboxUrl = https://wandbox.org
 */
class ExecutorCodigo
{
    public const OK              = 'ok';
    public const ERRO_COMPILACAO = 'erro_compilacao';
    public const ERRO_EXECUCAO   = 'erro_execucao';
    public const TEMPO_EXCEDIDO  = 'tempo_excedido';
    public const INDISPONIVEL    = 'indisponivel';

    private const LIMITE_CPU_SEG   = 2;
    private const TIMEOUT_HTTP_SEG = 12;
    private const LIMITE_SAIDA     = 20000; // caracteres devolvidos ao aluno

    private string $judge0Url;
    private string $wandboxUrl;

    public function __construct()
    {
        $this->judge0Url  = rtrim(env('executor.judge0Url', 'https://ce.judge0.com'), '/');
        $this->wandboxUrl = rtrim(env('executor.wandboxUrl', 'https://wandbox.org'), '/');
    }

    /**
     * @return array{status: string, saida: string, erro: string}
     */
    public function executar(string $codigo, string $entrada = ''): array
    {
        $resultado = $this->judge0($codigo, $entrada);
        if ($resultado['status'] === self::INDISPONIVEL) {
            $resultado = $this->wandbox($codigo, $entrada);
        }

        $resultado['saida'] = self::textoSeguro($resultado['saida']);
        $resultado['erro']  = self::textoSeguro($resultado['erro']);

        return $resultado;
    }

    /**
     * O programa do aluno pode exibir bytes que não são UTF-8 válido
     * (ex.: cout << (char)200). Troca esses bytes por "?" para não quebrar
     * a resposta JSON, e limita o tamanho.
     */
    private static function textoSeguro(string $texto): string
    {
        if (! mb_check_encoding($texto, 'UTF-8')) {
            $texto = mb_convert_encoding($texto, 'UTF-8', 'UTF-8');
        }

        return mb_substr($texto, 0, self::LIMITE_SAIDA);
    }

    private function judge0(string $codigo, string $entrada): array
    {
        $resp = $this->postJson($this->judge0Url . '/submissions?base64_encoded=true&wait=true', [
            'language_id'     => 54, // C++ (GCC)
            'source_code'     => base64_encode($codigo),
            'stdin'           => base64_encode($entrada),
            'cpu_time_limit'  => self::LIMITE_CPU_SEG,
            'wall_time_limit' => self::LIMITE_CPU_SEG + 3,
        ]);

        if ($resp === null || ! isset($resp['status']['id'])) {
            return $this->indisponivel();
        }

        $dec = static fn ($v) => $v === null ? '' : (string) base64_decode($v, true);

        switch ((int) $resp['status']['id']) {
            case 3: // Accepted
                return $this->res(self::OK, $dec($resp['stdout']));

            case 5: // Time Limit Exceeded
                return $this->res(self::TEMPO_EXCEDIDO, $dec($resp['stdout']),
                    'O programa demorou demais (mais de ' . self::LIMITE_CPU_SEG . 's). Verifique se algum laço nunca termina.');

            case 6: // Compilation Error
                return $this->res(self::ERRO_COMPILACAO, '', $this->limparMensagem($dec($resp['compile_output'])));

            case 1: case 2: case 13: case 14: // fila, processando, erro interno
                return $this->indisponivel();

            default: // 7 a 12: erros em tempo de execução
                $erro = trim($dec($resp['stderr']));

                return $this->res(self::ERRO_EXECUCAO, $dec($resp['stdout']),
                    $erro !== '' ? $erro : 'O programa parou com erro (' . ($resp['status']['description'] ?? 'Runtime Error') . ').');
        }
    }

    private function wandbox(string $codigo, string $entrada): array
    {
        $resp = $this->postJson($this->wandboxUrl . '/api/compile.json', [
            'compiler' => 'gcc-head',
            'code'     => $codigo,
            'stdin'    => $entrada,
        ], $timeout);

        if ($timeout) {
            return $this->res(self::TEMPO_EXCEDIDO, '', 'O programa demorou demais. Verifique se algum laço nunca termina.');
        }
        if ($resp === null || ! isset($resp['status'])) {
            return $this->indisponivel();
        }

        if (($resp['compiler_error'] ?? '') !== '' && (string) $resp['status'] !== '0' && ($resp['program_output'] ?? '') === '') {
            return $this->res(self::ERRO_COMPILACAO, '', $this->limparMensagem($resp['compiler_error']));
        }
        if ((string) $resp['status'] !== '0' || ($resp['signal'] ?? '') !== '') {
            return $this->res(self::ERRO_EXECUCAO, $resp['program_output'] ?? '',
                trim(($resp['program_error'] ?? '') . ' ' . ($resp['signal'] ?? '')) ?: 'O programa parou com erro.');
        }

        return $this->res(self::OK, $resp['program_output'] ?? '');
    }

    /** POST JSON. Devolve null em falha de rede/HTTP; $timeout indica se estourou o tempo. */
    private function postJson(string $url, array $dados, ?bool &$timeout = null): ?array
    {
        $timeout = false;
        $ch      = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($dados),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => self::TIMEOUT_HTTP_SEG,
        ]);
        $corpo  = curl_exec($ch);
        $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $errno  = curl_errno($ch);
        curl_close($ch);

        if ($errno === CURLE_OPERATION_TIMEDOUT) {
            $timeout = true;
        }
        if ($corpo === false || $codigo < 200 || $codigo >= 300) {
            if ($errno !== 0 || $codigo !== 0) {
                log_message('error', "ExecutorCodigo: falha em {$url} (HTTP {$codigo}, cURL {$errno})");
            }

            return null;
        }

        $json = json_decode($corpo, true);

        return is_array($json) ? $json : null;
    }

    /** Dicas em português para os erros de compilação mais comuns de iniciantes. */
    private const DICAS = [
        "'cout' was not declared"        => 'Faltou #include <iostream> ou using namespace std; no começo do código.',
        "'cin' was not declared"         => 'Faltou #include <iostream> ou using namespace std; no começo do código.',
        "';' before"                    => 'Parece que faltou um ponto e vírgula (;) no fim de alguma linha.',
        'was not declared in this scope' => 'Alguma variável ou função foi usada sem ser declarada (ou o nome está escrito diferente). Lembre de declarar, ex.: int x;',
        "expected '}'"                  => 'Parece que faltou fechar uma chave }.',
        "expected ')'"                  => 'Parece que faltou fechar um parêntese ).',
        'missing terminating'           => 'Algum texto entre aspas não foi fechado. Confira as aspas ".',
        'does not name a type'          => 'Há algum código fora do main() ou um tipo escrito errado (ex.: Int em vez de int).',
        "no match for 'operator>>'"     => 'Confira o cin: o operador correto é >> (ex.: cin >> x;).',
        "no match for 'operator<<'"     => 'Confira o cout: o operador correto é << (ex.: cout << x;).',
    ];

    /** Deixa a mensagem do compilador mais legível e acrescenta uma dica em português. */
    private function limparMensagem(string $msg): string
    {
        $msg = preg_replace('#[^\s:]*?(main|prog)\.(cpp|cc):(\d+):(\d+):#', 'Linha $3, coluna $4:', $msg);
        $msg = preg_replace('#[^\s:]*?(main|prog)\.(cpp|cc):\s*#', '', $msg);
        $msg = trim($msg);

        foreach (self::DICAS as $trecho => $dica) {
            if (str_contains($msg, $trecho) || str_contains(str_replace(['‘', '’'], "'", $msg), $trecho)) {
                return '💡 ' . $dica . "\n\n" . $msg;
            }
        }

        return $msg;
    }

    private function res(string $status, string $saida, string $erro = ''): array
    {
        return ['status' => $status, 'saida' => $saida, 'erro' => $erro];
    }

    private function indisponivel(): array
    {
        return $this->res(self::INDISPONIVEL, '', 'O serviço de compilação está indisponível no momento. Tente novamente em alguns instantes.');
    }
}
