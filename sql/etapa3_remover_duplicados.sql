-- =====================================================================
-- CodeMaster - Remover contas duplicadas (mesmo e-mail)
-- Importe no phpMyAdmin UMA vez, depois do etapa1 e do etapa2.
--
-- Para cada e-mail repetido, mantém a conta MAIS ANTIGA (menor id),
-- transfere para ela os quizzes e envios de atividades das outras
-- e apaga as duplicadas. No fim, impede novos e-mails repetidos.
--
-- Faça um backup antes: phpMyAdmin > Exportar.
-- =====================================================================

-- Mapa: conta duplicada -> conta que será mantida
CREATE TEMPORARY TABLE `dup_mapa` AS
SELECT u.`id_usuario` AS `id_antigo`, k.`id_manter`
FROM `usuario` u
JOIN (
    SELECT LOWER(TRIM(`email`)) AS `email_norm`, MIN(`id_usuario`) AS `id_manter`
    FROM `usuario`
    WHERE `email` IS NOT NULL AND TRIM(`email`) <> ''
    GROUP BY LOWER(TRIM(`email`))
    HAVING COUNT(*) > 1
) k ON LOWER(TRIM(u.`email`)) = k.`email_norm`
WHERE u.`id_usuario` <> k.`id_manter`;

-- Transfere os dados para a conta mantida
UPDATE `quiz_tentativa` t
JOIN `dup_mapa` m ON t.`id_usuario` = m.`id_antigo`
SET t.`id_usuario` = m.`id_manter`;

UPDATE `atividade_submissao` s
JOIN `dup_mapa` m ON s.`id_usuario` = m.`id_antigo`
SET s.`id_usuario` = m.`id_manter`;

-- Apaga as contas duplicadas
DELETE u FROM `usuario` u
JOIN `dup_mapa` m ON u.`id_usuario` = m.`id_antigo`;

DROP TEMPORARY TABLE `dup_mapa`;

-- A conta da autora do projeto vira professor
UPDATE `usuario` SET `perfil` = 'professor' WHERE `email` = 'fabyolacampos20@gmail.com';

-- O banco passa a recusar e-mails repetidos
ALTER TABLE `usuario` ADD UNIQUE KEY `uk_usuario_email` (`email`);
