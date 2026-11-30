-- =====================================================================
-- CodeMaster - Etapa 4: Turmas
-- Importe no phpMyAdmin UMA vez, depois das etapas 1, 2 e 3.
--
-- - Professor cria turmas; cada turma tem um código para os alunos entrarem.
-- - Cada aluno pertence a UMA turma (usuario.id_turma).
-- - Questões e atividades têm dono (id_professor). NULL = banco compartilhado
--   (o conteúdo que já existia), que qualquer professor pode usar.
-- - O professor escolhe em quais turmas cada questão/atividade aparece.
-- =====================================================================

CREATE TABLE `turma` (
  `id_turma`     INT(11)      NOT NULL AUTO_INCREMENT,
  `nome`         VARCHAR(100) NOT NULL,
  `codigo`       CHAR(6)      NOT NULL,
  `id_professor` INT(11)      NOT NULL,
  `criado_em`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_turma`),
  UNIQUE KEY `uk_turma_codigo` (`codigo`),
  KEY `idx_turma_professor` (`id_professor`),
  CONSTRAINT `fk_turma_professor` FOREIGN KEY (`id_professor`)
    REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Turma do aluno (se a turma for excluída, o aluno fica sem turma)
ALTER TABLE `usuario`
  ADD COLUMN `id_turma` INT(11) NULL DEFAULT NULL,
  ADD KEY `idx_usuario_turma` (`id_turma`),
  ADD CONSTRAINT `fk_usuario_turma` FOREIGN KEY (`id_turma`)
    REFERENCES `turma` (`id_turma`) ON DELETE SET NULL;

-- Dono das questões e atividades (NULL = banco compartilhado)
ALTER TABLE `quiz_questao`
  ADD COLUMN `id_professor` INT(11) NULL DEFAULT NULL,
  ADD KEY `idx_quiz_questao_professor` (`id_professor`),
  ADD CONSTRAINT `fk_quiz_questao_professor` FOREIGN KEY (`id_professor`)
    REFERENCES `usuario` (`id_usuario`) ON DELETE SET NULL;

ALTER TABLE `atividade_questao`
  ADD COLUMN `id_professor` INT(11) NULL DEFAULT NULL,
  ADD KEY `idx_atividade_questao_professor` (`id_professor`),
  ADD CONSTRAINT `fk_atividade_questao_professor` FOREIGN KEY (`id_professor`)
    REFERENCES `usuario` (`id_usuario`) ON DELETE SET NULL;

-- Em quais turmas cada questão do quiz aparece
CREATE TABLE `quiz_questao_turma` (
  `id_questao` INT(11) NOT NULL,
  `id_turma`   INT(11) NOT NULL,
  PRIMARY KEY (`id_questao`, `id_turma`),
  KEY `idx_qqt_turma` (`id_turma`),
  CONSTRAINT `fk_qqt_questao` FOREIGN KEY (`id_questao`)
    REFERENCES `quiz_questao` (`id_questao`) ON DELETE CASCADE,
  CONSTRAINT `fk_qqt_turma` FOREIGN KEY (`id_turma`)
    REFERENCES `turma` (`id_turma`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Em quais turmas cada atividade aparece
CREATE TABLE `atividade_turma` (
  `id_questao` INT(11) NOT NULL,
  `id_turma`   INT(11) NOT NULL,
  PRIMARY KEY (`id_questao`, `id_turma`),
  KEY `idx_at_turma` (`id_turma`),
  CONSTRAINT `fk_at_questao` FOREIGN KEY (`id_questao`)
    REFERENCES `atividade_questao` (`id_questao`) ON DELETE CASCADE,
  CONSTRAINT `fk_at_turma` FOREIGN KEY (`id_turma`)
    REFERENCES `turma` (`id_turma`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tentativas do quiz guardam a turma (para o professor ver só as da turma dele)
ALTER TABLE `quiz_tentativa`
  ADD COLUMN `id_turma` INT(11) NULL DEFAULT NULL,
  ADD KEY `idx_tentativa_turma` (`id_turma`),
  ADD CONSTRAINT `fk_tentativa_turma` FOREIGN KEY (`id_turma`)
    REFERENCES `turma` (`id_turma`) ON DELETE SET NULL;
