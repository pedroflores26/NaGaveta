-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30-Nov-2026 às 19:44
-- Versão do servidor: 10.4.28-MariaDB
-- versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `jogo_futebol`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `calendario`
--

CREATE TABLE `calendario` (
  `id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `rodada` int(11) NOT NULL,
  `clube_casa_id` int(11) NOT NULL,
  `clube_fora_id` int(11) NOT NULL,
  `data_hora` datetime DEFAULT NULL,
  `local_partida` varchar(150) DEFAULT NULL,
  `gols_casa` int(11) DEFAULT NULL,
  `gols_fora` int(11) DEFAULT NULL,
  `status` enum('AGENDADA','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGENDADA'
) ;

-- --------------------------------------------------------

--
-- Estrutura da tabela `carreiras`
--

CREATE TABLE `carreiras` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL,
  `nome_save` varchar(100) NOT NULL,
  `temporada_atual` int(11) DEFAULT 1,
  `status` enum('ATIVA','FINALIZADA') DEFAULT 'ATIVA',
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `classificacao`
--

CREATE TABLE `classificacao` (
  `id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL,
  `pontos` int(11) DEFAULT 0,
  `jogos` int(11) DEFAULT 0,
  `vitorias` int(11) DEFAULT 0,
  `empates` int(11) DEFAULT 0,
  `derrotas` int(11) DEFAULT 0,
  `gols_pro` int(11) DEFAULT 0,
  `gols_contra` int(11) DEFAULT 0,
  `saldo_gols` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `clubes`
--

CREATE TABLE `clubes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `sigla` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `clubes`
--

INSERT INTO `clubes` (`id`, `nome`, `sigla`) VALUES
(1, 'Flamengo', 'FLA'),
(2, 'Corinthians', 'COR'),
(3, 'Palmeiras', 'PAL'),
(4, 'São Paulo', 'SAO'),
(5, 'Santos', 'SAN'),
(6, 'Vasco', 'VAS'),
(7, 'Fluminense', 'FLU'),
(8, 'Botafogo', 'BOT'),
(9, 'Grêmio', 'GRE'),
(10, 'Internacional', 'INT'),
(11, 'Cruzeiro', 'CRU'),
(12, 'Atlético-MG', 'CAM');

-- --------------------------------------------------------

--
-- Estrutura da tabela `copas`
--

CREATE TABLE `copas` (
  `id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `status` enum('AGUARDANDO','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGUARDANDO',
  `campeao_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `copa_confrontos`
--

CREATE TABLE `copa_confrontos` (
  `id` int(11) NOT NULL,
  `copa_id` int(11) NOT NULL,
  `fase` enum('QUARTAS','SEMIFINAL','FINAL') NOT NULL,
  `jogo` int(11) NOT NULL,
  `clube_casa_id` int(11) NOT NULL,
  `clube_fora_id` int(11) NOT NULL,
  `gols_casa` int(11) DEFAULT NULL,
  `gols_fora` int(11) DEFAULT NULL,
  `penaltis_casa` int(11) DEFAULT NULL,
  `penaltis_fora` int(11) DEFAULT NULL,
  `vencedor_id` int(11) DEFAULT NULL,
  `status` enum('AGENDADO','FINALIZADO') DEFAULT 'AGENDADO'
) ;

-- --------------------------------------------------------

--
-- Estrutura da tabela `copa_participantes`
--

CREATE TABLE `copa_participantes` (
  `id` int(11) NOT NULL,
  `copa_id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `elenco`
--

CREATE TABLE `elenco` (
  `id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `preco_compra` decimal(10,2) NOT NULL,
  `contratado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `equipes`
--

CREATE TABLE `equipes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `clube_id` int(11) DEFAULT NULL,
  `nome` varchar(100) NOT NULL,
  `modo` enum('ONLINE','CARREIRA') NOT NULL,
  `saldo` decimal(10,2) NOT NULL DEFAULT 100.00,
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `escalacao_jogadores`
--

CREATE TABLE `escalacao_jogadores` (
  `id` int(11) NOT NULL,
  `escalacao_id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `posicao_campo` varchar(20) NOT NULL,
  `numero_camisa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `escalacoes`
--

CREATE TABLE `escalacoes` (
  `id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `rodada_id` int(11) DEFAULT NULL,
  `formacao_id` int(11) NOT NULL,
  `modo` enum('ONLINE','CARREIRA') NOT NULL,
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `formacoes`
--

CREATE TABLE `formacoes` (
  `id` int(11) NOT NULL,
  `nome` varchar(10) NOT NULL,
  `goleiros` int(11) NOT NULL DEFAULT 1,
  `defensores` int(11) NOT NULL,
  `meio_campistas` int(11) NOT NULL,
  `atacantes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `formacoes`
--

INSERT INTO `formacoes` (`id`, `nome`, `goleiros`, `defensores`, `meio_campistas`, `atacantes`) VALUES
(1, '4-3-3', 1, 4, 3, 3),
(2, '4-4-2', 1, 4, 4, 2),
(3, '3-5-2', 1, 3, 5, 2),
(4, '4-2-3-1', 1, 4, 5, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `jogadores`
--

CREATE TABLE `jogadores` (
  `id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL,
  `nome` varchar(120) NOT NULL,
  `posicao` enum('GOL','ZAG','LAT','MEI','ATA') NOT NULL,
  `forca` int(11) NOT NULL DEFAULT 70,
  `status_elenco` enum('TITULAR','RESERVA') DEFAULT 'TITULAR',
  `nota_ataque` int(11) DEFAULT 50,
  `nota_passe` int(11) DEFAULT 50,
  `nota_defesa` int(11) DEFAULT 50,
  `nota_goleiro` int(11) DEFAULT 0,
  `preco_base` decimal(10,2) DEFAULT 5.00,
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `jogadores`
--

INSERT INTO `jogadores` (`id`, `clube_id`, `nome`, `posicao`, `forca`, `status_elenco`, `nota_ataque`, `nota_passe`, `nota_defesa`, `nota_goleiro`, `preco_base`, `ativo`) VALUES
(1, 1, 'Agustín Rossi', 'GOL', 88, 'TITULAR', 80, 86, 80, 93, 8.80, 1),
(2, 1, 'Matheus Cunha', 'GOL', 78, 'RESERVA', 70, 76, 70, 83, 7.80, 1),
(3, 1, 'Léo Pereira', 'ZAG', 84, 'TITULAR', 76, 82, 89, 0, 8.40, 1),
(4, 1, 'Léo Ortiz', 'ZAG', 86, 'TITULAR', 78, 84, 91, 0, 8.60, 1),
(5, 1, 'Alex Sandro', 'LAT', 82, 'TITULAR', 74, 85, 87, 0, 8.20, 1),
(6, 1, 'Guillermo Varela', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 7.90, 1),
(7, 1, 'Erick Pulgar', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 8.30, 1),
(8, 1, 'Jorginho', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 8.70, 1),
(9, 1, 'De la Cruz', 'MEI', 86, 'TITULAR', 86, 89, 78, 0, 8.60, 1),
(10, 1, 'Arrascaeta', 'ATA', 91, 'TITULAR', 96, 89, 83, 0, 9.10, 1),
(11, 1, 'Pedro', 'ATA', 90, 'TITULAR', 95, 88, 82, 0, 9.00, 1),
(12, 1, 'Bruno Henrique', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 8.60, 1),
(13, 2, 'Hugo Souza', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 8.60, 1),
(14, 2, 'Matheus Donelli', 'GOL', 74, 'RESERVA', 66, 72, 66, 79, 7.40, 1),
(15, 2, 'Gustavo Henrique', 'ZAG', 79, 'TITULAR', 71, 77, 84, 0, 7.90, 1),
(16, 2, 'André Ramalho', 'ZAG', 82, 'TITULAR', 74, 80, 87, 0, 8.20, 1),
(17, 2, 'Matheus Bidu', 'LAT', 77, 'TITULAR', 69, 80, 82, 0, 7.70, 1),
(18, 2, 'Matheuzinho', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(19, 2, 'Raniele', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 8.10, 1),
(20, 2, 'Breno Bidon', 'MEI', 78, 'TITULAR', 78, 81, 70, 0, 7.80, 1),
(21, 2, 'Maycon', 'MEI', 79, 'TITULAR', 79, 82, 71, 0, 7.90, 1),
(22, 2, 'Rodrigo Garro', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 8.70, 1),
(23, 2, 'Yuri Alberto', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 1),
(24, 2, 'Memphis Depay', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 8.90, 1),
(25, 3, 'Weverton', 'GOL', 88, 'TITULAR', 80, 86, 80, 93, 8.80, 1),
(26, 3, 'Marcelo Lomba', 'GOL', 78, 'RESERVA', 70, 76, 70, 83, 7.80, 1),
(27, 3, 'Gustavo Gómez', 'ZAG', 90, 'TITULAR', 82, 88, 95, 0, 9.00, 1),
(28, 3, 'Murilo', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(29, 3, 'Piquerez', 'LAT', 86, 'TITULAR', 78, 89, 91, 0, 8.60, 1),
(30, 3, 'Marcos Rocha', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(31, 3, 'Aníbal Moreno', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 8.40, 1),
(32, 3, 'Richard Ríos', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 8.50, 1),
(33, 3, 'Raphael Veiga', 'MEI', 88, 'TITULAR', 88, 91, 80, 0, 8.80, 1),
(34, 3, 'Estêvão', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 8.90, 1),
(35, 3, 'Vitor Roque', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 8.70, 1),
(36, 3, 'Felipe Anderson', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 1),
(37, 4, 'Rafael', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 8.60, 1),
(38, 4, 'Jandrei', 'GOL', 76, 'RESERVA', 68, 74, 68, 81, 7.60, 1),
(39, 4, 'Arboleda', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(40, 4, 'Alan Franco', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 8.30, 1),
(41, 4, 'Welington', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 7.90, 1),
(42, 4, 'Igor Vinícius', 'LAT', 78, 'TITULAR', 70, 81, 83, 0, 7.80, 1),
(43, 4, 'Pablo Maia', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 8.40, 1),
(44, 4, 'Alisson', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 8.20, 1),
(45, 4, 'Lucas Moura', 'MEI', 89, 'TITULAR', 89, 92, 81, 0, 8.90, 1),
(46, 4, 'Luciano', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 1),
(47, 4, 'Calleri', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 8.70, 1),
(48, 4, 'Ferreira', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 8.20, 1),
(49, 5, 'Gabriel Brazão', 'GOL', 82, 'TITULAR', 74, 80, 74, 87, 8.20, 1),
(50, 5, 'João Paulo', 'GOL', 81, 'RESERVA', 73, 79, 73, 86, 8.10, 1),
(51, 5, 'Gil', 'ZAG', 80, 'TITULAR', 72, 78, 85, 0, 8.00, 1),
(52, 5, 'João Basso', 'ZAG', 77, 'TITULAR', 69, 75, 82, 0, 7.70, 1),
(53, 5, 'Guilherme', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(54, 5, 'Hayner', 'LAT', 75, 'TITULAR', 67, 78, 80, 0, 7.50, 1),
(55, 5, 'João Schmidt', 'MEI', 80, 'TITULAR', 80, 83, 72, 0, 8.00, 1),
(56, 5, 'Diego Pituca', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 8.20, 1),
(57, 5, 'Giuliano', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 8.10, 1),
(58, 5, 'Neymar', 'ATA', 92, 'TITULAR', 97, 90, 84, 0, 9.20, 1),
(59, 5, 'Guilherme Augusto', 'ATA', 80, 'TITULAR', 85, 78, 72, 0, 8.00, 1),
(60, 5, 'Weslley Patati', 'ATA', 77, 'TITULAR', 82, 75, 69, 0, 7.70, 1),
(61, 6, 'Léo Jardim', 'GOL', 85, 'TITULAR', 77, 83, 77, 90, 8.50, 1),
(62, 6, 'Pablo', 'GOL', 74, 'RESERVA', 66, 72, 66, 79, 7.40, 1),
(63, 6, 'João Victor', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 8.30, 1),
(64, 6, 'Lucas Freitas', 'ZAG', 76, 'TITULAR', 68, 74, 81, 0, 7.60, 1),
(65, 6, 'Lucas Piton', 'LAT', 82, 'TITULAR', 74, 85, 87, 0, 8.20, 1),
(66, 6, 'Paulo Henrique', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 7.90, 1),
(67, 6, 'Hugo Moura', 'MEI', 79, 'TITULAR', 79, 82, 71, 0, 7.90, 1),
(68, 6, 'Mateus Carvalho', 'MEI', 77, 'TITULAR', 77, 80, 69, 0, 7.70, 1),
(69, 6, 'Payet', 'MEI', 86, 'TITULAR', 86, 89, 78, 0, 8.60, 1),
(70, 6, 'Philippe Coutinho', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 8.70, 1),
(71, 6, 'Rayan', 'ATA', 80, 'TITULAR', 85, 78, 72, 0, 8.00, 1),
(72, 6, 'Vegetti', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 1),
(73, 7, 'Fábio', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 8.60, 1),
(74, 7, 'Vitor Eudes', 'GOL', 73, 'RESERVA', 65, 71, 65, 78, 7.30, 1),
(75, 7, 'Thiago Silva', 'ZAG', 89, 'TITULAR', 81, 87, 94, 0, 8.90, 1),
(76, 7, 'Ignácio', 'ZAG', 80, 'TITULAR', 72, 78, 85, 0, 8.00, 1),
(77, 7, 'Marcelo', 'LAT', 84, 'TITULAR', 76, 87, 89, 0, 8.40, 1),
(78, 7, 'Samuel Xavier', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(79, 7, 'Martinelli', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 8.30, 1),
(80, 7, 'André', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 8.70, 1),
(81, 7, 'Ganso', 'MEI', 86, 'TITULAR', 86, 89, 78, 0, 8.60, 1),
(82, 7, 'Jhon Arias', 'ATA', 88, 'TITULAR', 93, 86, 80, 0, 8.80, 1),
(83, 7, 'Cano', 'ATA', 88, 'TITULAR', 93, 86, 80, 0, 8.80, 1),
(84, 7, 'Keno', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 8.20, 1),
(85, 8, 'John', 'GOL', 84, 'TITULAR', 76, 82, 76, 89, 8.40, 1),
(86, 8, 'Raul', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 7.50, 1),
(87, 8, 'Alexander Barboza', 'ZAG', 84, 'TITULAR', 76, 82, 89, 0, 8.40, 1),
(88, 8, 'Bastos', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(89, 8, 'Alex Telles', 'LAT', 84, 'TITULAR', 76, 87, 89, 0, 8.40, 1),
(90, 8, 'Vitinho', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(91, 8, 'Marlon Freitas', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 8.50, 1),
(92, 8, 'Gregore', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 8.30, 1),
(93, 8, 'Eduardo', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 8.20, 1),
(94, 8, 'Jeffinho', 'ATA', 83, 'TITULAR', 88, 81, 75, 0, 8.30, 1),
(95, 8, 'Igor Jesus', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 8.60, 1),
(96, 8, 'Luiz Henrique', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 8.90, 1),
(97, 9, 'Tiago Volpi', 'GOL', 82, 'TITULAR', 74, 80, 74, 87, 8.20, 1),
(98, 9, 'Gabriel Grando', 'GOL', 77, 'RESERVA', 69, 75, 69, 82, 7.70, 1),
(99, 9, 'Walter Kannemann', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 8.30, 1),
(100, 9, 'Wagner Leonardo', 'ZAG', 80, 'TITULAR', 72, 78, 85, 0, 8.00, 1),
(101, 9, 'Marlon', 'LAT', 81, 'TITULAR', 73, 84, 86, 0, 8.10, 1),
(102, 9, 'João Pedro', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 7.90, 1),
(103, 9, 'Villasanti', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 8.50, 1),
(104, 9, 'Dodi', 'MEI', 79, 'TITULAR', 79, 82, 71, 0, 7.90, 1),
(105, 9, 'Cristaldo', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 8.40, 1),
(106, 9, 'Braithwaite', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 8.60, 1),
(107, 9, 'Pavón', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 8.20, 1),
(108, 9, 'Amuzu', 'ATA', 81, 'TITULAR', 86, 79, 73, 0, 8.10, 1),
(109, 10, 'Sergio Rochet', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 8.60, 1),
(110, 10, 'Anthoni', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 7.50, 1),
(111, 10, 'Vitão', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(112, 10, 'Gabriel Mercado', 'ZAG', 82, 'TITULAR', 74, 80, 87, 0, 8.20, 1),
(113, 10, 'Bernabei', 'LAT', 84, 'TITULAR', 76, 87, 89, 0, 8.40, 1),
(114, 10, 'Bruno Gomes', 'LAT', 81, 'TITULAR', 73, 84, 86, 0, 8.10, 1),
(115, 10, 'Fernando', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 8.30, 1),
(116, 10, 'Bruno Henrique', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 8.20, 1),
(117, 10, 'Alan Patrick', 'MEI', 88, 'TITULAR', 88, 91, 80, 0, 8.80, 1),
(118, 10, 'Wesley', 'ATA', 84, 'TITULAR', 89, 82, 76, 0, 8.40, 1),
(119, 10, 'Rafael Borré', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 8.60, 1),
(120, 10, 'Enner Valencia', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 1),
(121, 11, 'Cássio', 'GOL', 88, 'TITULAR', 80, 86, 80, 93, 8.80, 1),
(122, 11, 'Anderson', 'GOL', 78, 'RESERVA', 70, 76, 70, 83, 7.80, 1),
(123, 11, 'Fabrício Bruno', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(124, 11, 'Lucas Villalba', 'ZAG', 82, 'TITULAR', 74, 80, 87, 0, 8.20, 1),
(125, 11, 'Kaiki', 'LAT', 78, 'TITULAR', 70, 81, 83, 0, 7.80, 1),
(126, 11, 'William', 'LAT', 83, 'TITULAR', 75, 86, 88, 0, 8.30, 1),
(127, 11, 'Lucas Romero', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 8.40, 1),
(128, 11, 'Lucas Silva', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 8.10, 1),
(129, 11, 'Matheus Pereira', 'MEI', 89, 'TITULAR', 89, 92, 81, 0, 8.90, 1),
(130, 11, 'Gabriel Barbosa', 'ATA', 88, 'TITULAR', 93, 86, 80, 0, 8.80, 1),
(131, 11, 'Kaio Jorge', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 1),
(132, 11, 'Dudu', 'ATA', 84, 'TITULAR', 89, 82, 76, 0, 8.40, 1),
(133, 12, 'Everson', 'GOL', 87, 'TITULAR', 79, 85, 79, 92, 8.70, 1),
(134, 12, 'Matheus Mendes', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 7.50, 1),
(135, 12, 'Junior Alonso', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(136, 12, 'Lyanco', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 8.30, 1),
(137, 12, 'Guilherme Arana', 'LAT', 88, 'TITULAR', 80, 91, 93, 0, 8.80, 1),
(138, 12, 'Saravia', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(139, 12, 'Alan Franco', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 8.30, 1),
(140, 12, 'Gustavo Scarpa', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 8.70, 1),
(141, 12, 'Igor Gomes', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 8.10, 1),
(142, 12, 'Hulk', 'ATA', 91, 'TITULAR', 96, 89, 83, 0, 9.10, 1),
(143, 12, 'Deyverson', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 8.20, 1),
(144, 12, 'Paulinho', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 8.90, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `lances`
--

CREATE TABLE `lances` (
  `id` int(11) NOT NULL,
  `leilao_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `leiloes`
--

CREATE TABLE `leiloes` (
  `id` int(11) NOT NULL,
  `liga_id` int(11) NOT NULL,
  `rodada_id` int(11) DEFAULT NULL,
  `jogador_id` int(11) NOT NULL,
  `valor_atual` decimal(10,2) DEFAULT 0.00,
  `usuario_lider_id` int(11) DEFAULT NULL,
  `proximo_usuario_id` int(11) DEFAULT NULL,
  `inicio_em` datetime NOT NULL,
  `encerra_em` datetime NOT NULL,
  `status` enum('AGUARDANDO','ABERTO','FINALIZADO','CANCELADO') DEFAULT 'AGUARDANDO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ligas_online`
--

CREATE TABLE `ligas_online` (
  `id` int(11) NOT NULL,
  `criador_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `codigo_convite` varchar(20) DEFAULT NULL,
  `status` enum('AGUARDANDO','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGUARDANDO',
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `liga_participantes`
--

CREATE TABLE `liga_participantes` (
  `id` int(11) NOT NULL,
  `liga_id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `data_entrada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `partidas_online`
--

CREATE TABLE `partidas_online` (
  `id` int(11) NOT NULL,
  `liga_id` int(11) NOT NULL,
  `rodada_id` int(11) NOT NULL,
  `equipe_casa_id` int(11) NOT NULL,
  `equipe_fora_id` int(11) NOT NULL,
  `gols_casa` int(11) DEFAULT 0,
  `gols_fora` int(11) DEFAULT 0,
  `pontos_casa` decimal(8,2) DEFAULT 0.00,
  `pontos_fora` decimal(8,2) DEFAULT 0.00,
  `status` enum('AGENDADA','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGENDADA',
  `jogada_em` datetime DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estrutura da tabela `pontuacao_jogadores`
--

CREATE TABLE `pontuacao_jogadores` (
  `id` int(11) NOT NULL,
  `rodada_id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `pontos` decimal(8,2) NOT NULL DEFAULT 0.00,
  `desempenho` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`desempenho`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `rodadas_online`
--

CREATE TABLE `rodadas_online` (
  `id` int(11) NOT NULL,
  `liga_id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `data_inicio` datetime DEFAULT NULL,
  `data_fim` datetime DEFAULT NULL,
  `status` enum('AGUARDANDO','ABERTA','FINALIZADA') DEFAULT 'AGUARDANDO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `temporadas`
--

CREATE TABLE `temporadas` (
  `id` int(11) NOT NULL,
  `carreira_id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `ano` int(11) NOT NULL,
  `status` enum('AGUARDANDO','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGUARDANDO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `calendario`
--
ALTER TABLE `calendario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clube_casa_id` (`clube_casa_id`),
  ADD KEY `clube_fora_id` (`clube_fora_id`),
  ADD KEY `idx_calendario_rodada` (`temporada_id`,`rodada`),
  ADD KEY `idx_calendario_agenda` (`local_partida`,`data_hora`);

--
-- Índices para tabela `carreiras`
--
ALTER TABLE `carreiras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `equipe_id` (`equipe_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices para tabela `classificacao`
--
ALTER TABLE `classificacao`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `temporada_id` (`temporada_id`,`clube_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices para tabela `clubes`
--
ALTER TABLE `clubes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `copas`
--
ALTER TABLE `copas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `temporada_id` (`temporada_id`),
  ADD KEY `campeao_id` (`campeao_id`);

--
-- Índices para tabela `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `copa_id` (`copa_id`,`fase`,`jogo`),
  ADD KEY `clube_casa_id` (`clube_casa_id`),
  ADD KEY `clube_fora_id` (`clube_fora_id`),
  ADD KEY `vencedor_id` (`vencedor_id`);

--
-- Índices para tabela `copa_participantes`
--
ALTER TABLE `copa_participantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `copa_id` (`copa_id`,`clube_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices para tabela `elenco`
--
ALTER TABLE `elenco`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `equipe_id` (`equipe_id`,`jogador_id`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices para tabela `equipes`
--
ALTER TABLE `equipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices para tabela `escalacao_jogadores`
--
ALTER TABLE `escalacao_jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `escalacao_id` (`escalacao_id`,`jogador_id`),
  ADD UNIQUE KEY `escalacao_id_2` (`escalacao_id`,`posicao_campo`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices para tabela `escalacoes`
--
ALTER TABLE `escalacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `equipe_id` (`equipe_id`),
  ADD KEY `rodada_id` (`rodada_id`),
  ADD KEY `formacao_id` (`formacao_id`);

--
-- Índices para tabela `formacoes`
--
ALTER TABLE `formacoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `jogadores`
--
ALTER TABLE `jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_jogador_clube` (`clube_id`,`nome`);

--
-- Índices para tabela `lances`
--
ALTER TABLE `lances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_lances_leilao` (`leilao_id`,`criado_em`);

--
-- Índices para tabela `leiloes`
--
ALTER TABLE `leiloes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `liga_id` (`liga_id`),
  ADD KEY `rodada_id` (`rodada_id`),
  ADD KEY `jogador_id` (`jogador_id`),
  ADD KEY `usuario_lider_id` (`usuario_lider_id`),
  ADD KEY `proximo_usuario_id` (`proximo_usuario_id`);

--
-- Índices para tabela `ligas_online`
--
ALTER TABLE `ligas_online`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_convite` (`codigo_convite`),
  ADD KEY `criador_id` (`criador_id`);

--
-- Índices para tabela `liga_participantes`
--
ALTER TABLE `liga_participantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `liga_id` (`liga_id`,`equipe_id`),
  ADD KEY `equipe_id` (`equipe_id`);

--
-- Índices para tabela `partidas_online`
--
ALTER TABLE `partidas_online`
  ADD PRIMARY KEY (`id`),
  ADD KEY `liga_id` (`liga_id`),
  ADD KEY `rodada_id` (`rodada_id`),
  ADD KEY `equipe_casa_id` (`equipe_casa_id`),
  ADD KEY `equipe_fora_id` (`equipe_fora_id`);

--
-- Índices para tabela `pontuacao_jogadores`
--
ALTER TABLE `pontuacao_jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rodada_id` (`rodada_id`,`jogador_id`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices para tabela `rodadas_online`
--
ALTER TABLE `rodadas_online`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `liga_id` (`liga_id`,`numero`);

--
-- Índices para tabela `temporadas`
--
ALTER TABLE `temporadas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carreira_id` (`carreira_id`,`numero`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `calendario`
--
ALTER TABLE `calendario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `carreiras`
--
ALTER TABLE `carreiras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `classificacao`
--
ALTER TABLE `classificacao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `clubes`
--
ALTER TABLE `clubes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `copas`
--
ALTER TABLE `copas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `copa_participantes`
--
ALTER TABLE `copa_participantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `elenco`
--
ALTER TABLE `elenco`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `equipes`
--
ALTER TABLE `equipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `escalacao_jogadores`
--
ALTER TABLE `escalacao_jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `escalacoes`
--
ALTER TABLE `escalacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `formacoes`
--
ALTER TABLE `formacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `jogadores`
--
ALTER TABLE `jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT de tabela `lances`
--
ALTER TABLE `lances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `leiloes`
--
ALTER TABLE `leiloes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `ligas_online`
--
ALTER TABLE `ligas_online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `liga_participantes`
--
ALTER TABLE `liga_participantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `partidas_online`
--
ALTER TABLE `partidas_online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pontuacao_jogadores`
--
ALTER TABLE `pontuacao_jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `rodadas_online`
--
ALTER TABLE `rodadas_online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `temporadas`
--
ALTER TABLE `temporadas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `calendario`
--
ALTER TABLE `calendario`
  ADD CONSTRAINT `calendario_ibfk_1` FOREIGN KEY (`temporada_id`) REFERENCES `temporadas` (`id`),
  ADD CONSTRAINT `calendario_ibfk_2` FOREIGN KEY (`clube_casa_id`) REFERENCES `clubes` (`id`),
  ADD CONSTRAINT `calendario_ibfk_3` FOREIGN KEY (`clube_fora_id`) REFERENCES `clubes` (`id`);

--
-- Limitadores para a tabela `carreiras`
--
ALTER TABLE `carreiras`
  ADD CONSTRAINT `carreiras_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `carreiras_ibfk_2` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `carreiras_ibfk_3` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Limitadores para a tabela `classificacao`
--
ALTER TABLE `classificacao`
  ADD CONSTRAINT `classificacao_ibfk_1` FOREIGN KEY (`temporada_id`) REFERENCES `temporadas` (`id`),
  ADD CONSTRAINT `classificacao_ibfk_2` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Limitadores para a tabela `copas`
--
ALTER TABLE `copas`
  ADD CONSTRAINT `copas_ibfk_1` FOREIGN KEY (`temporada_id`) REFERENCES `temporadas` (`id`),
  ADD CONSTRAINT `copas_ibfk_2` FOREIGN KEY (`campeao_id`) REFERENCES `clubes` (`id`);

--
-- Limitadores para a tabela `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  ADD CONSTRAINT `copa_confrontos_ibfk_1` FOREIGN KEY (`copa_id`) REFERENCES `copas` (`id`),
  ADD CONSTRAINT `copa_confrontos_ibfk_2` FOREIGN KEY (`clube_casa_id`) REFERENCES `clubes` (`id`),
  ADD CONSTRAINT `copa_confrontos_ibfk_3` FOREIGN KEY (`clube_fora_id`) REFERENCES `clubes` (`id`),
  ADD CONSTRAINT `copa_confrontos_ibfk_4` FOREIGN KEY (`vencedor_id`) REFERENCES `clubes` (`id`);

--
-- Limitadores para a tabela `copa_participantes`
--
ALTER TABLE `copa_participantes`
  ADD CONSTRAINT `copa_participantes_ibfk_1` FOREIGN KEY (`copa_id`) REFERENCES `copas` (`id`),
  ADD CONSTRAINT `copa_participantes_ibfk_2` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Limitadores para a tabela `elenco`
--
ALTER TABLE `elenco`
  ADD CONSTRAINT `elenco_ibfk_1` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `elenco_ibfk_2` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`);

--
-- Limitadores para a tabela `equipes`
--
ALTER TABLE `equipes`
  ADD CONSTRAINT `equipes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `equipes_ibfk_2` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Limitadores para a tabela `escalacao_jogadores`
--
ALTER TABLE `escalacao_jogadores`
  ADD CONSTRAINT `escalacao_jogadores_ibfk_1` FOREIGN KEY (`escalacao_id`) REFERENCES `escalacoes` (`id`),
  ADD CONSTRAINT `escalacao_jogadores_ibfk_2` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`);

--
-- Limitadores para a tabela `escalacoes`
--
ALTER TABLE `escalacoes`
  ADD CONSTRAINT `escalacoes_ibfk_1` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `escalacoes_ibfk_2` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `escalacoes_ibfk_3` FOREIGN KEY (`formacao_id`) REFERENCES `formacoes` (`id`);

--
-- Limitadores para a tabela `jogadores`
--
ALTER TABLE `jogadores`
  ADD CONSTRAINT `jogadores_ibfk_1` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Limitadores para a tabela `lances`
--
ALTER TABLE `lances`
  ADD CONSTRAINT `lances_ibfk_1` FOREIGN KEY (`leilao_id`) REFERENCES `leiloes` (`id`),
  ADD CONSTRAINT `lances_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Limitadores para a tabela `leiloes`
--
ALTER TABLE `leiloes`
  ADD CONSTRAINT `leiloes_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_2` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_3` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_4` FOREIGN KEY (`usuario_lider_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_5` FOREIGN KEY (`proximo_usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Limitadores para a tabela `ligas_online`
--
ALTER TABLE `ligas_online`
  ADD CONSTRAINT `ligas_online_ibfk_1` FOREIGN KEY (`criador_id`) REFERENCES `usuarios` (`id`);

--
-- Limitadores para a tabela `liga_participantes`
--
ALTER TABLE `liga_participantes`
  ADD CONSTRAINT `liga_participantes_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`),
  ADD CONSTRAINT `liga_participantes_ibfk_2` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`);

--
-- Limitadores para a tabela `partidas_online`
--
ALTER TABLE `partidas_online`
  ADD CONSTRAINT `partidas_online_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`),
  ADD CONSTRAINT `partidas_online_ibfk_2` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `partidas_online_ibfk_3` FOREIGN KEY (`equipe_casa_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `partidas_online_ibfk_4` FOREIGN KEY (`equipe_fora_id`) REFERENCES `equipes` (`id`);

--
-- Limitadores para a tabela `pontuacao_jogadores`
--
ALTER TABLE `pontuacao_jogadores`
  ADD CONSTRAINT `pontuacao_jogadores_ibfk_1` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `pontuacao_jogadores_ibfk_2` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`);

--
-- Limitadores para a tabela `rodadas_online`
--
ALTER TABLE `rodadas_online`
  ADD CONSTRAINT `rodadas_online_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`);

--
-- Limitadores para a tabela `temporadas`
--
ALTER TABLE `temporadas`
  ADD CONSTRAINT `temporadas_ibfk_1` FOREIGN KEY (`carreira_id`) REFERENCES `carreiras` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
