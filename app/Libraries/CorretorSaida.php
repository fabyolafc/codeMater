<?php

namespace App\Libraries;

/**
 * Compara a saída do programa do aluno com a esperada, de forma tolerante:
 * - ignora maiúsculas/minúsculas, acentos, espaços e quebras de linha extras;
 * - ignora pontuação colada nas palavras ("5." = "5", "Par!" = "Par");
 * - compara números pelo valor (8 = 8.0 = 8.00, 7,5 = 7.5);
 * - aceita um texto ANTES do resultado ("A soma é: 5" vale como "5"),
 *   desde que o resultado seja a última coisa exibida.
 */
class CorretorSaida
{
    public static function confere(string $obtida, string $esperada): bool
    {
        $a = self::tokens($obtida);
        $b = self::tokens($esperada);

        if ($b === []) {
            return $a === [];
        }
        if (count($a) < count($b)) {
            return false;
        }

        // Compara o final da saída com o esperado (o que vier antes é texto livre)
        $final = array_slice($a, count($a) - count($b));
        foreach ($final as $i => $tok) {
            if (! self::iguais($tok, $b[$i])) {
                return false;
            }
        }

        return true;
    }

    private static function iguais(string $x, string $y): bool
    {
        if ($x === $y) {
            return true;
        }

        return is_numeric($x) && is_numeric($y) && abs((float) $x - (float) $y) < 1e-6;
    }

    /** @return list<string> */
    private static function tokens(string $texto): array
    {
        $texto = mb_strtolower($texto, 'UTF-8');
        $texto = strtr($texto, [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n',
        ]);
        $texto = preg_replace('/(\d),(\d)/', '$1.$2', $texto); // 7,5 = 7.5

        $tokens = [];
        foreach (preg_split('/\s+/', trim($texto), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $tok) {
            // Tira pontuação das pontas: "5." "(5)" "par!" "e:" -> "5" "5" "par" "e"
            $tok = trim($tok, ".,;:!?()[]{}\"'");
            if ($tok !== '') {
                $tokens[] = $tok;
            }
        }

        return $tokens;
    }
}
