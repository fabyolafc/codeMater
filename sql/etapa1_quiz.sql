-- =====================================================================
-- CodeMaster - Etapa 1: Quiz dinâmico
-- Importe este arquivo no phpMyAdmin (local e no InfinityFree),
-- com o banco do projeto selecionado. Rode apenas UMA vez.
-- =====================================================================

-- Perfil do usuário (aluno ou professor)
ALTER TABLE `usuario`
  ADD COLUMN `perfil` ENUM('aluno','professor') NOT NULL DEFAULT 'aluno';

-- Para tornar alguém professor, troque o e-mail e rode:
-- UPDATE `usuario` SET `perfil` = 'professor' WHERE `email` = 'seu-email@exemplo.com';

-- Questões do quiz (cadastradas pelo professor)
CREATE TABLE `quiz_questao` (
  `id_questao`    INT(11)    NOT NULL AUTO_INCREMENT,
  `enunciado`     TEXT       NOT NULL,
  `imagem`        VARCHAR(255) NULL DEFAULT NULL,
  `alternativa_a` TEXT       NOT NULL,
  `alternativa_b` TEXT       NOT NULL,
  `alternativa_c` TEXT       NOT NULL,
  `alternativa_d` TEXT       NOT NULL,
  `correta`       CHAR(1)    NOT NULL,
  `explicacao`    TEXT       NULL DEFAULT NULL,
  `ordem`         INT(11)    NOT NULL DEFAULT 0,
  `ativo`         TINYINT(1) NOT NULL DEFAULT 1,
  `criado_em`     DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_questao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Cada vez que um aluno faz o quiz
CREATE TABLE `quiz_tentativa` (
  `id_tentativa`  INT(11)  NOT NULL AUTO_INCREMENT,
  `id_usuario`    INT(11)  NOT NULL,
  `total`         INT(11)  NOT NULL,
  `acertos`       INT(11)  NOT NULL DEFAULT 0,
  `iniciado_em`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `finalizado_em` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id_tentativa`),
  KEY `idx_tentativa_usuario` (`id_usuario`),
  CONSTRAINT `fk_tentativa_usuario` FOREIGN KEY (`id_usuario`)
    REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Resposta de cada questão dentro de uma tentativa
CREATE TABLE `quiz_resposta` (
  `id_resposta`   INT(11)    NOT NULL AUTO_INCREMENT,
  `id_tentativa`  INT(11)    NOT NULL,
  `id_questao`    INT(11)    NOT NULL,
  `resposta`      CHAR(1)    NOT NULL,
  `correta`       TINYINT(1) NOT NULL,
  `respondido_em` DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_resposta`),
  UNIQUE KEY `uk_tentativa_questao` (`id_tentativa`, `id_questao`),
  CONSTRAINT `fk_resposta_tentativa` FOREIGN KEY (`id_tentativa`)
    REFERENCES `quiz_tentativa` (`id_tentativa`) ON DELETE CASCADE,
  CONSTRAINT `fk_resposta_questao` FOREIGN KEY (`id_questao`)
    REFERENCES `quiz_questao` (`id_questao`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Questões que já existiam no quiz.php
-- (8 e 14 citam um fluxograma que nunca teve imagem: ficam desativadas
--  até o professor cadastrar a imagem)
INSERT INTO `quiz_questao` (`enunciado`, `alternativa_a`, `alternativa_b`, `alternativa_c`, `alternativa_d`, `correta`, `ordem`, `ativo`) VALUES
('Como podemos definir um Algoritmo?', 'Sequência de comandos ordenados, infinitos e ambíguos que são empregados para executar uma tarefa.', 'Sequência de instruções ordenadas, infinitas e não-ambíguas que são empregadas para executar uma tarefa.', 'Sequência de instruções ordenadas, finitas e não-ambíguas que são empregadas para executar uma tarefa.', 'Sequência de comandos ordenados, infinitos e não-ambíguos que são empregados para executar uma tarefa.', 'C', 1, 1),
('Qual dos seguintes itens possui apenas tipos válidos usados em lógica de programação (tipos primitivos)?', 'Inteiro, Temporal, Caractere, Double.', 'Booleano, Real, Inteiro, Irracional.', 'Inteiro, Booleano, Tipografia, Double.', 'Inteiro, Booleano, Caractere, Double.', 'D', 2, 1),
('Quais são todos os estados possíveis que um tipo lógico pode assumir?', 'Verdadeiro, Duvidoso.', 'Falso, Duvidoso, Verdadeiro.', 'Verdadeiro, Errado.', 'Verdadeiro, Falso.', 'D', 3, 1),
('Qual dos seguintes itens é melhor representado por um valor constante em um algoritmo?', 'Valor matemático de Pi.', 'Salário de um Funcionário.', 'Valor da Temperatura no final de semana.', 'Velocidade de um carro em movimento.', 'A', 4, 1),
('Quais dos itens a seguir apresentam apenas nomes de variáveis que são válidos?', 'nome Aluno, nota2, CEP, RuaNumero.', 'AlunoNumero, nota00002, cep, ruaComNumeroDaCasa.', 'nomeAluno, 2nota, CEP, RuAnUmErO.', 'nomeAluno, nota2, CEP, Rua+Número.', 'B', 5, 1),
('O que é Compilação?', 'Organização do código-fonte em uma pasta contendo arquivos em ordem alfabética.', 'Execução das instruções contidas em um script contendo o código-fonte, de forma sequencial.', 'Tradução do código-fonte em um ou mais arquivos que podem ser armazenados e executados quantas vezes se desejar, sem necessitar de nova compilação.', 'Junção de comandos do código-fonte em um arquivo empacotado para distribuição por um meio específico para instalação do programa.', 'C', 6, 1),
('Qual dos seguintes itens mostra um laço for (para) escrito corretamente?', 'para (con = 1; con < 10; con–) { instruções }.', 'para (con = 10; con >= 1; con++) { instruções }.', 'para (con = 10; con < 10; con–) { instruções }.', 'para (con = 1; con <= 10; con++) { instruções }.', 'D', 7, 1),
('O que significam, respectivamente, os símbolos de fluxograma a seguir?', 'Processo, Decisão, Repetição.', 'Decisão, Processo, Entrada / Saída.', 'Entrada / Saída, Repetição, Decisão.', 'Decisão, Início / Fim, Repetição.', 'B', 8, 0),
('O que é uma Variável?', 'Valor que varia conforme passa o tempo, sendo sempre modificado conforme o programa vai sendo executado.', 'Estado lógico de uma constante, que pode variar entre verdadeiro e falso.', 'Valor armazenado em locais variáveis no computador, como HD, RAM ou Memória Cache.', 'Local na memória RAM do computador utilizado para armazenar temporariamente dados que são utilizados pelo programa.', 'D', 9, 1),
('Como funciona um laço while (enquanto)?', 'Um laço while não repete o bloco de código associado enquanto um teste lógico realizado retornar verdadeiro.', 'Um laço while repete o bloco de código associado um número de vezes específico, determinado em sua declaração.', 'Um laço while repete o bloco de código associado enquanto um teste lógico realizado retornar verdadeiro.', 'Um laço while espera enquanto o usuário não pressiona uma tecla para decidir qual caminho tomar no fluxo do algoritmo.', 'C', 10, 1),
('Para que serve o operador aritmético de módulo (%)?', 'Calcular o resto de uma divisão inteira.', 'Operador que realiza cálculo de porcentagens.', 'Retornar o módulo matemático (valor absoluto).', 'Calcular o retorno de uma função variável.', 'A', 11, 1),
('Qual a diferença entre os operadores lógicos E (AND) e OU (OR)?', 'OR retorna V apenas se todas as expressões de entrada forem verdadeiras, e o AND retorna V se ao menos uma delas for verdadeira.', 'AND retorna V apenas se todas as expressões de entrada forem verdadeiras, e o OR retorna V se ao menos uma delas for verdadeira.', 'AND retorna F apenas se todas as expressões de entrada forem verdadeiras, e o OR retorna F se ao menos uma das expressões de entrada for verdadeira.', 'AND retorna F apenas se todas as expressões de entrada forem verdadeiras, e o OR retorna F se todas as expressões de entrada forem verdadeiras.', 'B', 12, 1),
('Qual dos seguintes é um operador de concatenação de strings válido?', '+.', '*.', '->.', ';.', 'A', 13, 1),
('Observe o fluxograma a seguir e responda:', 'Decisão Condicional Simples.', 'Decisão Condicional Encadeada.', 'Decisão Condicional Complexa.', 'Decisão Condicional Composta.', 'D', 14, 0),
('Para que serve uma biblioteca?', 'Para que os programadores possam consultar a documentação da linguagem com facilidade.', 'Uma biblioteca é um programa que permite escrever e testar código-fonte, também conhecida como IDE.', 'Uma biblioteca é um arquivo que organiza código pré-definido para o uso em aplicações.', 'Para modularizar o desenvolvimento de estruturas de comparação e repetição.', 'C', 15, 1);
