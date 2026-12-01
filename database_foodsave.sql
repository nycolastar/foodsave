-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 19/05/2026 às 20:20
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: selecione no phpMyAdmin o banco criado no painel da hospedagem antes de importar.
-- Em hospedagens compartilhadas, normalmente nao e permitido criar/selecionar o banco por SQL.
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cadastrar_alimento`
--
CREATE TABLE `cadastrar_alimento` (
  `id` int(11) NOT NULL,
  `restaurante_id` int(11) NOT NULL,
  `ong_id` int(11) DEFAULT NULL,
  `codigo_coleta` varchar(6) DEFAULT NULL,
  `coleta_concluida_em` datetime DEFAULT NULL,
  `nome_alimento` varchar(150) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `retirar_ate` date NOT NULL,
  `cep` varchar(9) NOT NULL,
  `rua` varchar(150) NOT NULL,
  `numero` varchar(10) NOT NULL,
  `complemento` varchar(100) DEFAULT NULL,
  `bairro` varchar(100) NOT NULL,
  `cidade` varchar(100) NOT NULL,
  `uf` char(2) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cadastrar_alimento`
--

INSERT INTO `cadastrar_alimento` (`id`, `restaurante_id`, `ong_id`, `codigo_coleta`, `coleta_concluida_em`, `nome_alimento`, `quantidade`, `retirar_ate`, `cep`, `rua`, `numero`, `complemento`, `bairro`, `cidade`, `uf`, `criado_em`) VALUES
(2, 101, NULL, NULL, NULL, 'Arroz branco cozido', 12, '2026-06-14', '18010-070', 'Rua Brigadeiro Tobias', '450', NULL, 'Centro', 'Sorocaba', 'SP', '2026-05-19 18:00:28'),
(3, 101, NULL, NULL, NULL, 'Feijao carioca cozido', 9, '2026-06-14', '18010-070', 'Rua Brigadeiro Tobias', '450', NULL, 'Centro', 'Sorocaba', 'SP', '2026-05-19 18:00:28'),
(4, 101, NULL, NULL, NULL, 'Legumes assados', 7, '2026-06-14', '18010-070', 'Rua Brigadeiro Tobias', '450', NULL, 'Centro', 'Sorocaba', 'SP', '2026-05-19 18:00:28'),
(5, 102, NULL, NULL, NULL, 'Macarrao ao sugo', 10, '2026-06-14', '18010-080', 'Rua XV de Novembro', '612', NULL, 'Centro', 'Sorocaba', 'SP', '2026-05-19 18:00:28'),
(6, 102, NULL, NULL, NULL, 'Pao italiano fatiado', 18, '2026-06-14', '18010-080', 'Rua XV de Novembro', '612', NULL, 'Centro', 'Sorocaba', 'SP', '2026-05-19 18:00:28'),
(7, 102, NULL, NULL, NULL, 'Molho bolonhesa', 6, '2026-06-14', '18010-080', 'Rua XV de Novembro', '612', NULL, 'Centro', 'Sorocaba', 'SP', '2026-05-19 18:00:28'),
(8, 103, NULL, NULL, NULL, 'Frango grelhado', 8, '2026-06-14', '18520-000', 'Rua Doutor Soares Hungria', '380', NULL, 'Centro', 'Cerquilho', 'SP', '2026-05-19 18:00:28'),
(9, 103, NULL, NULL, NULL, 'Pure de batata', 11, '2026-06-14', '18520-000', 'Rua Doutor Soares Hungria', '380', NULL, 'Centro', 'Cerquilho', 'SP', '2026-05-19 18:00:28'),
(10, 103, NULL, NULL, NULL, 'Salada de folhas', 6, '2026-06-14', '18520-000', 'Rua Doutor Soares Hungria', '380', NULL, 'Centro', 'Cerquilho', 'SP', '2026-05-19 18:00:28'),
(11, 104, NULL, NULL, NULL, 'Arroz carreteiro', 10, '2026-06-14', '18185-000', 'Rua Coronel Moraes Cunha', '290', NULL, 'Centro', 'Pilar do Sul', 'SP', '2026-05-19 18:00:28'),
(12, 104, NULL, NULL, NULL, 'Farofa temperada', 8, '2026-06-14', '18185-000', 'Rua Coronel Moraes Cunha', '290', NULL, 'Centro', 'Pilar do Sul', 'SP', '2026-05-19 18:00:28'),
(13, 104, NULL, NULL, NULL, 'Couve refogada', 5, '2026-06-14', '18185-000', 'Rua Coronel Moraes Cunha', '290', NULL, 'Centro', 'Pilar do Sul', 'SP', '2026-05-19 18:00:28'),
(14, 105, NULL, NULL, NULL, 'Carne assada fatiada', 7, '2026-06-14', '18110-005', 'Avenida 31 de Marco', '1180', NULL, 'Centro', 'Votorantim', 'SP', '2026-05-19 18:00:28'),
(15, 105, NULL, NULL, NULL, 'Arroz com legumes', 12, '2026-06-14', '18110-005', 'Avenida 31 de Marco', '1180', NULL, 'Centro', 'Votorantim', 'SP', '2026-05-19 18:00:28'),
(16, 105, NULL, NULL, NULL, 'Mandioca cozida', 9, '2026-06-14', '18110-005', 'Avenida 31 de Marco', '1180', NULL, 'Centro', 'Votorantim', 'SP', '2026-05-19 18:00:28'),
(17, 106, NULL, NULL, NULL, 'Sopa de legumes', 15, '2026-06-14', '18110-050', 'Rua Professor Jose do Carmo Madureira', '140', NULL, 'Centro', 'Votorantim', 'SP', '2026-05-19 18:00:28'),
(18, 106, NULL, NULL, NULL, 'Risoto de frango', 8, '2026-06-14', '18110-050', 'Rua Professor Jose do Carmo Madureira', '140', NULL, 'Centro', 'Votorantim', 'SP', '2026-05-19 18:00:28'),
(19, 106, NULL, NULL, NULL, 'Bolo simples em fatias', 20, '2026-06-14', '18110-050', 'Rua Professor Jose do Carmo Madureira', '140', NULL, 'Centro', 'Votorantim', 'SP', '2026-05-19 18:00:28'),
(20, 101, NULL, NULL, NULL, 'Bananas maduras', 16, '2026-06-14', '18010-070', 'Rua Brigadeiro Tobias', '450', NULL, 'Centro', 'Sorocaba', 'SP', '2026-05-19 18:00:28'),
(21, 104, NULL, NULL, NULL, 'Pao frances', 25, '2026-06-14', '18185-000', 'Rua Coronel Moraes Cunha', '290', NULL, 'Centro', 'Pilar do Sul', 'SP', '2026-05-19 18:00:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `ong`
--

CREATE TABLE `ong` (
  `id` int(11) NOT NULL,
  `cnpj` varchar(18) NOT NULL,
  `razao_social` varchar(150) NOT NULL,
  `sigla` varchar(20) DEFAULT NULL,
  `nome_fantasia` varchar(150) NOT NULL,
  `area_atuacao` varchar(100) DEFAULT NULL,
  `cep` varchar(9) NOT NULL,
  `rua` varchar(150) NOT NULL,
  `numero` varchar(10) NOT NULL,
  `complemento` varchar(100) DEFAULT NULL,
  `bairro` varchar(100) NOT NULL,
  `cidade` varchar(100) NOT NULL,
  `uf` char(2) NOT NULL,
  `telefone` varchar(15) DEFAULT NULL,
  `celular` varchar(15) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ong`
--

INSERT INTO `ong` (`id`, `cnpj`, `razao_social`, `sigla`, `nome_fantasia`, `area_atuacao`, `cep`, `rua`, `numero`, `complemento`, `bairro`, `cidade`, `uf`, `telefone`, `celular`, `email`, `senha`, `criado_em`) VALUES
(101, '10.100.100/0001-01', 'Associacao Mesa Solidaria Sorocaba', 'MSS', 'Mesa Solidaria Sorocaba', 'Assistencia alimentar', '18010-070', 'Rua Brigadeiro Tobias', '312', 'Sala 2', 'Centro', 'Sorocaba', 'SP', '(15) 3231-1001', '(15) 99100-1001', 'ong.sorocaba1@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(102, '10.100.100/0001-02', 'Instituto Esperanca de Sorocaba', 'IES', 'Instituto Esperanca Sorocaba', 'Acolhimento social', '18010-080', 'Rua XV de Novembro', '845', NULL, 'Centro', 'Sorocaba', 'SP', '(15) 3231-1002', '(15) 99100-1002', 'ong.sorocaba2@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(103, '10.100.100/0001-03', 'Associacao Maos Unidas Cerquilho', 'AMUC', 'Maos Unidas Cerquilho', 'Distribuicao de cestas', '18520-000', 'Rua Doutor Soares Hungria', '210', NULL, 'Centro', 'Cerquilho', 'SP', '(15) 3284-1003', '(15) 99100-1003', 'ong.cerquilho@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(104, '10.100.100/0001-04', 'Projeto Vida Nova Pilar do Sul', 'PVN', 'Vida Nova Pilar do Sul', 'Assistencia familiar', '18185-000', 'Rua Coronel Moraes Cunha', '156', NULL, 'Centro', 'Pilar do Sul', 'SP', '(15) 3278-1004', '(15) 99100-1004', 'ong.pilar@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(105, '10.100.100/0001-05', 'Rede Solidaria Votorantim', 'RSV', 'Rede Solidaria Votorantim', 'Seguranca alimentar', '18110-005', 'Avenida 31 de Marco', '920', NULL, 'Centro', 'Votorantim', 'SP', '(15) 3243-1005', '(15) 99100-1005', 'ong.votorantim1@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(106, '10.100.100/0001-06', 'Casa de Apoio Bom Caminho', 'CABC', 'Bom Caminho Votorantim', 'Apoio comunitario', '18110-050', 'Rua Professor Jose do Carmo Madureira', '88', NULL, 'Centro', 'Votorantim', 'SP', '(15) 3243-1006', '(15) 99100-1006', 'ong.votorantim2@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `restaurante`
--

CREATE TABLE `restaurante` (
  `id` int(11) NOT NULL,
  `cnpj` varchar(18) NOT NULL,
  `razao_social` varchar(150) NOT NULL,
  `sigla` varchar(20) DEFAULT NULL,
  `nome_fantasia` varchar(150) NOT NULL,
  `tipo_culinaria` varchar(100) DEFAULT NULL,
  `cep` varchar(9) NOT NULL,
  `rua` varchar(150) NOT NULL,
  `numero` varchar(10) NOT NULL,
  `complemento` varchar(100) DEFAULT NULL,
  `bairro` varchar(100) NOT NULL,
  `cidade` varchar(100) NOT NULL,
  `uf` char(2) NOT NULL,
  `telefone` varchar(15) DEFAULT NULL,
  `celular` varchar(15) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `restaurante`
--

INSERT INTO `restaurante` (`id`, `cnpj`, `razao_social`, `sigla`, `nome_fantasia`, `tipo_culinaria`, `cep`, `rua`, `numero`, `complemento`, `bairro`, `cidade`, `uf`, `telefone`, `celular`, `email`, `senha`, `criado_em`) VALUES
(101, '20.200.200/0001-01', 'Restaurante Central Sorocaba LTDA', 'RCS', 'Restaurante Central', 'Brasileira', '18010-070', 'Rua Brigadeiro Tobias', '450', NULL, 'Centro', 'Sorocaba', 'SP', '(15) 3232-2001', '(15) 99200-2001', 'rest.sorocaba1@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(102, '20.200.200/0001-02', 'Cantina XV Sorocaba LTDA', 'CXV', 'Cantina XV', 'Italiana', '18010-080', 'Rua XV de Novembro', '612', NULL, 'Centro', 'Sorocaba', 'SP', '(15) 3232-2002', '(15) 99200-2002', 'rest.sorocaba2@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(103, '20.200.200/0001-03', 'Sabor da Praca Cerquilho LTDA', 'SPC', 'Sabor da Praca', 'Caseira', '18520-000', 'Rua Doutor Soares Hungria', '380', NULL, 'Centro', 'Cerquilho', 'SP', '(15) 3284-2003', '(15) 99200-2003', 'rest.cerquilho@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(104, '20.200.200/0001-04', 'Fogao da Serra Pilar LTDA', 'FSP', 'Fogao da Serra', 'Mineira', '18185-000', 'Rua Coronel Moraes Cunha', '290', NULL, 'Centro', 'Pilar do Sul', 'SP', '(15) 3278-2004', '(15) 99200-2004', 'rest.pilar@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(105, '20.200.200/0001-05', 'Grill Avenida Votorantim LTDA', 'GAV', 'Grill Avenida', 'Churrasco', '18110-005', 'Avenida 31 de Marco', '1180', NULL, 'Centro', 'Votorantim', 'SP', '(15) 3243-2005', '(15) 99200-2005', 'rest.votorantim1@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28'),
(106, '20.200.200/0001-06', 'Bistro Madureira Votorantim LTDA', 'BMV', 'Bistro Madureira', 'Contemporanea', '18110-050', 'Rua Professor Jose do Carmo Madureira', '140', NULL, 'Centro', 'Votorantim', 'SP', '(15) 3243-2006', '(15) 99200-2006', 'rest.votorantim2@foodsave.test', '$2y$12$VPjktDzchMnm3iRB/oDkG.Acv7FmaTDst2O1o/uB1.wm7MAUOKqO.', '2026-05-19 18:00:28');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cadastrar_alimento`
--
ALTER TABLE `cadastrar_alimento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_alimento_restaurante` (`restaurante_id`),
  ADD KEY `fk_alimento_ong` (`ong_id`),
  ADD KEY `idx_codigo_coleta` (`codigo_coleta`);

--
-- Índices de tabela `ong`
--
ALTER TABLE `ong`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cnpj` (`cnpj`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `restaurante`
--
ALTER TABLE `restaurante`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cnpj` (`cnpj`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cadastrar_alimento`
--
ALTER TABLE `cadastrar_alimento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de tabela `ong`
--
ALTER TABLE `ong`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT de tabela `restaurante`
--
ALTER TABLE `restaurante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `cadastrar_alimento`
--
ALTER TABLE `cadastrar_alimento`
  ADD CONSTRAINT `fk_alimento_ong` FOREIGN KEY (`ong_id`) REFERENCES `ong` (`id`),
  ADD CONSTRAINT `fk_alimento_restaurante` FOREIGN KEY (`restaurante_id`) REFERENCES `restaurante` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- --------------------------------------------------------
-- Tabela para recuperação de senha
-- Criada para suportar o fluxo "Esqueci minha senha"
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `recuperacao_senha` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `token` varchar(64) NOT NULL,
  `tabela` enum('ONG','RESTAURANTE') NOT NULL,
  `expira_em` datetime NOT NULL,
  `usado` tinyint(1) NOT NULL DEFAULT 0,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE cadastrar_alimento
  ADD COLUMN codigo_coleta varchar(6) DEFAULT NULL AFTER ong_id,
  ADD COLUMN coleta_concluida_em datetime DEFAULT NULL AFTER codigo_coleta,
  ADD KEY idx_codigo_coleta (codigo_coleta);

UPDATE cadastrar_alimento
SET retirar_ate = '2026-06-14';

UPDATE cadastrar_alimento
SET codigo_coleta = UPPER(SUBSTRING(MD5(CONCAT(id, restaurante_id, ong_id, NOW())), 1, 6))
WHERE ong_id IS NOT NULL
  AND codigo_coleta IS NULL;
