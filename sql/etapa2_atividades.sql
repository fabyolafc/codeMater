-- =====================================================================
-- CodeMaster - Etapa 2: Atividades com correção automática
-- Importe no phpMyAdmin (local e no InfinityFree), UMA vez,
-- depois do etapa1_quiz.sql.
-- =====================================================================

CREATE TABLE `atividade_questao` (
  `id_questao`     INT(11)      NOT NULL AUTO_INCREMENT,
  `titulo`         VARCHAR(150) NOT NULL,
  `enunciado`      TEXT         NOT NULL,
  `codigo_inicial` TEXT         NULL DEFAULT NULL,
  `dica`           TEXT         NULL DEFAULT NULL,
  `ordem`          INT(11)      NOT NULL DEFAULT 0,
  `ativo`          TINYINT(1)   NOT NULL DEFAULT 1,
  `criado_em`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_questao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Casos de teste: o programa do aluno recebe `entrada` (cin) e deve exibir `saida_esperada`.
-- `visivel` = 1 aparece como exemplo no enunciado; os ocultos evitam respostas "decoradas".
CREATE TABLE `atividade_teste` (
  `id_teste`       INT(11)    NOT NULL AUTO_INCREMENT,
  `id_questao`     INT(11)    NOT NULL,
  `entrada`        TEXT       NULL DEFAULT NULL,
  `saida_esperada` TEXT       NOT NULL,
  `visivel`        TINYINT(1) NOT NULL DEFAULT 0,
  `ordem`          INT(11)    NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_teste`),
  KEY `idx_teste_questao` (`id_questao`),
  CONSTRAINT `fk_teste_questao` FOREIGN KEY (`id_questao`)
    REFERENCES `atividade_questao` (`id_questao`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Cada envio de código de um aluno
CREATE TABLE `atividade_submissao` (
  `id_submissao`  INT(11)     NOT NULL AUTO_INCREMENT,
  `id_usuario`    INT(11)     NOT NULL,
  `id_questao`    INT(11)     NOT NULL,
  `codigo`        MEDIUMTEXT  NOT NULL,
  `status`        ENUM('aprovado','saida_incorreta','erro_compilacao','erro_execucao','tempo_excedido') NOT NULL,
  `testes_ok`     INT(11)     NOT NULL DEFAULT 0,
  `testes_total`  INT(11)     NOT NULL DEFAULT 0,
  `enviado_em`    DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_submissao`),
  KEY `idx_submissao_usuario_questao` (`id_usuario`, `id_questao`),
  CONSTRAINT `fk_submissao_usuario` FOREIGN KEY (`id_usuario`)
    REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE,
  CONSTRAINT `fk_submissao_questao` FOREIGN KEY (`id_questao`)
    REFERENCES `atividade_questao` (`id_questao`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- As 10 atividades que existiam, adaptadas para ler os valores com cin

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (1, 'Soma de dois números', 'Leia dois números inteiros, a e b, e exiba a soma deles.', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'Use cin >> a >> b; para ler os dois valores e cout << a + b; para exibir.', 1);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(1, '2 3', '5', 1, 1),
(1, '10 -4', '6', 0, 2),
(1, '0 0', '0', 0, 3);

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (2, 'Média de duas notas', 'Leia duas notas inteiras e exiba a média entre elas. A média pode ter casas decimais (ex.: 7.5).', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'Cuidado com a divisão inteira: (nota1 + nota2) / 2 descarta a parte decimal. Divida por 2.0.', 2);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(2, '7 8', '7.5', 1, 1),
(2, '10 6', '8', 0, 2),
(2, '5 6', '5.5', 0, 3);

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (3, 'Par ou ímpar', 'Leia um número inteiro e exiba Par se ele for par, ou Ímpar se for ímpar.', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'Um número é par quando o resto da divisão por 2 é zero: num % 2 == 0.', 3);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(3, '4', 'Par', 1, 1),
(3, '7', 'Ímpar', 0, 2),
(3, '0', 'Par', 0, 3);

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (4, 'Contando de 1 até N', 'Leia um número inteiro N e exiba os números de 1 até N, um por linha.', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'Use um laço for (int i = 1; i <= n; i++).', 4);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(4, '5', '1
2
3
4
5', 1, 1),
(4, '1', '1', 0, 2),
(4, '8', '1
2
3
4
5
6
7
8', 0, 3);

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (5, 'Fatorial', 'Leia um número inteiro N (de 0 a 12) e exiba o seu fatorial (N!). Lembre que 0! = 1.', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'Comece com fatorial = 1 e multiplique por cada número de 1 até N.', 5);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(5, '5', '120', 1, 1),
(5, '0', '1', 0, 2),
(5, '10', '3628800', 0, 3);

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (6, 'O maior de dois números', 'Leia dois números inteiros, x e y, e exiba o maior deles.', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'Use if (x > y) para decidir qual valor exibir.', 6);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(6, '3 9', '9', 1, 1),
(6, '15 2', '15', 0, 2),
(6, '-1 -5', '-1', 0, 3);

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (7, 'Tabuada', 'Leia um número inteiro N e exiba a sua tabuada de 1 a 10, no formato N x i = resultado (uma linha para cada i).', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'Dentro de um for de 1 a 10: cout << n << " x " << i << " = " << n * i << endl;', 7);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(7, '5', '5 x 1 = 5
5 x 2 = 10
5 x 3 = 15
5 x 4 = 20
5 x 5 = 25
5 x 6 = 30
5 x 7 = 35
5 x 8 = 40
5 x 9 = 45
5 x 10 = 50', 1, 1),
(7, '3', '3 x 1 = 3
3 x 2 = 6
3 x 3 = 9
3 x 4 = 12
3 x 5 = 15
3 x 6 = 18
3 x 7 = 21
3 x 8 = 24
3 x 9 = 27
3 x 10 = 30', 0, 2),
(7, '7', '7 x 1 = 7
7 x 2 = 14
7 x 3 = 21
7 x 4 = 28
7 x 5 = 35
7 x 6 = 42
7 x 7 = 49
7 x 8 = 56
7 x 9 = 63
7 x 10 = 70', 0, 3);

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (8, 'Números pares até N', 'Leia um número inteiro N e exiba todos os números pares de 1 até N, um por linha.', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'Percorra de 1 até N e exiba só quando i % 2 == 0. Ou comece em 2 e some 2 a cada passo.', 8);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(8, '10', '2
4
6
8
10', 1, 1),
(8, '7', '2
4
6', 0, 2),
(8, '12', '2
4
6
8
10
12', 0, 3);

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (9, 'Maior ou menor de idade', 'Leia a idade de uma pessoa e exiba Maior de idade se ela tiver 18 anos ou mais; caso contrário, exiba Menor de idade.', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'A condição é idade >= 18.', 9);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(9, '20', 'Maior de idade', 1, 1),
(9, '18', 'Maior de idade', 0, 2),
(9, '15', 'Menor de idade', 0, 3);

INSERT INTO `atividade_questao` (`id_questao`, `titulo`, `enunciado`, `codigo_inicial`, `dica`, `ordem`) VALUES (10, 'Aprovado ou reprovado', 'Leia a nota de um aluno (pode ter casas decimais, ex.: 6.5) e exiba Aprovado se ela for maior ou igual a 7; caso contrário, exiba Reprovado.', '#include <iostream>
using namespace std;

int main() {
    // Escreva seu código aqui

    return 0;
}
', 'Use uma variável double para a nota, porque ela pode ter casas decimais.', 10);
INSERT INTO `atividade_teste` (`id_questao`, `entrada`, `saida_esperada`, `visivel`, `ordem`) VALUES
(10, '7', 'Aprovado', 1, 1),
(10, '6.9', 'Reprovado', 0, 2),
(10, '9.5', 'Aprovado', 0, 3);

