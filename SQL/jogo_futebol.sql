-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 08/12/2026 às 17:01
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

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
-- Estrutura para tabela `calendario`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `calendario`
--

INSERT INTO `calendario` (`id`, `temporada_id`, `rodada`, `clube_casa_id`, `clube_fora_id`, `data_hora`, `local_partida`, `gols_casa`, `gols_fora`, `status`) VALUES
(1, 1, 1, 1, 12, '2026-12-05 16:00:00', 'Estádio do Flamengo', 2, 0, 'FINALIZADA'),
(2, 1, 1, 2, 11, '2026-12-05 18:30:00', 'Estádio do Corinthians', 2, 1, 'FINALIZADA'),
(3, 1, 1, 3, 10, '2026-12-05 21:00:00', 'Estádio do Palmeiras', 0, 0, 'FINALIZADA'),
(4, 1, 1, 4, 9, '2026-12-05 16:00:00', 'Estádio do São Paulo', 4, 5, 'FINALIZADA'),
(5, 1, 1, 5, 8, '2026-12-05 18:30:00', 'Estádio do Santos', 0, 2, 'FINALIZADA'),
(6, 1, 1, 6, 7, '2026-12-05 21:00:00', 'Estádio do Vasco', 1, 5, 'FINALIZADA'),
(7, 1, 2, 11, 1, '2026-12-12 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(8, 1, 2, 10, 12, '2026-12-12 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(9, 1, 2, 9, 2, '2026-12-12 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(10, 1, 2, 8, 3, '2026-12-12 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(11, 1, 2, 7, 4, '2026-12-12 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(12, 1, 2, 6, 5, '2026-12-12 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(13, 1, 3, 1, 10, '2026-12-19 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(14, 1, 3, 11, 9, '2026-12-19 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(15, 1, 3, 12, 8, '2026-12-19 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(16, 1, 3, 2, 7, '2026-12-19 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(17, 1, 3, 3, 6, '2026-12-19 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(18, 1, 3, 4, 5, '2026-12-19 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(19, 1, 4, 9, 1, '2026-12-26 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(20, 1, 4, 8, 10, '2026-12-26 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(21, 1, 4, 7, 11, '2026-12-26 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(22, 1, 4, 6, 12, '2026-12-26 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(23, 1, 4, 5, 2, '2026-12-26 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(24, 1, 4, 4, 3, '2026-12-26 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(25, 1, 5, 1, 8, '2027-01-02 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(26, 1, 5, 9, 7, '2027-01-02 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(27, 1, 5, 10, 6, '2027-01-02 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(28, 1, 5, 11, 5, '2027-01-02 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(29, 1, 5, 12, 4, '2027-01-02 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(30, 1, 5, 2, 3, '2027-01-02 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(31, 1, 6, 7, 1, '2027-01-09 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(32, 1, 6, 6, 8, '2027-01-09 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(33, 1, 6, 5, 9, '2027-01-09 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(34, 1, 6, 4, 10, '2027-01-09 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(35, 1, 6, 3, 11, '2027-01-09 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(36, 1, 6, 2, 12, '2027-01-09 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(37, 1, 7, 1, 6, '2027-01-16 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(38, 1, 7, 7, 5, '2027-01-16 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(39, 1, 7, 8, 4, '2027-01-16 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(40, 1, 7, 9, 3, '2027-01-16 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(41, 1, 7, 10, 2, '2027-01-16 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(42, 1, 7, 11, 12, '2027-01-16 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(43, 1, 8, 5, 1, '2027-01-23 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(44, 1, 8, 4, 6, '2027-01-23 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(45, 1, 8, 3, 7, '2027-01-23 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(46, 1, 8, 2, 8, '2027-01-23 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(47, 1, 8, 12, 9, '2027-01-23 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(48, 1, 8, 11, 10, '2027-01-23 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(49, 1, 9, 1, 4, '2027-01-30 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(50, 1, 9, 5, 3, '2027-01-30 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(51, 1, 9, 6, 2, '2027-01-30 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(52, 1, 9, 7, 12, '2027-01-30 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(53, 1, 9, 8, 11, '2027-01-30 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(54, 1, 9, 9, 10, '2027-01-30 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(55, 1, 10, 3, 1, '2027-02-06 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(56, 1, 10, 2, 4, '2027-02-06 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(57, 1, 10, 12, 5, '2027-02-06 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(58, 1, 10, 11, 6, '2027-02-06 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(59, 1, 10, 10, 7, '2027-02-06 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(60, 1, 10, 9, 8, '2027-02-06 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(61, 1, 11, 1, 2, '2027-02-13 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(62, 1, 11, 3, 12, '2027-02-13 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(63, 1, 11, 4, 11, '2027-02-13 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(64, 1, 11, 5, 10, '2027-02-13 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(65, 1, 11, 6, 9, '2027-02-13 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(66, 1, 11, 7, 8, '2027-02-13 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(67, 1, 12, 12, 1, '2027-02-20 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(68, 1, 12, 11, 2, '2027-02-20 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(69, 1, 12, 10, 3, '2027-02-20 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(70, 1, 12, 9, 4, '2027-02-20 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(71, 1, 12, 8, 5, '2027-02-20 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(72, 1, 12, 7, 6, '2027-02-20 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(73, 1, 13, 1, 11, '2027-02-27 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(74, 1, 13, 12, 10, '2027-02-27 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(75, 1, 13, 2, 9, '2027-02-27 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(76, 1, 13, 3, 8, '2027-02-27 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(77, 1, 13, 4, 7, '2027-02-27 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(78, 1, 13, 5, 6, '2027-02-27 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(79, 1, 14, 10, 1, '2027-03-06 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(80, 1, 14, 9, 11, '2027-03-06 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(81, 1, 14, 8, 12, '2027-03-06 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(82, 1, 14, 7, 2, '2027-03-06 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(83, 1, 14, 6, 3, '2027-03-06 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(84, 1, 14, 5, 4, '2027-03-06 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(85, 1, 15, 1, 9, '2027-03-13 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(86, 1, 15, 10, 8, '2027-03-13 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(87, 1, 15, 11, 7, '2027-03-13 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(88, 1, 15, 12, 6, '2027-03-13 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(89, 1, 15, 2, 5, '2027-03-13 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(90, 1, 15, 3, 4, '2027-03-13 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(91, 1, 16, 8, 1, '2027-03-20 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(92, 1, 16, 7, 9, '2027-03-20 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(93, 1, 16, 6, 10, '2027-03-20 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(94, 1, 16, 5, 11, '2027-03-20 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(95, 1, 16, 4, 12, '2027-03-20 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(96, 1, 16, 3, 2, '2027-03-20 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(97, 1, 17, 1, 7, '2027-03-27 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(98, 1, 17, 8, 6, '2027-03-27 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(99, 1, 17, 9, 5, '2027-03-27 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(100, 1, 17, 10, 4, '2027-03-27 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(101, 1, 17, 11, 3, '2027-03-27 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(102, 1, 17, 12, 2, '2027-03-27 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(103, 1, 18, 6, 1, '2027-04-03 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(104, 1, 18, 5, 7, '2027-04-03 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(105, 1, 18, 4, 8, '2027-04-03 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(106, 1, 18, 3, 9, '2027-04-03 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(107, 1, 18, 2, 10, '2027-04-03 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(108, 1, 18, 12, 11, '2027-04-03 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(109, 1, 19, 1, 5, '2027-04-10 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(110, 1, 19, 6, 4, '2027-04-10 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(111, 1, 19, 7, 3, '2027-04-10 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(112, 1, 19, 8, 2, '2027-04-10 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(113, 1, 19, 9, 12, '2027-04-10 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(114, 1, 19, 10, 11, '2027-04-10 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(115, 1, 20, 4, 1, '2027-04-17 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(116, 1, 20, 3, 5, '2027-04-17 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(117, 1, 20, 2, 6, '2027-04-17 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(118, 1, 20, 12, 7, '2027-04-17 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(119, 1, 20, 11, 8, '2027-04-17 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(120, 1, 20, 10, 9, '2027-04-17 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(121, 1, 21, 1, 3, '2027-04-24 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(122, 1, 21, 4, 2, '2027-04-24 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(123, 1, 21, 5, 12, '2027-04-24 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(124, 1, 21, 6, 11, '2027-04-24 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(125, 1, 21, 7, 10, '2027-04-24 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(126, 1, 21, 8, 9, '2027-04-24 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(127, 1, 22, 2, 1, '2027-05-01 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(128, 1, 22, 12, 3, '2027-05-01 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(129, 1, 22, 11, 4, '2027-05-01 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(130, 1, 22, 10, 5, '2027-05-01 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(131, 1, 22, 9, 6, '2027-05-01 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(132, 1, 22, 8, 7, '2027-05-01 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(133, 2, 1, 1, 12, '2026-12-12 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(134, 2, 1, 2, 11, '2026-12-12 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(135, 2, 1, 3, 10, '2026-12-12 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(136, 2, 1, 4, 9, '2026-12-12 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(137, 2, 1, 5, 8, '2026-12-12 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(138, 2, 1, 6, 7, '2026-12-12 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(139, 2, 2, 11, 1, '2026-12-19 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(140, 2, 2, 10, 12, '2026-12-19 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(141, 2, 2, 9, 2, '2026-12-19 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(142, 2, 2, 8, 3, '2026-12-19 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(143, 2, 2, 7, 4, '2026-12-19 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(144, 2, 2, 6, 5, '2026-12-19 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(145, 2, 3, 1, 10, '2026-12-26 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(146, 2, 3, 11, 9, '2026-12-26 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(147, 2, 3, 12, 8, '2026-12-26 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(148, 2, 3, 2, 7, '2026-12-26 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(149, 2, 3, 3, 6, '2026-12-26 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(150, 2, 3, 4, 5, '2026-12-26 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(151, 2, 4, 9, 1, '2027-01-02 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(152, 2, 4, 8, 10, '2027-01-02 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(153, 2, 4, 7, 11, '2027-01-02 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(154, 2, 4, 6, 12, '2027-01-02 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(155, 2, 4, 5, 2, '2027-01-02 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(156, 2, 4, 4, 3, '2027-01-02 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(157, 2, 5, 1, 8, '2027-01-09 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(158, 2, 5, 9, 7, '2027-01-09 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(159, 2, 5, 10, 6, '2027-01-09 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(160, 2, 5, 11, 5, '2027-01-09 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(161, 2, 5, 12, 4, '2027-01-09 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(162, 2, 5, 2, 3, '2027-01-09 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(163, 2, 6, 7, 1, '2027-01-16 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(164, 2, 6, 6, 8, '2027-01-16 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(165, 2, 6, 5, 9, '2027-01-16 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(166, 2, 6, 4, 10, '2027-01-16 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(167, 2, 6, 3, 11, '2027-01-16 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(168, 2, 6, 2, 12, '2027-01-16 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(169, 2, 7, 1, 6, '2027-01-23 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(170, 2, 7, 7, 5, '2027-01-23 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(171, 2, 7, 8, 4, '2027-01-23 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(172, 2, 7, 9, 3, '2027-01-23 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(173, 2, 7, 10, 2, '2027-01-23 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(174, 2, 7, 11, 12, '2027-01-23 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(175, 2, 8, 5, 1, '2027-01-30 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(176, 2, 8, 4, 6, '2027-01-30 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(177, 2, 8, 3, 7, '2027-01-30 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(178, 2, 8, 2, 8, '2027-01-30 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(179, 2, 8, 12, 9, '2027-01-30 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(180, 2, 8, 11, 10, '2027-01-30 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(181, 2, 9, 1, 4, '2027-02-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(182, 2, 9, 5, 3, '2027-02-06 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(183, 2, 9, 6, 2, '2027-02-06 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(184, 2, 9, 7, 12, '2027-02-06 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(185, 2, 9, 8, 11, '2027-02-06 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(186, 2, 9, 9, 10, '2027-02-06 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(187, 2, 10, 3, 1, '2027-02-13 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(188, 2, 10, 2, 4, '2027-02-13 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(189, 2, 10, 12, 5, '2027-02-13 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(190, 2, 10, 11, 6, '2027-02-13 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(191, 2, 10, 10, 7, '2027-02-13 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(192, 2, 10, 9, 8, '2027-02-13 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(193, 2, 11, 1, 2, '2027-02-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(194, 2, 11, 3, 12, '2027-02-20 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(195, 2, 11, 4, 11, '2027-02-20 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(196, 2, 11, 5, 10, '2027-02-20 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(197, 2, 11, 6, 9, '2027-02-20 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(198, 2, 11, 7, 8, '2027-02-20 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(199, 2, 12, 12, 1, '2027-02-27 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(200, 2, 12, 11, 2, '2027-02-27 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(201, 2, 12, 10, 3, '2027-02-27 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(202, 2, 12, 9, 4, '2027-02-27 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(203, 2, 12, 8, 5, '2027-02-27 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(204, 2, 12, 7, 6, '2027-02-27 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(205, 2, 13, 1, 11, '2027-03-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(206, 2, 13, 12, 10, '2027-03-06 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(207, 2, 13, 2, 9, '2027-03-06 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(208, 2, 13, 3, 8, '2027-03-06 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(209, 2, 13, 4, 7, '2027-03-06 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(210, 2, 13, 5, 6, '2027-03-06 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(211, 2, 14, 10, 1, '2027-03-13 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(212, 2, 14, 9, 11, '2027-03-13 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(213, 2, 14, 8, 12, '2027-03-13 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(214, 2, 14, 7, 2, '2027-03-13 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(215, 2, 14, 6, 3, '2027-03-13 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(216, 2, 14, 5, 4, '2027-03-13 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(217, 2, 15, 1, 9, '2027-03-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(218, 2, 15, 10, 8, '2027-03-20 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(219, 2, 15, 11, 7, '2027-03-20 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(220, 2, 15, 12, 6, '2027-03-20 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(221, 2, 15, 2, 5, '2027-03-20 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(222, 2, 15, 3, 4, '2027-03-20 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(223, 2, 16, 8, 1, '2027-03-27 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(224, 2, 16, 7, 9, '2027-03-27 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(225, 2, 16, 6, 10, '2027-03-27 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(226, 2, 16, 5, 11, '2027-03-27 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(227, 2, 16, 4, 12, '2027-03-27 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(228, 2, 16, 3, 2, '2027-03-27 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(229, 2, 17, 1, 7, '2027-04-03 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(230, 2, 17, 8, 6, '2027-04-03 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(231, 2, 17, 9, 5, '2027-04-03 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(232, 2, 17, 10, 4, '2027-04-03 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(233, 2, 17, 11, 3, '2027-04-03 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(234, 2, 17, 12, 2, '2027-04-03 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(235, 2, 18, 6, 1, '2027-04-10 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(236, 2, 18, 5, 7, '2027-04-10 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(237, 2, 18, 4, 8, '2027-04-10 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(238, 2, 18, 3, 9, '2027-04-10 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(239, 2, 18, 2, 10, '2027-04-10 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(240, 2, 18, 12, 11, '2027-04-10 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(241, 2, 19, 1, 5, '2027-04-17 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(242, 2, 19, 6, 4, '2027-04-17 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(243, 2, 19, 7, 3, '2027-04-17 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(244, 2, 19, 8, 2, '2027-04-17 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(245, 2, 19, 9, 12, '2027-04-17 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(246, 2, 19, 10, 11, '2027-04-17 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(247, 2, 20, 4, 1, '2027-04-24 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(248, 2, 20, 3, 5, '2027-04-24 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(249, 2, 20, 2, 6, '2027-04-24 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(250, 2, 20, 12, 7, '2027-04-24 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(251, 2, 20, 11, 8, '2027-04-24 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(252, 2, 20, 10, 9, '2027-04-24 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(253, 2, 21, 1, 3, '2027-05-01 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(254, 2, 21, 4, 2, '2027-05-01 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(255, 2, 21, 5, 12, '2027-05-01 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(256, 2, 21, 6, 11, '2027-05-01 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(257, 2, 21, 7, 10, '2027-05-01 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(258, 2, 21, 8, 9, '2027-05-01 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(259, 2, 22, 2, 1, '2027-05-08 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(260, 2, 22, 12, 3, '2027-05-08 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(261, 2, 22, 11, 4, '2027-05-08 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(262, 2, 22, 10, 5, '2027-05-08 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(263, 2, 22, 9, 6, '2027-05-08 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(264, 2, 22, 8, 7, '2027-05-08 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA');

-- --------------------------------------------------------

--
-- Estrutura para tabela `carreiras`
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

--
-- Despejando dados para a tabela `carreiras`
--

INSERT INTO `carreiras` (`id`, `usuario_id`, `equipe_id`, `clube_id`, `nome_save`, `temporada_atual`, `status`, `criada_em`) VALUES
(1, 1, 1, 10, 'Minha carreira', 1, 'ATIVA', '2026-12-04 18:01:47'),
(2, 2, 2, 9, 'Minha carreira', 1, 'ATIVA', '2026-12-07 18:19:14');

-- --------------------------------------------------------

--
-- Estrutura para tabela `classificacao`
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
-- Estrutura para tabela `clubes`
--

CREATE TABLE `clubes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `sigla` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `clubes`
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
-- Estrutura para tabela `copas`
--

CREATE TABLE `copas` (
  `id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `status` enum('AGUARDANDO','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGUARDANDO',
  `campeao_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `copas`
--

INSERT INTO `copas` (`id`, `temporada_id`, `status`, `campeao_id`) VALUES
(1, 1, 'FINALIZADA', 3),
(2, 2, 'EM_ANDAMENTO', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `copa_confrontos`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `copa_confrontos`
--

INSERT INTO `copa_confrontos` (`id`, `copa_id`, `fase`, `jogo`, `clube_casa_id`, `clube_fora_id`, `gols_casa`, `gols_fora`, `penaltis_casa`, `penaltis_fora`, `vencedor_id`, `status`) VALUES
(1, 1, 'QUARTAS', 1, 4, 2, 0, 2, NULL, NULL, 2, 'FINALIZADO'),
(2, 1, 'QUARTAS', 2, 5, 12, 1, 1, 5, 3, 5, 'FINALIZADO'),
(3, 1, 'QUARTAS', 3, 1, 11, 0, 0, 3, 5, 11, 'FINALIZADO'),
(4, 1, 'QUARTAS', 4, 10, 3, 1, 1, 3, 4, 3, 'FINALIZADO'),
(5, 1, 'SEMIFINAL', 1, 2, 5, 2, 0, NULL, NULL, 2, 'FINALIZADO'),
(6, 1, 'SEMIFINAL', 2, 11, 3, 0, 4, NULL, NULL, 3, 'FINALIZADO'),
(7, 1, 'FINAL', 1, 2, 3, 0, 1, NULL, NULL, 3, 'FINALIZADO'),
(8, 2, 'QUARTAS', 1, 5, 4, 2, 0, NULL, NULL, 5, 'FINALIZADO'),
(9, 2, 'QUARTAS', 2, 3, 8, 3, 2, NULL, NULL, 3, 'FINALIZADO'),
(10, 2, 'QUARTAS', 3, 2, 9, 3, 5, NULL, NULL, 9, 'FINALIZADO'),
(11, 2, 'QUARTAS', 4, 6, 11, 4, 2, NULL, NULL, 6, 'FINALIZADO'),
(12, 2, 'SEMIFINAL', 1, 5, 3, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(13, 2, 'SEMIFINAL', 2, 9, 6, NULL, NULL, NULL, NULL, NULL, 'AGENDADO');

-- --------------------------------------------------------

--
-- Estrutura para tabela `copa_participantes`
--

CREATE TABLE `copa_participantes` (
  `id` int(11) NOT NULL,
  `copa_id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `copa_participantes`
--

INSERT INTO `copa_participantes` (`id`, `copa_id`, `clube_id`) VALUES
(5, 1, 1),
(2, 1, 2),
(8, 1, 3),
(1, 1, 4),
(3, 1, 5),
(7, 1, 10),
(6, 1, 11),
(4, 1, 12),
(13, 2, 2),
(11, 2, 3),
(10, 2, 4),
(9, 2, 5),
(15, 2, 6),
(12, 2, 8),
(14, 2, 9),
(16, 2, 11);

-- --------------------------------------------------------

--
-- Estrutura para tabela `elenco`
--

CREATE TABLE `elenco` (
  `id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `preco_compra` decimal(10,2) NOT NULL,
  `contratado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `elenco`
--

INSERT INTO `elenco` (`id`, `equipe_id`, `jogador_id`, `preco_compra`, `contratado_em`, `ativo`) VALUES
(1, 1, 117, 8.80, '2026-12-04 18:01:47', 1),
(2, 1, 110, 7.50, '2026-12-04 18:01:47', 1),
(3, 1, 113, 8.40, '2026-12-04 18:01:47', 1),
(4, 1, 114, 8.10, '2026-12-04 18:01:47', 1),
(5, 1, 116, 8.20, '2026-12-04 18:01:47', 1),
(6, 1, 120, 8.50, '2026-12-04 18:01:47', 1),
(7, 1, 115, 8.30, '2026-12-04 18:01:47', 1),
(8, 1, 112, 8.20, '2026-12-04 18:01:47', 1),
(9, 1, 119, 8.60, '2026-12-04 18:01:47', 1),
(10, 1, 109, 8.60, '2026-12-04 18:01:47', 1),
(11, 1, 111, 8.50, '2026-12-04 18:01:47', 1),
(12, 1, 118, 8.40, '2026-12-04 18:01:47', 1),
(16, 1, 58, 9.20, '2026-12-04 18:02:02', 1),
(17, 2, 108, 8.10, '2026-12-07 18:19:14', 1),
(18, 2, 106, 8.60, '2026-12-07 18:19:14', 1),
(19, 2, 105, 8.40, '2026-12-07 18:19:14', 1),
(20, 2, 104, 7.90, '2026-12-07 18:19:14', 1),
(21, 2, 98, 7.70, '2026-12-07 18:19:14', 1),
(22, 2, 102, 7.90, '2026-12-07 18:19:14', 1),
(23, 2, 101, 8.10, '2026-12-07 18:19:14', 1),
(24, 2, 107, 8.20, '2026-12-07 18:19:14', 1),
(25, 2, 97, 8.20, '2026-12-07 18:19:14', 1),
(26, 2, 103, 8.50, '2026-12-07 18:19:14', 1),
(27, 2, 100, 8.00, '2026-12-07 18:19:14', 1),
(28, 2, 99, 8.30, '2026-12-07 18:19:14', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `equipes`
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

--
-- Despejando dados para a tabela `equipes`
--

INSERT INTO `equipes` (`id`, `usuario_id`, `clube_id`, `nome`, `modo`, `saldo`, `criada_em`) VALUES
(1, 1, 10, 'Internacional', 'CARREIRA', 90.80, '2026-12-04 18:01:47'),
(2, 2, 9, 'Grêmio', 'CARREIRA', 100.00, '2026-12-07 18:19:14');

-- --------------------------------------------------------

--
-- Estrutura para tabela `escalacao_jogadores`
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
-- Estrutura para tabela `escalacoes`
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
-- Estrutura para tabela `formacoes`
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
-- Despejando dados para a tabela `formacoes`
--

INSERT INTO `formacoes` (`id`, `nome`, `goleiros`, `defensores`, `meio_campistas`, `atacantes`) VALUES
(1, '4-3-3', 1, 4, 3, 3),
(2, '4-4-2', 1, 4, 4, 2),
(3, '3-5-2', 1, 3, 5, 2),
(4, '4-2-3-1', 1, 4, 5, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogadores`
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
-- Despejando dados para a tabela `jogadores`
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
-- Estrutura para tabela `lances`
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
-- Estrutura para tabela `leiloes`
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
-- Estrutura para tabela `ligas_online`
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
-- Estrutura para tabela `liga_participantes`
--

CREATE TABLE `liga_participantes` (
  `id` int(11) NOT NULL,
  `liga_id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `data_entrada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `partidas_online`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pontuacao_jogadores`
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
-- Estrutura para tabela `rodadas_online`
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
-- Estrutura para tabela `salas_online`
--

CREATE TABLE `salas_online` (
  `id` int(11) NOT NULL,
  `codigo` varchar(12) NOT NULL,
  `criador_id` int(11) NOT NULL,
  `status` enum('aguardando','iniciada','finalizada') NOT NULL DEFAULT 'aguardando',
  `max_jogadores` tinyint(4) NOT NULL DEFAULT 2,
  `criada_em` timestamp NULL DEFAULT current_timestamp(),
  `iniciada_em` datetime DEFAULT NULL,
  `finalizada_em` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `salas_online`
--

INSERT INTO `salas_online` (`id`, `codigo`, `criador_id`, `status`, `max_jogadores`, `criada_em`, `iniciada_em`, `finalizada_em`) VALUES
(1, '50CF663E', 1, 'iniciada', 2, '2026-12-08 15:34:45', '2026-12-08 12:36:09', NULL),
(2, 'AB0903EE', 1, 'iniciada', 2, '2026-12-08 15:48:47', '2026-12-08 12:49:01', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `salas_online_configuracoes`
--

CREATE TABLE `salas_online_configuracoes` (
  `id` int(11) NOT NULL,
  `sala_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nome_time` varchar(100) NOT NULL DEFAULT 'Meu Time',
  `formacao_id` int(11) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `pronto` tinyint(1) NOT NULL DEFAULT 0,
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `salas_online_jogadores`
--

CREATE TABLE `salas_online_jogadores` (
  `id` int(11) NOT NULL,
  `sala_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `entrou_em` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `salas_online_jogadores`
--

INSERT INTO `salas_online_jogadores` (`id`, `sala_id`, `usuario_id`, `entrou_em`) VALUES
(1, 1, 1, '2026-12-08 15:34:45'),
(2, 1, 2, '2026-12-08 15:35:46'),
(3, 2, 1, '2026-12-08 15:48:47'),
(4, 2, 2, '2026-12-08 15:48:57');

-- --------------------------------------------------------

--
-- Estrutura para tabela `temporadas`
--

CREATE TABLE `temporadas` (
  `id` int(11) NOT NULL,
  `carreira_id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `ano` int(11) NOT NULL,
  `status` enum('AGUARDANDO','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGUARDANDO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `temporadas`
--

INSERT INTO `temporadas` (`id`, `carreira_id`, `numero`, `ano`, `status`) VALUES
(1, 1, 1, 2026, 'EM_ANDAMENTO'),
(2, 2, 1, 2026, 'EM_ANDAMENTO');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha_hash`, `criado_em`) VALUES
(1, 'pedro', 'p@gmai.com', '$2y$10$tcmLaM/9FIgRF.Q7QdDckuXSkx/yr36qrZ2yKhwM3BnWGuEny41bC', '2026-12-04 18:01:41'),
(2, 'lucas', 'lucasmatheusmatos03@gmail.com', '$2y$10$DSZt4VSgHlt/Cq28jOw93O.aV8USBxINOEdCbv/g9a0OHpVVMRera', '2026-12-07 18:19:07');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `calendario`
--
ALTER TABLE `calendario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clube_casa_id` (`clube_casa_id`),
  ADD KEY `clube_fora_id` (`clube_fora_id`),
  ADD KEY `idx_calendario_rodada` (`temporada_id`,`rodada`),
  ADD KEY `idx_calendario_agenda` (`local_partida`,`data_hora`);

--
-- Índices de tabela `carreiras`
--
ALTER TABLE `carreiras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `equipe_id` (`equipe_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices de tabela `classificacao`
--
ALTER TABLE `classificacao`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `temporada_id` (`temporada_id`,`clube_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices de tabela `clubes`
--
ALTER TABLE `clubes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices de tabela `copas`
--
ALTER TABLE `copas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `temporada_id` (`temporada_id`),
  ADD KEY `campeao_id` (`campeao_id`);

--
-- Índices de tabela `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `copa_id` (`copa_id`,`fase`,`jogo`),
  ADD KEY `clube_casa_id` (`clube_casa_id`),
  ADD KEY `clube_fora_id` (`clube_fora_id`),
  ADD KEY `vencedor_id` (`vencedor_id`);

--
-- Índices de tabela `copa_participantes`
--
ALTER TABLE `copa_participantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `copa_id` (`copa_id`,`clube_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices de tabela `elenco`
--
ALTER TABLE `elenco`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `equipe_id` (`equipe_id`,`jogador_id`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices de tabela `equipes`
--
ALTER TABLE `equipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices de tabela `escalacao_jogadores`
--
ALTER TABLE `escalacao_jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `escalacao_id` (`escalacao_id`,`jogador_id`),
  ADD UNIQUE KEY `escalacao_id_2` (`escalacao_id`,`posicao_campo`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices de tabela `escalacoes`
--
ALTER TABLE `escalacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `equipe_id` (`equipe_id`),
  ADD KEY `rodada_id` (`rodada_id`),
  ADD KEY `formacao_id` (`formacao_id`);

--
-- Índices de tabela `formacoes`
--
ALTER TABLE `formacoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices de tabela `jogadores`
--
ALTER TABLE `jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_jogador_clube` (`clube_id`,`nome`);

--
-- Índices de tabela `lances`
--
ALTER TABLE `lances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_lances_leilao` (`leilao_id`,`criado_em`);

--
-- Índices de tabela `leiloes`
--
ALTER TABLE `leiloes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `liga_id` (`liga_id`),
  ADD KEY `rodada_id` (`rodada_id`),
  ADD KEY `jogador_id` (`jogador_id`),
  ADD KEY `usuario_lider_id` (`usuario_lider_id`),
  ADD KEY `proximo_usuario_id` (`proximo_usuario_id`);

--
-- Índices de tabela `ligas_online`
--
ALTER TABLE `ligas_online`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_convite` (`codigo_convite`),
  ADD KEY `criador_id` (`criador_id`);

--
-- Índices de tabela `liga_participantes`
--
ALTER TABLE `liga_participantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `liga_id` (`liga_id`,`equipe_id`),
  ADD KEY `equipe_id` (`equipe_id`);

--
-- Índices de tabela `partidas_online`
--
ALTER TABLE `partidas_online`
  ADD PRIMARY KEY (`id`),
  ADD KEY `liga_id` (`liga_id`),
  ADD KEY `rodada_id` (`rodada_id`),
  ADD KEY `equipe_casa_id` (`equipe_casa_id`),
  ADD KEY `equipe_fora_id` (`equipe_fora_id`);

--
-- Índices de tabela `pontuacao_jogadores`
--
ALTER TABLE `pontuacao_jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rodada_id` (`rodada_id`,`jogador_id`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices de tabela `rodadas_online`
--
ALTER TABLE `rodadas_online`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `liga_id` (`liga_id`,`numero`);

--
-- Índices de tabela `salas_online`
--
ALTER TABLE `salas_online`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Índices de tabela `salas_online_configuracoes`
--
ALTER TABLE `salas_online_configuracoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sala_usuario` (`sala_id`,`usuario_id`),
  ADD KEY `fk_online_config_usuario` (`usuario_id`),
  ADD KEY `fk_online_config_formacao` (`formacao_id`);

--
-- Índices de tabela `salas_online_jogadores`
--
ALTER TABLE `salas_online_jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jogador_por_sala` (`sala_id`,`usuario_id`);

--
-- Índices de tabela `temporadas`
--
ALTER TABLE `temporadas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carreira_id` (`carreira_id`,`numero`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `calendario`
--
ALTER TABLE `calendario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=265;

--
-- AUTO_INCREMENT de tabela `carreiras`
--
ALTER TABLE `carreiras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `copa_participantes`
--
ALTER TABLE `copa_participantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `elenco`
--
ALTER TABLE `elenco`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de tabela `equipes`
--
ALTER TABLE `equipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
-- AUTO_INCREMENT de tabela `salas_online`
--
ALTER TABLE `salas_online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `salas_online_configuracoes`
--
ALTER TABLE `salas_online_configuracoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `salas_online_jogadores`
--
ALTER TABLE `salas_online_jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `temporadas`
--
ALTER TABLE `temporadas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `calendario`
--
ALTER TABLE `calendario`
  ADD CONSTRAINT `calendario_ibfk_1` FOREIGN KEY (`temporada_id`) REFERENCES `temporadas` (`id`),
  ADD CONSTRAINT `calendario_ibfk_2` FOREIGN KEY (`clube_casa_id`) REFERENCES `clubes` (`id`),
  ADD CONSTRAINT `calendario_ibfk_3` FOREIGN KEY (`clube_fora_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `carreiras`
--
ALTER TABLE `carreiras`
  ADD CONSTRAINT `carreiras_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `carreiras_ibfk_2` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `carreiras_ibfk_3` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `classificacao`
--
ALTER TABLE `classificacao`
  ADD CONSTRAINT `classificacao_ibfk_1` FOREIGN KEY (`temporada_id`) REFERENCES `temporadas` (`id`),
  ADD CONSTRAINT `classificacao_ibfk_2` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `copas`
--
ALTER TABLE `copas`
  ADD CONSTRAINT `copas_ibfk_1` FOREIGN KEY (`temporada_id`) REFERENCES `temporadas` (`id`),
  ADD CONSTRAINT `copas_ibfk_2` FOREIGN KEY (`campeao_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  ADD CONSTRAINT `copa_confrontos_ibfk_1` FOREIGN KEY (`copa_id`) REFERENCES `copas` (`id`),
  ADD CONSTRAINT `copa_confrontos_ibfk_2` FOREIGN KEY (`clube_casa_id`) REFERENCES `clubes` (`id`),
  ADD CONSTRAINT `copa_confrontos_ibfk_3` FOREIGN KEY (`clube_fora_id`) REFERENCES `clubes` (`id`),
  ADD CONSTRAINT `copa_confrontos_ibfk_4` FOREIGN KEY (`vencedor_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `copa_participantes`
--
ALTER TABLE `copa_participantes`
  ADD CONSTRAINT `copa_participantes_ibfk_1` FOREIGN KEY (`copa_id`) REFERENCES `copas` (`id`),
  ADD CONSTRAINT `copa_participantes_ibfk_2` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `elenco`
--
ALTER TABLE `elenco`
  ADD CONSTRAINT `elenco_ibfk_1` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `elenco_ibfk_2` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`);

--
-- Restrições para tabelas `equipes`
--
ALTER TABLE `equipes`
  ADD CONSTRAINT `equipes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `equipes_ibfk_2` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `escalacao_jogadores`
--
ALTER TABLE `escalacao_jogadores`
  ADD CONSTRAINT `escalacao_jogadores_ibfk_1` FOREIGN KEY (`escalacao_id`) REFERENCES `escalacoes` (`id`),
  ADD CONSTRAINT `escalacao_jogadores_ibfk_2` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`);

--
-- Restrições para tabelas `escalacoes`
--
ALTER TABLE `escalacoes`
  ADD CONSTRAINT `escalacoes_ibfk_1` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `escalacoes_ibfk_2` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `escalacoes_ibfk_3` FOREIGN KEY (`formacao_id`) REFERENCES `formacoes` (`id`);

--
-- Restrições para tabelas `jogadores`
--
ALTER TABLE `jogadores`
  ADD CONSTRAINT `jogadores_ibfk_1` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `lances`
--
ALTER TABLE `lances`
  ADD CONSTRAINT `lances_ibfk_1` FOREIGN KEY (`leilao_id`) REFERENCES `leiloes` (`id`),
  ADD CONSTRAINT `lances_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `leiloes`
--
ALTER TABLE `leiloes`
  ADD CONSTRAINT `leiloes_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_2` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_3` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_4` FOREIGN KEY (`usuario_lider_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_5` FOREIGN KEY (`proximo_usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `ligas_online`
--
ALTER TABLE `ligas_online`
  ADD CONSTRAINT `ligas_online_ibfk_1` FOREIGN KEY (`criador_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `liga_participantes`
--
ALTER TABLE `liga_participantes`
  ADD CONSTRAINT `liga_participantes_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`),
  ADD CONSTRAINT `liga_participantes_ibfk_2` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`);

--
-- Restrições para tabelas `partidas_online`
--
ALTER TABLE `partidas_online`
  ADD CONSTRAINT `partidas_online_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`),
  ADD CONSTRAINT `partidas_online_ibfk_2` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `partidas_online_ibfk_3` FOREIGN KEY (`equipe_casa_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `partidas_online_ibfk_4` FOREIGN KEY (`equipe_fora_id`) REFERENCES `equipes` (`id`);

--
-- Restrições para tabelas `pontuacao_jogadores`
--
ALTER TABLE `pontuacao_jogadores`
  ADD CONSTRAINT `pontuacao_jogadores_ibfk_1` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `pontuacao_jogadores_ibfk_2` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`);

--
-- Restrições para tabelas `rodadas_online`
--
ALTER TABLE `rodadas_online`
  ADD CONSTRAINT `rodadas_online_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`);

--
-- Restrições para tabelas `salas_online_configuracoes`
--
ALTER TABLE `salas_online_configuracoes`
  ADD CONSTRAINT `fk_online_config_formacao` FOREIGN KEY (`formacao_id`) REFERENCES `formacoes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_online_config_sala` FOREIGN KEY (`sala_id`) REFERENCES `salas_online` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_online_config_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `salas_online_jogadores`
--
ALTER TABLE `salas_online_jogadores`
  ADD CONSTRAINT `fk_online_sala` FOREIGN KEY (`sala_id`) REFERENCES `salas_online` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `temporadas`
--
ALTER TABLE `temporadas`
  ADD CONSTRAINT `temporadas_ibfk_1` FOREIGN KEY (`carreira_id`) REFERENCES `carreiras` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
