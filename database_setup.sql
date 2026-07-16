-- Criação do Banco de Dados para a Intranet do Coren-DF
CREATE DATABASE IF NOT EXISTS `intranet` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `intranet`;

-- Habilitar integridade referencial
SET FOREIGN_KEY_CHECKS = 0;

-- Drop de tabelas antigas (para reset limpo)
DROP TABLE IF EXISTS `TB_ANIVERSARIANTES`;
DROP TABLE IF EXISTS `TB_DOCUMENTOS`;
DROP TABLE IF EXISTS `TB_RAMAL`;
DROP TABLE IF EXISTS `Tb_noticia`;
DROP TABLE IF EXISTS `TB_BANNER`;
DROP TABLE IF EXISTS `TB_FOTOS`;
DROP TABLE IF EXISTS `Tb_galeria`;
DROP TABLE IF EXISTS `TB_DEPTO`;
DROP TABLE IF EXISTS `TB_USUARIO`;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Tabela de Usuários (TB_USUARIO)
CREATE TABLE `TB_USUARIO` (
  `ID_USUARIO` INT AUTO_INCREMENT PRIMARY KEY,
  `LOGIN` VARCHAR(50) NOT NULL UNIQUE,
  `SENHA` VARCHAR(255) NOT NULL,
  `NOME` VARCHAR(100) NOT NULL,
  `EMAIL` VARCHAR(100) NOT NULL,
  `SITUACAO` TINYINT(1) DEFAULT 1 COMMENT '1 = Ativo, 0 = Inativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabela de Departamentos (TB_DEPTO)
CREATE TABLE `TB_DEPTO` (
  `ID_DEPTO` INT AUTO_INCREMENT PRIMARY KEY,
  `DEPTO` VARCHAR(100) NOT NULL,
  `ANDAR` VARCHAR(50) DEFAULT NULL,
  `LOCAL` VARCHAR(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabela de Ramais (TB_RAMAL)
CREATE TABLE `TB_RAMAL` (
  `ID_RAMAL` INT AUTO_INCREMENT PRIMARY KEY,
  `ID_DEPTO` INT NULL,
  `RAMAL` VARCHAR(20) NOT NULL,
  `SITUACAO` TINYINT(1) DEFAULT 1 COMMENT '1 = Ativo, 0 = Inativo',
  `ID_USUARIO` INT NULL,
  `NOME` VARCHAR(100) NOT NULL,
  FOREIGN KEY (`ID_DEPTO`) REFERENCES `TB_DEPTO`(`ID_DEPTO`) ON DELETE SET NULL,
  FOREIGN KEY (`ID_USUARIO`) REFERENCES `TB_USUARIO`(`ID_USUARIO`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabela de Banners (TB_BANNER)
CREATE TABLE `TB_BANNER` (
  `ID_BANNER` INT AUTO_INCREMENT PRIMARY KEY,
  `BANNER` VARCHAR(255) NOT NULL,
  `DATA_HORA` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `SITUACAO` TINYINT(1) DEFAULT 1 COMMENT '1 = Ativo, 0 = Inativo',
  `ID_USUARIO` INT NULL,
  FOREIGN KEY (`ID_USUARIO`) REFERENCES `TB_USUARIO`(`ID_USUARIO`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabela de Galerias (Tb_galeria)
CREATE TABLE `Tb_galeria` (
  `ID_GALERIA` INT AUTO_INCREMENT PRIMARY KEY,
  `NOME_GALERIA` VARCHAR(150) NOT NULL,
  `DATA_HORA` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `SITUACAO` TINYINT(1) DEFAULT 1 COMMENT '1 = Ativo, 0 = Inativo',
  `ID_USUARIO` INT NULL,
  FOREIGN KEY (`ID_USUARIO`) REFERENCES `TB_USUARIO`(`ID_USUARIO`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabela de Fotos da Galeria (TB_FOTOS)
CREATE TABLE `TB_FOTOS` (
  `ID_FOTO` INT AUTO_INCREMENT PRIMARY KEY,
  `ID_GALERIA` INT NOT NULL,
  `FOTO` VARCHAR(255) NOT NULL,
  FOREIGN KEY (`ID_GALERIA`) REFERENCES `Tb_galeria`(`ID_GALERIA`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabela de Notícias (Tb_noticia)
CREATE TABLE `Tb_noticia` (
  `ID_NOTICIA` INT AUTO_INCREMENT PRIMARY KEY,
  `ID_USUARIO` INT NULL,
  `TITULO` VARCHAR(255) NOT NULL,
  `NOTICIA` TEXT NOT NULL,
  `FOTO` VARCHAR(255) DEFAULT NULL,
  `DT_HORA` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `DEST` CHAR(1) DEFAULT 'N' COMMENT 'S = Sim (Destaque), N = Não',
  FOREIGN KEY (`ID_USUARIO`) REFERENCES `TB_USUARIO`(`ID_USUARIO`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabela de Documentos (TB_DOCUMENTOS)
CREATE TABLE `TB_DOCUMENTOS` (
  `ID_DOCUMENTOS` INT AUTO_INCREMENT PRIMARY KEY,
  `DOCUMENTOS` VARCHAR(255) NOT NULL COMMENT 'Nome/Caminho do arquivo ou link do documento',
  `DATA_HORA` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `ID_USUARIO` INT NULL,
  FOREIGN KEY (`ID_USUARIO`) REFERENCES `TB_USUARIO`(`ID_USUARIO`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabela de Aniversariantes (TB_ANIVERSARIANTES)
CREATE TABLE `TB_ANIVERSARIANTES` (
  `ID_ANIVERSARIANTE` INT AUTO_INCREMENT PRIMARY KEY,
  `NOME` VARCHAR(100) NOT NULL,
  `ID_DEPTO` INT NULL,
  `DIA_MES` VARCHAR(5) NOT NULL COMMENT 'Formato: DD/MM',
  `FOTO` VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (`ID_DEPTO`) REFERENCES `TB_DEPTO`(`ID_DEPTO`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Carga Inicial de Dados de Exemplo (Mock Data) em Português
-- --------------------------------------------------------

-- Inserindo Usuário Administrador Inicial (Senha padrão será: admin123)
INSERT INTO `TB_USUARIO` (`ID_USUARIO`, `LOGIN`, `SENHA`, `NOME`, `EMAIL`, `SITUACAO`) VALUES
(1, 'admin', '$2y$10$IMKBKnvP8TDEFLknt/KXhOxd7wJvVwetrZORcewHOolJ.GLGZ98lC', 'Administrador Geral', 'admin@corendf.gov.br', 1),
(2, 'camille', '$2y$10$IMKBKnvP8TDEFLknt/KXhOxd7wJvVwetrZORcewHOolJ.GLGZ98lC', 'Camille Abreu', 'camille.abreu@corendf.gov.br', 1);

-- Inserindo Departamentos
INSERT INTO `TB_DEPTO` (`ID_DEPTO`, `DEPTO`, `ANDAR`, `LOCAL`) VALUES
(1, 'Gabinete da Presidência', '3º Andar', 'Sede - Brasília'),
(2, 'Departamento de Fiscalização', '2º Andar', 'Sede - Brasília'),
(3, 'Tecnologia da Informação (TI)', 'Subsolo', 'Sede - Brasília'),
(4, 'Recursos Humanos (Gestão de Pessoas)', '1º Andar', 'Sede - Brasília'),
(5, 'Setor de Cadastro e Registro', 'Térreo', 'Sede - Brasília'),
(6, 'Assessoria de Comunicação (ASCOM)', '3º Andar', 'Sede - Brasília');

-- Inserindo Ramais
INSERT INTO `TB_RAMAL` (`ID_DEPTO`, `RAMAL`, `SITUACAO`, `ID_USUARIO`, `NOME`) VALUES
(1, '3001', 1, 1, 'Presidência - Geral'),
(1, '3002', 1, 1, 'Secretaria do Gabinete'),
(2, '2010', 1, 1, 'Fiscalização Central'),
(2, '2012', 1, 1, 'Coordenação de Fiscalização'),
(3, '1080', 1, 1, 'Suporte de TI'),
(3, '1082', 1, 1, 'Desenvolvimento de Sistemas'),
(4, '1050', 1, 1, 'Folha de Pagamento'),
(4, '1052', 1, 1, 'Recrutamento e Seleção'),
(5, '1010', 1, 1, 'Atendimento Geral - Inscrições'),
(6, '3020', 1, 1, 'Assessoria de Imprensa');

-- Inserindo Aniversariantes (Formatos DD/MM)
-- Usaremos datas simuladas do mês atual e próximos
INSERT INTO `TB_ANIVERSARIANTES` (`NOME`, `ID_DEPTO`, `DIA_MES`, `FOTO`) VALUES
('Ana Silva Souza', 5, '09/07', 'avatar1.png'),
('Carlos Eduardo TI', 3, '10/07', 'avatar2.png'),
('Beatriz Ferreira ASCOM', 6, '15/07', 'avatar3.png'),
('Dr. Roberto Santos', 1, '28/07', 'avatar4.png'),
('Maria Clara RH', 4, '01/08', 'avatar5.png');

-- Inserindo Notícias
INSERT INTO `Tb_noticia` (`ID_USUARIO`, `TITULO`, `NOTICIA`, `FOTO`, `DT_HORA`, `DEST`) VALUES
(1, 'Coren-DF inicia campanha de valorização da Enfermagem em todo o Distrito Federal', 'O Conselho Regional de Enfermagem do Distrito Federal (Coren-DF) deu início a uma nova campanha institucional de valorização dos profissionais de Enfermagem. A campanha contará com veiculação em redes sociais, outdoors e rádios do DF, destacando o papel fundamental de enfermeiros, técnicos e auxiliares de enfermagem no cuidado com a saúde da população.', 'campanha_valorizacao.jpg', NOW(), 'S'),
(1, 'Atualização Cadastral obrigatória para todos os colaboradores do Coren-DF', 'A gestão de pessoas informa a todos os servidores públicos e colaboradores que o prazo para a atualização cadastral anual se encerra no próximo dia 30. A atualização deve ser feita diretamente no portal do servidor ou enviando o formulário assinado digitalmente para o setor de RH. Evite suspensão de benefícios e mantenha seus dados em dia.', 'atualizacao_cadastral.jpg', DATE_SUB(NOW(), INTERVAL 1 DAY), 'N'),
(1, 'Novas regras de segurança da informação e uso de senhas corporativas', 'O setor de Tecnologia da Informação publicou a nova cartilha de boas práticas em Segurança da Informação. Todos os usuários da rede interna devem realizar a troca obrigatória de suas senhas corporativas a cada 90 dias, seguindo o padrão de complexidade estabelecido pela TI. Em caso de dúvidas, contate o ramal 1080.', 'seguranca_ti.jpg', DATE_SUB(NOW(), INTERVAL 3 DAY), 'N');

-- Inserindo Banners
INSERT INTO `TB_BANNER` (`BANNER`, `SITUACAO`, `ID_USUARIO`) VALUES
('banner_campanha.jpg', 1, 1),
('banner_seguranca_ti.jpg', 1, 1);

-- Inserindo Galerias de Fotos
INSERT INTO `Tb_galeria` (`ID_GALERIA`, `NOME_GALERIA`, `SITUACAO`, `ID_USUARIO`) VALUES
(1, 'Solenidade de Posse da Nova Diretoria - Gestão Coren-DF', 1, 1),
(2, 'Treinamento de Suporte Básico de Vida (SBV) para Enfermeiros', 1, 1);

-- Inserindo Fotos das Galerias
INSERT INTO `TB_FOTOS` (`ID_GALERIA`, `FOTO`) VALUES
(1, 'posse_diretoria_1.jpg'),
(1, 'posse_diretoria_2.jpg'),
(1, 'posse_diretoria_3.jpg'),
(2, 'treinamento_sbv_1.jpg'),
(2, 'treinamento_sbv_2.jpg');

-- Inserindo Documentos
INSERT INTO `TB_DOCUMENTOS` (`DOCUMENTOS`, `ID_USUARIO`) VALUES
('Manual_de_Conduta_do_Servidor_CorenDF_2026.pdf', 1),
('Formulario_de_Requerimento_de_Ferias_RH.docx', 1),
('Politica_de_Seguranca_da_Informacao_TI_V2.pdf', 1),
('Instrucao_Normativa_Presidencia_01_2026.pdf', 1);
