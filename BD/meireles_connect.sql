-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 06-Jul-2026 às 14:54
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `meireles_connect`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `administrador`
--

CREATE TABLE `administrador` (
  `utilizador_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `administrador`
--

INSERT INTO `administrador` (`utilizador_id`) VALUES
(1),
(2);

-- --------------------------------------------------------

--
-- Estrutura da tabela `avaliacao_pedido`
--

CREATE TABLE `avaliacao_pedido` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `pontuacao` tinyint(4) NOT NULL CHECK (`pontuacao` between 1 and 5),
  `comentario` text DEFAULT NULL,
  `data` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `avaliacao_pedido`
--

INSERT INTO `avaliacao_pedido` (`id`, `consumidor_id`, `pedido_id`, `pontuacao`, `comentario`, `data`) VALUES
(1, 12, 1, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2025-11-12 10:00:00'),
(2, 17, 6, 5, 'Assistência impecável, vieram a casa no dia seguinte.', '2025-11-17 14:30:00'),
(3, 13, 8, 5, 'Técnico muito eficiente, problema resolvido no mesmo dia.', '2025-10-23 09:00:00'),
(4, 20, 9, 4, 'Bom serviço, técnico pontual e simpático.', '2025-11-10 11:00:00'),
(5, 16, 10, 5, 'Excelente atendimento e reparação rápida.', '2025-11-21 14:00:00'),
(6, 21, 11, 4, 'Boa reparação, forno voltou a funcionar corretamente.', '2025-12-13 10:00:00'),
(7, 18, 12, 5, 'Placa de indução reparada com muito profissionalismo.', '2026-01-11 16:30:00'),
(8, 19, 14, 3, 'Serviço ok mas demorou mais tempo do que o esperado.', '2026-02-08 09:00:00'),
(10, 90, 19, 3, 'Resolveu o problema, ainda que com algum atraso.', '2026-05-20 07:00:00'),
(11, 47, 20, 5, 'Boa comunicação durante todo o processo.', '2025-09-19 18:00:00'),
(12, 56, 21, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2025-11-06 11:00:00'),
(13, 81, 22, 5, 'Excelente atendimento e reparação rápida.', '2025-12-26 23:00:00'),
(14, 84, 23, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2026-01-15 21:00:00'),
(15, 43, 24, 5, 'Boa comunicação durante todo o processo.', '2025-09-22 02:00:00'),
(16, 20, 25, 5, 'Serviço impecável, recomendo a todos.', '2025-10-21 09:00:00'),
(17, 45, 26, 5, 'Boa comunicação durante todo o processo.', '2026-04-04 07:00:00'),
(18, 47, 28, 4, 'Serviço impecável, recomendo a todos.', '2025-08-04 21:00:00'),
(19, 28, 31, 5, 'Boa comunicação durante todo o processo.', '2026-04-07 02:00:00'),
(20, 17, 32, 5, 'Serviço impecável, recomendo a todos.', '2026-03-23 02:00:00'),
(21, 73, 33, 4, 'Serviço impecável, recomendo a todos.', '2025-12-24 17:00:00'),
(22, 66, 34, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2025-10-01 16:00:00'),
(23, 86, 35, 5, 'Serviço impecável, recomendo a todos.', '2025-08-01 21:00:00'),
(24, 78, 37, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2026-01-28 04:00:00'),
(25, 87, 38, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2026-06-20 11:00:00'),
(26, 61, 40, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2026-06-17 02:00:00'),
(27, 65, 41, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-10-01 22:00:00'),
(28, 17, 42, 4, 'Serviço impecável, recomendo a todos.', '2025-08-10 08:00:00'),
(29, 83, 43, 4, 'Excelente atendimento e reparação rápida.', '2025-06-23 23:00:00'),
(30, 70, 46, 4, 'Técnico muito profissional, resolveu o problema rapidamente.', '2026-06-12 07:00:00'),
(31, 12, 47, 2, 'Demorou demasiado tempo a ser atendido.', '2025-10-02 05:00:00'),
(32, 92, 48, 5, 'Serviço impecável, recomendo a todos.', '2025-07-27 08:00:00'),
(33, 72, 50, 4, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-06-22 17:00:00'),
(34, 24, 51, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2026-01-10 05:00:00'),
(35, 19, 55, 3, 'Serviço razoável, mas demorou mais do que o esperado.', '2026-02-04 10:00:00'),
(36, 19, 58, 4, 'Boa comunicação durante todo o processo.', '2025-09-17 05:00:00'),
(37, 86, 60, 5, 'Excelente atendimento e reparação rápida.', '2026-06-24 22:00:00'),
(38, 74, 62, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2026-01-11 18:00:00'),
(39, 56, 63, 2, 'Demorou demasiado tempo a ser atendido.', '2025-10-22 03:00:00'),
(40, 71, 65, 5, 'Serviço impecável, recomendo a todos.', '2025-08-19 18:00:00'),
(41, 83, 67, 4, 'Excelente atendimento e reparação rápida.', '2026-06-21 22:00:00'),
(42, 66, 68, 5, 'Serviço impecável, recomendo a todos.', '2026-06-03 10:00:00'),
(43, 16, 69, 5, 'Excelente atendimento e reparação rápida.', '2026-06-18 10:00:00'),
(44, 70, 71, 4, 'Boa comunicação durante todo o processo.', '2026-06-18 06:00:00'),
(45, 81, 73, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2025-09-09 09:00:00'),
(46, 56, 74, 5, 'Serviço impecável, recomendo a todos.', '2026-01-13 18:00:00'),
(47, 59, 75, 4, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-09-26 06:00:00'),
(48, 61, 76, 4, 'Boa comunicação durante todo o processo.', '2026-04-09 13:00:00'),
(49, 19, 78, 3, 'Resolveu o problema, ainda que com algum atraso.', '2026-06-08 23:00:00'),
(50, 49, 80, 1, 'Demorou demasiado tempo a ser atendido.', '2026-02-21 23:00:00'),
(51, 57, 81, 4, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-08-12 01:00:00'),
(52, 85, 82, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-08-03 07:00:00'),
(53, 67, 83, 3, 'Resolveu o problema, ainda que com algum atraso.', '2026-01-25 16:00:00'),
(54, 27, 86, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2026-06-28 16:00:00'),
(55, 64, 87, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-07-19 02:00:00'),
(56, 50, 88, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-09-03 14:00:00'),
(57, 28, 89, 4, 'Excelente atendimento e reparação rápida.', '2026-01-18 14:00:00'),
(58, 79, 92, 4, 'Técnico muito profissional, resolveu o problema rapidamente.', '2025-08-26 08:00:00'),
(59, 48, 93, 5, 'Serviço impecável, recomendo a todos.', '2026-06-19 23:00:00'),
(60, 49, 94, 4, 'Excelente atendimento e reparação rápida.', '2025-06-27 14:00:00'),
(61, 47, 95, 4, 'Serviço impecável, recomendo a todos.', '2025-10-27 07:00:00'),
(62, 66, 96, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2026-06-28 01:00:00'),
(63, 28, 97, 4, 'Serviço impecável, recomendo a todos.', '2025-06-14 10:00:00'),
(64, 19, 100, 5, 'Serviço impecável, recomendo a todos.', '2025-09-06 03:00:00'),
(65, 27, 101, 3, 'Serviço razoável, mas demorou mais do que o esperado.', '2025-08-06 23:00:00'),
(66, 47, 103, 4, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-07-03 14:00:00'),
(67, 28, 107, 5, 'Técnico muito profissional, resolveu o problema rapidamente.', '2025-11-24 04:00:00'),
(68, 42, 108, 4, 'Boa comunicação durante todo o processo.', '2025-09-07 04:00:00'),
(69, 85, 109, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-08-18 15:00:00'),
(70, 46, 111, 4, 'Serviço impecável, recomendo a todos.', '2025-06-20 19:00:00'),
(71, 85, 112, 1, 'Demorou demasiado tempo a ser atendido.', '2025-07-09 14:00:00'),
(72, 12, 113, 4, 'Serviço impecável, recomendo a todos.', '2026-02-24 18:00:00'),
(73, 92, 114, 4, 'Técnico muito profissional, resolveu o problema rapidamente.', '2025-07-06 06:00:00'),
(74, 88, 115, 4, 'Boa comunicação durante todo o processo.', '2026-04-21 16:00:00'),
(75, 89, 116, 3, 'Resolveu o problema, ainda que com algum atraso.', '2026-04-28 01:00:00'),
(76, 73, 117, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2026-04-10 01:00:00'),
(77, 63, 119, 5, 'Serviço impecável, recomendo a todos.', '2025-11-11 23:00:00'),
(78, 41, 121, 5, 'Excelente atendimento e reparação rápida.', '2026-03-27 14:00:00'),
(79, 27, 122, 5, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-12-13 15:00:00'),
(80, 43, 123, 1, 'O problema voltou a acontecer poucos dias depois.', '2026-05-12 12:00:00'),
(81, 39, 124, 4, 'Técnico muito profissional, resolveu o problema rapidamente.', '2026-01-24 01:00:00'),
(82, 81, 127, 4, 'Muito satisfeito com a rapidez e qualidade da assistência.', '2025-06-08 02:00:00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `avaliacao_produto`
--

CREATE TABLE `avaliacao_produto` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `pontuacao` tinyint(4) NOT NULL CHECK (`pontuacao` between 1 and 5),
  `comentario` text DEFAULT NULL,
  `data` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `avaliacao_produto`
--

INSERT INTO `avaliacao_produto` (`id`, `consumidor_id`, `produto_id`, `pontuacao`, `comentario`, `data`) VALUES
(1, 12, 15, 5, 'Excelente placa de indução, aquece muito rápido e é fácil de limpar.', '2025-10-20 19:30:00'),
(3, 16, 15, 5, 'A melhor placa de indução que já tive. Recomendo!', '2025-11-02 18:00:00'),
(4, 15, 18, 4, 'Exaustor silencioso e eficiente. Montagem foi rápida.', '2025-11-05 21:00:00'),
(5, 14, 17, 3, 'Placa vitrocerâmica espaçosa mas poderia ter mais zonas de cozedura.', '2025-11-08 17:45:00'),
(6, 17, 16, 5, 'Forno multifunções fantástico, as receitas ficam sempre bem.', '2025-11-20 19:00:00'),
(7, 13, 1, 4, 'Fogão robusto e bem construído. Gás acende facilmente.', '2025-12-15 20:00:00'),
(8, 19, 13, 5, 'Forno excelente, cozinha de forma muito uniforme.', '2026-01-20 19:30:00'),
(9, 20, 11, 4, 'Fogão grande e espaçoso, ótimo para famílias.', '2026-02-10 18:00:00'),
(10, 21, 9, 3, 'Fogão funcional mas a grelha superior é difícil de limpar.', '2026-03-15 17:00:00'),
(11, 23, 6, 2, 'Qualidade abaixo do esperado pelo preço pedido.', '2026-03-20 21:00:00'),
(12, 25, 4, 5, 'Fogão Becken fantástico — 5 bocas e ótima potência no WOK.', '2026-04-10 18:00:00'),
(13, 24, 14, 4, 'Boa placa vitrocerâmica, aquece rapidamente e preço justo.', '2026-04-05 19:30:00'),
(14, 26, 15, 5, 'Melhor placa de indução do mercado. Aquece em segundos!', '2026-04-25 17:00:00'),
(15, 12, 7, 1, 'Produto com defeito — queimador WOK não estabiliza a chama.', '2026-05-15 21:00:00'),
(16, 15, 8, 4, 'Bom fogão, bem acabado e forno aquece bem.', '2026-05-28 18:00:00'),
(18, 79, 9, 5, 'Funciona bem, mas a montagem podia ser mais simples.', '2025-06-23 19:00:00'),
(19, 92, 5, 4, 'Funciona bem, mas a montagem podia ser mais simples.', '2025-08-16 18:00:00'),
(20, 50, 9, 5, 'Boa relação qualidade/preço, recomendo.', '2025-09-15 18:00:00'),
(21, 57, 9, 1, 'Cumpre o que promete, sem problemas até agora.', '2026-07-02 20:00:00'),
(22, 48, 13, 5, 'Boa relação qualidade/preço, recomendo.', '2025-09-13 20:00:00'),
(23, 23, 8, 1, 'Funciona bem, mas a montagem podia ser mais simples.', '2026-02-11 17:00:00'),
(24, 15, 8, 4, 'Podia ter mais funcionalidades para o preço pedido.', '2025-10-09 20:00:00'),
(25, 21, 16, 5, 'Funciona bem, mas a montagem podia ser mais simples.', '2026-06-07 18:00:00'),
(26, 60, 5, 5, 'Funciona bem, mas a montagem podia ser mais simples.', '2026-03-28 21:00:00'),
(27, 87, 5, 4, 'Excelente equipamento, superou as minhas expectativas.', '2025-12-14 20:00:00'),
(28, 43, 16, 5, 'Cumpre o que promete, sem problemas até agora.', '2025-09-04 18:00:00'),
(29, 57, 16, 5, 'Design bonito e bom desempenho no dia a dia.', '2025-06-17 17:00:00'),
(30, 69, 13, 4, 'Podia ter mais funcionalidades para o preço pedido.', '2026-04-14 18:00:00'),
(31, 39, 8, 5, 'Design bonito e bom desempenho no dia a dia.', '2025-07-25 18:00:00'),
(32, 72, 11, 4, 'Excelente equipamento, superou as minhas expectativas.', '2025-10-03 21:00:00'),
(33, 65, 14, 4, 'Funciona bem, mas a montagem podia ser mais simples.', '2025-07-26 18:00:00'),
(34, 58, 4, 5, 'Muito satisfeito com a compra, fácil de usar e limpar.', '2026-01-10 21:00:00'),
(35, 54, 14, 3, 'Funciona bem, mas a montagem podia ser mais simples.', '2026-01-14 22:00:00'),
(36, 91, 5, 4, 'Funciona bem, mas a montagem podia ser mais simples.', '2025-09-09 21:00:00'),
(37, 90, 2, 3, 'Design bonito e bom desempenho no dia a dia.', '2026-04-13 16:00:00'),
(38, 92, 5, 4, 'Boa relação qualidade/preço, recomendo.', '2025-06-25 19:00:00'),
(39, 64, 15, 4, 'Excelente equipamento, superou as minhas expectativas.', '2025-11-17 22:00:00'),
(40, 85, 15, 4, 'Muito satisfeito com a compra, fácil de usar e limpar.', '2026-06-20 20:00:00'),
(41, 39, 15, 5, 'Boa relação qualidade/preço, recomendo.', '2025-08-20 17:00:00'),
(42, 67, 7, 4, 'Muito satisfeito com a compra, fácil de usar e limpar.', '2025-06-19 16:00:00'),
(43, 51, 9, 4, 'Boa relação qualidade/preço, recomendo.', '2025-08-03 19:00:00'),
(44, 91, 14, 5, 'Boa relação qualidade/preço, recomendo.', '2025-09-23 18:00:00'),
(45, 43, 7, 4, 'Podia ter mais funcionalidades para o preço pedido.', '2025-09-23 17:00:00'),
(46, 63, 2, 4, 'Boa relação qualidade/preço, recomendo.', '2025-08-15 16:00:00'),
(47, 12, 10, 3, 'Excelente equipamento, superou as minhas expectativas.', '2026-02-08 19:00:00'),
(48, 39, 9, 4, 'Cumpre o que promete, sem problemas até agora.', '2025-06-18 16:00:00'),
(49, 65, 8, 5, 'Boa relação qualidade/preço, recomendo.', '2025-10-01 16:00:00'),
(50, 55, 9, 5, 'Podia ter mais funcionalidades para o preço pedido.', '2025-08-18 18:00:00'),
(51, 49, 12, 4, 'Design bonito e bom desempenho no dia a dia.', '2026-05-25 17:00:00'),
(52, 62, 12, 5, 'Muito satisfeito com a compra, fácil de usar e limpar.', '2026-06-30 19:00:00'),
(53, 80, 18, 4, 'Design bonito e bom desempenho no dia a dia.', '2025-10-02 19:00:00'),
(54, 79, 5, 5, 'Podia ter mais funcionalidades para o preço pedido.', '2025-06-22 20:00:00'),
(55, 60, 9, 2, 'Funciona bem, mas a montagem podia ser mais simples.', '2025-10-29 20:00:00'),
(56, 19, 18, 3, 'Podia ter mais funcionalidades para o preço pedido.', '2026-05-07 21:00:00'),
(57, 27, 15, 4, 'Podia ter mais funcionalidades para o preço pedido.', '2026-06-09 16:00:00'),
(58, 55, 11, 2, 'Design bonito e bom desempenho no dia a dia.', '2026-06-14 17:00:00'),
(59, 24, 7, 2, 'Excelente equipamento, superou as minhas expectativas.', '2026-03-20 21:00:00'),
(60, 74, 2, 4, 'Funciona bem, mas a montagem podia ser mais simples.', '2026-01-13 17:00:00'),
(61, 28, 17, 4, 'Design bonito e bom desempenho no dia a dia.', '2025-11-25 19:00:00'),
(62, 60, 9, 5, 'Muito satisfeito com a compra, fácil de usar e limpar.', '2025-09-05 19:00:00'),
(63, 90, 4, 5, 'Muito satisfeito com a compra, fácil de usar e limpar.', '2026-01-31 22:00:00'),
(64, 41, 13, 4, 'Excelente equipamento, superou as minhas expectativas.', '2025-06-23 18:00:00'),
(65, 67, 17, 5, 'Design bonito e bom desempenho no dia a dia.', '2025-08-30 16:00:00'),
(66, 76, 16, 5, 'Cumpre o que promete, sem problemas até agora.', '2026-03-26 18:00:00'),
(67, 58, 15, 5, 'Cumpre o que promete, sem problemas até agora.', '2026-01-15 17:00:00'),
(68, 45, 5, 5, 'Boa relação qualidade/preço, recomendo.', '2026-06-03 20:00:00'),
(69, 25, 12, 5, 'Cumpre o que promete, sem problemas até agora.', '2026-06-16 20:00:00'),
(70, 44, 6, 5, 'Podia ter mais funcionalidades para o preço pedido.', '2025-10-07 17:00:00'),
(71, 93, 10, 2, 'Design bonito e bom desempenho no dia a dia.', '2025-10-05 16:00:00'),
(72, 57, 5, 3, 'Excelente equipamento, superou as minhas expectativas.', '2025-08-09 16:00:00'),
(73, 72, 5, 5, 'Excelente equipamento, superou as minhas expectativas.', '2026-06-05 21:00:00'),
(74, 93, 18, 5, 'Boa relação qualidade/preço, recomendo.', '2026-03-06 17:00:00'),
(75, 79, 12, 5, 'Cumpre o que promete, sem problemas até agora.', '2026-01-18 19:00:00'),
(76, 20, 5, 4, 'Design bonito e bom desempenho no dia a dia.', '2025-11-16 19:00:00'),
(77, 17, 2, 5, 'Podia ter mais funcionalidades para o preço pedido.', '2026-01-11 20:00:00'),
(78, 15, 7, 5, 'Funciona bem, mas a montagem podia ser mais simples.', '2026-05-10 19:00:00'),
(79, 18, 14, 5, 'Excelente equipamento, superou as minhas expectativas.', '2025-06-09 18:00:00'),
(80, 48, 18, 4, 'Excelente equipamento, superou as minhas expectativas.', '2026-03-06 19:00:00'),
(81, 64, 10, 3, 'Funciona bem, mas a montagem podia ser mais simples.', '2025-09-21 18:00:00'),
(82, 92, 3, 4, 'Cumpre o que promete, sem problemas até agora.', '2026-02-25 22:00:00'),
(83, 60, 6, 5, 'Podia ter mais funcionalidades para o preço pedido.', '2025-08-22 20:00:00'),
(84, 69, 6, 4, 'Excelente equipamento, superou as minhas expectativas.', '2025-10-15 18:00:00'),
(85, 54, 1, 5, 'Boa relação qualidade/preço, recomendo.', '2025-08-10 16:00:00'),
(86, 43, 16, 4, 'Funciona bem, mas a montagem podia ser mais simples.', '2026-03-23 17:00:00'),
(87, 18, 8, 5, 'Boa relação qualidade/preço, recomendo.', '2026-01-21 21:00:00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `carrinho`
--

CREATE TABLE `carrinho` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('ativo','convertido','abandonado') NOT NULL DEFAULT 'ativo',
  `valor_total` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `carrinho`
--

INSERT INTO `carrinho` (`id`, `consumidor_id`, `data_criacao`, `estado`, `valor_total`) VALUES
(1, 12, '2025-12-10 18:00:00', 'convertido', 1394.86),
(2, 16, '2025-12-11 09:30:00', 'ativo', 579.98),
(3, 21, '2025-12-12 14:15:00', 'ativo', 189.99),
(5, 19, '2025-12-20 11:00:00', 'abandonado', 649.99),
(6, 23, '2026-01-25 15:00:00', 'abandonado', 589.99),
(7, 24, '2026-03-05 09:30:00', 'convertido', 399.99),
(8, 25, '2026-04-10 13:00:00', 'abandonado', 459.99),
(9, 28, '2026-07-01 13:55:01', 'convertido', 27.80),
(10, 28, '2026-07-01 13:55:22', 'ativo', 379.99),
(11, 12, '2026-07-01 14:00:21', 'convertido', 359.99),
(12, 12, '2026-07-01 16:11:26', 'convertido', 499.99),
(13, 12, '2026-07-04 15:32:49', 'convertido', 379.99),
(17, 12, '2026-07-04 15:51:03', 'convertido', 249.99),
(18, 12, '2026-07-04 15:53:22', 'ativo', 0.00);

-- --------------------------------------------------------

--
-- Estrutura da tabela `carrinho_consumivel`
--

CREATE TABLE `carrinho_consumivel` (
  `carrinho_id` int(11) NOT NULL,
  `consumivel_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `carrinho_consumivel`
--

INSERT INTO `carrinho_consumivel` (`carrinho_id`, `consumivel_id`, `quantidade`) VALUES
(9, 1, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `carrinho_peca`
--

CREATE TABLE `carrinho_peca` (
  `carrinho_id` int(11) NOT NULL,
  `peca_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `carrinho_peca`
--

INSERT INTO `carrinho_peca` (`carrinho_id`, `peca_id`, `quantidade`) VALUES
(1, 18, 1),
(9, 1, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `carrinho_produto`
--

CREATE TABLE `carrinho_produto` (
  `carrinho_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `carrinho_produto`
--

INSERT INTO `carrinho_produto` (`carrinho_id`, `produto_id`, `quantidade`) VALUES
(1, 3, 1),
(1, 10, 1),
(1, 16, 2),
(2, 11, 1),
(2, 13, 1),
(3, 18, 1),
(5, 11, 1),
(6, 15, 1),
(7, 2, 1),
(8, 4, 1),
(10, 3, 1),
(11, 8, 1),
(12, 12, 1),
(13, 3, 1),
(17, 14, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `cat`
--

CREATE TABLE `cat` (
  `utilizador_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `cat`
--

INSERT INTO `cat` (`utilizador_id`) VALUES
(3),
(4),
(5),
(6);

-- --------------------------------------------------------

--
-- Estrutura da tabela `consumidor`
--

CREATE TABLE `consumidor` (
  `utilizador_id` int(11) NOT NULL,
  `data_registo` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `consumidor`
--

INSERT INTO `consumidor` (`utilizador_id`, `data_registo`) VALUES
(12, '2025-10-01'),
(13, '2026-06-29'),
(14, '2025-10-05'),
(15, '2025-10-08'),
(16, '2025-10-12'),
(17, '2025-10-15'),
(18, '2025-10-20'),
(19, '2025-11-02'),
(20, '2025-11-10'),
(21, '2025-11-18'),
(23, '2025-11-25'),
(24, '2025-12-05'),
(25, '2026-01-10'),
(26, '2026-02-14'),
(27, '2026-07-01'),
(28, '2026-07-01'),
(39, '2026-05-15'),
(40, '2025-08-25'),
(41, '2026-05-07'),
(42, '2025-10-19'),
(43, '2025-06-13'),
(44, '2025-09-14'),
(45, '2026-06-10'),
(46, '2026-02-24'),
(47, '2025-10-25'),
(48, '2026-02-17'),
(49, '2025-07-15'),
(50, '2026-01-13'),
(51, '2026-02-25'),
(52, '2026-01-23'),
(53, '2026-06-21'),
(54, '2025-07-27'),
(55, '2026-04-01'),
(56, '2025-10-06'),
(57, '2026-06-17'),
(58, '2025-07-29'),
(59, '2026-01-20'),
(60, '2025-06-11'),
(61, '2026-06-09'),
(62, '2025-11-26'),
(63, '2026-02-08'),
(64, '2026-05-25'),
(65, '2025-07-01'),
(66, '2026-01-16'),
(67, '2025-07-11'),
(68, '2025-07-18'),
(69, '2026-04-09'),
(70, '2026-05-17'),
(71, '2026-05-06'),
(72, '2026-03-25'),
(73, '2025-12-03'),
(74, '2026-05-28'),
(75, '2025-12-02'),
(76, '2025-09-20'),
(77, '2026-03-18'),
(78, '2025-09-20'),
(79, '2025-10-23'),
(80, '2025-12-23'),
(81, '2025-12-05'),
(82, '2025-11-06'),
(83, '2025-06-06'),
(84, '2026-02-27'),
(85, '2026-02-19'),
(86, '2026-05-21'),
(87, '2026-06-01'),
(88, '2025-10-14'),
(89, '2025-11-17'),
(90, '2025-08-28'),
(91, '2025-08-04'),
(92, '2025-09-09'),
(93, '2025-07-10');

-- --------------------------------------------------------

--
-- Estrutura da tabela `consumivel`
--

CREATE TABLE `consumivel` (
  `id` int(11) NOT NULL,
  `nome` varchar(180) NOT NULL,
  `tipo` varchar(80) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `consumivel`
--

INSERT INTO `consumivel` (`id`, `nome`, `tipo`, `descricao`, `preco`, `foto`) VALUES
(1, 'Detergente para máquina de louça (pastilhas)', 'Detergente', 'Pack de 60 pastilhas all-in-one para máquina de lavar louça.', 12.90, '/lsis1/meireles-connect-lsis1_grupo01/img/consumivel-detergente-pastilhas.jpg'),
(2, 'Sal regenerador para máquina de louça', 'Produto de limpeza', 'Embalagem de 2kg de sal para amaciamento da água.', 4.50, '/lsis1/meireles-connect-lsis1_grupo01/img/consumivel-limpeza-embalagem.jpg'),
(3, 'Abrilhantador para máquina de louça', 'Produto de limpeza', 'Frasco de 500ml para secagem sem manchas.', 5.90, '/lsis1/meireles-connect-lsis1_grupo01/img/consumivel-limpeza-abrilhantador.jpg'),
(4, 'Detergente líquido para máquina de roupa', 'Detergente', 'Detergente concentrado 1,5L para roupa, 40 doses.', 9.90, '/lsis1/meireles-connect-lsis1_grupo01/img/consumivel-detergente-liquido.jpg'),
(5, 'Desengordurante para placas e fogões', 'Produto de limpeza', 'Spray de 750ml para limpeza de placas vitrocerâmicas e de indução.', 6.90, '/lsis1/meireles-connect-lsis1_grupo01/img/consumivel-limpeza-desengordurante.jpg'),
(6, 'Limpa-inox para exaustores e fornos', 'Produto de limpeza', 'Spray de 500ml específico para superfícies em inox.', 7.50, '/lsis1/meireles-connect-lsis1_grupo01/img/consumivel-limpeza-inox.jpg'),
(7, 'Descalcificante para máquinas', 'Produto de limpeza', 'Solução anticalcário para máquinas de lavar louça e roupa, 250ml.', 5.50, '/lsis1/meireles-connect-lsis1_grupo01/img/consumivel-limpeza-descancificante.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `consumivel_subscricao`
--

CREATE TABLE `consumivel_subscricao` (
  `subscricao_id` int(11) NOT NULL,
  `consumivel_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `consumivel_subscricao`
--

INSERT INTO `consumivel_subscricao` (`subscricao_id`, `consumivel_id`, `quantidade`) VALUES
(1, 1, 1),
(1, 3, 1),
(2, 4, 2),
(3, 1, 1),
(3, 2, 1),
(3, 3, 1),
(4, 5, 1),
(4, 6, 1),
(5, 4, 1),
(5, 7, 1),
(6, 1, 1),
(6, 3, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `conteudo_de_apoio_peca`
--

CREATE TABLE `conteudo_de_apoio_peca` (
  `id` int(11) NOT NULL,
  `peca_id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `conteudo` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `conteudo_de_apoio_peca`
--

INSERT INTO `conteudo_de_apoio_peca` (`id`, `peca_id`, `titulo`, `conteudo`) VALUES
(1, 15, 'Troca de filtro de alumínio', 'uploads/conteudos/video_1783196003_1405.mp4'),
(2, 7, 'Troca de Borracha de vedação', 'uploads/conteudos/video_1783196429_8326.mp4');

-- --------------------------------------------------------

--
-- Estrutura da tabela `conteudo_de_apoio_produto`
--

CREATE TABLE `conteudo_de_apoio_produto` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `conteudo` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `conteudo_de_apoio_produto`
--

INSERT INTO `conteudo_de_apoio_produto` (`id`, `produto_id`, `titulo`, `conteudo`) VALUES
(8, 11, 'Funcionalidades do Fogão E 913 X', 'uploads/conteudos/video_fogao_e913x.mp4'),
(9, 6, 'Meirelinho ajuda nas limpezas', 'uploads/conteudos/video_1783177574_2282.mp4'),
(10, 10, 'Aprenda a limpar o seu fogão', 'uploads/conteudos/video_1783177592_7365.mp4'),
(12, 13, 'Limpeza de vidro da porta de forno', 'uploads/conteudos/video_1783196616_7291.mp4'),
(13, 9, 'Como limpar boca do fogão', 'uploads/conteudos/video_1783196810_5256.mp4'),
(14, 18, 'Como limpar grelhas de ferro', 'uploads/conteudos/video_1783196951_1716.mp4'),
(15, 1, 'Limpeza de Ventoinha interna do forno', 'uploads/conteudos/video_1783197284_3202.mp4');

-- --------------------------------------------------------

--
-- Estrutura da tabela `encomenda`
--

CREATE TABLE `encomenda` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `loja_id` int(11) DEFAULT NULL,
  `metodo_id` int(11) DEFAULT NULL,
  `data_de_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('processamento','pago','expedicao','transito','entregue','cancelada') NOT NULL DEFAULT 'processamento',
  `data_transito` datetime DEFAULT NULL,
  `valor_total` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `encomenda`
--

INSERT INTO `encomenda` (`id`, `consumidor_id`, `loja_id`, `metodo_id`, `data_de_criacao`, `estado`, `data_transito`, `valor_total`) VALUES
(1, 12, 1, 1, '2025-10-05 14:32:00', 'entregue', NULL, 589.99),
(3, 14, 2, 2, '2025-10-12 16:50:00', 'entregue', NULL, 579.99),
(4, 15, 4, 1, '2025-10-20 11:25:00', 'entregue', NULL, 499.99),
(5, 16, 3, 1, '2025-10-15 13:15:00', 'entregue', NULL, 399.99),
(6, 17, 1, 4, '2025-11-01 09:30:00', 'entregue', NULL, 429.99),
(7, 18, 2, 1, '2025-11-05 17:35:00', 'entregue', NULL, 429.99),
(8, 12, 1, 2, '2025-11-20 10:00:00', 'expedicao', NULL, 54.80),
(9, 20, 3, 2, '2025-11-18 12:30:00', 'processamento', NULL, 549.99),
(10, 19, 5, NULL, '2025-12-01 15:45:00', 'processamento', NULL, 329.99),
(11, 15, 1, 1, '2025-12-08 10:30:00', 'entregue', NULL, 349.99),
(12, 16, 3, 2, '2025-12-15 15:00:00', 'entregue', NULL, 249.99),
(13, 17, 2, 4, '2026-01-07 09:45:00', 'entregue', NULL, 549.99),
(14, 12, 1, 1, '2026-01-14 14:00:00', 'entregue', NULL, 379.99),
(15, 19, 5, 2, '2026-01-22 11:30:00', 'entregue', NULL, 189.99),
(16, 20, 3, 1, '2026-02-03 16:20:00', 'entregue', NULL, 649.99),
(17, 14, 2, 2, '2026-02-18 10:10:00', 'entregue', NULL, 499.99),
(18, 21, 1, 1, '2026-03-05 13:00:00', 'entregue', NULL, 599.99),
(19, 23, 4, 3, '2026-03-12 09:30:00', 'entregue', NULL, 409.99),
(20, 24, 3, 2, '2026-03-20 17:00:00', 'entregue', NULL, 399.99),
(21, 25, 2, 1, '2026-04-02 10:15:00', 'entregue', NULL, 459.99),
(22, 26, 5, 2, '2026-04-18 13:30:00', 'entregue', NULL, 589.99),
(23, 12, 1, 1, '2026-05-06 09:00:00', 'entregue', NULL, 389.99),
(24, 15, 4, 4, '2026-05-21 14:45:00', 'entregue', NULL, 359.99),
(25, 18, 3, 1, '2026-06-10 08:00:00', 'entregue', NULL, 429.99),
(26, 13, 2, 2, '2026-01-20 10:00:00', 'entregue', NULL, 47.30),
(27, 20, 3, 1, '2026-02-15 14:30:00', 'entregue', NULL, 69.80),
(28, 23, 4, 2, '2026-03-08 09:00:00', 'entregue', NULL, 47.40),
(29, 24, 1, 1, '2026-04-12 10:30:00', 'entregue', NULL, 36.70),
(30, 25, 5, 2, '2026-05-03 15:00:00', 'entregue', NULL, 54.70),
(31, 28, 2, 1, '2026-07-01 13:55:13', 'processamento', NULL, 27.80),
(32, 12, 5, 2, '2026-07-01 14:00:21', 'processamento', NULL, 1394.86),
(33, 12, 1, 2, '2026-07-01 16:11:26', 'entregue', '2026-07-04 17:12:08', 359.99),
(34, 12, 4, 1, '2026-07-04 15:32:49', 'processamento', NULL, 499.99),
(36, 12, 4, 1, '2026-07-04 15:46:36', 'processamento', NULL, 379.99),
(38, 12, 1, 1, '2026-07-04 15:53:22', 'entregue', NULL, 249.99),
(41, 15, 3, 4, '2025-11-09 14:11:00', 'entregue', '2025-11-11 14:11:00', 524.89),
(42, 57, 5, 2, '2026-06-11 16:02:00', 'entregue', '2026-06-13 17:02:00', 1199.98),
(43, 87, 3, 2, '2025-12-03 13:54:00', 'entregue', '2025-12-05 13:54:00', 1865.75),
(44, 85, 4, 1, '2026-02-25 09:16:00', 'entregue', '2026-02-28 09:16:00', 769.77),
(45, 80, 2, 3, '2025-07-05 10:46:00', 'cancelada', NULL, 1579.96),
(46, 40, 3, 2, '2026-01-28 17:48:00', 'entregue', '2026-01-30 17:48:00', 499.78),
(47, 66, 1, 4, '2025-06-12 11:19:00', 'entregue', '2025-06-13 12:19:00', 1199.77),
(48, 24, 2, 1, '2025-12-19 11:27:00', 'entregue', '2025-12-22 11:27:00', 1679.97),
(49, 73, 3, 2, '2026-05-25 17:25:00', 'entregue', '2026-05-28 18:25:00', 349.99),
(50, 46, 2, 2, '2025-11-14 09:28:00', 'entregue', '2025-11-16 09:28:00', 1149.97),
(51, 55, 3, 1, '2025-08-07 13:19:00', 'entregue', '2025-08-09 14:19:00', 1779.96),
(52, 60, 2, 1, '2025-06-24 07:25:00', 'entregue', '2025-06-26 08:25:00', 1329.97),
(53, 52, 2, 4, '2026-05-25 14:52:00', 'entregue', '2026-05-27 15:52:00', 2249.95),
(54, 79, 4, 2, '2026-01-28 13:45:00', 'entregue', '2026-01-31 13:45:00', 1959.96),
(55, 26, 1, 4, '2026-02-26 16:47:00', 'entregue', '2026-02-28 16:47:00', 919.98),
(56, 71, 1, 1, '2025-07-18 07:58:00', 'entregue', '2025-07-21 08:58:00', 914.86),
(57, 15, 2, 3, '2025-12-13 10:49:00', 'entregue', '2025-12-15 10:49:00', 1559.96),
(58, 12, 4, 1, '2025-11-15 14:31:00', 'entregue', '2025-11-16 14:31:00', 999.97),
(59, 48, 2, 3, '2025-11-19 12:03:00', 'entregue', '2025-11-20 12:03:00', 1569.95),
(60, 61, 5, 1, '2025-09-16 10:32:00', 'entregue', '2025-09-17 11:32:00', 1449.95),
(61, 46, 2, 4, '2026-03-03 10:06:00', 'entregue', '2026-03-04 10:06:00', 1299.98),
(62, 41, 5, 3, '2025-10-09 17:23:00', 'entregue', '2025-10-10 18:23:00', 2629.95),
(63, 71, 1, 3, '2025-12-05 10:35:00', 'entregue', '2025-12-07 10:35:00', 909.97),
(64, 17, 2, 2, '2026-05-28 11:50:00', 'entregue', '2026-05-30 12:50:00', 1219.97),
(65, 20, 5, 1, '2026-02-14 08:39:00', 'entregue', '2026-02-16 08:39:00', 159.99),
(66, 80, 5, 1, '2025-08-17 14:55:00', 'entregue', '2025-08-18 15:55:00', 1079.98),
(67, 55, 5, 4, '2025-09-09 17:54:00', 'entregue', '2025-09-12 18:54:00', 349.98),
(68, 49, 2, 2, '2025-08-07 08:39:00', 'entregue', '2025-08-10 09:39:00', 859.97),
(69, 48, 1, 1, '2025-10-30 18:11:00', 'entregue', '2025-11-01 18:11:00', 1779.96),
(70, 82, 4, 2, '2026-06-07 17:08:00', 'entregue', '2026-06-10 18:08:00', 879.78),
(71, 14, 5, 3, '2025-11-09 12:16:00', 'entregue', '2025-11-12 12:16:00', 1379.96),
(72, 16, 4, 4, '2025-10-07 14:51:00', 'entregue', '2025-10-08 15:51:00', 2839.94),
(73, 84, 3, 4, '2025-08-24 14:12:00', 'entregue', '2025-08-27 15:12:00', 1302.86),
(74, 55, 5, 3, '2026-03-13 12:13:00', 'entregue', '2026-03-14 12:13:00', 1619.94),
(75, 65, 4, 1, '2026-03-25 15:04:00', 'entregue', '2026-03-26 15:04:00', 549.99),
(76, 87, 3, 1, '2026-06-11 12:50:00', 'entregue', '2026-06-12 13:50:00', 1273.78),
(77, 85, 3, 3, '2026-02-07 10:56:00', 'entregue', '2026-02-09 10:56:00', 649.99),
(78, 67, 5, 2, '2026-06-19 07:33:00', 'transito', '2026-06-22 08:33:00', 1419.76),
(79, 13, 1, 2, '2025-08-13 08:13:00', 'entregue', '2025-08-15 09:13:00', 2174.85),
(80, 57, 5, 3, '2025-11-24 14:14:00', 'entregue', '2025-11-27 14:14:00', 1959.95),
(81, 79, 3, 3, '2025-11-22 17:45:00', 'cancelada', NULL, 499.98),
(82, 51, 2, 4, '2026-05-29 11:35:00', 'entregue', '2026-05-30 12:35:00', 509.79),
(83, 74, 3, 4, '2025-09-20 16:00:00', 'entregue', '2025-09-21 17:00:00', 1368.87),
(84, 21, 4, 3, '2026-03-13 18:00:00', 'entregue', '2026-03-14 18:00:00', 2049.95),
(85, 25, 5, 1, '2026-06-25 07:31:00', 'pago', NULL, 1839.96),
(86, 41, 5, 1, '2026-04-11 15:49:00', 'entregue', '2026-04-13 16:49:00', 1236.87),
(87, 48, 1, 3, '2025-08-11 17:40:00', 'entregue', '2025-08-12 18:40:00', 1299.98),
(88, 26, 2, 3, '2026-05-31 11:47:00', 'entregue', '2026-06-03 12:47:00', 2519.94),
(89, 83, 3, 2, '2025-09-29 12:04:00', 'entregue', '2025-09-30 13:04:00', 1719.96),
(90, 51, 1, 3, '2025-06-15 16:57:00', 'entregue', '2025-06-17 17:57:00', 414.89),
(91, 15, 1, 4, '2025-09-30 16:45:00', 'entregue', '2025-10-03 17:45:00', 499.99),
(92, 80, 1, 4, '2026-04-24 15:17:00', 'entregue', '2026-04-25 16:17:00', 1069.97),
(93, 74, 3, 2, '2025-11-15 16:45:00', 'entregue', '2025-11-16 16:45:00', 1469.76),
(94, 42, 5, 2, '2025-06-11 13:51:00', 'cancelada', NULL, 477.89),
(95, 85, 4, 4, '2026-02-21 10:02:00', 'entregue', '2026-02-24 10:02:00', 2135.76),
(96, 90, 5, 2, '2025-06-11 11:21:00', 'entregue', '2025-06-14 12:21:00', 1547.47),
(97, 42, 1, 3, '2025-07-13 16:13:00', 'entregue', '2025-07-15 17:13:00', 759.98),
(98, 82, 1, 2, '2025-10-25 10:13:00', 'entregue', '2025-10-27 11:13:00', 529.98),
(99, 43, 5, 4, '2025-11-14 12:10:00', 'entregue', '2025-11-15 12:10:00', 379.98),
(100, 43, 2, 3, '2026-06-27 15:28:00', 'expedicao', NULL, 1299.98),
(101, 27, 5, 2, '2025-12-21 13:27:00', 'entregue', '2025-12-22 13:27:00', 1169.96),
(102, 60, 5, 4, '2026-05-13 14:11:00', 'entregue', '2026-05-14 15:11:00', 899.97),
(103, 19, 3, 1, '2025-09-07 12:17:00', 'entregue', '2025-09-09 13:17:00', 1699.97),
(104, 28, 5, 3, '2026-02-09 08:21:00', 'entregue', '2026-02-11 08:21:00', 1509.96),
(105, 91, 2, 2, '2026-02-04 14:18:00', 'cancelada', NULL, 1979.96),
(106, 15, 2, 4, '2025-12-11 10:00:00', 'cancelada', NULL, 373.89),
(107, 14, 5, 1, '2025-06-20 15:18:00', 'entregue', '2025-06-23 16:18:00', 959.98),
(108, 63, 3, 4, '2026-05-13 15:30:00', 'entregue', '2026-05-15 16:30:00', 1669.96),
(109, 43, 2, 3, '2025-10-26 17:02:00', 'entregue', '2025-10-27 17:02:00', 2219.96),
(110, 53, 4, 3, '2025-10-01 16:59:00', 'entregue', '2025-10-02 17:59:00', 1107.46),
(111, 39, 4, 4, '2026-04-21 17:47:00', 'entregue', '2026-04-24 18:47:00', 1699.97),
(112, 24, 2, 3, '2026-04-18 12:52:00', 'cancelada', NULL, 859.98),
(113, 92, 2, 1, '2025-06-26 15:09:00', 'entregue', '2025-06-28 16:09:00', 399.99),
(114, 14, 3, 3, '2026-02-22 10:34:00', 'entregue', '2026-02-24 10:34:00', 1519.96),
(115, 18, 5, 3, '2025-08-05 14:36:00', 'entregue', '2025-08-08 15:36:00', 1009.97),
(116, 47, 2, 2, '2025-12-31 19:54:00', 'entregue', '2026-01-01 19:54:00', 1319.97),
(117, 71, 2, 4, '2025-06-02 09:53:00', 'entregue', '2025-06-03 10:53:00', 349.99),
(118, 21, 4, 3, '2025-07-31 16:49:00', 'cancelada', NULL, 389.99),
(119, 65, 3, 3, '2026-04-20 08:42:00', 'entregue', '2026-04-21 09:42:00', 499.98),
(120, 79, 4, 3, '2025-12-13 09:51:00', 'entregue', '2025-12-16 09:51:00', 1479.96),
(121, 80, 1, 3, '2025-11-06 13:01:00', 'entregue', '2025-11-08 13:01:00', 1389.95),
(122, 62, 4, 3, '2026-04-15 10:20:00', 'cancelada', NULL, 1229.97),
(123, 76, 4, 1, '2025-08-28 13:10:00', 'entregue', '2025-08-29 14:10:00', 1799.96),
(124, 21, 5, 4, '2025-12-10 11:45:00', 'entregue', '2025-12-13 11:45:00', 1389.95),
(125, 67, 2, 1, '2026-03-14 14:25:00', 'entregue', '2026-03-15 14:25:00', 1579.97),
(126, 53, 1, 4, '2026-01-09 08:18:00', 'entregue', '2026-01-12 08:18:00', 159.99),
(127, 76, 3, 4, '2025-07-31 07:04:00', 'entregue', '2025-08-01 08:04:00', 759.98),
(128, 76, 5, 2, '2025-08-30 18:07:00', 'entregue', '2025-08-31 19:07:00', 2259.95),
(129, 16, 2, 1, '2025-07-10 10:25:00', 'entregue', '2025-07-11 11:25:00', 359.99),
(130, 60, 1, 3, '2026-02-18 16:48:00', 'entregue', '2026-02-21 16:48:00', 509.97),
(131, 73, 3, 2, '2026-02-26 12:48:00', 'entregue', '2026-02-28 12:48:00', 659.98),
(132, 59, 2, 4, '2025-10-30 14:05:00', 'entregue', '2025-11-02 14:05:00', 1129.97),
(133, 86, 1, 2, '2026-02-23 19:05:00', 'entregue', '2026-02-26 19:05:00', 1049.98),
(134, 41, 1, 4, '2026-06-10 11:24:00', 'entregue', '2026-06-11 12:24:00', 2069.95),
(135, 20, 4, 4, '2026-01-03 17:49:00', 'cancelada', NULL, 999.98),
(136, 14, 1, 1, '2026-01-16 12:57:00', 'entregue', '2026-01-17 12:57:00', 2109.96),
(137, 42, 1, 3, '2026-01-16 15:13:00', 'entregue', '2026-01-17 15:13:00', 649.97),
(138, 77, 1, 3, '2025-10-11 17:44:00', 'entregue', '2025-10-12 18:44:00', 1079.97),
(139, 68, 4, 1, '2025-12-02 14:47:00', 'entregue', '2025-12-03 14:47:00', 1211.88),
(140, 77, 3, 1, '2025-09-25 13:18:00', 'entregue', '2025-09-27 14:18:00', 719.98),
(141, 64, 4, 2, '2026-06-29 16:16:00', 'transito', '2026-07-02 17:16:00', 649.99),
(142, 15, 2, 1, '2026-04-09 08:06:00', 'entregue', '2026-04-10 09:06:00', 1844.87),
(143, 77, 5, 4, '2026-05-20 10:38:00', 'entregue', '2026-05-23 11:38:00', 1219.96),
(144, 85, 1, 2, '2026-05-27 15:31:00', 'entregue', '2026-05-28 16:31:00', 2379.94),
(145, 50, 5, 3, '2026-01-01 17:13:00', 'cancelada', NULL, 549.98),
(146, 13, 3, 1, '2026-06-06 14:56:00', 'entregue', '2026-06-08 15:56:00', 409.99),
(147, 62, 2, 1, '2025-08-21 11:13:00', 'entregue', '2025-08-22 12:13:00', 909.97),
(148, 49, 2, 1, '2025-11-06 15:37:00', 'cancelada', NULL, 699.98),
(149, 60, 4, 4, '2026-06-11 17:04:00', 'cancelada', NULL, 499.99),
(150, 67, 5, 3, '2026-06-15 13:59:00', 'cancelada', NULL, 909.97),
(151, 92, 5, 3, '2026-02-19 14:11:00', 'entregue', '2026-02-20 14:11:00', 1545.76),
(152, 90, 5, 4, '2026-04-24 07:33:00', 'entregue', '2026-04-26 08:33:00', 459.99),
(153, 55, 2, 1, '2026-03-29 10:09:00', 'entregue', '2026-03-31 11:09:00', 999.98),
(154, 52, 2, 1, '2026-04-14 14:54:00', 'cancelada', NULL, 2509.95),
(155, 70, 1, 4, '2026-03-23 19:30:00', 'entregue', '2026-03-24 19:30:00', 1379.96),
(156, 40, 3, 4, '2025-08-25 13:21:00', 'entregue', '2025-08-28 14:21:00', 649.99),
(157, 12, 3, 1, '2026-06-14 07:55:00', 'entregue', '2026-06-15 08:55:00', 2459.95),
(158, 26, 1, 4, '2026-01-24 15:35:00', 'entregue', '2026-01-27 15:35:00', 2079.95),
(159, 86, 2, 3, '2025-10-28 11:56:00', 'entregue', '2025-10-31 11:56:00', 379.98),
(160, 40, 3, 1, '2025-07-23 13:48:00', 'entregue', '2025-07-24 14:48:00', 329.99),
(161, 28, 2, 3, '2026-03-05 12:05:00', 'entregue', '2026-03-08 12:05:00', 409.99),
(162, 14, 2, 3, '2026-02-26 19:16:00', 'entregue', '2026-02-27 19:16:00', 1887.74),
(163, 55, 4, 4, '2025-06-19 13:49:00', 'cancelada', NULL, 499.99),
(164, 25, 5, 4, '2025-11-03 08:01:00', 'entregue', '2025-11-05 08:01:00', 1469.97),
(165, 24, 1, 2, '2025-09-27 16:36:00', 'entregue', '2025-09-29 17:36:00', 1519.96),
(166, 71, 3, 2, '2026-06-29 11:14:00', 'processamento', NULL, 623.79),
(167, 17, 5, 1, '2025-06-19 16:56:00', 'cancelada', NULL, 499.98),
(168, 24, 4, 3, '2026-06-09 14:31:00', 'entregue', '2026-06-10 15:31:00', 149.99),
(169, 85, 1, 1, '2025-08-24 10:35:00', 'entregue', '2025-08-25 11:35:00', 1699.97),
(170, 27, 4, 2, '2026-06-25 15:37:00', 'transito', '2026-06-27 16:37:00', 399.98),
(171, 70, 1, 4, '2026-06-21 18:31:00', 'pago', NULL, 1289.96),
(172, 72, 5, 4, '2025-11-17 14:36:00', 'entregue', '2025-11-19 14:36:00', 399.99),
(173, 71, 4, 1, '2025-06-24 08:09:00', 'cancelada', NULL, 2019.86),
(174, 75, 2, 2, '2026-06-30 08:40:00', 'processamento', NULL, 1999.95),
(175, 83, 4, 2, '2026-07-04 12:02:00', 'transito', '2026-07-06 13:02:00', 389.99),
(176, 69, 5, 4, '2025-07-27 17:01:00', 'entregue', '2025-07-29 18:01:00', 1889.95),
(177, 19, 2, 2, '2025-11-23 17:15:00', 'entregue', '2025-11-24 17:15:00', 2239.96),
(178, 91, 5, 3, '2026-03-26 14:13:00', 'entregue', '2026-03-28 14:13:00', 2629.95),
(179, 52, 1, 1, '2025-09-08 13:10:00', 'entregue', '2025-09-11 14:10:00', 829.97),
(180, 43, 1, 2, '2026-06-18 14:41:00', 'pago', NULL, 1459.96),
(181, 82, 4, 3, '2025-06-07 08:09:00', 'entregue', '2025-06-08 09:09:00', 1939.84),
(182, 53, 2, 2, '2025-10-20 12:22:00', 'entregue', '2025-10-22 13:22:00', 429.99),
(183, 56, 4, 2, '2025-08-17 18:45:00', 'entregue', '2025-08-19 19:45:00', 819.98),
(184, 41, 1, 1, '2026-06-08 16:34:00', 'entregue', '2026-06-11 17:34:00', 1039.97),
(185, 84, 4, 4, '2025-12-27 17:40:00', 'entregue', '2025-12-29 17:40:00', 2547.74),
(186, 56, 5, 4, '2026-01-01 12:25:00', 'entregue', '2026-01-02 12:25:00', 979.97),
(187, 83, 2, 1, '2025-07-29 11:51:00', 'entregue', '2025-07-31 12:51:00', 1573.74),
(188, 74, 5, 1, '2026-01-29 09:02:00', 'cancelada', NULL, 1359.77),
(189, 25, 4, 3, '2026-05-28 11:43:00', 'entregue', '2026-05-30 12:43:00', 399.89),
(190, 93, 2, 4, '2025-09-06 15:47:00', 'entregue', '2025-09-09 16:47:00', 2049.95),
(191, 18, 4, 1, '2025-11-27 09:07:00', 'entregue', '2025-11-28 09:07:00', 1569.97),
(192, 65, 1, 1, '2025-10-19 10:04:00', 'entregue', '2025-10-22 11:04:00', 1239.97),
(193, 68, 5, 3, '2025-12-11 18:17:00', 'entregue', '2025-12-13 18:17:00', 2304.85),
(194, 25, 3, 1, '2026-03-11 16:54:00', 'entregue', '2026-03-13 16:54:00', 1419.97),
(195, 75, 4, 2, '2025-10-12 08:21:00', 'cancelada', NULL, 589.98),
(196, 71, 3, 3, '2025-08-13 10:21:00', 'entregue', '2025-08-15 11:21:00', 2412.85),
(197, 68, 2, 1, '2026-03-24 12:23:00', 'entregue', '2026-03-27 12:23:00', 929.98),
(198, 93, 1, 2, '2025-11-26 09:45:00', 'entregue', '2025-11-29 09:45:00', 1409.95),
(199, 58, 1, 1, '2026-03-13 18:55:00', 'entregue', '2026-03-14 18:55:00', 2119.96),
(200, 56, 1, 1, '2025-08-21 07:28:00', 'entregue', '2025-08-22 08:28:00', 1949.95),
(201, 25, 3, 2, '2025-09-01 08:10:00', 'entregue', '2025-09-04 09:10:00', 1239.98),
(202, 75, 5, 3, '2026-04-27 17:12:00', 'cancelada', NULL, 719.98),
(203, 91, 3, 4, '2025-06-20 11:20:00', 'entregue', '2025-06-22 12:20:00', 2079.95),
(204, 87, 2, 2, '2026-01-29 16:50:00', 'entregue', '2026-01-31 16:50:00', 804.87),
(205, 13, 5, 3, '2026-02-07 10:03:00', 'cancelada', NULL, 1369.96),
(206, 55, 5, 4, '2026-05-14 09:02:00', 'entregue', '2026-05-17 10:02:00', 1269.97),
(207, 47, 4, 1, '2025-07-13 13:37:00', 'entregue', '2025-07-15 14:37:00', 559.98),
(208, 70, 5, 2, '2026-01-19 15:05:00', 'entregue', '2026-01-21 15:05:00', 1357.87),
(209, 54, 3, 3, '2026-02-02 10:24:00', 'entregue', '2026-02-03 10:24:00', 2899.94),
(210, 83, 1, 1, '2026-02-06 12:43:00', 'entregue', '2026-02-09 12:43:00', 1669.95),
(211, 61, 2, 2, '2026-05-26 13:49:00', 'entregue', '2026-05-27 14:49:00', 1419.87),
(212, 21, 3, 3, '2025-07-11 09:43:00', 'cancelada', NULL, 1269.87),
(213, 78, 4, 2, '2025-08-05 15:50:00', 'entregue', '2025-08-07 16:50:00', 1039.97),
(214, 49, 2, 1, '2025-07-24 12:00:00', 'entregue', '2025-07-26 13:00:00', 1259.97),
(215, 15, 4, 1, '2026-02-06 16:38:00', 'entregue', '2026-02-08 16:38:00', 879.97),
(216, 39, 3, 4, '2025-12-26 10:16:00', 'entregue', '2025-12-27 10:16:00', 1429.96),
(217, 48, 2, 2, '2025-08-16 15:56:00', 'entregue', '2025-08-19 16:56:00', 2367.74),
(218, 65, 2, 2, '2026-02-02 18:21:00', 'entregue', '2026-02-03 18:21:00', 709.97),
(219, 76, 5, 4, '2026-01-03 17:03:00', 'cancelada', NULL, 389.99),
(220, 61, 1, 2, '2025-06-26 14:33:00', 'cancelada', NULL, 1954.86),
(221, 26, 5, 4, '2026-06-20 12:36:00', 'cancelada', NULL, 1389.86),
(222, 47, 4, 2, '2025-07-05 11:15:00', 'entregue', '2025-07-06 12:15:00', 2879.94),
(223, 54, 5, 1, '2025-08-16 07:42:00', 'entregue', '2025-08-17 08:42:00', 1159.97),
(224, 76, 2, 3, '2025-09-30 16:35:00', 'entregue', '2025-10-02 17:35:00', 2279.96),
(225, 19, 1, 2, '2026-03-04 10:32:00', 'entregue', '2026-03-05 10:32:00', 719.98),
(226, 14, 3, 4, '2026-05-29 13:35:00', 'entregue', '2026-05-31 14:35:00', 1189.97),
(227, 28, 2, 2, '2026-04-19 10:13:00', 'entregue', '2026-04-21 11:13:00', 1489.95),
(228, 62, 3, 3, '2025-10-01 12:44:00', 'entregue', '2025-10-04 13:44:00', 1559.97),
(229, 87, 3, 1, '2025-12-22 16:22:00', 'entregue', '2025-12-23 16:22:00', 1419.97),
(230, 56, 3, 2, '2025-08-02 11:43:00', 'entregue', '2025-08-05 12:43:00', 1259.97),
(231, 14, 1, 1, '2026-07-01 13:41:00', 'transito', '2026-07-02 14:41:00', 249.99),
(232, 16, 1, 3, '2026-06-27 13:58:00', 'pago', NULL, 799.98),
(233, 39, 3, 4, '2025-08-20 10:43:00', 'cancelada', NULL, 649.97),
(234, 68, 2, 2, '2026-03-03 15:35:00', 'entregue', '2026-03-05 15:35:00', 1299.98),
(235, 58, 4, 4, '2026-02-15 10:34:00', 'entregue', '2026-02-16 10:34:00', 1079.97),
(236, 74, 3, 2, '2025-09-23 13:20:00', 'entregue', '2025-09-25 14:20:00', 1069.97),
(237, 75, 3, 1, '2025-08-15 12:49:00', 'cancelada', NULL, 1289.97),
(238, 62, 2, 1, '2025-08-03 18:26:00', 'entregue', '2025-08-06 19:26:00', 759.98),
(239, 14, 2, 4, '2026-03-28 15:39:00', 'entregue', '2026-03-29 15:39:00', 1269.95),
(240, 49, 1, 1, '2026-04-01 07:39:00', 'entregue', '2026-04-04 08:39:00', 3219.94),
(241, 13, 3, 2, '2025-12-05 19:18:00', 'entregue', '2025-12-07 19:18:00', 599.99),
(242, 21, 3, 1, '2025-09-14 18:24:00', 'entregue', '2025-09-17 19:24:00', 1749.97),
(243, 42, 1, 4, '2025-08-25 11:32:00', 'entregue', '2025-08-27 12:32:00', 299.98),
(244, 43, 5, 4, '2025-12-11 09:59:00', 'entregue', '2025-12-14 09:59:00', 1299.98),
(245, 80, 1, 4, '2026-04-12 07:49:00', 'entregue', '2026-04-15 08:49:00', 2019.95),
(246, 48, 2, 3, '2026-03-08 12:16:00', 'entregue', '2026-03-11 12:16:00', 719.98),
(247, 90, 1, 2, '2026-04-08 15:29:00', 'entregue', '2026-04-11 16:29:00', 2709.95),
(248, 64, 4, 4, '2025-09-05 09:27:00', 'entregue', '2025-09-07 10:27:00', 1749.95),
(249, 73, 1, 1, '2026-04-06 12:35:00', 'cancelada', NULL, 2369.95),
(250, 24, 1, 2, '2026-06-03 14:40:00', 'entregue', '2026-06-04 15:40:00', 1344.87),
(251, 78, 3, 4, '2026-04-28 12:51:00', 'cancelada', NULL, 1199.98),
(252, 92, 1, 1, '2026-02-28 13:25:00', 'entregue', '2026-03-02 13:25:00', 1599.97),
(253, 90, 5, 3, '2026-05-24 16:10:00', 'entregue', '2026-05-25 17:10:00', 779.78),
(254, 80, 4, 2, '2026-02-06 14:14:00', 'entregue', '2026-02-09 14:14:00', 1949.95),
(255, 81, 3, 1, '2026-06-03 10:44:00', 'cancelada', NULL, 1379.96),
(256, 51, 1, 3, '2026-05-19 08:50:00', 'cancelada', NULL, 2039.76),
(257, 62, 5, 2, '2025-10-29 17:31:00', 'entregue', '2025-10-31 17:31:00', 1979.96),
(258, 58, 5, 4, '2025-07-11 13:56:00', 'cancelada', NULL, 1522.86),
(259, 17, 2, 3, '2026-03-10 08:17:00', 'entregue', '2026-03-11 08:17:00', 819.98),
(260, 53, 1, 4, '2026-01-23 16:14:00', 'entregue', '2026-01-25 16:14:00', 1859.96),
(261, 74, 5, 2, '2026-04-09 12:27:00', 'entregue', '2026-04-11 13:27:00', 519.98),
(262, 56, 4, 2, '2025-08-14 14:36:00', 'entregue', '2025-08-16 15:36:00', 779.98),
(263, 56, 3, 1, '2026-05-22 18:49:00', 'entregue', '2026-05-24 19:49:00', 1728.86),
(264, 57, 1, 4, '2026-03-03 08:08:00', 'entregue', '2026-03-06 08:08:00', 1249.97),
(265, 44, 2, 1, '2026-03-09 16:41:00', 'entregue', '2026-03-12 16:41:00', 889.98),
(266, 74, 5, 3, '2026-02-22 08:37:00', 'entregue', '2026-02-24 08:37:00', 2579.95),
(267, 71, 4, 2, '2025-09-16 14:08:00', 'cancelada', NULL, 1919.96),
(268, 77, 2, 4, '2026-01-04 17:22:00', 'entregue', '2026-01-05 17:22:00', 2324.86),
(269, 20, 1, 2, '2026-03-08 08:55:00', 'entregue', '2026-03-10 08:55:00', 1259.97),
(270, 85, 5, 3, '2026-02-02 15:39:00', 'entregue', '2026-02-05 15:39:00', 1379.78),
(271, 74, 2, 1, '2025-10-19 08:25:00', 'entregue', '2025-10-20 09:25:00', 1399.77),
(272, 12, 5, 4, '2026-02-01 11:55:00', 'entregue', '2026-02-04 11:55:00', 1919.96),
(273, 93, 4, 3, '2026-03-22 08:21:00', 'entregue', '2026-03-23 08:21:00', 399.98),
(274, 42, 3, 1, '2025-07-23 15:12:00', 'cancelada', NULL, 879.88),
(275, 64, 4, 2, '2026-06-03 18:12:00', 'entregue', '2026-06-06 19:12:00', 379.99),
(276, 63, 1, 2, '2026-02-10 13:29:00', 'entregue', '2026-02-13 13:29:00', 1999.96),
(277, 71, 5, 1, '2025-09-19 18:35:00', 'entregue', '2025-09-22 19:35:00', 1279.96),
(278, 44, 2, 1, '2025-08-17 18:38:00', 'entregue', '2025-08-19 19:38:00', 693.78),
(279, 48, 3, 1, '2026-03-26 10:11:00', 'entregue', '2026-03-29 10:11:00', 1249.96),
(280, 75, 4, 4, '2025-11-07 18:05:00', 'entregue', '2025-11-08 18:05:00', 399.99),
(281, 81, 3, 1, '2026-04-11 17:15:00', 'entregue', '2026-04-13 18:15:00', 1989.95),
(282, 28, 2, 1, '2026-01-15 11:12:00', 'entregue', '2026-01-18 11:12:00', 1529.97),
(283, 19, 2, 4, '2025-06-07 18:15:00', 'entregue', '2025-06-08 19:15:00', 1969.95),
(284, 48, 4, 4, '2025-09-14 18:35:00', 'entregue', '2025-09-16 19:35:00', 699.98),
(285, 87, 5, 4, '2025-08-30 17:31:00', 'entregue', '2025-09-02 18:31:00', 1039.97),
(286, 83, 4, 2, '2026-02-26 11:35:00', 'entregue', '2026-02-27 11:35:00', 1109.97),
(287, 45, 3, 1, '2026-06-18 08:01:00', 'entregue', '2026-06-20 09:01:00', 1822.86),
(288, 68, 4, 4, '2026-03-23 10:05:00', 'entregue', '2026-03-25 10:05:00', 849.77),
(289, 25, 1, 1, '2025-12-30 11:45:00', 'cancelada', NULL, 989.98),
(290, 91, 2, 4, '2025-11-14 10:52:00', 'entregue', '2025-11-15 10:52:00', 1299.98),
(291, 51, 2, 1, '2025-12-31 10:20:00', 'entregue', '2026-01-01 10:20:00', 659.98),
(292, 15, 2, 4, '2026-05-12 08:48:00', 'entregue', '2026-05-13 09:48:00', 1874.95),
(293, 17, 1, 1, '2026-03-27 18:52:00', 'entregue', '2026-03-29 18:52:00', 1279.97),
(294, 85, 4, 3, '2025-08-02 17:20:00', 'cancelada', NULL, 2415.74),
(295, 23, 5, 3, '2025-11-26 18:18:00', 'entregue', '2025-11-28 18:18:00', 2159.94),
(296, 69, 3, 3, '2025-11-24 12:30:00', 'entregue', '2025-11-26 12:30:00', 299.98),
(297, 55, 5, 4, '2025-09-23 17:36:00', 'entregue', '2025-09-24 18:36:00', 589.99),
(298, 52, 4, 4, '2025-10-17 07:00:00', 'entregue', '2025-10-20 08:00:00', 1459.96),
(299, 64, 4, 2, '2026-02-23 18:04:00', 'entregue', '2026-02-25 18:04:00', 1299.98),
(300, 49, 3, 1, '2026-04-24 15:05:00', 'entregue', '2026-04-27 16:05:00', 1189.77);

-- --------------------------------------------------------

--
-- Estrutura da tabela `encomenda_consumivel`
--

CREATE TABLE `encomenda_consumivel` (
  `encomenda_id` int(11) NOT NULL,
  `consumivel_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `preco_unitario` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `encomenda_consumivel`
--

INSERT INTO `encomenda_consumivel` (`encomenda_id`, `consumivel_id`, `quantidade`, `preco_unitario`) VALUES
(31, 1, 1, 12.90);

-- --------------------------------------------------------

--
-- Estrutura da tabela `encomenda_peca`
--

CREATE TABLE `encomenda_peca` (
  `encomenda_id` int(11) NOT NULL,
  `peca_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `preco_unitario` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `encomenda_peca`
--

INSERT INTO `encomenda_peca` (`encomenda_id`, `peca_id`, `quantidade`, `preco_unitario`) VALUES
(8, 3, 1, 24.90),
(8, 5, 2, 9.90),
(8, 7, 1, 29.90),
(8, 11, 1, 19.90),
(26, 3, 2, 12.50),
(26, 4, 1, 11.90),
(26, 7, 1, 8.90),
(27, 2, 1, 39.90),
(27, 6, 1, 29.90),
(28, 1, 1, 14.90),
(28, 3, 2, 12.50),
(28, 9, 1, 7.50),
(29, 5, 2, 13.90),
(29, 7, 1, 8.90),
(30, 14, 1, 19.90),
(30, 15, 1, 17.90),
(30, 16, 1, 16.90),
(31, 1, 1, 14.90),
(32, 18, 1, 34.90),
(41, 16, 1, 24.90),
(43, 15, 2, 17.90),
(44, 6, 2, 29.90),
(46, 11, 2, 89.90),
(47, 18, 2, 34.90),
(56, 16, 1, 24.90),
(70, 11, 2, 89.90),
(73, 8, 1, 22.90),
(76, 17, 2, 16.90),
(78, 10, 2, 44.90),
(79, 12, 1, 94.90),
(82, 11, 2, 89.90),
(83, 7, 1, 8.90),
(86, 17, 1, 16.90),
(90, 16, 1, 24.90),
(93, 1, 2, 14.90),
(94, 15, 1, 17.90),
(95, 15, 2, 17.90),
(96, 9, 1, 7.50),
(106, 5, 1, 13.90),
(110, 9, 1, 7.50),
(139, 4, 1, 11.90),
(142, 12, 1, 94.90),
(151, 15, 2, 17.90),
(162, 5, 2, 13.90),
(166, 17, 2, 16.90),
(173, 2, 1, 39.90),
(181, 2, 1, 39.90),
(185, 5, 2, 13.90),
(187, 17, 2, 16.90),
(188, 14, 2, 19.90),
(189, 14, 1, 19.90),
(193, 1, 1, 14.90),
(196, 8, 1, 22.90),
(204, 12, 1, 94.90),
(208, 15, 1, 17.90),
(211, 11, 1, 89.90),
(212, 2, 1, 39.90),
(217, 5, 2, 13.90),
(220, 18, 1, 34.90),
(221, 11, 1, 89.90),
(250, 12, 1, 94.90),
(253, 1, 2, 14.90),
(256, 2, 2, 39.90),
(258, 8, 1, 22.90),
(263, 7, 1, 8.90),
(268, 16, 1, 24.90),
(270, 11, 2, 89.90),
(271, 13, 2, 79.90),
(274, 13, 1, 79.90),
(278, 17, 2, 16.90),
(287, 8, 1, 22.90),
(288, 18, 2, 34.90),
(292, 3, 2, 12.50),
(294, 15, 2, 17.90),
(300, 2, 2, 39.90);

-- --------------------------------------------------------

--
-- Estrutura da tabela `encomenda_produto`
--

CREATE TABLE `encomenda_produto` (
  `encomenda_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `preco_unitario` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `encomenda_produto`
--

INSERT INTO `encomenda_produto` (`encomenda_id`, `produto_id`, `quantidade`, `preco_unitario`) VALUES
(1, 15, 1, 589.99),
(3, 14, 1, 579.99),
(4, 11, 1, 499.99),
(5, 3, 1, 399.99),
(6, 5, 1, 429.99),
(7, 5, 1, 429.99),
(9, 10, 1, 549.99),
(10, 13, 1, 329.99),
(11, 1, 1, 349.99),
(12, 14, 1, 249.99),
(13, 9, 1, 549.99),
(14, 3, 1, 379.99),
(15, 16, 1, 189.99),
(16, 11, 1, 649.99),
(17, 12, 1, 499.99),
(18, 10, 1, 599.99),
(19, 6, 1, 409.99),
(20, 2, 1, 399.99),
(21, 4, 1, 459.99),
(22, 15, 1, 589.99),
(23, 7, 1, 389.99),
(24, 8, 1, 359.99),
(25, 5, 1, 429.99),
(32, 3, 1, 379.99),
(32, 10, 1, 599.99),
(32, 16, 2, 189.99),
(33, 8, 1, 359.99),
(34, 12, 1, 499.99),
(36, 3, 1, 379.99),
(38, 14, 1, 249.99),
(41, 12, 1, 499.99),
(42, 10, 2, 599.99),
(43, 13, 1, 329.99),
(43, 15, 2, 589.99),
(43, 18, 2, 159.99),
(44, 7, 1, 389.99),
(44, 18, 2, 159.99),
(45, 7, 2, 389.99),
(45, 9, 1, 549.99),
(45, 14, 1, 249.99),
(46, 18, 2, 159.99),
(47, 2, 2, 399.99),
(47, 13, 1, 329.99),
(48, 12, 1, 499.99),
(48, 15, 2, 589.99),
(49, 1, 1, 349.99),
(50, 6, 2, 409.99),
(50, 13, 1, 329.99),
(51, 4, 2, 459.99),
(51, 5, 2, 429.99),
(52, 4, 2, 459.99),
(52, 6, 1, 409.99),
(53, 6, 2, 409.99),
(53, 7, 2, 389.99),
(53, 11, 1, 649.99),
(54, 11, 2, 649.99),
(54, 13, 2, 329.99),
(55, 4, 2, 459.99),
(56, 8, 1, 359.99),
(56, 16, 2, 189.99),
(56, 17, 1, 149.99),
(57, 15, 2, 589.99),
(57, 16, 2, 189.99),
(58, 7, 1, 389.99),
(58, 8, 1, 359.99),
(58, 14, 1, 249.99),
(59, 1, 1, 349.99),
(59, 8, 2, 359.99),
(59, 14, 2, 249.99),
(60, 1, 1, 349.99),
(60, 7, 2, 389.99),
(60, 18, 2, 159.99),
(61, 11, 2, 649.99),
(62, 7, 2, 389.99),
(62, 9, 1, 549.99),
(62, 11, 2, 649.99),
(63, 13, 2, 329.99),
(63, 14, 1, 249.99),
(64, 8, 2, 359.99),
(64, 12, 1, 499.99),
(65, 18, 1, 159.99),
(66, 5, 1, 429.99),
(66, 11, 1, 649.99),
(67, 16, 1, 189.99),
(67, 18, 1, 159.99),
(68, 3, 1, 379.99),
(68, 13, 1, 329.99),
(68, 17, 1, 149.99),
(69, 4, 2, 459.99),
(69, 5, 2, 429.99),
(70, 1, 2, 349.99),
(71, 2, 2, 399.99),
(71, 7, 1, 389.99),
(71, 16, 1, 189.99),
(72, 4, 2, 459.99),
(72, 8, 2, 359.99),
(72, 10, 2, 599.99),
(73, 1, 1, 349.99),
(73, 7, 2, 389.99),
(73, 17, 1, 149.99),
(74, 12, 2, 499.99),
(74, 17, 2, 149.99),
(74, 18, 2, 159.99),
(75, 9, 1, 549.99),
(76, 11, 1, 649.99),
(76, 15, 1, 589.99),
(77, 11, 1, 649.99),
(78, 1, 1, 349.99),
(78, 10, 1, 599.99),
(78, 16, 2, 189.99),
(79, 3, 2, 379.99),
(79, 8, 2, 359.99),
(79, 10, 1, 599.99),
(80, 3, 1, 379.99),
(80, 4, 2, 459.99),
(80, 13, 2, 329.99),
(81, 14, 2, 249.99),
(82, 13, 1, 329.99),
(83, 5, 2, 429.99),
(83, 12, 1, 499.99),
(84, 2, 2, 399.99),
(84, 12, 2, 499.99),
(84, 14, 1, 249.99),
(85, 13, 2, 329.99),
(85, 15, 2, 589.99),
(86, 2, 1, 399.99),
(86, 6, 2, 409.99),
(87, 11, 2, 649.99),
(88, 1, 2, 349.99),
(88, 8, 2, 359.99),
(88, 9, 2, 549.99),
(89, 1, 1, 349.99),
(89, 7, 2, 389.99),
(89, 15, 1, 589.99),
(90, 7, 1, 389.99),
(91, 12, 1, 499.99),
(92, 4, 2, 459.99),
(92, 17, 1, 149.99),
(93, 5, 2, 429.99),
(93, 7, 1, 389.99),
(93, 16, 1, 189.99),
(94, 4, 1, 459.99),
(95, 9, 2, 549.99),
(95, 12, 2, 499.99),
(96, 8, 1, 359.99),
(96, 15, 2, 589.99),
(97, 3, 2, 379.99),
(98, 3, 1, 379.99),
(98, 17, 1, 149.99),
(99, 16, 2, 189.99),
(100, 11, 2, 649.99),
(101, 5, 2, 429.99),
(101, 17, 1, 149.99),
(101, 18, 1, 159.99),
(102, 4, 1, 459.99),
(102, 14, 1, 249.99),
(102, 16, 1, 189.99),
(103, 10, 2, 599.99),
(103, 12, 1, 499.99),
(104, 1, 1, 349.99),
(104, 3, 1, 379.99),
(104, 7, 2, 389.99),
(105, 7, 2, 389.99),
(105, 10, 2, 599.99),
(106, 8, 1, 359.99),
(107, 8, 1, 359.99),
(107, 10, 1, 599.99),
(108, 3, 2, 379.99),
(108, 8, 1, 359.99),
(108, 9, 1, 549.99),
(109, 5, 1, 429.99),
(109, 10, 2, 599.99),
(109, 15, 1, 589.99),
(110, 2, 2, 399.99),
(110, 17, 2, 149.99),
(111, 9, 2, 549.99),
(111, 10, 1, 599.99),
(112, 5, 2, 429.99),
(113, 2, 1, 399.99),
(114, 2, 2, 399.99),
(114, 7, 1, 389.99),
(114, 13, 1, 329.99),
(115, 3, 2, 379.99),
(115, 14, 1, 249.99),
(116, 2, 1, 399.99),
(116, 4, 2, 459.99),
(117, 1, 1, 349.99),
(118, 7, 1, 389.99),
(119, 14, 2, 249.99),
(120, 15, 2, 589.99),
(120, 17, 2, 149.99),
(121, 5, 1, 429.99),
(121, 13, 2, 329.99),
(121, 17, 2, 149.99),
(122, 7, 1, 389.99),
(122, 11, 1, 649.99),
(122, 16, 1, 189.99),
(123, 5, 1, 429.99),
(123, 7, 2, 389.99),
(123, 15, 1, 589.99),
(124, 4, 2, 459.99),
(124, 17, 1, 149.99),
(124, 18, 2, 159.99),
(125, 3, 1, 379.99),
(125, 10, 2, 599.99),
(126, 18, 1, 159.99),
(127, 3, 2, 379.99),
(128, 1, 2, 349.99),
(128, 8, 1, 359.99),
(128, 10, 2, 599.99),
(129, 8, 1, 359.99),
(130, 16, 1, 189.99),
(130, 18, 2, 159.99),
(131, 13, 2, 329.99),
(132, 1, 1, 349.99),
(132, 7, 2, 389.99),
(133, 2, 1, 399.99),
(133, 11, 1, 649.99),
(134, 3, 2, 379.99),
(134, 11, 1, 649.99),
(134, 13, 2, 329.99),
(135, 6, 1, 409.99),
(135, 15, 1, 589.99),
(136, 8, 1, 359.99),
(136, 9, 2, 549.99),
(136, 11, 1, 649.99),
(137, 14, 2, 249.99),
(137, 17, 1, 149.99),
(138, 5, 1, 429.99),
(138, 12, 1, 499.99),
(138, 17, 1, 149.99),
(139, 10, 2, 599.99),
(140, 8, 2, 359.99),
(141, 11, 1, 649.99),
(142, 9, 1, 549.99),
(142, 10, 2, 599.99),
(143, 1, 2, 349.99),
(143, 13, 1, 329.99),
(143, 16, 1, 189.99),
(144, 1, 2, 349.99),
(144, 5, 2, 429.99),
(144, 6, 2, 409.99),
(145, 8, 1, 359.99),
(145, 16, 1, 189.99),
(146, 6, 1, 409.99),
(147, 7, 1, 389.99),
(147, 13, 1, 329.99),
(147, 16, 1, 189.99),
(148, 1, 2, 349.99),
(149, 12, 1, 499.99),
(150, 13, 2, 329.99),
(150, 14, 1, 249.99),
(151, 4, 1, 459.99),
(151, 7, 1, 389.99),
(151, 13, 2, 329.99),
(152, 4, 1, 459.99),
(153, 12, 2, 499.99),
(154, 5, 2, 429.99),
(154, 11, 1, 649.99),
(154, 12, 2, 499.99),
(155, 2, 2, 399.99),
(155, 7, 1, 389.99),
(155, 16, 1, 189.99),
(156, 11, 1, 649.99),
(157, 4, 1, 459.99),
(157, 6, 2, 409.99),
(157, 15, 2, 589.99),
(158, 2, 1, 399.99),
(158, 5, 2, 429.99),
(158, 6, 2, 409.99),
(159, 16, 2, 189.99),
(160, 13, 1, 329.99),
(161, 6, 1, 409.99),
(162, 3, 2, 379.99),
(162, 8, 2, 359.99),
(162, 16, 2, 189.99),
(163, 12, 1, 499.99),
(164, 4, 2, 459.99),
(164, 9, 1, 549.99),
(165, 1, 2, 349.99),
(165, 4, 1, 459.99),
(165, 8, 1, 359.99),
(166, 15, 1, 589.99),
(167, 1, 1, 349.99),
(167, 17, 1, 149.99),
(168, 17, 1, 149.99),
(169, 9, 2, 549.99),
(169, 10, 1, 599.99),
(170, 14, 1, 249.99),
(170, 17, 1, 149.99),
(171, 2, 1, 399.99),
(171, 15, 1, 589.99),
(171, 17, 2, 149.99),
(172, 2, 1, 399.99),
(173, 2, 2, 399.99),
(173, 15, 2, 589.99),
(174, 9, 2, 549.99),
(174, 10, 1, 599.99),
(174, 17, 2, 149.99),
(175, 7, 1, 389.99),
(176, 7, 1, 389.99),
(176, 12, 2, 499.99),
(176, 14, 2, 249.99),
(177, 1, 1, 349.99),
(177, 11, 2, 649.99),
(177, 15, 1, 589.99),
(178, 10, 2, 599.99),
(178, 14, 1, 249.99),
(178, 15, 2, 589.99),
(179, 13, 1, 329.99),
(179, 14, 2, 249.99),
(180, 1, 2, 349.99),
(180, 3, 2, 379.99),
(181, 4, 2, 459.99),
(181, 13, 2, 329.99),
(181, 18, 2, 159.99),
(182, 5, 1, 429.99),
(183, 6, 2, 409.99),
(184, 3, 1, 379.99),
(184, 13, 2, 329.99),
(185, 10, 2, 599.99),
(185, 12, 2, 499.99),
(185, 18, 2, 159.99),
(186, 10, 1, 599.99),
(186, 16, 2, 189.99),
(187, 5, 2, 429.99),
(187, 16, 2, 189.99),
(187, 17, 2, 149.99),
(188, 6, 2, 409.99),
(188, 12, 1, 499.99),
(189, 3, 1, 379.99),
(190, 9, 2, 549.99),
(190, 11, 1, 649.99),
(190, 17, 2, 149.99),
(191, 4, 2, 459.99),
(191, 11, 1, 649.99),
(192, 3, 1, 379.99),
(192, 5, 2, 429.99),
(193, 6, 1, 409.99),
(193, 7, 2, 389.99),
(193, 9, 2, 549.99),
(194, 6, 2, 409.99),
(194, 10, 1, 599.99),
(195, 5, 1, 429.99),
(195, 18, 1, 159.99),
(196, 10, 2, 599.99),
(196, 12, 2, 499.99),
(196, 16, 1, 189.99),
(197, 10, 1, 599.99),
(197, 13, 1, 329.99),
(198, 1, 2, 349.99),
(198, 6, 1, 409.99),
(198, 17, 2, 149.99),
(199, 4, 2, 459.99),
(199, 10, 2, 599.99),
(200, 1, 1, 349.99),
(200, 11, 2, 649.99),
(200, 17, 2, 149.99),
(201, 11, 1, 649.99),
(201, 15, 1, 589.99),
(202, 7, 1, 389.99),
(202, 13, 1, 329.99),
(203, 2, 1, 399.99),
(203, 5, 2, 429.99),
(203, 6, 2, 409.99),
(204, 6, 1, 409.99),
(204, 17, 2, 149.99),
(205, 2, 2, 399.99),
(205, 6, 1, 409.99),
(205, 18, 1, 159.99),
(206, 3, 1, 379.99),
(206, 7, 1, 389.99),
(206, 12, 1, 499.99),
(207, 2, 1, 399.99),
(207, 18, 1, 159.99),
(208, 15, 2, 589.99),
(208, 18, 1, 159.99),
(209, 1, 2, 349.99),
(209, 10, 2, 599.99),
(209, 12, 2, 499.99),
(210, 8, 2, 359.99),
(210, 11, 1, 649.99),
(210, 17, 2, 149.99),
(211, 4, 2, 459.99),
(211, 6, 1, 409.99),
(212, 2, 2, 399.99),
(212, 5, 1, 429.99),
(213, 3, 1, 379.99),
(213, 12, 1, 499.99),
(213, 18, 1, 159.99),
(214, 8, 1, 359.99),
(214, 11, 1, 649.99),
(214, 14, 1, 249.99),
(215, 12, 1, 499.99),
(215, 16, 2, 189.99),
(216, 7, 2, 389.99),
(216, 12, 1, 499.99),
(216, 17, 1, 149.99),
(217, 5, 2, 429.99),
(217, 9, 2, 549.99),
(217, 16, 2, 189.99),
(218, 13, 1, 329.99),
(218, 16, 2, 189.99),
(219, 7, 1, 389.99),
(220, 6, 2, 409.99),
(220, 9, 2, 549.99),
(221, 12, 2, 499.99),
(221, 17, 2, 149.99),
(222, 3, 2, 379.99),
(222, 4, 2, 459.99),
(222, 10, 2, 599.99),
(223, 4, 1, 459.99),
(223, 9, 1, 549.99),
(223, 17, 1, 149.99),
(224, 9, 2, 549.99),
(224, 15, 2, 589.99),
(225, 8, 2, 359.99),
(226, 3, 2, 379.99),
(226, 5, 1, 429.99),
(227, 7, 2, 389.99),
(227, 13, 1, 329.99),
(227, 16, 2, 189.99),
(228, 3, 1, 379.99),
(228, 15, 2, 589.99),
(229, 4, 2, 459.99),
(229, 12, 1, 499.99),
(230, 2, 2, 399.99),
(230, 4, 1, 459.99),
(231, 14, 1, 249.99),
(232, 2, 2, 399.99),
(233, 1, 1, 349.99),
(233, 17, 2, 149.99),
(234, 11, 2, 649.99),
(235, 1, 2, 349.99),
(235, 3, 1, 379.99),
(236, 4, 2, 459.99),
(236, 17, 1, 149.99),
(237, 9, 2, 549.99),
(237, 16, 1, 189.99),
(238, 3, 2, 379.99),
(239, 1, 2, 349.99),
(239, 14, 1, 249.99),
(239, 18, 2, 159.99),
(240, 6, 2, 409.99),
(240, 9, 2, 549.99),
(240, 11, 2, 649.99),
(241, 10, 1, 599.99),
(242, 9, 2, 549.99),
(242, 11, 1, 649.99),
(243, 17, 2, 149.99),
(244, 11, 2, 649.99),
(245, 1, 2, 349.99),
(245, 8, 2, 359.99),
(245, 10, 1, 599.99),
(246, 8, 2, 359.99),
(247, 6, 1, 409.99),
(247, 9, 2, 549.99),
(247, 10, 2, 599.99),
(248, 9, 2, 549.99),
(248, 14, 2, 249.99),
(248, 17, 1, 149.99),
(249, 2, 2, 399.99),
(249, 4, 2, 459.99),
(249, 11, 1, 649.99),
(250, 5, 2, 429.99),
(250, 7, 1, 389.99),
(251, 10, 2, 599.99),
(252, 9, 2, 549.99),
(252, 12, 1, 499.99),
(253, 7, 1, 389.99),
(253, 8, 1, 359.99),
(254, 1, 1, 349.99),
(254, 9, 2, 549.99),
(254, 14, 2, 249.99),
(255, 2, 1, 399.99),
(255, 10, 1, 599.99),
(255, 16, 2, 189.99),
(256, 5, 2, 429.99),
(256, 9, 2, 549.99),
(257, 3, 1, 379.99),
(257, 9, 2, 549.99),
(257, 12, 1, 499.99),
(258, 12, 2, 499.99),
(258, 14, 2, 249.99),
(259, 6, 2, 409.99),
(260, 10, 2, 599.99),
(260, 13, 2, 329.99),
(261, 8, 1, 359.99),
(261, 18, 1, 159.99),
(262, 7, 2, 389.99),
(263, 1, 1, 349.99),
(263, 6, 2, 409.99),
(263, 9, 1, 549.99),
(264, 5, 2, 429.99),
(264, 7, 1, 389.99),
(265, 4, 1, 459.99),
(265, 5, 1, 429.99),
(266, 7, 2, 389.99),
(266, 11, 2, 649.99),
(266, 12, 1, 499.99),
(267, 4, 2, 459.99),
(267, 12, 2, 499.99),
(268, 9, 2, 549.99),
(268, 10, 2, 599.99),
(269, 6, 1, 409.99),
(269, 10, 1, 599.99),
(269, 14, 1, 249.99),
(270, 10, 2, 599.99),
(271, 3, 1, 379.99),
(271, 5, 2, 429.99),
(272, 8, 2, 359.99),
(272, 10, 2, 599.99),
(273, 14, 1, 249.99),
(273, 17, 1, 149.99),
(274, 6, 1, 409.99),
(274, 7, 1, 389.99),
(275, 3, 1, 379.99),
(276, 6, 2, 409.99),
(276, 15, 2, 589.99),
(277, 7, 2, 389.99),
(277, 14, 2, 249.99),
(278, 13, 2, 329.99),
(279, 5, 1, 429.99),
(279, 12, 1, 499.99),
(279, 18, 2, 159.99),
(280, 2, 1, 399.99),
(281, 7, 1, 389.99),
(281, 11, 2, 649.99),
(281, 17, 2, 149.99),
(282, 5, 1, 429.99),
(282, 9, 2, 549.99),
(283, 1, 1, 349.99),
(283, 11, 2, 649.99),
(283, 18, 2, 159.99),
(284, 1, 2, 349.99),
(285, 4, 1, 459.99),
(285, 5, 1, 429.99),
(285, 17, 1, 149.99),
(286, 2, 1, 399.99),
(286, 3, 1, 379.99),
(286, 13, 1, 329.99),
(287, 1, 2, 349.99),
(287, 9, 2, 549.99),
(288, 2, 1, 399.99),
(288, 16, 2, 189.99),
(289, 2, 1, 399.99),
(289, 15, 1, 589.99),
(290, 11, 2, 649.99),
(291, 13, 2, 329.99),
(292, 9, 1, 549.99),
(292, 12, 2, 499.99),
(292, 17, 2, 149.99),
(293, 12, 1, 499.99),
(293, 15, 1, 589.99),
(293, 16, 1, 189.99),
(294, 8, 2, 359.99),
(294, 12, 2, 499.99),
(294, 13, 2, 329.99),
(295, 7, 2, 389.99),
(295, 8, 2, 359.99),
(295, 13, 2, 329.99),
(296, 17, 2, 149.99),
(297, 15, 1, 589.99),
(298, 2, 2, 399.99),
(298, 13, 2, 329.99),
(299, 11, 2, 649.99),
(300, 7, 1, 389.99),
(300, 8, 2, 359.99);

-- --------------------------------------------------------

--
-- Estrutura da tabela `extensao_disponivel`
--

CREATE TABLE `extensao_disponivel` (
  `id` int(11) NOT NULL,
  `duracao_anos` tinyint(4) NOT NULL COMMENT 'Duração da extensão em anos',
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` enum('ativa','desativa') NOT NULL DEFAULT 'ativa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `extensao_disponivel`
--

INSERT INTO `extensao_disponivel` (`id`, `duracao_anos`, `preco`, `estado`) VALUES
(1, 1, 149.99, 'ativa'),
(2, 2, 249.99, 'ativa'),
(3, 3, 349.99, 'ativa');

-- --------------------------------------------------------

--
-- Estrutura da tabela `extensao_garantia`
--

CREATE TABLE `extensao_garantia` (
  `id` int(11) NOT NULL,
  `garantia_id` int(11) NOT NULL,
  `extensao_disponivel_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `extensao_garantia`
--

INSERT INTO `extensao_garantia` (`id`, `garantia_id`, `extensao_disponivel_id`) VALUES
(1, 2, 3),
(2, 6, 1),
(3, 13, 2),
(4, 16, 3);

-- --------------------------------------------------------

--
-- Estrutura da tabela `favorito`
--

CREATE TABLE `favorito` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `tipo` enum('produto','peca','consumivel') NOT NULL,
  `item_id` int(11) NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `garantia`
--

CREATE TABLE `garantia` (
  `id` int(11) NOT NULL,
  `produto_unico_id` int(11) NOT NULL,
  `consumidor_id` int(11) DEFAULT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date NOT NULL,
  `estado` enum('ativa','pedida','expirada','rejeitada') NOT NULL DEFAULT 'ativa',
  `estado_extensao` enum('sem_extensao','pedida','ativa') NOT NULL DEFAULT 'sem_extensao',
  `fatura` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `garantia`
--

INSERT INTO `garantia` (`id`, `produto_unico_id`, `consumidor_id`, `data_inicio`, `data_fim`, `estado`, `estado_extensao`, `fatura`) VALUES
(1, 1, 12, '2025-10-05', '2027-10-05', 'ativa', 'pedida', ''),
(2, 2, NULL, '2025-10-10', '2028-10-10', 'ativa', 'ativa', ''),
(3, 3, 14, '2025-10-12', '2027-10-12', 'pedida', 'pedida', ''),
(4, 4, 15, '2025-10-20', '2027-10-20', 'ativa', 'sem_extensao', ''),
(5, 5, 16, '2025-10-15', '2027-10-15', 'ativa', 'sem_extensao', ''),
(6, 6, 17, '2025-11-01', '2028-11-01', 'ativa', 'ativa', ''),
(7, 7, 18, '2025-11-05', '2027-11-05', 'ativa', 'sem_extensao', ''),
(8, 9, 19, '2025-11-10', '2027-11-10', 'ativa', 'sem_extensao', ''),
(9, 11, 21, '2025-11-18', '2027-11-18', 'ativa', 'sem_extensao', ''),
(10, 16, 12, '2026-01-15', '2029-01-15', 'ativa', 'sem_extensao', 'uploads/faturas/fatura_16_1782320561.png'),
(11, 17, 15, '2025-12-10', '2027-12-10', 'ativa', 'sem_extensao', ''),
(12, 18, 16, '2025-12-18', '2027-12-18', 'ativa', 'sem_extensao', ''),
(13, 19, 17, '2026-01-10', '2028-01-10', 'ativa', 'pedida', ''),
(14, 20, 12, '2026-01-17', '2028-01-17', 'ativa', 'sem_extensao', ''),
(15, 21, 19, '2026-01-25', '2028-01-25', 'ativa', 'sem_extensao', ''),
(16, 22, 20, '2026-02-06', '2028-02-06', 'ativa', 'ativa', ''),
(17, 23, 14, '2026-02-21', '2028-02-21', 'ativa', 'sem_extensao', ''),
(18, 24, 21, '2026-03-08', '2028-03-08', 'ativa', 'sem_extensao', ''),
(19, 25, 23, '2026-03-15', '2028-03-15', 'ativa', 'sem_extensao', ''),
(20, 26, 24, '2026-03-23', '2028-03-23', 'ativa', 'sem_extensao', ''),
(21, 27, 25, '2026-04-05', '2028-04-05', 'ativa', 'sem_extensao', ''),
(22, 28, 26, '2026-04-21', '2028-04-21', 'ativa', 'pedida', ''),
(24, 32, 12, '2026-07-04', '2029-07-04', 'ativa', 'sem_extensao', NULL),
(26, 34, 18, '2026-07-04', '2029-07-04', 'ativa', 'sem_extensao', NULL),
(27, 35, 18, '2026-07-04', '2029-07-04', 'ativa', 'sem_extensao', NULL),
(28, 36, 12, '2026-07-04', '2029-07-04', 'ativa', 'sem_extensao', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `loja`
--

CREATE TABLE `loja` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `localizacao` varchar(255) DEFAULT NULL,
  `latitude` decimal(9,6) DEFAULT NULL,
  `longitude` decimal(9,6) DEFAULT NULL,
  `contacto` varchar(100) DEFAULT NULL,
  `horario_funcionamento` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `loja`
--

INSERT INTO `loja` (`id`, `nome`, `localizacao`, `latitude`, `longitude`, `contacto`, `horario_funcionamento`) VALUES
(1, 'Meireles Sede - Gandra', 'Rua D. Afonso Henriques, Paredes, 4585-322 Gandra', 41.216800, -8.330500, '22 411 91 30', 'Seg-Sex 09:00-18:00'),
(2, 'Meireles Store Porto', 'Rua de Santa Catarina 850, 4000-446 Porto', 41.157900, -8.629100, '222 005 010', 'Seg-Sáb 10:00-19:00'),
(3, 'Meireles Store Lisboa', 'Av. Almirante Reis 120, 1150-023 Lisboa', 38.722300, -9.139300, '213 100 200', 'Seg-Sáb 10:00-19:00'),
(4, 'Meireles Store Coimbra', 'Av. Fernão de Magalhães 619, 3000-177 Coimbra', 40.203300, -8.410300, '239 800 300', 'Seg-Sex 09:30-18:30'),
(5, 'Meireles Store Faro', 'Rua de Santo António 45, 8000-283 Faro', 37.019400, -7.930400, '289 700 400', 'Seg-Sex 09:30-18:30');

-- --------------------------------------------------------

--
-- Estrutura da tabela `metodo_de_pagamento`
--

CREATE TABLE `metodo_de_pagamento` (
  `id` int(11) NOT NULL,
  `tipo` enum('cartao','mbway','transferencia','referencia_mb') NOT NULL,
  `detalhes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `metodo_de_pagamento`
--

INSERT INTO `metodo_de_pagamento` (`id`, `tipo`, `detalhes`) VALUES
(1, 'cartao', 'Cartão de crédito/débito Visa, Mastercard'),
(2, 'mbway', 'Pagamento por MB WAY'),
(3, 'transferencia', 'Transferência bancária'),
(4, 'referencia_mb', 'Referência Multibanco');

-- --------------------------------------------------------

--
-- Estrutura da tabela `metodo_pagamento_consumidor`
--

CREATE TABLE `metodo_pagamento_consumidor` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `id_metodo_pagamento` int(11) NOT NULL,
  `token_gateway` varchar(255) DEFAULT NULL,
  `ultimos_4_digitos` char(4) DEFAULT NULL,
  `data_validade` char(7) DEFAULT NULL,
  `predefinido` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `metodo_pagamento_consumidor`
--

INSERT INTO `metodo_pagamento_consumidor` (`id`, `consumidor_id`, `id_metodo_pagamento`, `token_gateway`, `ultimos_4_digitos`, `data_validade`, `predefinido`) VALUES
(1, 12, 1, 'tok_a1b2c3d4', '4521', '08/2027', 1),
(4, 14, 2, NULL, NULL, NULL, 1),
(5, 15, 1, 'tok_i9j0k1l2', '1147', '03/2028', 1),
(6, 17, 4, NULL, NULL, NULL, 1),
(7, 18, 1, 'tok_m3n4o5p6', '9002', '06/2027', 1),
(8, 20, 2, NULL, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `notificacao`
--

CREATE TABLE `notificacao` (
  `id` int(11) NOT NULL,
  `utilizador_id` int(11) NOT NULL,
  `mensagem` text DEFAULT NULL,
  `data_envio` timestamp NOT NULL DEFAULT current_timestamp(),
  `lida` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `notificacao`
--

INSERT INTO `notificacao` (`id`, `utilizador_id`, `mensagem`, `data_envio`, `lida`) VALUES
(1, 12, 'A sua encomenda #1 foi entregue. Obrigado pela sua compra!', '2025-10-07 12:00:00', 1),
(2, 12, 'O seu pedido de assistência AS-1 foi concluído. Veja o resumo da intervenção.', '2025-11-12 09:00:00', 1),
(3, 13, 'A sua encomenda #2 foi entregue com sucesso.', '2025-10-12 15:00:00', 1),
(4, 13, 'O técnico está a caminho para a reparação agendada.', '2025-11-25 08:30:00', 0),
(5, 14, 'O seu pedido de assistência está em diagnóstico.', '2025-12-01 11:00:00', 0),
(6, 15, 'A análise de sinistro do seu equipamento está em curso.', '2025-12-03 12:00:00', 0),
(7, 18, 'Recebemos o seu pedido de assistência. Em breve será atribuído a um técnico.', '2025-12-05 16:25:00', 0),
(8, 12, 'A sua subscrição de consumíveis será entregue a 10/01/2026.', '2025-12-28 10:00:00', 0),
(9, 3, 'Novo pedido de assistência atribuído (AS-2).', '2025-11-22 14:35:00', 1),
(10, 16, 'A sua avaliação foi publicada. Obrigado pelo seu feedback!', '2025-11-02 18:30:00', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `pagamento`
--

CREATE TABLE `pagamento` (
  `id` int(11) NOT NULL,
  `encomenda_id` int(11) NOT NULL,
  `metodo_id` int(11) DEFAULT NULL,
  `valor` decimal(10,2) NOT NULL DEFAULT 0.00,
  `data_pagamento` timestamp NULL DEFAULT NULL,
  `estado` enum('pendente','pago','falhado','reembolsado') NOT NULL DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `pagamento`
--

INSERT INTO `pagamento` (`id`, `encomenda_id`, `metodo_id`, `valor`, `data_pagamento`, `estado`) VALUES
(1, 1, 1, 589.99, '2025-10-05 14:33:00', 'pago'),
(3, 3, 2, 579.99, '2025-10-12 16:51:00', 'pago'),
(4, 4, 1, 499.99, '2025-10-20 11:26:00', 'pago'),
(5, 5, 1, 399.99, '2025-10-15 13:16:00', 'pago'),
(6, 6, 4, 429.99, '2025-11-01 09:35:00', 'pago'),
(7, 7, 1, 429.99, '2025-11-05 17:36:00', 'pago'),
(8, 8, 2, 54.80, '2025-11-20 10:01:00', 'pago'),
(9, 9, 2, 549.99, NULL, 'pendente'),
(10, 10, NULL, 329.99, NULL, 'pendente'),
(11, 11, 1, 349.99, '2025-12-08 10:31:00', 'pago'),
(12, 12, 2, 249.99, '2025-12-15 15:01:00', 'pago'),
(13, 13, 4, 549.99, '2026-01-07 09:46:00', 'pago'),
(14, 14, 1, 379.99, '2026-01-14 14:01:00', 'pago'),
(15, 15, 2, 189.99, '2026-01-22 11:31:00', 'pago'),
(16, 16, 1, 649.99, '2026-02-03 16:21:00', 'pago'),
(17, 17, 2, 499.99, '2026-02-18 10:11:00', 'pago'),
(18, 18, 1, 599.99, '2026-03-05 13:01:00', 'pago'),
(19, 19, 3, 409.99, '2026-03-12 09:31:00', 'pago'),
(20, 20, 2, 399.99, '2026-03-20 17:01:00', 'pago'),
(21, 21, 1, 459.99, '2026-04-02 10:16:00', 'pago'),
(22, 22, 2, 589.99, '2026-04-18 13:31:00', 'pago'),
(23, 23, 1, 389.99, '2026-05-06 09:01:00', 'pago'),
(24, 24, 4, 359.99, '2026-05-21 14:46:00', 'pago'),
(25, 25, 1, 429.99, '2026-06-10 08:01:00', 'pago'),
(26, 26, 2, 47.30, '2026-01-20 10:01:00', 'pago'),
(27, 27, 1, 69.80, '2026-02-15 14:31:00', 'pago'),
(28, 28, 2, 47.40, '2026-03-08 09:01:00', 'pago'),
(29, 29, 1, 36.70, '2026-04-12 10:31:00', 'pago'),
(30, 30, 2, 54.70, '2026-05-03 15:01:00', 'pago'),
(31, 31, 1, 27.80, '2026-07-01 13:55:13', 'pago'),
(32, 32, 2, 1394.86, '2026-07-01 14:00:21', 'pago'),
(33, 33, 2, 359.99, '2026-07-01 16:11:26', 'pago'),
(34, 34, 1, 499.99, '2026-07-04 15:32:49', 'pago'),
(36, 36, 1, 379.99, '2026-07-04 15:46:36', 'pago'),
(38, 38, 1, 249.99, '2026-07-04 15:53:22', 'pago'),
(41, 41, 4, 524.89, '2025-11-09 14:17:00', 'pago'),
(42, 42, 2, 1199.98, '2026-06-11 16:20:00', 'pago'),
(43, 43, 2, 1865.75, '2025-12-03 14:04:00', 'pago'),
(44, 44, 1, 769.77, '2026-02-25 09:20:00', 'pago'),
(45, 45, 3, 1579.96, NULL, 'reembolsado'),
(46, 46, 2, 499.78, '2026-01-28 17:52:00', 'pago'),
(47, 47, 4, 1199.77, '2025-06-12 11:30:00', 'pago'),
(48, 48, 1, 1679.97, '2025-12-19 11:47:00', 'pago'),
(49, 49, 2, 349.99, '2026-05-25 17:30:00', 'pago'),
(50, 50, 2, 1149.97, '2025-11-14 09:40:00', 'pago'),
(51, 51, 1, 1779.96, '2025-08-07 13:33:00', 'pago'),
(52, 52, 1, 1329.97, '2025-06-24 07:27:00', 'pago'),
(53, 53, 4, 2249.95, '2026-05-25 15:00:00', 'pago'),
(54, 54, 2, 1959.96, '2026-01-28 13:48:00', 'pago'),
(55, 55, 4, 919.98, '2026-02-26 16:48:00', 'pago'),
(56, 56, 1, 914.86, '2025-07-18 08:04:00', 'pago'),
(57, 57, 3, 1559.96, '2025-12-13 10:52:00', 'pago'),
(58, 58, 1, 999.97, '2025-11-15 14:45:00', 'pago'),
(59, 59, 3, 1569.95, '2025-11-19 12:15:00', 'pago'),
(60, 60, 1, 1449.95, '2025-09-16 10:34:00', 'pago'),
(61, 61, 4, 1299.98, '2026-03-03 10:14:00', 'pago'),
(62, 62, 3, 2629.95, '2025-10-09 17:35:00', 'pago'),
(63, 63, 3, 909.97, '2025-12-05 10:42:00', 'pago'),
(64, 64, 2, 1219.97, '2026-05-28 12:05:00', 'pago'),
(65, 65, 1, 159.99, '2026-02-14 08:57:00', 'pago'),
(66, 66, 1, 1079.98, '2025-08-17 15:13:00', 'pago'),
(67, 67, 4, 349.98, '2025-09-09 18:07:00', 'pago'),
(68, 68, 2, 859.97, '2025-08-07 08:45:00', 'pago'),
(69, 69, 1, 1779.96, '2025-10-30 18:20:00', 'pago'),
(70, 70, 2, 879.78, '2026-06-07 17:14:00', 'pago'),
(71, 71, 3, 1379.96, '2025-11-09 12:22:00', 'pago'),
(72, 72, 4, 2839.94, '2025-10-07 14:53:00', 'pago'),
(73, 73, 4, 1302.86, '2025-08-24 14:30:00', 'pago'),
(74, 74, 3, 1619.94, '2026-03-13 12:18:00', 'pago'),
(75, 75, 1, 549.99, '2026-03-25 15:15:00', 'pago'),
(76, 76, 1, 1273.78, '2026-06-11 12:59:00', 'pago'),
(77, 77, 3, 649.99, '2026-02-07 10:59:00', 'pago'),
(78, 78, 2, 1419.76, '2026-06-19 07:45:00', 'pago'),
(79, 79, 2, 2174.85, '2025-08-13 08:30:00', 'pago'),
(80, 80, 3, 1959.95, '2025-11-24 14:20:00', 'pago'),
(81, 81, 3, 499.98, NULL, 'reembolsado'),
(82, 82, 4, 509.79, '2026-05-29 11:39:00', 'pago'),
(83, 83, 4, 1368.87, '2025-09-20 16:07:00', 'pago'),
(84, 84, 3, 2049.95, '2026-03-13 18:11:00', 'pago'),
(85, 85, 1, 1839.96, '2026-06-25 07:40:00', 'pago'),
(86, 86, 1, 1236.87, '2026-04-11 15:59:00', 'pago'),
(87, 87, 3, 1299.98, '2025-08-11 17:42:00', 'pago'),
(88, 88, 3, 2519.94, '2026-05-31 12:05:00', 'pago'),
(89, 89, 2, 1719.96, '2025-09-29 12:13:00', 'pago'),
(90, 90, 3, 414.89, '2025-06-15 17:02:00', 'pago'),
(91, 91, 4, 499.99, '2025-09-30 16:48:00', 'pago'),
(92, 92, 4, 1069.97, '2026-04-24 15:19:00', 'pago'),
(93, 93, 2, 1469.76, '2025-11-15 17:03:00', 'pago'),
(94, 94, 2, 477.89, NULL, 'reembolsado'),
(95, 95, 4, 2135.76, '2026-02-21 10:20:00', 'pago'),
(96, 96, 2, 1547.47, '2025-06-11 11:34:00', 'pago'),
(97, 97, 3, 759.98, '2025-07-13 16:27:00', 'pago'),
(98, 98, 2, 529.98, '2025-10-25 10:17:00', 'pago'),
(99, 99, 4, 379.98, '2025-11-14 12:19:00', 'pago'),
(100, 100, 3, 1299.98, '2026-06-27 15:33:00', 'pago'),
(101, 101, 2, 1169.96, '2025-12-21 13:47:00', 'pago'),
(102, 102, 4, 899.97, '2026-05-13 14:26:00', 'pago'),
(103, 103, 1, 1699.97, '2025-09-07 12:29:00', 'pago'),
(104, 104, 3, 1509.96, '2026-02-09 08:33:00', 'pago'),
(105, 105, 2, 1979.96, NULL, 'reembolsado'),
(106, 106, 4, 373.89, NULL, 'reembolsado'),
(107, 107, 1, 959.98, '2025-06-20 15:20:00', 'pago'),
(108, 108, 4, 1669.96, '2026-05-13 15:38:00', 'pago'),
(109, 109, 3, 2219.96, '2025-10-26 17:14:00', 'pago'),
(110, 110, 3, 1107.46, '2025-10-01 17:15:00', 'pago'),
(111, 111, 4, 1699.97, '2026-04-21 18:03:00', 'pago'),
(112, 112, 3, 859.98, NULL, 'reembolsado'),
(113, 113, 1, 399.99, '2025-06-26 15:16:00', 'pago'),
(114, 114, 3, 1519.96, '2026-02-22 10:41:00', 'pago'),
(115, 115, 3, 1009.97, '2025-08-05 14:55:00', 'pago'),
(116, 116, 2, 1319.97, '2025-12-31 20:03:00', 'pago'),
(117, 117, 4, 349.99, '2025-06-02 10:06:00', 'pago'),
(118, 118, 3, 389.99, NULL, 'reembolsado'),
(119, 119, 3, 499.98, '2026-04-20 08:51:00', 'pago'),
(120, 120, 3, 1479.96, '2025-12-13 10:00:00', 'pago'),
(121, 121, 3, 1389.95, '2025-11-06 13:15:00', 'pago'),
(122, 122, 3, 1229.97, NULL, 'reembolsado'),
(123, 123, 1, 1799.96, '2025-08-28 13:13:00', 'pago'),
(124, 124, 4, 1389.95, '2025-12-10 12:05:00', 'pago'),
(125, 125, 1, 1579.97, '2026-03-14 14:43:00', 'pago'),
(126, 126, 4, 159.99, '2026-01-09 08:34:00', 'pago'),
(127, 127, 4, 759.98, '2025-07-31 07:18:00', 'pago'),
(128, 128, 2, 2259.95, '2025-08-30 18:09:00', 'pago'),
(129, 129, 1, 359.99, '2025-07-10 10:35:00', 'pago'),
(130, 130, 3, 509.97, '2026-02-18 17:02:00', 'pago'),
(131, 131, 2, 659.98, '2026-02-26 12:55:00', 'pago'),
(132, 132, 4, 1129.97, '2025-10-30 14:07:00', 'pago'),
(133, 133, 2, 1049.98, '2026-02-23 19:12:00', 'pago'),
(134, 134, 4, 2069.95, '2026-06-10 11:39:00', 'pago'),
(135, 135, 4, 999.98, NULL, 'reembolsado'),
(136, 136, 1, 2109.96, '2026-01-16 13:06:00', 'pago'),
(137, 137, 3, 649.97, '2026-01-16 15:23:00', 'pago'),
(138, 138, 3, 1079.97, '2025-10-11 17:52:00', 'pago'),
(139, 139, 1, 1211.88, '2025-12-02 15:04:00', 'pago'),
(140, 140, 1, 719.98, '2025-09-25 13:27:00', 'pago'),
(141, 141, 2, 649.99, '2026-06-29 16:36:00', 'pago'),
(142, 142, 1, 1844.87, '2026-04-09 08:08:00', 'pago'),
(143, 143, 4, 1219.96, '2026-05-20 10:57:00', 'pago'),
(144, 144, 2, 2379.94, '2026-05-27 15:42:00', 'pago'),
(145, 145, 3, 549.98, NULL, 'reembolsado'),
(146, 146, 1, 409.99, '2026-06-06 15:12:00', 'pago'),
(147, 147, 1, 909.97, '2025-08-21 11:31:00', 'pago'),
(148, 148, 1, 699.98, NULL, 'reembolsado'),
(149, 149, 4, 499.99, NULL, 'reembolsado'),
(150, 150, 3, 909.97, NULL, 'reembolsado'),
(151, 151, 3, 1545.76, '2026-02-19 14:13:00', 'pago'),
(152, 152, 4, 459.99, '2026-04-24 07:38:00', 'pago'),
(153, 153, 1, 999.98, '2026-03-29 10:29:00', 'pago'),
(154, 154, 1, 2509.95, NULL, 'reembolsado'),
(155, 155, 4, 1379.96, '2026-03-23 19:43:00', 'pago'),
(156, 156, 4, 649.99, '2025-08-25 13:39:00', 'pago'),
(157, 157, 1, 2459.95, '2026-06-14 08:01:00', 'pago'),
(158, 158, 4, 2079.95, '2026-01-24 15:42:00', 'pago'),
(159, 159, 3, 379.98, '2025-10-28 12:06:00', 'pago'),
(160, 160, 1, 329.99, '2025-07-23 14:04:00', 'pago'),
(161, 161, 3, 409.99, '2026-03-05 12:16:00', 'pago'),
(162, 162, 3, 1887.74, '2026-02-26 19:27:00', 'pago'),
(163, 163, 4, 499.99, NULL, 'reembolsado'),
(164, 164, 4, 1469.97, '2025-11-03 08:06:00', 'pago'),
(165, 165, 2, 1519.96, '2025-09-27 16:40:00', 'pago'),
(166, 166, 2, 623.79, '2026-06-29 11:16:00', 'pago'),
(167, 167, 1, 499.98, NULL, 'reembolsado'),
(168, 168, 3, 149.99, '2026-06-09 14:41:00', 'pago'),
(169, 169, 1, 1699.97, '2025-08-24 10:46:00', 'pago'),
(170, 170, 2, 399.98, '2026-06-25 15:43:00', 'pago'),
(171, 171, 4, 1289.96, '2026-06-21 18:43:00', 'pago'),
(172, 172, 4, 399.99, '2025-11-17 14:47:00', 'pago'),
(173, 173, 1, 2019.86, NULL, 'reembolsado'),
(174, 174, 2, 1999.95, '2026-06-30 08:48:00', 'pago'),
(175, 175, 2, 389.99, '2026-07-04 12:15:00', 'pago'),
(176, 176, 4, 1889.95, '2025-07-27 17:05:00', 'pago'),
(177, 177, 2, 2239.96, '2025-11-23 17:29:00', 'pago'),
(178, 178, 3, 2629.95, '2026-03-26 14:28:00', 'pago'),
(179, 179, 1, 829.97, '2025-09-08 13:30:00', 'pago'),
(180, 180, 2, 1459.96, '2026-06-18 14:51:00', 'pago'),
(181, 181, 3, 1939.84, '2025-06-07 08:10:00', 'pago'),
(182, 182, 2, 429.99, '2025-10-20 12:30:00', 'pago'),
(183, 183, 2, 819.98, '2025-08-17 19:00:00', 'pago'),
(184, 184, 1, 1039.97, '2026-06-08 16:39:00', 'pago'),
(185, 185, 4, 2547.74, '2025-12-27 17:44:00', 'pago'),
(186, 186, 4, 979.97, '2026-01-01 12:39:00', 'pago'),
(187, 187, 1, 1573.74, '2025-07-29 11:57:00', 'pago'),
(188, 188, 1, 1359.77, NULL, 'reembolsado'),
(189, 189, 3, 399.89, '2026-05-28 11:48:00', 'pago'),
(190, 190, 4, 2049.95, '2025-09-06 15:53:00', 'pago'),
(191, 191, 1, 1569.97, '2025-11-27 09:17:00', 'pago'),
(192, 192, 1, 1239.97, '2025-10-19 10:16:00', 'pago'),
(193, 193, 3, 2304.85, '2025-12-11 18:35:00', 'pago'),
(194, 194, 1, 1419.97, '2026-03-11 17:13:00', 'pago'),
(195, 195, 2, 589.98, NULL, 'reembolsado'),
(196, 196, 3, 2412.85, '2025-08-13 10:36:00', 'pago'),
(197, 197, 1, 929.98, '2026-03-24 12:29:00', 'pago'),
(198, 198, 2, 1409.95, '2025-11-26 10:02:00', 'pago'),
(199, 199, 1, 2119.96, '2026-03-13 19:01:00', 'pago'),
(200, 200, 1, 1949.95, '2025-08-21 07:46:00', 'pago'),
(201, 201, 2, 1239.98, '2025-09-01 08:28:00', 'pago'),
(202, 202, 3, 719.98, NULL, 'reembolsado'),
(203, 203, 4, 2079.95, '2025-06-20 11:22:00', 'pago'),
(204, 204, 2, 804.87, '2026-01-29 16:54:00', 'pago'),
(205, 205, 3, 1369.96, NULL, 'reembolsado'),
(206, 206, 4, 1269.97, '2026-05-14 09:03:00', 'pago'),
(207, 207, 1, 559.98, '2025-07-13 13:52:00', 'pago'),
(208, 208, 2, 1357.87, '2026-01-19 15:17:00', 'pago'),
(209, 209, 3, 2899.94, '2026-02-02 10:27:00', 'pago'),
(210, 210, 1, 1669.95, '2026-02-06 13:01:00', 'pago'),
(211, 211, 2, 1419.87, '2026-05-26 13:59:00', 'pago'),
(212, 212, 3, 1269.87, NULL, 'reembolsado'),
(213, 213, 2, 1039.97, '2025-08-05 16:10:00', 'pago'),
(214, 214, 1, 1259.97, '2025-07-24 12:10:00', 'pago'),
(215, 215, 1, 879.97, '2026-02-06 16:52:00', 'pago'),
(216, 216, 4, 1429.96, '2025-12-26 10:27:00', 'pago'),
(217, 217, 2, 2367.74, '2025-08-16 16:13:00', 'pago'),
(218, 218, 2, 709.97, '2026-02-02 18:25:00', 'pago'),
(219, 219, 4, 389.99, NULL, 'reembolsado'),
(220, 220, 2, 1954.86, NULL, 'reembolsado'),
(221, 221, 4, 1389.86, NULL, 'reembolsado'),
(222, 222, 2, 2879.94, '2025-07-05 11:17:00', 'pago'),
(223, 223, 1, 1159.97, '2025-08-16 07:48:00', 'pago'),
(224, 224, 3, 2279.96, '2025-09-30 16:49:00', 'pago'),
(225, 225, 2, 719.98, '2026-03-04 10:46:00', 'pago'),
(226, 226, 4, 1189.97, '2026-05-29 13:49:00', 'pago'),
(227, 227, 2, 1489.95, '2026-04-19 10:17:00', 'pago'),
(228, 228, 3, 1559.97, '2025-10-01 12:46:00', 'pago'),
(229, 229, 1, 1419.97, '2025-12-22 16:38:00', 'pago'),
(230, 230, 2, 1259.97, '2025-08-02 11:46:00', 'pago'),
(231, 231, 1, 249.99, '2026-07-01 13:52:00', 'pago'),
(232, 232, 3, 799.98, '2026-06-27 14:05:00', 'pago'),
(233, 233, 4, 649.97, NULL, 'reembolsado'),
(234, 234, 2, 1299.98, '2026-03-03 15:51:00', 'pago'),
(235, 235, 4, 1079.97, '2026-02-15 10:44:00', 'pago'),
(236, 236, 2, 1069.97, '2025-09-23 13:29:00', 'pago'),
(237, 237, 1, 1289.97, NULL, 'reembolsado'),
(238, 238, 1, 759.98, '2025-08-03 18:44:00', 'pago'),
(239, 239, 4, 1269.95, '2026-03-28 15:40:00', 'pago'),
(240, 240, 1, 3219.94, '2026-04-01 07:55:00', 'pago'),
(241, 241, 2, 599.99, '2025-12-05 19:26:00', 'pago'),
(242, 242, 1, 1749.97, '2025-09-14 18:31:00', 'pago'),
(243, 243, 4, 299.98, '2025-08-25 11:50:00', 'pago'),
(244, 244, 4, 1299.98, '2025-12-11 10:09:00', 'pago'),
(245, 245, 4, 2019.95, '2026-04-12 07:57:00', 'pago'),
(246, 246, 3, 719.98, '2026-03-08 12:25:00', 'pago'),
(247, 247, 2, 2709.95, '2026-04-08 15:30:00', 'pago'),
(248, 248, 4, 1749.95, '2025-09-05 09:47:00', 'pago'),
(249, 249, 1, 2369.95, NULL, 'reembolsado'),
(250, 250, 2, 1344.87, '2026-06-03 14:46:00', 'pago'),
(251, 251, 4, 1199.98, NULL, 'reembolsado'),
(252, 252, 1, 1599.97, '2026-02-28 13:37:00', 'pago'),
(253, 253, 3, 779.78, '2026-05-24 16:25:00', 'pago'),
(254, 254, 2, 1949.95, '2026-02-06 14:18:00', 'pago'),
(255, 255, 1, 1379.96, NULL, 'reembolsado'),
(256, 256, 3, 2039.76, NULL, 'reembolsado'),
(257, 257, 2, 1979.96, '2025-10-29 17:45:00', 'pago'),
(258, 258, 4, 1522.86, NULL, 'reembolsado'),
(259, 259, 3, 819.98, '2026-03-10 08:18:00', 'pago'),
(260, 260, 4, 1859.96, '2026-01-23 16:26:00', 'pago'),
(261, 261, 2, 519.98, '2026-04-09 12:38:00', 'pago'),
(262, 262, 2, 779.98, '2025-08-14 14:40:00', 'pago'),
(263, 263, 1, 1728.86, '2026-05-22 18:55:00', 'pago'),
(264, 264, 4, 1249.97, '2026-03-03 08:11:00', 'pago'),
(265, 265, 1, 889.98, '2026-03-09 16:55:00', 'pago'),
(266, 266, 3, 2579.95, '2026-02-22 08:57:00', 'pago'),
(267, 267, 2, 1919.96, NULL, 'reembolsado'),
(268, 268, 4, 2324.86, '2026-01-04 17:42:00', 'pago'),
(269, 269, 2, 1259.97, '2026-03-08 09:15:00', 'pago'),
(270, 270, 3, 1379.78, '2026-02-02 15:46:00', 'pago'),
(271, 271, 1, 1399.77, '2025-10-19 08:45:00', 'pago'),
(272, 272, 4, 1919.96, '2026-02-01 11:56:00', 'pago'),
(273, 273, 3, 399.98, '2026-03-22 08:37:00', 'pago'),
(274, 274, 1, 879.88, NULL, 'reembolsado'),
(275, 275, 2, 379.99, '2026-06-03 18:17:00', 'pago'),
(276, 276, 2, 1999.96, '2026-02-10 13:35:00', 'pago'),
(277, 277, 1, 1279.96, '2025-09-19 18:49:00', 'pago'),
(278, 278, 1, 693.78, '2025-08-17 18:46:00', 'pago'),
(279, 279, 1, 1249.96, '2026-03-26 10:17:00', 'pago'),
(280, 280, 4, 399.99, '2025-11-07 18:24:00', 'pago'),
(281, 281, 1, 1989.95, '2026-04-11 17:27:00', 'pago'),
(282, 282, 1, 1529.97, '2026-01-15 11:30:00', 'pago'),
(283, 283, 4, 1969.95, '2025-06-07 18:24:00', 'pago'),
(284, 284, 4, 699.98, '2025-09-14 18:49:00', 'pago'),
(285, 285, 4, 1039.97, '2025-08-30 17:36:00', 'pago'),
(286, 286, 2, 1109.97, '2026-02-26 11:39:00', 'pago'),
(287, 287, 1, 1822.86, '2026-06-18 08:17:00', 'pago'),
(288, 288, 4, 849.77, '2026-03-23 10:14:00', 'pago'),
(289, 289, 1, 989.98, NULL, 'reembolsado'),
(290, 290, 4, 1299.98, '2025-11-14 11:07:00', 'pago'),
(291, 291, 1, 659.98, '2025-12-31 10:23:00', 'pago'),
(292, 292, 4, 1874.95, '2026-05-12 08:59:00', 'pago'),
(293, 293, 1, 1279.97, '2026-03-27 18:55:00', 'pago'),
(294, 294, 3, 2415.74, NULL, 'reembolsado'),
(295, 295, 3, 2159.94, '2025-11-26 18:20:00', 'pago'),
(296, 296, 3, 299.98, '2025-11-24 12:33:00', 'pago'),
(297, 297, 4, 589.99, '2025-09-23 17:44:00', 'pago'),
(298, 298, 4, 1459.96, '2025-10-17 07:15:00', 'pago'),
(299, 299, 2, 1299.98, '2026-02-23 18:06:00', 'pago'),
(300, 300, 1, 1189.77, '2026-04-24 15:16:00', 'pago');

-- --------------------------------------------------------

--
-- Estrutura da tabela `peca`
--

CREATE TABLE `peca` (
  `id` int(11) NOT NULL,
  `referencia` varchar(50) DEFAULT NULL COMMENT 'Código interno Meireles (ex: 000097K)',
  `nome` varchar(180) NOT NULL,
  `tipo` enum('peca','acessorio') NOT NULL DEFAULT 'peca',
  `marca` varchar(80) DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `peca`
--

INSERT INTO `peca` (`id`, `referencia`, `nome`, `tipo`, `marca`, `preco`, `foto`) VALUES
(1, '000097K', 'Bloco de Acendimento 110-120/240V 8 Saídas', 'peca', 'Meireles', 14.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-bloco-8s.jpg'),
(2, '3LA25611500221', 'Resistência Inferior 1500W 230V 61L 2018', 'peca', 'Meireles', 39.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-resistencia-61l.jpg'),
(3, '000886I', 'Termopar WOK DCC Coaxial 600mm', 'peca', 'Meireles', 12.50, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-termopar-600mm.jpg'),
(4, '3ST11030026750', 'Termopar Coaxial Rápido 300mm', 'peca', 'Meireles', 11.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-termopar-300mm.jpg'),
(5, '3ST11055026750', 'Termopar Coaxial Rápido 550mm', 'peca', 'Meireles', 13.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-termopar-550mm.jpg'),
(6, '000892D', 'Termóstato Forno 49-273°C', 'peca', 'Meireles', 29.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-termostato-49-273c.jpg'),
(7, '001027T', 'Vedação Forno Silicone 55/60 \"O\"', 'peca', 'Meireles', 8.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-vedacao-o.jpg'),
(8, '3QE02D30000000', 'Espalhador e Suporte Sabaf WOK DCC 4KW', 'acessorio', 'Meireles', 22.90, '/lsis1/meireles-connect-lsis1_grupo01/img/acessorio-espalhador-wokdcc4kw.jpg'),
(9, '3QT02S0B000000', 'Tampa Espalhador Sabaf II S/R - fina', 'acessorio', 'Meireles', 7.50, '/lsis1/meireles-connect-lsis1_grupo01/img/acessorio-tampa-fina.jpg'),
(10, '12976000006251', 'Cesto Inferior MLL126', 'acessorio', 'Meireles', 44.90, '/lsis1/meireles-connect-lsis1_grupo01/img/acessorio-cesto-mll126.jpg'),
(11, '2D15700021', 'Placa Principal MI1500 V2', 'peca', 'Meireles', 89.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-placa-mi1500.jpg'),
(12, '82590889', 'PCI de Potência MI1600', 'peca', 'Meireles', 94.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-pci-mi1600.jpg'),
(13, '2D15700029', 'Placa Principal Esq/Drt E913 X', 'peca', 'Meireles', 79.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-placa-e913x.jpg'),
(14, 'YT142_1140_22', 'Filtro Alumínio 5L 48x21 MET162', 'acessorio', 'Meireles', 19.90, '/lsis1/meireles-connect-lsis1_grupo01/img/acessorio-filtro-met162.jpg'),
(15, 'YT142_1210_06', 'Filtro Alumínio MEE70X 5L', 'acessorio', 'Meireles', 17.90, '/lsis1/meireles-connect-lsis1_grupo01/img/acessorio-filtro-mee70x.jpg'),
(16, 'YT142_2120_64', 'Filtro Alumínio 12L 33.5x27.5 MEP191XN', 'acessorio', 'Meireles', 24.90, '/lsis1/meireles-connect-lsis1_grupo01/img/acessorio-filtro-mep191xn.jpg'),
(17, 'YT971_1000_05', 'Filtro de Carvão MET160 D155', 'acessorio', 'Meireles', 16.90, '/lsis1/meireles-connect-lsis1_grupo01/img/acessorio-filtro-met160.jpg'),
(18, '000268K', 'Dobradiça Porta Forno 90-VID 2016', 'peca', 'Meireles', 34.90, '/lsis1/meireles-connect-lsis1_grupo01/img/peca-dobradica-90-vid.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `peca_compativel`
--

CREATE TABLE `peca_compativel` (
  `peca_original_id` int(11) NOT NULL,
  `peca_substituta_id` int(11) NOT NULL,
  `observacoes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `peca_compativel`
--

INSERT INTO `peca_compativel` (`peca_original_id`, `peca_substituta_id`, `observacoes`) VALUES
(3, 4, 'Termopar Coaxial Rápido 300mm como substituto do WOK DCC 600mm em queimadores rápidos standard.'),
(8, 9, 'Tampa Espalhador Sabaf S/R fina compatível com conjunto espalhador WOK DCC.');

-- --------------------------------------------------------

--
-- Estrutura da tabela `peca_produto`
--

CREATE TABLE `peca_produto` (
  `peca_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `peca_produto`
--

INSERT INTO `peca_produto` (`peca_id`, `produto_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(2, 5),
(2, 6),
(2, 7),
(2, 10),
(2, 11),
(2, 12),
(2, 13),
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(3, 6),
(3, 7),
(3, 8),
(3, 9),
(4, 1),
(4, 2),
(4, 3),
(4, 4),
(4, 6),
(4, 7),
(4, 8),
(4, 9),
(5, 1),
(5, 2),
(5, 3),
(5, 4),
(5, 6),
(5, 7),
(5, 8),
(5, 9),
(6, 5),
(6, 6),
(6, 7),
(6, 10),
(6, 11),
(6, 12),
(6, 13),
(7, 5),
(7, 6),
(7, 7),
(7, 10),
(7, 11),
(7, 12),
(7, 13),
(8, 1),
(8, 2),
(8, 3),
(8, 4),
(8, 6),
(8, 7),
(8, 8),
(8, 9),
(9, 1),
(9, 2),
(9, 3),
(9, 4),
(9, 6),
(9, 7),
(9, 8),
(9, 9),
(11, 15),
(12, 15),
(13, 11),
(14, 18),
(15, 18),
(16, 18),
(17, 18),
(18, 5),
(18, 6),
(18, 7),
(18, 10),
(18, 11),
(18, 12),
(18, 13);

-- --------------------------------------------------------

--
-- Estrutura da tabela `pedido_de_assistencia`
--

CREATE TABLE `pedido_de_assistencia` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `produto_id` int(11) DEFAULT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `tipo` enum('reparacao','sinistro') NOT NULL DEFAULT 'reparacao',
  `descricao_problema` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `estado` enum('aberto','em_diagnostico','em_reparacao','concluido','fechado') NOT NULL DEFAULT 'aberto',
  `data_abertura` timestamp NOT NULL DEFAULT current_timestamp(),
  `resumo` text DEFAULT NULL,
  `data_conclusao` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `pedido_de_assistencia`
--

INSERT INTO `pedido_de_assistencia` (`id`, `consumidor_id`, `produto_id`, `cat_id`, `tipo`, `descricao_problema`, `foto`, `estado`, `data_abertura`, `resumo`, `data_conclusao`) VALUES
(1, 12, 5, 3, 'reparacao', 'O queimador central do fogão não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2025-11-10 09:15:00', 'Termopar substituído. Equipamento operacional.', '2025-11-10 09:15:00'),
(3, 14, 15, 4, 'reparacao', 'A placa de indução não está a responder ao toque em duas zonas.', '', 'em_diagnostico', '2025-12-01 10:45:00', NULL, NULL),
(4, 18, 18, 6, 'reparacao', 'O exaustor faz barulho incomum a velocidade 2.', '', 'aberto', '2025-12-05 16:20:00', NULL, NULL),
(5, 15, 11, 3, 'sinistro', 'Após uma sobretensão elétrica, o fogão deixou de ligar. Suspeita de dano por descarga.', '', 'em_diagnostico', '2025-12-03 11:00:00', 'Em avaliação para determinar se há reparação possível.', NULL),
(6, 17, 5, 6, 'reparacao', 'A luz do forno fundiu e o ventilador faz barulho.', '', 'concluido', '2025-11-15 13:40:00', 'Substituída lâmpada e ventoinha de refrigeração. Testado, sem ruído.', '2025-11-15 13:40:00'),
(7, 19, 13, 6, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'aberto', '2025-12-08 09:00:00', NULL, NULL),
(8, 13, 1, 3, 'reparacao', 'Fogão não acende, ignição sem faísca.', '', 'concluido', '2025-10-20 08:00:00', 'Bloco de acendimento substituído. OK.', '2025-10-22 15:00:00'),
(9, 20, 3, 4, 'reparacao', 'Queimador WOK com chama fraca.', '', 'concluido', '2025-11-08 10:30:00', 'Termopar WOK trocado, queimador normalizado.', '2025-11-09 14:00:00'),
(10, 16, 14, 6, 'reparacao', 'Placa vitrocerâmica com uma zona sem aquecer.', '', 'concluido', '2025-11-18 14:00:00', 'Resistência inferior substituída. Placa operacional.', '2025-11-20 11:00:00'),
(11, 21, 9, 5, 'reparacao', 'Forno a gás não mantém temperatura selecionada.', '', 'concluido', '2025-12-10 09:15:00', 'Termóstato substituído. Temperatura estável.', '2025-12-12 15:30:00'),
(12, 18, 15, 4, 'reparacao', 'Placa de indução não responde na zona 3.', '', 'concluido', '2026-01-08 11:00:00', 'Placa principal substituída. Zonas todas funcionais.', '2026-01-10 16:00:00'),
(13, 15, 11, 3, 'sinistro', 'Fogão com dano elétrico após trovoada, não liga.', '', 'concluido', '2026-01-15 09:30:00', 'PCI de potência substituída. Testado e aprovado.', '2026-01-18 14:00:00'),
(14, 19, 13, 6, 'reparacao', 'Forno não atinge a temperatura selecionada.', '', 'concluido', '2026-02-05 10:45:00', 'Resistência superior substituída. Forno a funcionar corretamente.', '2026-02-07 15:00:00'),
(15, 12, 18, 5, 'reparacao', 'Queimador da placa a gás com chama muito fraca.', '', 'concluido', '2026-02-20 14:00:00', 'Tampa espalhador substituída, gás normalizado.', '2026-02-21 16:00:00'),
(16, 17, 5, 4, 'reparacao', 'Forno não liga, ecrã sem resposta.', '', 'concluido', '2026-03-10 09:00:00', 'Placa de controlo reparada. Forno operacional.', '2026-03-13 12:00:00'),
(17, 14, 14, 3, 'reparacao', 'Zona de cozedura com mancha escura após uso prolongado.', '', 'concluido', '2026-04-07 10:30:00', 'Limpeza profissional efetuada e orientações de manutenção dadas.', '2026-04-07 13:30:00'),
(18, 15, 18, 3, 'sinistro', 'A porta do forno não fecha corretamente.', '', 'concluido', '2026-05-24 17:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2026-05-27 13:00:00'),
(19, 90, 1, 3, 'reparacao', 'O ventilador de refrigeração faz ruído excessivo.', '', 'concluido', '2026-05-14 08:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2026-05-18 07:00:00'),
(20, 47, 12, 6, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'fechado', '2025-09-18 07:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2025-09-18 18:00:00'),
(21, 56, 6, 4, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'concluido', '2025-10-31 18:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-11-01 11:00:00'),
(22, 81, 12, 3, 'sinistro', 'A luz interior fundiu e não liga.', '', 'fechado', '2025-12-22 17:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-12-22 23:00:00'),
(23, 84, 9, 6, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'concluido', '2026-01-08 12:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2026-01-11 21:00:00'),
(24, 43, 4, 6, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2025-09-18 16:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-09-20 02:00:00'),
(25, 20, 14, 4, 'reparacao', 'O ventilador de refrigeração faz ruído excessivo.', '', 'concluido', '2025-10-15 17:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-10-17 09:00:00'),
(26, 45, 2, 5, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'concluido', '2026-03-26 09:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2026-03-30 07:00:00'),
(27, 83, 8, 4, 'reparacao', 'O ventilador de refrigeração faz ruído excessivo.', '', 'concluido', '2026-05-06 15:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2026-05-10 03:00:00'),
(28, 47, 12, 3, 'reparacao', 'A luz interior fundiu e não liga.', '', 'fechado', '2025-08-03 13:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-08-03 21:00:00'),
(29, 60, 18, 5, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'fechado', '2025-11-20 10:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-11-22 18:00:00'),
(30, 16, 10, 3, 'reparacao', 'Cheiro a queimado ao ligar o equipamento.', '', 'concluido', '2025-09-27 10:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2025-09-30 14:00:00'),
(31, 28, 17, 5, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'fechado', '2026-03-31 10:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-04-04 02:00:00'),
(32, 17, 9, 5, 'reparacao', 'Cheiro a queimado ao ligar o equipamento.', '', 'fechado', '2026-03-16 10:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2026-03-18 02:00:00'),
(33, 73, 14, 6, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'fechado', '2025-12-18 13:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2025-12-21 17:00:00'),
(34, 66, 11, 4, 'reparacao', 'Fuga de gás detetada perto de um dos queimadores.', '', 'fechado', '2025-09-24 14:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-09-27 16:00:00'),
(35, 86, 5, 4, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2025-07-26 07:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-07-27 21:00:00'),
(36, 16, 8, 6, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'concluido', '2026-02-24 09:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-02-25 02:00:00'),
(37, 78, 2, 6, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'concluido', '2026-01-22 15:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2026-01-24 04:00:00'),
(38, 87, 1, 4, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'concluido', '2026-06-17 16:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-06-18 11:00:00'),
(39, 65, 6, 4, 'reparacao', 'O ventilador de refrigeração faz ruído excessivo.', '', 'em_diagnostico', '2025-08-01 13:00:00', NULL, NULL),
(40, 61, 18, 5, 'sinistro', 'Fuga de gás detetada perto de um dos queimadores.', '', 'concluido', '2026-06-11 14:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-06-13 02:00:00'),
(41, 65, 16, 4, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'concluido', '2025-09-24 13:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-09-27 22:00:00'),
(42, 17, 13, 5, 'reparacao', 'A luz interior fundiu e não liga.', '', 'concluido', '2025-08-08 08:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-08-09 08:00:00'),
(43, 83, 15, 3, 'reparacao', 'O ventilador de refrigeração faz ruído excessivo.', '', 'concluido', '2025-06-19 17:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-06-22 23:00:00'),
(44, 60, 4, 6, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'concluido', '2026-04-12 12:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-04-15 11:00:00'),
(45, 74, 16, 6, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'concluido', '2025-12-04 17:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-12-05 08:00:00'),
(46, 70, 15, 5, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'fechado', '2026-06-08 09:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2026-06-09 07:00:00'),
(47, 12, 4, 6, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'concluido', '2025-09-26 14:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-09-29 05:00:00'),
(48, 92, 4, 3, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'concluido', '2025-07-23 14:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-07-24 08:00:00'),
(49, 69, 12, 4, 'reparacao', 'A luz interior fundiu e não liga.', '', 'aberto', '2026-06-17 17:00:00', NULL, NULL),
(50, 72, 2, 5, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'concluido', '2025-06-18 09:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-06-21 17:00:00'),
(51, 24, 12, 6, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'concluido', '2026-01-03 09:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2026-01-05 05:00:00'),
(52, 16, 7, 4, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'em_reparacao', '2025-12-25 13:00:00', NULL, NULL),
(53, 61, 12, 4, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'fechado', '2026-05-16 17:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-05-20 17:00:00'),
(54, 63, 12, 4, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'concluido', '2026-04-06 15:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-04-07 12:00:00'),
(55, 19, 5, 3, 'reparacao', 'O painel de controlo está sem resposta.', '', 'fechado', '2026-02-02 08:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2026-02-03 10:00:00'),
(56, 90, 4, 3, 'reparacao', 'O painel de controlo está sem resposta.', '', 'concluido', '2025-06-11 13:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-06-15 06:00:00'),
(57, 54, 9, 6, 'reparacao', 'Cheiro a queimado ao ligar o equipamento.', '', 'concluido', '2025-06-03 17:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-06-04 18:00:00'),
(58, 19, 14, 3, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'concluido', '2025-09-12 07:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-09-15 05:00:00'),
(59, 46, 6, 3, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'concluido', '2026-03-29 07:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2026-03-30 09:00:00'),
(60, 86, 10, 5, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'concluido', '2026-06-21 14:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2026-06-23 22:00:00'),
(61, 67, 9, 3, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'em_reparacao', '2025-10-08 08:00:00', NULL, NULL),
(62, 74, 5, 5, 'reparacao', 'A luz interior fundiu e não liga.', '', 'fechado', '2026-01-07 17:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2026-01-10 18:00:00'),
(63, 56, 17, 5, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'fechado', '2025-10-15 09:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-10-18 03:00:00'),
(64, 55, 11, 5, 'reparacao', 'Cheiro a queimado ao ligar o equipamento.', '', 'fechado', '2025-12-21 11:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-12-24 07:00:00'),
(65, 71, 14, 4, 'reparacao', 'O ventilador de refrigeração faz ruído excessivo.', '', 'fechado', '2025-08-14 14:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2025-08-15 18:00:00'),
(66, 19, 2, 3, 'reparacao', 'Cheiro a queimado ao ligar o equipamento.', '', 'fechado', '2025-08-31 12:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-09-04 09:00:00'),
(67, 83, 12, 6, 'reparacao', 'A luz interior fundiu e não liga.', '', 'concluido', '2026-06-17 14:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-06-18 22:00:00'),
(68, 66, 16, 5, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2026-05-28 13:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2026-05-30 10:00:00'),
(69, 16, 1, 5, 'reparacao', 'Fuga de gás detetada perto de um dos queimadores.', '', 'concluido', '2026-06-09 11:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-06-13 10:00:00'),
(70, 88, 17, 5, 'sinistro', 'A porta do forno não fecha corretamente.', '', 'em_reparacao', '2026-04-06 11:00:00', NULL, NULL),
(71, 70, 14, 5, 'reparacao', 'O painel de controlo está sem resposta.', '', 'concluido', '2026-06-13 09:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2026-06-17 06:00:00'),
(72, 71, 16, 6, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'em_diagnostico', '2026-07-05 12:00:00', NULL, NULL),
(73, 81, 17, 5, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'concluido', '2025-09-02 11:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2025-09-06 09:00:00'),
(74, 56, 13, 4, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'fechado', '2026-01-09 09:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2026-01-10 18:00:00'),
(75, 59, 14, 6, 'sinistro', 'Fuga de gás detetada perto de um dos queimadores.', '', 'concluido', '2025-09-21 07:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-09-22 06:00:00'),
(76, 61, 5, 5, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2026-04-03 11:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2026-04-05 13:00:00'),
(77, 70, 11, 5, 'reparacao', 'Cheiro a queimado ao ligar o equipamento.', '', 'concluido', '2025-10-15 08:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-10-16 08:00:00'),
(78, 19, 10, 6, 'reparacao', 'Cheiro a queimado ao ligar o equipamento.', '', 'concluido', '2026-06-05 14:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2026-06-07 23:00:00'),
(79, 93, 10, 5, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'concluido', '2026-03-15 13:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-03-19 02:00:00'),
(80, 49, 12, 5, 'reparacao', 'O painel de controlo está sem resposta.', '', 'fechado', '2026-02-14 09:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2026-02-16 23:00:00'),
(81, 57, 9, 6, 'sinistro', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'concluido', '2025-08-06 11:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-08-10 01:00:00'),
(82, 85, 14, 3, 'reparacao', 'Fuga de gás detetada perto de um dos queimadores.', '', 'concluido', '2025-07-29 11:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-08-01 07:00:00'),
(83, 67, 6, 4, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'concluido', '2026-01-21 10:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2026-01-24 16:00:00'),
(84, 26, 4, 5, 'reparacao', 'O painel de controlo está sem resposta.', '', 'concluido', '2026-05-17 16:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2026-05-20 17:00:00'),
(85, 16, 13, 5, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'fechado', '2026-03-10 18:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-03-14 18:00:00'),
(86, 27, 9, 5, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2026-06-23 12:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2026-06-25 16:00:00'),
(87, 64, 12, 4, 'sinistro', 'O ventilador de refrigeração faz ruído excessivo.', '', 'concluido', '2025-07-12 08:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-07-15 02:00:00'),
(88, 50, 8, 4, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'concluido', '2025-09-01 14:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-09-02 14:00:00'),
(89, 28, 7, 6, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'concluido', '2026-01-12 16:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2026-01-13 14:00:00'),
(90, 87, 16, 4, 'reparacao', 'A luz interior fundiu e não liga.', '', 'concluido', '2025-10-27 12:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-10-31 01:00:00'),
(91, 23, 13, 3, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'fechado', '2026-04-24 14:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2026-04-28 03:00:00'),
(92, 79, 8, 3, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2025-08-18 09:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-08-22 08:00:00'),
(93, 48, 3, 6, 'reparacao', 'O painel de controlo está sem resposta.', '', 'concluido', '2026-06-14 12:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2026-06-15 23:00:00'),
(94, 49, 3, 4, 'reparacao', 'Cheiro a queimado ao ligar o equipamento.', '', 'concluido', '2025-06-22 16:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-06-24 14:00:00'),
(95, 47, 11, 4, 'sinistro', 'Cheiro a queimado ao ligar o equipamento.', '', 'concluido', '2025-10-20 12:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-10-22 06:00:00'),
(96, 66, 2, 3, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'fechado', '2026-06-19 07:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-06-23 01:00:00'),
(97, 28, 9, 3, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'fechado', '2025-06-10 17:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2025-06-11 10:00:00'),
(98, 75, 9, 6, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2026-02-04 13:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2026-02-07 07:00:00'),
(99, 83, 18, 3, 'reparacao', 'O ventilador de refrigeração faz ruído excessivo.', '', 'concluido', '2025-11-20 14:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-11-22 04:00:00'),
(100, 19, 7, 5, 'reparacao', 'O ventilador de refrigeração faz ruído excessivo.', '', 'concluido', '2025-08-29 08:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-09-01 03:00:00'),
(101, 27, 8, 5, 'reparacao', 'A luz interior fundiu e não liga.', '', 'concluido', '2025-08-01 10:00:00', 'Substituição de vedação/dobradiça concluída. Sem fugas.', '2025-08-03 23:00:00'),
(102, 48, 18, 3, 'sinistro', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'em_reparacao', '2025-11-04 16:00:00', NULL, NULL),
(103, 47, 15, 6, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'fechado', '2025-06-27 12:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2025-06-29 14:00:00'),
(104, 63, 9, 6, 'reparacao', 'Fuga de gás detetada perto de um dos queimadores.', '', 'fechado', '2025-07-26 07:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2025-07-26 20:00:00'),
(105, 53, 12, 4, 'sinistro', 'O forno não atinge a temperatura selecionada.', '', 'concluido', '2025-12-14 08:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-12-16 15:00:00'),
(106, 72, 11, 3, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'em_diagnostico', '2025-10-28 13:00:00', NULL, NULL),
(107, 28, 17, 4, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'concluido', '2025-11-19 09:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-11-21 04:00:00'),
(108, 42, 8, 4, 'reparacao', 'O painel de controlo está sem resposta.', '', 'fechado', '2025-09-03 15:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-09-04 04:00:00'),
(109, 85, 12, 6, 'sinistro', 'A placa não está a responder ao toque numa das zonas.', '', 'fechado', '2025-08-14 09:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-08-16 15:00:00'),
(110, 20, 4, 3, 'reparacao', 'A luz interior fundiu e não liga.', '', 'concluido', '2025-09-27 09:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-09-30 07:00:00'),
(111, 46, 8, 6, 'reparacao', 'O painel de controlo está sem resposta.', '', 'concluido', '2025-06-16 15:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-06-19 19:00:00'),
(112, 85, 16, 3, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2025-07-04 10:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2025-07-05 14:00:00'),
(113, 12, 18, 5, 'sinistro', 'Fuga de gás detetada perto de um dos queimadores.', '', 'concluido', '2026-02-19 10:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-02-20 18:00:00'),
(114, 92, 6, 3, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'concluido', '2025-07-03 11:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-07-04 06:00:00'),
(115, 88, 11, 5, 'reparacao', 'O forno não atinge a temperatura selecionada.', '', 'concluido', '2026-04-17 12:00:00', 'Peça substituída. Equipamento testado e a funcionar normalmente.', '2026-04-19 16:00:00'),
(116, 89, 15, 3, 'reparacao', 'Fuga de gás detetada perto de um dos queimadores.', '', 'concluido', '2026-04-22 10:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2026-04-24 01:00:00'),
(117, 73, 15, 6, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2026-04-04 17:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2026-04-08 01:00:00'),
(118, 81, 10, 6, 'reparacao', 'A luz interior fundiu e não liga.', '', 'em_diagnostico', '2025-08-13 13:00:00', NULL, NULL),
(119, 63, 7, 3, 'reparacao', 'A placa não está a responder ao toque numa das zonas.', '', 'concluido', '2025-11-08 10:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-11-09 23:00:00'),
(120, 24, 10, 5, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'em_diagnostico', '2026-03-23 17:00:00', NULL, NULL),
(121, 41, 12, 6, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2026-03-19 15:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2026-03-22 14:00:00'),
(122, 27, 18, 4, 'reparacao', 'O painel de controlo está sem resposta.', '', 'concluido', '2025-12-09 11:00:00', 'Componente eletrónico reparado. Testes finais aprovados.', '2025-12-09 15:00:00'),
(123, 43, 12, 4, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'concluido', '2026-05-04 15:00:00', 'Reparação concluída com sucesso, sem problemas adicionais detetados.', '2026-05-07 12:00:00'),
(124, 39, 16, 3, 'reparacao', 'O queimador não acende, mesmo com a faísca a funcionar.', '', 'concluido', '2026-01-18 15:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2026-01-21 01:00:00'),
(125, 70, 7, 4, 'reparacao', 'A porta do forno não fecha corretamente.', '', 'em_reparacao', '2026-04-17 10:00:00', NULL, NULL),
(126, 55, 6, 4, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'em_reparacao', '2025-07-05 12:00:00', NULL, NULL),
(127, 81, 2, 4, 'reparacao', 'O exaustor faz um barulho estranho durante o funcionamento.', '', 'concluido', '2025-06-02 14:00:00', 'Efetuada limpeza e afinação. Cliente satisfeito com o resultado.', '2025-06-06 02:00:00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pedido_identificacao_peca`
--

CREATE TABLE `pedido_identificacao_peca` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `estado` enum('pendente','identificada','rejeitada') NOT NULL DEFAULT 'pendente',
  `peca_identificada_id` int(11) DEFAULT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `resposta` varchar(255) DEFAULT NULL,
  `data_pedido` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `pedido_identificacao_peca`
--

INSERT INTO `pedido_identificacao_peca` (`id`, `consumidor_id`, `foto`, `descricao`, `estado`, `peca_identificada_id`, `cat_id`, `resposta`, `data_pedido`) VALUES
(1, 12, 'uploads/pecas_identificar/peca_12_1782730804.png', 'peca de teste', 'pendente', NULL, NULL, NULL, '2026-06-29 11:00:04'),
(2, 14, 'uploads/pecas_identificar/peca_14_001.png', 'Peça metálica do queimador central — parece ser um sensor.', 'identificada', 3, 3, 'Termopar WOK DCC Coaxial 600mm (ref. 000886I).', '2025-11-05 14:00:00'),
(3, 16, 'uploads/pecas_identificar/peca_16_001.png', 'Tampa circular branca do queimador do fogão.', 'identificada', 9, 4, 'Tampa Espalhador Sabaf II S/R - fina (ref. 3QT02S0B000000).', '2025-12-02 10:30:00'),
(4, 20, 'uploads/pecas_identificar/peca_20_001.png', 'Borracha de vedação da porta do forno, formato circular.', 'identificada', 7, 6, 'Vedação Forno Silicone 55/60 \"O\" (ref. 001027T).', '2026-01-12 09:00:00'),
(5, 21, 'uploads/pecas_identificar/peca_21_001.png', 'Filtro metálico em grelha do exaustor.', 'identificada', 14, 5, 'Filtro Alumínio 5L 48x21 MET162 (ref. YT142_1140_22).', '2026-02-08 15:30:00'),
(6, 13, 'uploads/pecas_identificar/peca_13_001.png', 'Componente cilíndrico metálico junto à resistência do forno, possível termóstato.', 'pendente', NULL, NULL, NULL, '2026-06-28 09:00:00'),
(7, 12, 'uploads/pecas_identificar/peca_12_1783188217.webp', 'esta aqui esta peça do meu fogão a gás, pode me dizer o que é?', 'pendente', NULL, NULL, NULL, '2026-07-04 18:03:37'),
(8, 12, 'uploads/pecas_identificar/peca_12_1783188278.png', 'isto é o que?', 'pendente', NULL, NULL, NULL, '2026-07-04 18:04:38'),
(9, 12, 'uploads/pecas_identificar/peca_12_1783193413.png', 'qual é esta peça', 'pendente', NULL, NULL, NULL, '2026-07-04 19:30:13');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pergunta`
--

CREATE TABLE `pergunta` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) DEFAULT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `assunto` varchar(200) NOT NULL,
  `mensagem` text NOT NULL,
  `resposta` text DEFAULT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_resposta` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `pergunta`
--

INSERT INTO `pergunta` (`id`, `consumidor_id`, `nome`, `email`, `assunto`, `mensagem`, `resposta`, `data_criacao`, `data_resposta`) VALUES
(1, NULL, 'Luis', '1241734@isep.ipp.pt', 'Teste3', '12434', NULL, '2026-07-04 15:05:17', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `permissao`
--

CREATE TABLE `permissao` (
  `codigo` varchar(60) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `permissao`
--

INSERT INTO `permissao` (`codigo`, `nome`, `descricao`) VALUES
('dashboard', 'Dashboard operacional', 'Ver dashboards e gráficos interativos.'),
('gestao_assistencia', 'Gestão de pedidos de assistência', 'Ver e atribuir pedidos de assistência a um CAT.'),
('gestao_catalogo', 'Gestão do catálogo', 'Produtos, peças, consumíveis, preços e compatibilidades.'),
('gestao_encomendas', 'Gestão de encomendas', 'Acompanhar encomendas por estado e por loja.'),
('gestao_garantias', 'Gestão de garantias', 'Validar provas de compra e geri garantias ativas.'),
('gestao_identificacao_pecas', 'Gestão de identificação de peças', 'Ver pedidos de identificação de peça por foto.'),
('gestao_permissoes', 'Gestão de permissões', 'Parametrizar as permissões de cada perfil.'),
('gestao_utilizadores', 'Gestão de utilizadores', 'Ver, editar, ativar/desativar contas e geri perfis.'),
('relatorios', 'Relatórios', 'Consultar e exportar relatórios.');

-- --------------------------------------------------------

--
-- Estrutura da tabela `produto`
--

CREATE TABLE `produto` (
  `id` int(11) NOT NULL,
  `referencia` varchar(50) DEFAULT NULL COMMENT 'Código interno Meireles (itmref) ex: 9900113',
  `nome` varchar(180) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `foto_recorte` varchar(255) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `modelo` varchar(100) DEFAULT NULL,
  `categoria` varchar(80) DEFAULT NULL,
  `marca` varchar(80) DEFAULT NULL,
  `eficiencia_energetica` varchar(10) DEFAULT NULL,
  `preco_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
  `data_fabrico` date DEFAULT NULL,
  `validade` date DEFAULT NULL COMMENT 'Data de fim de comercialização/suporte (BOMENDDAT)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `produto`
--

INSERT INTO `produto` (`id`, `referencia`, `nome`, `foto`, `foto_recorte`, `descricao`, `modelo`, `categoria`, `marca`, `eficiencia_energetica`, `preco_unitario`, `data_fabrico`, `validade`) VALUES
(1, '92540XT_VS', 'Fogão N 520 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-n520x.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_1.png', 'Fogão a gás/elétrico Meireles, versão VS.', 'N 520 X', 'Fogões', 'Meireles', 'A', 349.99, '2023-01-01', NULL),
(2, '92940XGDVE', 'Fogão G 2940 DV TE X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-g2940dvtex.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_2.png', 'Fogão a gás com forno a gás, dupla ventilação, versão ES.', 'G 2940 DV TE X', 'Fogões', 'Meireles', 'A', 399.99, '2022-01-01', NULL),
(3, '92950DTX_VS', 'Fogão N 921 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-n921x.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_3.png', 'Fogão a gás/elétrico Meireles, versão VS.', 'N 921 X', 'Fogões', 'Meireles', 'A', 379.99, '2022-01-01', NULL),
(4, '92950XBT_VS', 'Fogão 5G BECKEN S 9055 IX A', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-5gbeckens9055ixa.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_4.png', 'Fogão 5 bocas a gás BECKEN, inox, versão VS.', '9055 IX A', 'Fogões', 'Meireles', 'A', 459.99, '2023-01-01', NULL),
(5, '9701428', 'Fogão E 605 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-e605x.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_5.png', 'Fogão 60x60cm mesa vitro e forno eléctrico multifunções. Mercado PT/ES.', 'E 605 X', 'Fogões', 'Meireles', 'A+', 429.99, '2010-04-27', '2025-05-25'),
(6, '9701431', 'Fogão E 604 X.1 Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-e604x.1.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_6.png', 'Fogão 60x60cm mesa vitro e forno eléctrico. Mercado PT/ES.', 'E 604 X.1', 'Fogões', 'Meireles', 'A', 409.99, '2011-01-01', NULL),
(7, '9701447', 'Fogão M 601 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-m601x.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_7.png', 'Fogão 60cm misto gás/elétrico, versão VS.', 'M 601 X', 'Fogões', 'Meireles', 'A', 389.99, '2012-01-01', NULL),
(8, '9701449', 'Fogão E 602 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-e602x.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_8.png', 'Fogão 60x60cm com 4 queimadores a gás e forno eléctrico. Mercado PT/ES.', 'E 602 X', 'Fogões', 'Meireles', 'A', 359.99, '2011-01-01', NULL),
(9, '9800553', 'Fogão G 910 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-g910x.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_9.png', 'Fogão 90cm com 5 queimadores a gás e forno a gás. Mercado PT/ES.', 'G 910 X', 'Fogões', 'Meireles', 'A', 549.99, '2015-01-01', NULL),
(10, '9800605', 'Fogão E 911 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-e911x.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_10.png', 'Fogão 90cm mesa vitro e forno eléctrico multifunções. Mercado PT/ES.', 'E 911 X', 'Fogões', 'Meireles', 'A+', 599.99, '2015-01-01', NULL),
(11, '9800865', 'Fogão E 913 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-e913x.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_11.png', 'Fogão 90cm mesa vitro 3 zonas e forno eléctrico multifunções. Mercado PT/ES.', 'E 913 X', 'Fogões', 'Meireles', 'A+', 649.99, '2016-01-01', NULL),
(12, '9801174', 'Fogão M 801 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-fogao-m801x.jpg', '/lsis1/meireles-connect-lsis1_grupo01/img/fogoes_visualizador/produto_12.png', 'Fogão 80cm misto gás/elétrico com forno a gás, versão ST.', 'M 801 X', 'Fogões', 'Meireles', 'A', 499.99, '2017-01-01', NULL),
(13, '5000062', 'Forno MF 7606 X', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-forno-mf7606x.jpg', NULL, 'Forno eléctrico multifunções de encastre de 60cm, inox.', 'MF 7606 X', 'Fornos', 'Meireles', 'A', 329.99, '2008-01-18', '2025-09-02'),
(14, '004702B', 'Placa Vitrocerâmica MV 1601', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-placavitro-mv1601.jpg', NULL, 'Placa vitrocerâmica de 60cm, 4 zonas de cozedura.', 'MV 1601', 'Placas Vitro', 'Meireles', 'A', 249.99, '2020-01-01', NULL),
(15, '004704S', 'Placa Indução MI 1501', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-placa-mi1501.jpg', NULL, 'Placa de indução de 60cm, 4 zonas, com função boost.', 'MI 1501', 'Placas Indução', 'Meireles', 'A++', 589.99, '2020-01-01', NULL),
(16, '004604N', 'Exaustor MET 161 X Meireles', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-exautor-met161x.jpg', NULL, 'Exaustor telescópico extraível de 60cm, motor EC, 3 velocidades.', 'MET 161 X', 'Exaustores', 'Meireles', 'A', 189.99, '2021-01-01', NULL),
(17, '2100370', 'Placa Vitrocerâmica MV 1312', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-placavitro-mv1312.jpg', NULL, 'Placa vitrocerâmica de 30cm, 2 zonas de cozedura.', 'MV 1312', 'Placas Vitro', 'Meireles', 'A', 149.99, '2014-02-14', '2025-09-02'),
(18, '9900113', 'Placa a Gás MG 3641 X', '/lsis1/meireles-connect-lsis1_grupo01/img/prod-placagas-mg3641x.jpg', NULL, 'Placa a gás de 60cm, 4 queimadores, preparada para gás butano/propano.', 'MG 3641 X', 'Placas Gás', 'Meireles', 'A', 159.99, '2014-01-15', '2025-09-02');

-- --------------------------------------------------------

--
-- Estrutura da tabela `produto_clique`
--

CREATE TABLE `produto_clique` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `consumidor_id` int(11) DEFAULT NULL,
  `data_clique` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `produto_clique`
--

INSERT INTO `produto_clique` (`id`, `produto_id`, `consumidor_id`, `data_clique`) VALUES
(7, 4, NULL, '2026-07-01 15:13:50'),
(8, 4, NULL, '2026-07-01 15:13:53'),
(9, 8, NULL, '2026-07-01 15:13:55'),
(10, 16, NULL, '2026-07-01 15:13:56'),
(11, 4, NULL, '2026-07-01 15:13:58'),
(12, 4, NULL, '2026-07-01 15:14:00'),
(13, 4, NULL, '2026-07-01 15:14:01'),
(14, 4, NULL, '2026-07-01 15:14:03'),
(15, 4, NULL, '2026-07-01 15:14:04'),
(16, 4, NULL, '2026-07-01 15:14:06'),
(17, 8, NULL, '2026-07-01 15:14:07'),
(18, 6, NULL, '2026-07-01 15:14:09'),
(19, 11, NULL, '2026-07-01 15:14:11'),
(20, 2, NULL, '2026-07-01 15:14:12'),
(21, 1, NULL, '2026-07-01 15:42:28'),
(22, 8, NULL, '2026-07-01 15:48:32'),
(23, 4, NULL, '2026-07-01 15:49:49'),
(24, 4, 12, '2026-07-01 16:07:58'),
(25, 8, NULL, '2026-07-01 16:08:35'),
(26, 4, NULL, '2026-07-01 16:08:54'),
(27, 8, NULL, '2026-07-01 16:09:04'),
(28, 8, NULL, '2026-07-01 16:09:33'),
(29, 8, 12, '2026-07-01 16:14:12'),
(30, 7, 12, '2026-07-01 16:50:02'),
(31, 4, 12, '2026-07-01 17:18:37'),
(32, 2, 12, '2026-07-01 17:20:19'),
(33, 1, 12, '2026-07-01 17:20:53'),
(34, 3, 12, '2026-07-01 17:38:45'),
(35, 4, 12, '2026-07-01 18:06:04'),
(36, 2, 12, '2026-07-01 18:08:34'),
(37, 11, NULL, '2026-07-04 15:04:10'),
(38, 6, NULL, '2026-07-04 15:06:44'),
(39, 10, NULL, '2026-07-04 15:06:48'),
(40, 11, NULL, '2026-07-04 15:06:51'),
(41, 12, 12, '2026-07-04 15:32:40'),
(42, 3, 12, '2026-07-04 15:46:29'),
(43, 14, 12, '2026-07-04 15:52:49'),
(44, 16, 12, '2026-07-04 17:00:54'),
(45, 5, 12, '2026-07-04 22:23:46'),
(46, 4, 12, '2026-07-05 09:52:36'),
(47, 4, 12, '2026-07-05 10:23:39'),
(48, 4, 12, '2026-07-05 10:27:37'),
(49, 6, 55, '2026-06-27 00:16:00'),
(50, 14, 76, '2026-05-10 12:53:00'),
(51, 1, 76, '2025-08-27 09:08:00'),
(52, 8, NULL, '2026-04-09 21:13:00'),
(53, 6, 41, '2025-12-03 16:40:00'),
(54, 10, 12, '2025-12-29 04:22:00'),
(55, 11, NULL, '2026-05-05 05:04:00'),
(56, 13, NULL, '2025-07-21 12:21:00'),
(57, 2, 60, '2025-10-10 04:44:00'),
(58, 9, NULL, '2026-01-26 01:07:00'),
(59, 9, 43, '2026-05-13 17:20:00'),
(60, 9, 14, '2026-06-14 02:48:00'),
(61, 12, NULL, '2026-03-04 10:11:00'),
(62, 1, 12, '2026-01-03 20:40:00'),
(63, 1, NULL, '2026-02-14 00:40:00'),
(64, 7, NULL, '2025-11-21 06:43:00'),
(65, 10, 14, '2026-01-19 01:44:00'),
(66, 13, 54, '2025-06-24 15:08:00'),
(67, 13, 23, '2025-12-19 10:00:00'),
(68, 8, NULL, '2026-05-03 12:36:00'),
(69, 12, NULL, '2026-02-20 19:42:00'),
(70, 18, NULL, '2026-06-12 15:06:00'),
(71, 15, 83, '2026-01-15 22:08:00'),
(72, 14, 67, '2026-02-04 03:30:00'),
(73, 17, NULL, '2025-07-01 21:15:00'),
(74, 12, NULL, '2026-03-21 05:31:00'),
(75, 4, 68, '2026-05-09 04:16:00'),
(76, 5, NULL, '2026-03-11 15:49:00'),
(77, 4, NULL, '2025-10-27 01:42:00'),
(78, 2, NULL, '2026-03-29 01:00:00'),
(79, 11, 86, '2026-03-18 05:34:00'),
(80, 3, 91, '2026-03-02 02:09:00'),
(81, 3, NULL, '2025-10-10 22:34:00'),
(82, 1, 41, '2026-05-23 07:25:00'),
(83, 4, NULL, '2026-06-05 14:10:00'),
(84, 7, 15, '2025-09-06 08:05:00'),
(85, 12, NULL, '2025-10-02 08:44:00'),
(86, 17, NULL, '2025-10-25 22:48:00'),
(87, 8, NULL, '2026-01-06 20:54:00'),
(88, 17, 64, '2025-08-03 15:26:00'),
(89, 10, NULL, '2025-11-27 02:06:00'),
(90, 9, NULL, '2025-11-12 04:20:00'),
(91, 7, NULL, '2026-06-24 09:32:00'),
(92, 1, NULL, '2025-07-01 13:12:00'),
(93, 12, NULL, '2025-10-30 09:23:00'),
(94, 2, 62, '2026-05-03 10:32:00'),
(95, 4, NULL, '2026-05-22 23:45:00'),
(96, 6, 14, '2026-05-28 02:58:00'),
(97, 17, NULL, '2025-12-14 04:46:00'),
(98, 17, 68, '2025-08-01 19:30:00'),
(99, 4, 91, '2026-05-16 12:44:00'),
(100, 18, NULL, '2026-05-14 22:01:00'),
(101, 11, NULL, '2026-03-05 13:23:00'),
(102, 6, NULL, '2026-06-29 02:22:00'),
(103, 6, NULL, '2025-08-09 15:44:00'),
(104, 17, NULL, '2025-07-13 03:09:00'),
(105, 14, 66, '2025-08-03 11:50:00'),
(106, 8, NULL, '2025-11-19 02:09:00'),
(107, 16, 60, '2026-05-30 17:02:00'),
(108, 12, 18, '2025-11-09 11:10:00'),
(109, 13, 90, '2026-05-15 17:17:00'),
(110, 2, NULL, '2025-10-14 07:48:00'),
(111, 6, 77, '2025-07-21 00:28:00'),
(112, 13, 77, '2025-07-19 02:23:00'),
(113, 14, NULL, '2026-06-13 06:48:00'),
(114, 3, 58, '2026-07-06 08:47:00'),
(115, 1, NULL, '2026-07-06 06:55:00'),
(116, 9, 70, '2025-12-02 03:24:00'),
(117, 16, 24, '2025-12-21 09:44:00'),
(118, 10, NULL, '2026-01-05 04:19:00'),
(119, 8, NULL, '2025-07-13 19:52:00'),
(120, 3, 62, '2026-06-25 18:17:00'),
(121, 2, 61, '2026-04-30 14:59:00'),
(122, 18, 88, '2025-10-18 19:46:00'),
(123, 13, 62, '2025-06-18 08:07:00'),
(124, 4, 63, '2025-06-16 08:53:00'),
(125, 6, NULL, '2025-08-27 05:29:00'),
(126, 4, NULL, '2025-07-03 22:21:00'),
(127, 15, NULL, '2026-03-19 18:49:00'),
(128, 9, 17, '2025-06-26 23:29:00'),
(129, 11, 78, '2025-09-16 08:41:00'),
(130, 13, NULL, '2026-02-11 13:01:00'),
(131, 8, 83, '2026-02-13 14:03:00'),
(132, 14, NULL, '2026-02-10 07:51:00'),
(133, 2, 27, '2025-06-04 18:44:00'),
(134, 10, 73, '2026-07-02 21:49:00'),
(135, 15, 50, '2025-09-10 01:18:00'),
(136, 10, NULL, '2026-07-05 16:03:00'),
(137, 18, NULL, '2025-10-10 20:26:00'),
(138, 12, NULL, '2025-09-18 03:18:00'),
(139, 4, 16, '2026-02-02 01:25:00'),
(140, 2, NULL, '2025-09-20 11:51:00'),
(141, 13, 28, '2025-06-28 10:07:00'),
(142, 12, 85, '2026-04-30 14:56:00'),
(143, 11, 92, '2025-09-07 17:22:00'),
(144, 2, NULL, '2025-09-06 23:58:00'),
(145, 12, 79, '2025-11-16 04:22:00'),
(146, 15, 52, '2026-06-27 10:19:00'),
(147, 2, NULL, '2025-12-07 06:21:00'),
(148, 4, NULL, '2025-10-25 06:15:00'),
(149, 2, 55, '2026-02-22 15:58:00'),
(150, 5, 71, '2026-04-03 03:12:00'),
(151, 7, NULL, '2026-02-03 19:28:00'),
(152, 4, NULL, '2026-05-28 01:49:00'),
(153, 12, 93, '2026-06-06 15:47:00'),
(154, 6, 56, '2025-07-29 09:33:00'),
(155, 7, 15, '2026-04-17 05:54:00'),
(156, 18, 41, '2026-03-07 01:47:00'),
(157, 18, 54, '2025-12-04 13:20:00'),
(158, 7, NULL, '2025-07-26 11:05:00'),
(159, 17, 79, '2025-08-24 00:39:00'),
(160, 7, 74, '2026-02-28 20:26:00'),
(161, 16, 46, '2025-12-19 00:41:00'),
(162, 8, NULL, '2026-03-29 14:38:00'),
(163, 12, NULL, '2025-06-12 06:19:00'),
(164, 15, 68, '2026-05-25 13:04:00'),
(165, 2, 92, '2025-12-22 11:37:00'),
(166, 16, NULL, '2026-06-20 17:18:00'),
(167, 4, NULL, '2026-04-08 10:25:00'),
(168, 4, NULL, '2025-12-27 07:13:00'),
(169, 7, NULL, '2025-10-12 00:56:00'),
(170, 6, 92, '2026-01-12 11:37:00'),
(171, 10, NULL, '2026-03-07 15:02:00'),
(172, 14, NULL, '2026-05-24 19:59:00'),
(173, 14, 87, '2026-05-16 06:39:00'),
(174, 13, NULL, '2025-12-20 13:10:00'),
(175, 8, NULL, '2025-09-10 17:38:00'),
(176, 2, NULL, '2026-04-22 03:18:00'),
(177, 9, NULL, '2025-08-13 23:22:00'),
(178, 17, 46, '2025-06-22 08:32:00'),
(179, 7, 49, '2025-07-31 14:42:00'),
(180, 7, 82, '2025-11-25 11:19:00'),
(181, 12, 47, '2025-10-22 07:16:00'),
(182, 11, NULL, '2025-11-03 02:13:00'),
(183, 18, 16, '2026-03-28 22:03:00'),
(184, 18, 87, '2026-03-20 09:21:00'),
(185, 2, 91, '2026-06-18 21:16:00'),
(186, 10, NULL, '2025-06-01 07:07:00'),
(187, 8, 19, '2026-01-16 23:10:00'),
(188, 6, NULL, '2025-12-01 15:00:00'),
(189, 2, NULL, '2026-06-10 00:54:00'),
(190, 16, NULL, '2026-01-22 12:28:00'),
(191, 8, 53, '2026-01-31 17:49:00'),
(192, 10, 16, '2026-01-09 05:30:00'),
(193, 5, NULL, '2025-10-21 04:17:00'),
(194, 2, NULL, '2026-02-06 11:53:00'),
(195, 6, 64, '2026-03-16 23:17:00'),
(196, 10, 68, '2026-03-27 15:30:00'),
(197, 15, 87, '2025-11-21 14:24:00'),
(198, 7, 93, '2026-01-17 17:08:00'),
(199, 4, 52, '2025-12-03 17:36:00'),
(200, 8, 16, '2026-01-24 17:14:00'),
(201, 13, NULL, '2026-06-01 08:26:00'),
(202, 11, 16, '2025-06-09 05:32:00'),
(203, 9, NULL, '2026-05-25 18:05:00'),
(204, 7, 26, '2026-05-30 03:55:00'),
(205, 18, NULL, '2026-06-18 04:42:00'),
(206, 4, 27, '2025-10-21 09:07:00'),
(207, 3, NULL, '2026-04-26 18:46:00'),
(208, 17, NULL, '2025-11-21 07:52:00'),
(209, 7, NULL, '2025-08-09 11:17:00'),
(210, 4, 21, '2025-10-12 18:09:00'),
(211, 2, 27, '2025-10-27 11:42:00'),
(212, 11, NULL, '2025-06-18 01:01:00'),
(213, 14, NULL, '2026-01-26 11:44:00'),
(214, 18, NULL, '2026-02-27 18:04:00'),
(215, 15, 51, '2025-08-29 20:03:00'),
(216, 17, NULL, '2025-08-19 22:17:00'),
(217, 12, NULL, '2026-06-27 22:14:00'),
(218, 5, NULL, '2026-04-05 09:35:00'),
(219, 11, 88, '2025-11-04 12:22:00'),
(220, 7, NULL, '2025-09-09 21:00:00'),
(221, 17, NULL, '2025-07-21 00:31:00'),
(222, 5, NULL, '2025-06-07 18:24:00'),
(223, 16, 68, '2025-11-22 09:24:00'),
(224, 9, NULL, '2025-07-12 12:19:00'),
(225, 18, NULL, '2026-07-01 03:20:00'),
(226, 3, NULL, '2026-03-10 01:46:00'),
(227, 15, 93, '2026-02-04 15:31:00'),
(228, 13, NULL, '2025-06-19 19:06:00'),
(229, 10, NULL, '2026-05-24 23:36:00'),
(230, 7, 39, '2025-12-05 13:33:00'),
(231, 16, 85, '2026-03-10 04:35:00'),
(232, 9, NULL, '2026-04-12 08:28:00'),
(233, 5, 12, '2026-04-25 03:47:00'),
(234, 3, NULL, '2025-11-21 11:02:00'),
(235, 9, 57, '2025-11-30 03:46:00'),
(236, 9, NULL, '2026-05-05 12:24:00'),
(237, 17, 86, '2025-06-07 20:14:00'),
(238, 13, 46, '2025-12-15 09:19:00'),
(239, 2, 84, '2025-08-23 07:56:00'),
(240, 10, NULL, '2026-05-21 22:42:00'),
(241, 10, NULL, '2026-01-17 02:19:00'),
(242, 3, 13, '2025-09-23 17:30:00'),
(243, 13, 93, '2025-11-28 15:49:00'),
(244, 6, NULL, '2026-06-25 13:43:00'),
(245, 11, 90, '2025-10-21 04:44:00'),
(246, 13, 80, '2026-01-21 23:48:00'),
(247, 5, 85, '2026-02-22 07:12:00'),
(248, 15, 20, '2025-07-18 06:10:00'),
(249, 6, 59, '2025-11-07 21:46:00'),
(250, 11, 74, '2026-06-21 04:30:00'),
(251, 3, 13, '2025-12-16 05:21:00'),
(252, 14, NULL, '2026-04-23 11:51:00'),
(253, 7, NULL, '2025-06-28 15:07:00'),
(254, 8, NULL, '2026-07-06 17:53:00'),
(255, 15, 26, '2025-07-02 06:19:00'),
(256, 6, NULL, '2025-06-24 08:51:00'),
(257, 4, 21, '2026-02-05 03:47:00'),
(258, 9, NULL, '2026-05-05 12:03:00'),
(259, 8, NULL, '2026-05-29 22:31:00'),
(260, 11, 58, '2025-11-07 14:37:00'),
(261, 12, NULL, '2026-05-13 01:53:00'),
(262, 14, NULL, '2026-05-21 16:12:00'),
(263, 1, NULL, '2025-06-28 14:13:00'),
(264, 2, 74, '2025-11-26 04:46:00'),
(265, 18, 42, '2026-02-19 06:38:00'),
(266, 2, 16, '2026-01-17 01:50:00'),
(267, 15, 81, '2025-08-24 02:43:00'),
(268, 17, NULL, '2025-10-15 13:27:00'),
(269, 7, NULL, '2025-11-01 01:05:00'),
(270, 13, NULL, '2026-04-09 23:19:00'),
(271, 9, 78, '2025-11-17 12:33:00'),
(272, 6, NULL, '2026-02-22 20:42:00'),
(273, 16, NULL, '2026-06-19 18:46:00'),
(274, 6, 83, '2025-09-25 06:44:00'),
(275, 8, NULL, '2025-10-21 17:23:00'),
(276, 8, 81, '2026-05-07 02:30:00'),
(277, 9, 65, '2025-08-07 20:51:00'),
(278, 15, 68, '2026-06-12 08:45:00'),
(279, 15, 69, '2025-11-07 22:30:00'),
(280, 3, 87, '2025-07-28 19:52:00'),
(281, 7, NULL, '2025-06-16 03:13:00'),
(282, 2, 41, '2026-05-04 09:51:00'),
(283, 3, NULL, '2026-05-10 01:17:00'),
(284, 10, 64, '2025-08-10 10:26:00'),
(285, 17, NULL, '2025-12-21 06:23:00'),
(286, 18, 60, '2026-04-13 18:05:00'),
(287, 12, 87, '2026-02-24 01:00:00'),
(288, 5, NULL, '2025-08-25 13:35:00'),
(289, 18, 89, '2026-04-28 05:29:00'),
(290, 13, 93, '2026-04-11 15:08:00'),
(291, 9, NULL, '2025-11-16 12:50:00'),
(292, 12, 42, '2025-06-04 17:48:00'),
(293, 16, 12, '2025-11-17 00:24:00'),
(294, 10, 50, '2026-01-05 05:56:00'),
(295, 14, 81, '2025-08-14 09:53:00'),
(296, 15, 20, '2026-04-21 13:29:00'),
(297, 12, NULL, '2025-07-11 13:56:00'),
(298, 16, 52, '2025-08-07 04:36:00'),
(299, 4, 26, '2026-01-03 08:57:00'),
(300, 2, 28, '2025-06-08 02:49:00'),
(301, 13, NULL, '2026-02-26 17:03:00'),
(302, 15, NULL, '2026-04-30 04:20:00'),
(303, 9, 50, '2026-05-18 05:10:00'),
(304, 17, 61, '2025-09-27 18:30:00'),
(305, 4, 19, '2026-02-13 11:18:00'),
(306, 13, 58, '2026-02-03 23:27:00'),
(307, 11, NULL, '2026-01-12 02:37:00'),
(308, 14, 78, '2025-07-01 02:44:00'),
(309, 15, NULL, '2026-06-25 19:15:00'),
(310, 7, 86, '2026-05-24 18:59:00'),
(311, 9, 45, '2026-02-15 05:31:00'),
(312, 5, NULL, '2026-01-26 04:41:00'),
(313, 9, 24, '2026-05-25 06:59:00'),
(314, 18, NULL, '2025-10-25 13:24:00'),
(315, 13, 23, '2025-09-19 06:47:00'),
(316, 11, 74, '2026-02-15 00:35:00'),
(317, 17, 75, '2025-11-05 17:57:00'),
(318, 17, NULL, '2026-05-08 18:37:00'),
(319, 12, NULL, '2026-03-30 05:32:00'),
(320, 6, NULL, '2025-12-10 01:20:00'),
(321, 18, NULL, '2025-09-08 19:46:00'),
(322, 12, NULL, '2026-06-20 16:06:00'),
(323, 2, NULL, '2026-05-24 15:16:00'),
(324, 13, NULL, '2026-06-17 22:51:00'),
(325, 15, NULL, '2025-12-07 01:30:00'),
(326, 8, 82, '2025-10-11 18:34:00'),
(327, 6, 54, '2025-08-08 19:03:00'),
(328, 2, NULL, '2026-05-26 04:12:00'),
(329, 17, 27, '2025-06-09 21:54:00'),
(330, 4, NULL, '2025-07-25 15:07:00'),
(331, 11, 41, '2026-04-22 23:37:00'),
(332, 9, 18, '2026-05-29 13:41:00'),
(333, 2, NULL, '2025-06-29 05:43:00'),
(334, 6, NULL, '2026-04-12 23:39:00'),
(335, 17, 71, '2025-10-10 14:54:00'),
(336, 14, 53, '2026-03-10 16:37:00'),
(337, 6, NULL, '2026-05-19 07:04:00'),
(338, 8, 79, '2026-05-28 14:41:00'),
(339, 12, NULL, '2026-04-12 19:52:00'),
(340, 12, 90, '2025-10-07 21:56:00'),
(341, 10, NULL, '2025-11-28 03:48:00'),
(342, 10, NULL, '2026-04-19 01:14:00'),
(343, 7, 65, '2025-09-11 00:38:00'),
(344, 6, NULL, '2025-10-20 20:20:00'),
(345, 4, NULL, '2026-05-01 21:59:00'),
(346, 13, NULL, '2025-12-24 20:07:00'),
(347, 15, NULL, '2025-07-30 08:10:00'),
(348, 13, NULL, '2025-11-24 14:39:00'),
(349, 15, NULL, '2025-09-15 05:01:00'),
(350, 2, NULL, '2026-03-19 19:16:00'),
(351, 13, NULL, '2025-10-14 21:12:00'),
(352, 9, NULL, '2026-05-08 11:55:00'),
(353, 14, NULL, '2025-10-08 10:43:00'),
(354, 2, 61, '2025-11-06 11:32:00'),
(355, 5, NULL, '2025-09-18 16:26:00'),
(356, 3, NULL, '2025-06-15 11:56:00'),
(357, 4, NULL, '2026-01-25 11:14:00'),
(358, 17, NULL, '2025-06-10 03:53:00'),
(359, 14, 16, '2025-12-10 02:02:00'),
(360, 2, 46, '2025-12-07 05:38:00'),
(361, 13, 40, '2025-06-25 06:57:00'),
(362, 7, 93, '2026-06-20 03:58:00'),
(363, 11, NULL, '2026-02-20 13:13:00'),
(364, 17, NULL, '2025-08-21 02:47:00'),
(365, 7, NULL, '2025-10-03 13:58:00'),
(366, 7, NULL, '2025-11-26 03:06:00'),
(367, 8, NULL, '2025-07-24 07:35:00'),
(368, 11, 93, '2025-08-11 03:35:00'),
(369, 12, 20, '2026-03-29 04:45:00'),
(370, 17, 85, '2025-12-14 20:25:00'),
(371, 14, NULL, '2026-06-13 18:42:00'),
(372, 17, NULL, '2026-02-07 23:42:00'),
(373, 3, NULL, '2026-03-11 22:46:00'),
(374, 10, NULL, '2026-06-28 00:22:00'),
(375, 2, NULL, '2026-04-30 00:31:00'),
(376, 14, 12, '2026-03-08 15:31:00'),
(377, 1, NULL, '2025-11-26 02:11:00'),
(378, 5, 53, '2026-04-02 03:43:00'),
(379, 9, NULL, '2025-12-28 19:42:00'),
(380, 9, 72, '2025-07-20 02:55:00'),
(381, 12, NULL, '2026-02-11 09:02:00'),
(382, 3, 74, '2025-12-11 19:39:00'),
(383, 5, NULL, '2026-01-17 09:50:00'),
(384, 18, 82, '2026-06-29 02:42:00'),
(385, 6, NULL, '2025-11-16 09:52:00'),
(386, 8, NULL, '2025-06-07 20:01:00'),
(387, 11, NULL, '2026-01-16 16:43:00'),
(388, 3, NULL, '2025-07-30 08:59:00'),
(389, 14, NULL, '2025-07-19 23:25:00'),
(390, 7, 17, '2026-04-28 20:51:00'),
(391, 9, NULL, '2026-06-21 16:02:00'),
(392, 18, 57, '2026-01-29 17:39:00'),
(393, 18, 42, '2025-11-02 23:24:00'),
(394, 12, NULL, '2026-02-25 23:08:00'),
(395, 12, 44, '2026-02-04 06:19:00'),
(396, 12, 65, '2025-08-03 02:39:00'),
(397, 6, 23, '2026-06-07 23:29:00'),
(398, 8, NULL, '2026-02-12 04:15:00'),
(399, 8, 12, '2026-05-12 14:28:00'),
(400, 8, 89, '2025-08-22 16:39:00'),
(401, 10, NULL, '2025-10-18 02:45:00'),
(402, 14, 82, '2026-04-07 03:31:00'),
(403, 14, 28, '2025-08-01 19:59:00'),
(404, 2, NULL, '2025-06-21 11:55:00'),
(405, 8, 75, '2025-07-13 01:38:00'),
(406, 16, NULL, '2025-06-22 01:24:00'),
(407, 11, 74, '2025-07-29 17:29:00'),
(408, 9, NULL, '2025-12-05 19:47:00'),
(409, 7, NULL, '2026-06-22 20:20:00'),
(410, 11, NULL, '2026-04-24 05:39:00'),
(411, 14, 70, '2026-01-11 22:39:00'),
(412, 18, NULL, '2026-03-31 18:06:00'),
(413, 1, NULL, '2026-06-08 20:22:00'),
(414, 15, NULL, '2026-05-12 05:46:00'),
(415, 8, 25, '2026-02-04 13:09:00'),
(416, 16, NULL, '2026-01-06 04:22:00'),
(417, 18, 61, '2025-06-15 07:32:00'),
(418, 15, 77, '2026-05-20 20:57:00'),
(419, 13, 45, '2025-08-18 15:03:00'),
(420, 13, NULL, '2026-01-10 14:07:00'),
(421, 9, 49, '2025-09-18 04:03:00'),
(422, 4, NULL, '2026-06-18 14:22:00'),
(423, 12, 60, '2026-05-05 07:58:00'),
(424, 7, NULL, '2026-06-12 23:01:00'),
(425, 2, 62, '2025-10-08 22:48:00'),
(426, 7, NULL, '2025-10-30 19:42:00'),
(427, 17, NULL, '2025-10-05 02:03:00'),
(428, 3, NULL, '2025-09-22 05:59:00'),
(429, 13, NULL, '2025-10-30 21:22:00'),
(430, 3, 55, '2025-12-23 20:27:00'),
(431, 17, NULL, '2026-03-20 14:04:00'),
(432, 16, 83, '2025-07-19 09:31:00'),
(433, 8, 27, '2025-06-29 06:42:00'),
(434, 4, NULL, '2025-06-16 10:40:00'),
(435, 15, NULL, '2025-08-12 22:26:00'),
(436, 2, 70, '2025-08-01 05:14:00'),
(437, 12, NULL, '2026-04-02 17:02:00'),
(438, 18, 90, '2026-03-01 10:35:00'),
(439, 10, 62, '2025-08-06 15:09:00'),
(440, 10, 14, '2026-04-20 22:22:00'),
(441, 11, 16, '2025-08-23 21:22:00'),
(442, 18, NULL, '2025-07-12 10:17:00'),
(443, 3, 88, '2025-08-18 01:18:00'),
(444, 15, 54, '2026-04-11 06:11:00'),
(445, 13, 26, '2026-03-13 13:13:00'),
(446, 3, 91, '2026-04-25 17:27:00'),
(447, 12, 26, '2026-01-08 02:07:00'),
(448, 4, 93, '2025-07-20 13:37:00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `produto_unico`
--

CREATE TABLE `produto_unico` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `numero_de_serie` varchar(80) NOT NULL,
  `data_venda` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `produto_unico`
--

INSERT INTO `produto_unico` (`id`, `produto_id`, `numero_de_serie`, `data_venda`) VALUES
(1, 15, 'MR2024MI1501-00821', '2025-10-05'),
(2, 8, 'MR2024E602X-01345', '2025-10-10'),
(3, 15, 'MR2025MI1501-00457', '2025-10-12'),
(4, 11, 'MR2025E913X-02201', '2025-10-20'),
(5, 14, 'MR2024MV1601-00990', '2025-10-15'),
(6, 5, 'MR2024E605X-01102', '2025-11-01'),
(7, 16, 'MR2025MET161X-00673', '2025-11-05'),
(8, 18, 'MR2024MG3641X-03410', '2025-11-10'),
(9, 13, 'MR2025MF7606X-00128', '2025-11-18'),
(10, 10, 'MR2024E911X-00342', '2025-03-14'),
(11, 8, 'MR2024E602X-04567', '2025-07-22'),
(12, 9, 'MR2025G910X-00089', '2025-08-09'),
(13, 15, 'MR2024MI1501-00822', '2025-06-17'),
(14, 15, 'MR2024MI1501-00823', '2025-09-03'),
(15, 14, 'MR2024MV1601-00991', '2025-05-28'),
(16, 7, 'MR2026TESTE-99001', '2026-01-15'),
(17, 1, 'MR2025N520X-00101', '2025-12-10'),
(18, 14, 'MR2025MV1601-01102', '2025-12-18'),
(19, 9, 'MR2026G910X-00210', '2026-01-10'),
(20, 3, 'MR2026N921X-00055', '2026-01-17'),
(21, 16, 'MR2026MET161X-00712', '2026-01-25'),
(22, 11, 'MR2026E913X-02310', '2026-02-06'),
(23, 12, 'MR2026M801X-00180', '2026-02-21'),
(24, 10, 'MR2026E911X-00401', '2026-03-08'),
(25, 6, 'MR2026E604X1-00320', '2026-03-15'),
(26, 2, 'MR2026G2940-00090', '2026-03-23'),
(27, 4, 'MR2026BECKEN-00143', '2026-04-05'),
(28, 15, 'MR2026MI1501-00900', '2026-04-21'),
(29, 7, 'MR2026M601X-00230', '2026-05-09'),
(30, 8, 'MR2026E602X-05100', '2026-05-24'),
(32, 14, 'MR20260014-F4AC0833', '2026-07-04'),
(34, 5, 'MR20260005-7339FA2A', '2026-07-04'),
(35, 5, 'MR20260005-B1B82233', '2026-07-04'),
(36, 8, 'MR20260008-879EA4A2', '2026-07-04');

-- --------------------------------------------------------

--
-- Estrutura da tabela `receita`
--

CREATE TABLE `receita` (
  `id` int(11) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `meta` varchar(150) NOT NULL,
  `video` varchar(255) NOT NULL,
  `imagem` varchar(255) NOT NULL,
  `ingredientes` text NOT NULL,
  `passos` text NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `receita`
--

INSERT INTO `receita` (`id`, `slug`, `titulo`, `meta`, `video`, `imagem`, `ingredientes`, `passos`, `data_criacao`) VALUES
(1, 'lombinho-porco-recheado', 'Lombinho de porco recheado', 'Forno · 60 min · Médio', 'img/receitas/lombinho_porco_recheado.mp4', 'img/receitas/lombinho_porco_recheado.jpg', '1 lombinho de porco (cerca de 800 g)\n100 g de presunto fatiado\n100 g de queijo (flamengo ou mozzarella)\n2 dentes de alho picados\n1 colher de sopa de mostarda\nSal, pimenta e orégãos q.b.\nFio de azeite\nFio de vinho branco', 'Abre o lombinho ao meio, no sentido do comprimento, sem cortar por completo (efeito borboleta).\nTempera o interior com sal, pimenta, alho picado e mostarda.\nCobre com as fatias de presunto e o queijo, depois enrola e ata com fio de cozinha.\nNuma assadeira, rega com azeite e vinho branco e polvilha com orégãos.\nLeva ao forno pré-aquecido a 180 °C durante cerca de 45-50 minutos, virando a meio para dourar por igual.\nDeixa repousar 5 minutos antes de cortar às rodelas e servir.', '2026-07-04 15:03:55'),
(2, 'peito-frango-recheado', 'Peito de frango recheado', 'Forno · 45 min · Fácil', 'img/receitas/peito_frango_recheado.mp4', 'img/receitas/peito_frango_recheado.jpg', '2 peitos de frango grandes\n100 g de fiambre\n100 g de queijo fatiado\n1 colher de chá de alho em pó\nSal e pimenta q.b.\nAzeite q.b.\nPalitos para fechar', 'Corta os peitos de frango ao meio, no sentido horizontal, formando uma espécie de \"livro\".\nTempera com sal, pimenta e alho em pó dos dois lados.\nRecheia cada peito com fiambre e queijo, dobra e fecha com palitos.\nColoca numa assadeira, rega com azeite e leva ao forno a 190 °C durante 30-35 minutos, até o frango estar bem cozinhado e dourado.\nRemove os palitos antes de servir, acompanhado de arroz ou salada.', '2026-07-04 15:03:55'),
(3, 'folhado-queijo', 'Folhado de queijo', 'Forno · 30 min · Fácil', 'img/receitas/folhado_queijo.mp4', 'img/receitas/folhado_queijo.jpg', '1 placa de massa folhada\n200 g de queijo (flamengo, mozzarella ou mistura)\n1 gema de ovo para pincelar\nOrégãos ou sementes de sésamo q.b. (opcional)', 'Estende a massa folhada e corta em retângulos ou triângulos, consoante o formato pretendido.\nColoca uma porção de queijo em cada pedaço de massa e fecha bem as pontas para o queijo não sair durante a cozedura.\nPincela com gema de ovo batida e polvilha com orégãos ou sementes de sésamo.\nLeva ao forno pré-aquecido a 200 °C durante cerca de 15-20 minutos, até estarem dourados e estaladiços.\nServe morno, ideal como entrada ou petisco.', '2026-07-04 15:03:55'),
(4, 'hamburguer-alheira', 'Hambúrguer de alheira', 'Placa/Grelhador · 25 min · Fácil', 'img/receitas/hamburguer_alheira.mp4', 'img/receitas/hamburguer_alheira.jpg', '2 alheiras\n2 pães de hambúrguer\nFolhas de alface\n1 tomate em rodelas\nMolho à escolha (mostarda, maionese ou molho picante)\nFio de azeite', 'Retira a pele às alheiras e molda a carne em forma de hambúrguer.\nAquece a placa ou o grelhador com um fio de azeite e grelha os hambúrgueres de alheira uns 4-5 minutos de cada lado, até estarem bem cozinhados e dourados.\nTosta ligeiramente os pães na placa.\nMonta o hambúrguer com alface, tomate, o hambúrguer de alheira e o molho à escolha.\nServe de imediato, bem quente.', '2026-07-04 15:03:55');

-- --------------------------------------------------------

--
-- Estrutura da tabela `responsavel_loja`
--

CREATE TABLE `responsavel_loja` (
  `utilizador_id` int(11) NOT NULL,
  `loja_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `responsavel_loja`
--

INSERT INTO `responsavel_loja` (`utilizador_id`, `loja_id`) VALUES
(7, 1),
(8, 2),
(9, 3),
(10, 4),
(11, 5);

-- --------------------------------------------------------

--
-- Estrutura da tabela `servico_ao_domicilio`
--

CREATE TABLE `servico_ao_domicilio` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `produto_id` int(11) DEFAULT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `tipo` enum('montagem','reparacao_garantia','reparacao_fora_garantia','recolha') NOT NULL,
  `data_agendada` datetime DEFAULT NULL,
  `estado` enum('agendado','em_curso','concluido','cancelado') NOT NULL DEFAULT 'agendado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `servico_ao_domicilio`
--

INSERT INTO `servico_ao_domicilio` (`id`, `consumidor_id`, `produto_id`, `cat_id`, `tipo`, `data_agendada`, `estado`) VALUES
(1, 12, 15, 3, 'montagem', '2025-10-07 10:00:00', 'concluido'),
(2, 15, 11, 3, 'montagem', '2025-10-22 14:30:00', 'concluido'),
(4, 16, 14, 4, 'montagem', '2025-10-17 11:00:00', 'concluido'),
(5, 21, NULL, 6, 'reparacao_fora_garantia', '2025-12-15 15:00:00', 'agendado'),
(6, 14, 15, 4, 'recolha', '2025-12-10 10:30:00', 'em_curso');

-- --------------------------------------------------------

--
-- Estrutura da tabela `stock_peca`
--

CREATE TABLE `stock_peca` (
  `id` int(11) NOT NULL,
  `loja_id` int(11) NOT NULL,
  `peca_id` int(11) NOT NULL,
  `quantidade_disponivel` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `stock_peca`
--

INSERT INTO `stock_peca` (`id`, `loja_id`, `peca_id`, `quantidade_disponivel`) VALUES
(1, 1, 1, 40),
(2, 1, 4, 25),
(3, 1, 7, 100),
(4, 1, 6, 20),
(5, 1, 14, 30),
(6, 1, 17, 50),
(7, 2, 1, 19),
(8, 2, 5, 15),
(9, 2, 2, 12),
(10, 2, 13, 18),
(11, 2, 10, 10),
(12, 3, 7, 80),
(13, 3, 18, 8),
(14, 3, 15, 22),
(15, 3, 16, 35),
(16, 4, 3, 28),
(17, 4, 9, 14),
(18, 4, 11, 16),
(19, 5, 14, 20),
(20, 5, 6, 40),
(21, 5, 12, 25),
(22, 1, 2, 15),
(23, 1, 3, 10),
(24, 1, 5, 20),
(25, 1, 8, 0),
(26, 1, 9, 10),
(27, 1, 13, 15),
(28, 1, 18, 5),
(29, 2, 3, 10),
(30, 2, 4, 10),
(31, 2, 7, 10),
(32, 2, 8, 5),
(33, 2, 9, 15),
(34, 2, 12, 50),
(35, 2, 15, 5),
(36, 2, 16, 20),
(37, 2, 17, 20),
(38, 2, 18, 20),
(39, 3, 1, 15),
(40, 3, 2, 20),
(41, 3, 3, 5),
(42, 3, 4, 15),
(43, 3, 5, 20),
(44, 3, 6, 20),
(45, 3, 9, 30),
(46, 3, 10, 20),
(47, 3, 11, 0),
(48, 3, 13, 20),
(49, 3, 14, 5),
(50, 3, 17, 30),
(51, 4, 5, 0),
(52, 4, 10, 15),
(53, 4, 12, 15),
(54, 4, 15, 0),
(55, 4, 16, 30),
(56, 4, 18, 20),
(57, 5, 1, 50),
(58, 5, 7, 10),
(59, 5, 8, 30),
(60, 5, 9, 5),
(61, 5, 10, 5),
(62, 5, 15, 15),
(63, 5, 16, 5),
(64, 5, 17, 50);

-- --------------------------------------------------------

--
-- Estrutura da tabela `stock_produto`
--

CREATE TABLE `stock_produto` (
  `id` int(11) NOT NULL,
  `loja_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `quantidade_disponivel` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `stock_produto`
--

INSERT INTO `stock_produto` (`id`, `loja_id`, `produto_id`, `quantidade_disponivel`) VALUES
(1, 1, 1, 0),
(2, 1, 5, 4),
(3, 1, 8, 5),
(4, 1, 15, 3),
(5, 1, 18, 7),
(6, 1, 14, 3),
(7, 1, 13, 5),
(8, 1, 16, 8),
(9, 2, 5, 4),
(10, 2, 10, 2),
(11, 2, 11, 2),
(12, 2, 15, 5),
(13, 2, 13, 4),
(14, 2, 16, 6),
(15, 3, 1, 0),
(16, 3, 9, 3),
(17, 3, 14, 5),
(18, 3, 15, 4),
(19, 3, 17, 2),
(20, 4, 3, 5),
(21, 4, 7, 5),
(22, 4, 12, 3),
(23, 4, 13, 3),
(24, 5, 6, 5),
(25, 5, 8, 3),
(26, 5, 16, 7),
(27, 5, 4, 2),
(28, 5, 18, 6),
(29, 1, 4, 5),
(30, 1, 6, 3),
(31, 1, 7, 0),
(32, 1, 10, 2),
(33, 1, 11, 1),
(34, 1, 12, 0),
(35, 2, 1, 3),
(36, 2, 2, 6),
(37, 2, 3, 4),
(38, 2, 4, 1),
(39, 2, 6, 3),
(40, 2, 7, 1),
(41, 2, 9, 4),
(42, 2, 12, 4),
(43, 3, 5, 6),
(44, 3, 6, 3),
(45, 3, 8, 3),
(46, 3, 11, 5),
(47, 3, 12, 2),
(48, 3, 13, 2),
(49, 3, 18, 6),
(50, 4, 1, 1),
(51, 4, 2, 0),
(52, 4, 4, 5),
(53, 4, 8, 2),
(54, 4, 9, 6),
(55, 4, 14, 3),
(56, 4, 15, 6),
(57, 4, 16, 3),
(58, 4, 17, 6),
(59, 5, 7, 3),
(60, 5, 10, 4),
(61, 5, 11, 5),
(62, 5, 13, 0),
(63, 5, 14, 2),
(64, 5, 15, 3);

-- --------------------------------------------------------

--
-- Estrutura da tabela `subscricao_de_consumiveis`
--

CREATE TABLE `subscricao_de_consumiveis` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `periodicidade` enum('mensal','trimestral','semestral','anual') NOT NULL,
  `estado` enum('ativa','suspensa','cancelada') NOT NULL DEFAULT 'ativa',
  `proxima_entrega` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `subscricao_de_consumiveis`
--

INSERT INTO `subscricao_de_consumiveis` (`id`, `consumidor_id`, `periodicidade`, `estado`, `proxima_entrega`) VALUES
(1, 12, 'mensal', 'cancelada', '2026-01-10'),
(2, 15, 'trimestral', 'ativa', '2026-02-22'),
(3, 18, 'mensal', 'ativa', '2026-01-05'),
(4, 14, 'trimestral', 'suspensa', '2026-01-15'),
(5, 20, 'mensal', 'ativa', '2026-01-18'),
(6, 12, 'trimestral', 'ativa', '2026-09-29');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sugestao`
--

CREATE TABLE `sugestao` (
  `id` int(11) NOT NULL,
  `consumidor_id` int(11) NOT NULL,
  `mensagem` text NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `sugestao`
--

INSERT INTO `sugestao` (`id`, `consumidor_id`, `mensagem`, `data_criacao`) VALUES
(1, 12, 'Gostava de uma área com frigoríficos no catalogo!', '2026-07-01 14:30:06');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tipo_permissao`
--

CREATE TABLE `tipo_permissao` (
  `tipo_utilizador` enum('admin','responsavel','cat','consumidor') NOT NULL,
  `permissao_codigo` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `tipo_permissao`
--

INSERT INTO `tipo_permissao` (`tipo_utilizador`, `permissao_codigo`) VALUES
('admin', 'dashboard'),
('admin', 'gestao_assistencia'),
('admin', 'gestao_catalogo'),
('admin', 'gestao_encomendas'),
('admin', 'gestao_garantias'),
('admin', 'gestao_identificacao_pecas'),
('admin', 'gestao_permissoes'),
('admin', 'gestao_utilizadores'),
('admin', 'relatorios');

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizador`
--

CREATE TABLE `utilizador` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telefone` varchar(30) DEFAULT NULL,
  `morada` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `metodo_pagamento` varchar(60) DEFAULT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `utilizador`
--

INSERT INTO `utilizador` (`id`, `nome`, `email`, `password`, `telefone`, `morada`, `foto`, `metodo_pagamento`, `data_criacao`, `ativo`) VALUES
(1, 'Administrador Meireles', 'admin@meireles.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '253309100', 'Sequeira, Braga', NULL, NULL, '2025-09-01 09:00:00', 1),
(2, 'Carla Sousa Admin', 'carla.admin@meireles.pt', '$2y$10$abcdefghijklmnopqrstuv', '253309101', 'Braga', NULL, NULL, '2025-09-01 09:10:00', 1),
(3, 'CAT Porto', 'cat.porto@cat.meireles.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '912345001', 'Porto', NULL, NULL, '2025-09-05 09:00:00', 1),
(4, 'CAT Lisboa', 'cat.lisboa@cat.meireles.pt', '$2y$10$abcdefghijklmnopqrstuv', '912345002', 'Lisboa', NULL, NULL, '2025-09-05 09:05:00', 1),
(5, 'CAT Coimbra', 'cat.coimbra@cat.meireles.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '912345003', 'Coimbra', NULL, NULL, '2025-09-05 09:10:00', 1),
(6, 'CAT Faro', 'cat.faro@cat.meireles.pt', '$2y$10$abcdefghijklmnopqrstuv', '912345004', 'Faro', NULL, NULL, '2025-09-05 09:15:00', 1),
(7, 'Pedro Cunha', 'pedro.cunha@meireles.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '253309110', 'Braga', NULL, NULL, '2025-09-10 09:00:00', 1),
(8, 'Ana Rodrigues', 'ana.rodrigues@meireles.pt', '$2y$10$abcdefghijklmnopqrstuv', '222005011', 'Porto', NULL, NULL, '2025-09-10 09:05:00', 1),
(9, 'Tiago Martins', 'tiago.martins@meireles.pt', '$2y$10$abcdefghijklmnopqrstuv', '213100201', 'Lisboa', NULL, NULL, '2025-09-10 09:10:00', 1),
(10, 'Beatriz Nunes', 'beatriz.nunes@meireles.pt', '$2y$10$abcdefghijklmnopqrstuv', '239800301', 'Coimbra', NULL, NULL, '2025-09-10 09:15:00', 1),
(11, 'Hugo Silva', 'hugo.silva@meireles.pt', '$2y$10$abcdefghijklmnopqrstuv', '289700401', 'Faro', NULL, NULL, '2025-09-10 09:20:00', 1),
(12, 'Maria Oliveira', 'luana.almeidaa0620@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '961111001', 'Rua das Flores 23, Braga', 'uploads/perfis/perfil_12_1782737849.jpg', 'mb_way', '2025-10-01 14:30:00', 1),
(13, 'Jose Maria Santos', 'jose.santos@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '961111002', 'Lisboa', NULL, NULL, '2025-10-03 10:15:00', 1),
(14, 'Fernanda Costa', 'fernanda.costa@hotmail.com', '$2y$10$abcdefghijklmnopqrstuv', '961111003', 'Rua do Almada 56, Porto', NULL, NULL, '2025-10-05 16:45:00', 1),
(15, 'António Pereira', 'antonio.pereira@sapo.pt', '$2y$10$abcdefghijklmnopqrstuv', '961111004', 'Rua Direita 12, Coimbra', NULL, NULL, '2025-10-08 11:20:00', 1),
(16, 'Lúcia Fernandes', 'lucia.fernandes@gmail.com', '$2y$10$abcdefghijklmnopqrstuv', '961111005', 'Praceta das Acácias 7, Aveiro', NULL, NULL, '2025-10-12 09:50:00', 1),
(17, 'Rui Carvalho', 'rui.carvalho@gmail.com', '$2y$10$abcdefghijklmnopqrstuv', '961111006', 'Rua de São Bento 89, Lisboa', NULL, NULL, '2025-10-15 13:10:00', 1),
(18, 'Catarina Lima', 'catarina.lima@hotmail.com', '$2y$10$abcdefghijklmnopqrstuv', '961111007', 'Av. da Boavista 444, Porto', NULL, NULL, '2025-10-20 17:30:00', 1),
(19, 'Manuel Gonçalves', 'manuel.goncalves@sapo.pt', '$2y$10$abcdefghijklmnopqrstuv', '961111008', 'Rua Nova 3, Viseu', NULL, NULL, '2025-11-02 08:40:00', 1),
(20, 'Isabel Ribeiro', 'isabel.ribeiro@gmail.com', '$2y$10$abcdefghijklmnopqrstuv', '961111009', 'Largo do Município 1, Guimarães', NULL, NULL, '2025-11-10 15:00:00', 1),
(21, 'Carlos Mendes', 'carlos.mendes@gmail.com', '$2y$10$abcdefghijklmnopqrstuv', '961111010', 'Rua da Estação 67, Faro', NULL, NULL, '2025-11-18 12:25:00', 1),
(23, 'Sofia Araújo', 'sofia.araujo@gmail.com', '$2y$10$abcdefghijklmnopqrstuv', '963000001', 'Rua da República 10, Évora', NULL, NULL, '2025-11-25 10:00:00', 1),
(24, 'Nuno Barbosa', 'nuno.barbosa@gmail.com', '$2y$10$abcdefghijklmnopqrstuv', '963000002', 'Av. Luísa Todi 33, Setúbal', NULL, NULL, '2025-12-05 11:00:00', 1),
(25, 'Margarida Esteves', 'margarida.esteves@gmail.com', '$2y$10$abcdefghijklmnopqrstuv', '963000003', 'Rua do Gontim 8, Viana do Castelo', NULL, NULL, '2026-01-10 09:00:00', 1),
(26, 'Diogo Figueiredo', 'diogo.figueiredo@gmail.com', '$2y$10$abcdefghijklmnopqrstuv', '963000004', 'Rua Serpa Pinto 55, Santarém', NULL, NULL, '2026-02-14 14:00:00', 1),
(27, 'Teste Carrinho', 'teste_carrinho_1782914089@example.com', '$2y$10$tlc7YEHFsGbDuOlROKufuen05aZ3NUH6xz1G5.dIDvmDEy0JX/Wii', '912345678', NULL, NULL, NULL, '2026-07-01 13:54:49', 1),
(28, 'Teste Carrinho', 'teste_carrinho_1782914101@example.com', '$2y$10$cYYEjUeLNx9nDTTkidSLAezntBIWgpFa9PYCR/Iak8yCQPN20K6GO', '912345678', 'Rua de Santa Catarina 100, Porto', NULL, 'mb_way', '2026-07-01 13:55:01', 1),
(39, 'Bruno Jesus', 'bruno.jesus64@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '935094950', 'Rua do Sol 21, Vila Real', NULL, NULL, '2026-05-14 23:00:00', 1),
(40, 'Raquel Carvalho', 'raquel.carvalho20@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '962608295', 'Rua das Flores 173, Leiria', NULL, NULL, '2025-08-24 23:00:00', 1),
(41, 'Sandra Martins', 'sandra.martins40@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '923989541', 'Rua do Sol 100, Castelo Branco', NULL, NULL, '2026-05-06 23:00:00', 1),
(42, 'Sara Jesus', 'sara.jesus42@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '964349564', 'Rua Nova 130, Santarém', NULL, NULL, '2025-10-18 23:00:00', 1),
(43, 'Cátia Ribeiro', 'catia.ribeiro76@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '944751707', 'Rua Central 178, Leiria', NULL, NULL, '2025-06-12 23:00:00', 1),
(44, 'Raquel Pereira', 'raquel.pereira90@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '955661739', 'Rua Central 110, Portimão', NULL, NULL, '2025-09-13 23:00:00', 1),
(45, 'Vasco Teixeira', 'vasco.teixeira96@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '914395540', 'Rua Central 67, Faro', NULL, NULL, '2026-06-09 23:00:00', 1),
(46, 'Ricardo Gonçalves', 'ricardo.goncalves7@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '969351289', 'Rua Nova 62, Coimbra', NULL, NULL, '2026-02-24 00:00:00', 1),
(47, 'Miguel Marques', 'miguel.marques78@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '963150214', 'Rua Nova 159, Évora', NULL, NULL, '2025-10-24 23:00:00', 1),
(48, 'Maria Ribeiro', 'maria.ribeiro28@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '969698033', 'Rua Nova 129, Braga', NULL, NULL, '2026-02-17 00:00:00', 1),
(49, 'Inês Jesus', 'ines.jesus93@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '922943861', 'Rua do Sol 162, Évora', NULL, NULL, '2025-07-14 23:00:00', 1),
(50, 'Filipe Gonçalves', 'filipe.goncalves73@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '942969507', 'Rua Nova 122, Beja', NULL, NULL, '2026-01-13 00:00:00', 1),
(51, 'Teresa Carvalho', 'teresa.carvalho31@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '966249720', 'Rua das Flores 191, Vila Real', NULL, NULL, '2026-02-25 00:00:00', 1),
(52, 'Carla Gomes', 'carla.gomes73@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '951077079', 'Rua do Sol 47, Ponta Delgada', NULL, NULL, '2026-01-23 00:00:00', 1),
(53, 'Joana Lopes', 'joana.lopes27@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '958409806', 'Rua do Comércio 137, Viana do Castelo', NULL, NULL, '2026-06-20 23:00:00', 1),
(54, 'Marco Ribeiro', 'marco.ribeiro16@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '961522119', 'Rua do Sol 1, Leiria', NULL, NULL, '2025-07-26 23:00:00', 1),
(55, 'Teresa Ferreira', 'teresa.ferreira49@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '931580896', 'Rua Nova 123, Funchal', NULL, NULL, '2026-03-31 23:00:00', 1),
(56, 'Marco Lopes', 'marco.lopes14@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '936887880', 'Rua Central 84, Setúbal', NULL, NULL, '2025-10-05 23:00:00', 1),
(57, 'Cláudia Jesus', 'claudia.jesus72@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '962651735', 'Rua do Comércio 103, Guimarães', NULL, NULL, '2026-06-16 23:00:00', 1),
(58, 'Filipe Carvalho', 'filipe.carvalho27@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '917658402', 'Rua do Comércio 147, Viseu', NULL, NULL, '2025-07-28 23:00:00', 1),
(59, 'André Ferreira', 'andre.ferreira36@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '919278846', 'Rua da Liberdade 26, Leiria', NULL, NULL, '2026-01-20 00:00:00', 1),
(60, 'Cátia Ferreira', 'catia.ferreira55@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '966935931', 'Rua da Liberdade 74, Santarém', NULL, NULL, '2025-06-10 23:00:00', 1),
(61, 'Vasco Alves', 'vasco.alves4@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '917294495', 'Rua do Comércio 60, Ponta Delgada', NULL, NULL, '2026-06-08 23:00:00', 1),
(62, 'Carla Fernandes', 'carla.fernandes69@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '939141340', 'Rua Central 23, Vila Real', NULL, NULL, '2025-11-26 00:00:00', 1),
(63, 'Marta Silva', 'marta.silva90@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '947020993', 'Rua da Liberdade 150, Leiria', NULL, NULL, '2026-02-08 00:00:00', 1),
(64, 'Helena Costa', 'helena.costa59@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '943194539', 'Rua das Flores 52, Lisboa', NULL, NULL, '2026-05-24 23:00:00', 1),
(65, 'Cátia Almeida', 'catia.almeida46@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '916682843', 'Rua das Flores 82, Beja', NULL, NULL, '2025-06-30 23:00:00', 1),
(66, 'Luís Ferreira', 'luis.ferreira58@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '963235000', 'Rua do Comércio 99, Guimarães', NULL, NULL, '2026-01-16 00:00:00', 1),
(67, 'Teresa Lopes', 'teresa.lopes2@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '932766600', 'Rua do Sol 152, Funchal', NULL, NULL, '2025-07-10 23:00:00', 1),
(68, 'Ana Costa', 'ana.costa28@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '933804538', 'Rua do Sol 128, Braga', NULL, NULL, '2025-07-17 23:00:00', 1),
(69, 'Patrícia Pereira', 'patricia.pereira30@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '947772272', 'Rua das Flores 65, Viseu', NULL, NULL, '2026-04-08 23:00:00', 1),
(70, 'Cláudia Jesus', 'claudia.jesus26@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '937028516', 'Rua das Flores 83, Portimão', NULL, NULL, '2026-05-16 23:00:00', 1),
(71, 'Pedro Almeida', 'pedro.almeida6@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '926099573', 'Rua das Flores 154, Funchal', NULL, NULL, '2026-05-05 23:00:00', 1),
(72, 'Duarte Costa', 'duarte.costa84@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '964346676', 'Rua do Comércio 78, Castelo Branco', NULL, NULL, '2026-03-25 00:00:00', 1),
(73, 'Joana Santos', 'joana.santos19@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '915131338', 'Rua Central 196, Portimão', NULL, NULL, '2025-12-03 00:00:00', 1),
(74, 'Teresa Carvalho', 'teresa.carvalho67@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '963770209', 'Rua das Flores 29, Setúbal', NULL, NULL, '2026-05-27 23:00:00', 1),
(75, 'Maria Santos', 'maria.santos95@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '911739899', 'Rua das Flores 97, Braga', NULL, NULL, '2025-12-02 00:00:00', 1),
(76, 'Vasco Rodrigues', 'vasco.rodrigues47@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '951928099', 'Rua do Sol 44, Lisboa', NULL, NULL, '2025-09-19 23:00:00', 1),
(77, 'Marco Marques', 'marco.marques89@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '912898099', 'Rua Nova 64, Braga', NULL, NULL, '2026-03-18 00:00:00', 1),
(78, 'Marco Ribeiro', 'marco.ribeiro9@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '955066954', 'Rua do Sol 112, Ponta Delgada', NULL, NULL, '2025-09-19 23:00:00', 1),
(79, 'Sandra Sousa', 'sandra.sousa37@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '941850850', 'Rua Central 38, Porto', NULL, NULL, '2025-10-22 23:00:00', 1),
(80, 'Miguel Almeida', 'miguel.almeida90@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '925252784', 'Rua da Liberdade 60, Beja', NULL, NULL, '2025-12-23 00:00:00', 1),
(81, 'Carla Ribeiro', 'carla.ribeiro22@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '942150074', 'Rua da Liberdade 85, Porto', NULL, NULL, '2025-12-05 00:00:00', 1),
(82, 'Ricardo Costa', 'ricardo.costa17@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '956884819', 'Rua das Flores 104, Braga', NULL, NULL, '2025-11-06 00:00:00', 1),
(83, 'Helena Marques', 'helena.marques92@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '952190023', 'Rua das Flores 179, Lisboa', NULL, NULL, '2025-06-05 23:00:00', 1),
(84, 'Inês Pinto', 'ines.pinto19@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '946842392', 'Rua do Comércio 120, Ponta Delgada', NULL, NULL, '2026-02-27 00:00:00', 1),
(85, 'Ricardo Silva', 'ricardo.silva18@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '942667253', 'Rua do Sol 82, Portimão', NULL, NULL, '2026-02-19 00:00:00', 1),
(86, 'Ricardo Gomes', 'ricardo.gomes84@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '937257357', 'Rua Central 92, Santarém', NULL, NULL, '2026-05-20 23:00:00', 1),
(87, 'Luís Teixeira', 'luis.teixeira5@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '938425872', 'Rua das Flores 159, Viseu', NULL, NULL, '2026-05-31 23:00:00', 1),
(88, 'Sara Sousa', 'sara.sousa98@sapo.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '955725333', 'Rua do Comércio 198, Ponta Delgada', NULL, NULL, '2025-10-13 23:00:00', 1),
(89, 'Raquel Pinto', 'raquel.pinto91@outlook.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '942719770', 'Rua Central 174, Aveiro', NULL, NULL, '2025-11-17 00:00:00', 1),
(90, 'Gonçalo Rodrigues', 'goncalo.rodrigues2@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '944571424', 'Rua Nova 159, Aveiro', NULL, NULL, '2025-08-27 23:00:00', 1),
(91, 'Gonçalo Pereira', 'goncalo.pereira22@gmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '941282416', 'Rua Nova 59, Viseu', NULL, NULL, '2025-08-03 23:00:00', 1),
(92, 'Cátia Silva', 'catia.silva46@live.com.pt', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '916577925', 'Rua da Liberdade 110, Bragança', NULL, NULL, '2025-09-08 23:00:00', 1),
(93, 'João Jesus', 'joao.jesus11@hotmail.com', '$2y$10$XOl1WowRS75xMOGOwb4S2.sdCLiBp62Kg6I99rhcUEu7tlx9rL.tO', '963750836', 'Rua da Liberdade 113, Guimarães', NULL, NULL, '2025-07-09 23:00:00', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`utilizador_id`);

--
-- Índices para tabela `avaliacao_pedido`
--
ALTER TABLE `avaliacao_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_avalpedido_consumidor` (`consumidor_id`),
  ADD KEY `fk_avalpedido_pedido` (`pedido_id`);

--
-- Índices para tabela `avaliacao_produto`
--
ALTER TABLE `avaliacao_produto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_avalproduto_consumidor` (`consumidor_id`),
  ADD KEY `fk_avalproduto_produto` (`produto_id`);

--
-- Índices para tabela `carrinho`
--
ALTER TABLE `carrinho`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_carrinho_consumidor` (`consumidor_id`);

--
-- Índices para tabela `carrinho_consumivel`
--
ALTER TABLE `carrinho_consumivel`
  ADD PRIMARY KEY (`carrinho_id`,`consumivel_id`),
  ADD KEY `fk_ccc_consumivel` (`consumivel_id`);

--
-- Índices para tabela `carrinho_peca`
--
ALTER TABLE `carrinho_peca`
  ADD PRIMARY KEY (`carrinho_id`,`peca_id`),
  ADD KEY `fk_ccp_peca` (`peca_id`);

--
-- Índices para tabela `carrinho_produto`
--
ALTER TABLE `carrinho_produto`
  ADD PRIMARY KEY (`carrinho_id`,`produto_id`),
  ADD KEY `fk_cp_produto` (`produto_id`);

--
-- Índices para tabela `cat`
--
ALTER TABLE `cat`
  ADD PRIMARY KEY (`utilizador_id`);

--
-- Índices para tabela `consumidor`
--
ALTER TABLE `consumidor`
  ADD PRIMARY KEY (`utilizador_id`);

--
-- Índices para tabela `consumivel`
--
ALTER TABLE `consumivel`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `consumivel_subscricao`
--
ALTER TABLE `consumivel_subscricao`
  ADD PRIMARY KEY (`subscricao_id`,`consumivel_id`),
  ADD KEY `idx_cs_consumivel` (`consumivel_id`);

--
-- Índices para tabela `conteudo_de_apoio_peca`
--
ALTER TABLE `conteudo_de_apoio_peca`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_capeca_peca` (`peca_id`);

--
-- Índices para tabela `conteudo_de_apoio_produto`
--
ALTER TABLE `conteudo_de_apoio_produto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cap_produto` (`produto_id`);

--
-- Índices para tabela `encomenda`
--
ALTER TABLE `encomenda`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_encomenda_consumidor` (`consumidor_id`),
  ADD KEY `fk_encomenda_loja` (`loja_id`),
  ADD KEY `fk_encomenda_metodo` (`metodo_id`),
  ADD KEY `idx_encomenda_estado` (`estado`);

--
-- Índices para tabela `encomenda_consumivel`
--
ALTER TABLE `encomenda_consumivel`
  ADD KEY `fk_ec_encomenda` (`encomenda_id`),
  ADD KEY `fk_ec_consumivel` (`consumivel_id`);

--
-- Índices para tabela `encomenda_peca`
--
ALTER TABLE `encomenda_peca`
  ADD PRIMARY KEY (`encomenda_id`,`peca_id`),
  ADD KEY `fk_epeca_peca` (`peca_id`);

--
-- Índices para tabela `encomenda_produto`
--
ALTER TABLE `encomenda_produto`
  ADD PRIMARY KEY (`encomenda_id`,`produto_id`),
  ADD KEY `fk_ep_produto` (`produto_id`);

--
-- Índices para tabela `extensao_disponivel`
--
ALTER TABLE `extensao_disponivel`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `extensao_garantia`
--
ALTER TABLE `extensao_garantia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_extgarantia_garantia` (`garantia_id`),
  ADD KEY `fk_extgarantia_extensao` (`extensao_disponivel_id`);

--
-- Índices para tabela `favorito`
--
ALTER TABLE `favorito`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_favorito` (`consumidor_id`,`tipo`,`item_id`);

--
-- Índices para tabela `garantia`
--
ALTER TABLE `garantia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_garantia_produto_unico` (`produto_unico_id`),
  ADD KEY `fk_garantia_consumidor` (`consumidor_id`);

--
-- Índices para tabela `loja`
--
ALTER TABLE `loja`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `metodo_de_pagamento`
--
ALTER TABLE `metodo_de_pagamento`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `metodo_pagamento_consumidor`
--
ALTER TABLE `metodo_pagamento_consumidor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mpc_consumidor` (`consumidor_id`),
  ADD KEY `fk_mpc_metodo` (`id_metodo_pagamento`);

--
-- Índices para tabela `notificacao`
--
ALTER TABLE `notificacao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notif_destinatario` (`utilizador_id`);

--
-- Índices para tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `encomenda_id` (`encomenda_id`),
  ADD KEY `fk_pagamento_metodo` (`metodo_id`);

--
-- Índices para tabela `peca`
--
ALTER TABLE `peca`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_peca_referencia` (`referencia`);

--
-- Índices para tabela `peca_compativel`
--
ALTER TABLE `peca_compativel`
  ADD PRIMARY KEY (`peca_original_id`,`peca_substituta_id`),
  ADD KEY `fk_pc_substituta` (`peca_substituta_id`);

--
-- Índices para tabela `peca_produto`
--
ALTER TABLE `peca_produto`
  ADD PRIMARY KEY (`peca_id`,`produto_id`),
  ADD KEY `fk_pp_produto` (`produto_id`);

--
-- Índices para tabela `pedido_de_assistencia`
--
ALTER TABLE `pedido_de_assistencia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pa_consumidor` (`consumidor_id`),
  ADD KEY `fk_pa_produto` (`produto_id`),
  ADD KEY `fk_pa_cat` (`cat_id`),
  ADD KEY `idx_pa_estado` (`estado`);

--
-- Índices para tabela `pedido_identificacao_peca`
--
ALTER TABLE `pedido_identificacao_peca`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pedido_peca_consumidor` (`consumidor_id`);

--
-- Índices para tabela `pergunta`
--
ALTER TABLE `pergunta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pergunta_consumidor` (`consumidor_id`);

--
-- Índices para tabela `permissao`
--
ALTER TABLE `permissao`
  ADD PRIMARY KEY (`codigo`);

--
-- Índices para tabela `produto`
--
ALTER TABLE `produto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_produto_referencia` (`referencia`),
  ADD KEY `idx_produto_modelo` (`modelo`),
  ADD KEY `idx_produto_categoria` (`categoria`);

--
-- Índices para tabela `produto_clique`
--
ALTER TABLE `produto_clique`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_produto_clique_produto` (`produto_id`),
  ADD KEY `idx_produto_clique_data` (`data_clique`);

--
-- Índices para tabela `produto_unico`
--
ALTER TABLE `produto_unico`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_produto_unico_serie` (`numero_de_serie`),
  ADD KEY `fk_pu_produto` (`produto_id`);

--
-- Índices para tabela `receita`
--
ALTER TABLE `receita`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_receita_slug` (`slug`);

--
-- Índices para tabela `responsavel_loja`
--
ALTER TABLE `responsavel_loja`
  ADD PRIMARY KEY (`utilizador_id`),
  ADD KEY `fk_resploja_loja` (`loja_id`);

--
-- Índices para tabela `servico_ao_domicilio`
--
ALTER TABLE `servico_ao_domicilio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sad_consumidor` (`consumidor_id`),
  ADD KEY `fk_sad_produto` (`produto_id`),
  ADD KEY `fk_sad_cat` (`cat_id`);

--
-- Índices para tabela `stock_peca`
--
ALTER TABLE `stock_peca`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_stockpeca_loja_peca` (`loja_id`,`peca_id`),
  ADD KEY `fk_stockpeca_peca` (`peca_id`);

--
-- Índices para tabela `stock_produto`
--
ALTER TABLE `stock_produto`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_stockproduto_loja_produto` (`loja_id`,`produto_id`),
  ADD KEY `fk_stockproduto_produto` (`produto_id`);

--
-- Índices para tabela `subscricao_de_consumiveis`
--
ALTER TABLE `subscricao_de_consumiveis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sub_consumidor` (`consumidor_id`);

--
-- Índices para tabela `sugestao`
--
ALTER TABLE `sugestao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sugestao_consumidor` (`consumidor_id`);

--
-- Índices para tabela `tipo_permissao`
--
ALTER TABLE `tipo_permissao`
  ADD PRIMARY KEY (`tipo_utilizador`,`permissao_codigo`),
  ADD KEY `fk_tipo_permissao_codigo` (`permissao_codigo`);

--
-- Índices para tabela `utilizador`
--
ALTER TABLE `utilizador`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `avaliacao_pedido`
--
ALTER TABLE `avaliacao_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT de tabela `avaliacao_produto`
--
ALTER TABLE `avaliacao_produto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT de tabela `carrinho`
--
ALTER TABLE `carrinho`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `consumivel`
--
ALTER TABLE `consumivel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `conteudo_de_apoio_peca`
--
ALTER TABLE `conteudo_de_apoio_peca`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `conteudo_de_apoio_produto`
--
ALTER TABLE `conteudo_de_apoio_produto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `encomenda`
--
ALTER TABLE `encomenda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=301;

--
-- AUTO_INCREMENT de tabela `extensao_disponivel`
--
ALTER TABLE `extensao_disponivel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `extensao_garantia`
--
ALTER TABLE `extensao_garantia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `favorito`
--
ALTER TABLE `favorito`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `garantia`
--
ALTER TABLE `garantia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de tabela `loja`
--
ALTER TABLE `loja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `metodo_de_pagamento`
--
ALTER TABLE `metodo_de_pagamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `metodo_pagamento_consumidor`
--
ALTER TABLE `metodo_pagamento_consumidor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `notificacao`
--
ALTER TABLE `notificacao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `pagamento`
--
ALTER TABLE `pagamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=301;

--
-- AUTO_INCREMENT de tabela `peca`
--
ALTER TABLE `peca`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `pedido_de_assistencia`
--
ALTER TABLE `pedido_de_assistencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT de tabela `pedido_identificacao_peca`
--
ALTER TABLE `pedido_identificacao_peca`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `pergunta`
--
ALTER TABLE `pergunta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `produto`
--
ALTER TABLE `produto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `produto_clique`
--
ALTER TABLE `produto_clique`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=449;

--
-- AUTO_INCREMENT de tabela `produto_unico`
--
ALTER TABLE `produto_unico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de tabela `receita`
--
ALTER TABLE `receita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `servico_ao_domicilio`
--
ALTER TABLE `servico_ao_domicilio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `stock_peca`
--
ALTER TABLE `stock_peca`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT de tabela `stock_produto`
--
ALTER TABLE `stock_produto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT de tabela `subscricao_de_consumiveis`
--
ALTER TABLE `subscricao_de_consumiveis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `sugestao`
--
ALTER TABLE `sugestao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `utilizador`
--
ALTER TABLE `utilizador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `administrador`
--
ALTER TABLE `administrador`
  ADD CONSTRAINT `fk_admin_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizador` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `avaliacao_pedido`
--
ALTER TABLE `avaliacao_pedido`
  ADD CONSTRAINT `fk_avalpedido_consumidor` FOREIGN KEY (`consumidor_id`) REFERENCES `consumidor` (`utilizador_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_avalpedido_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedido_de_assistencia` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `avaliacao_produto`
--
ALTER TABLE `avaliacao_produto`
  ADD CONSTRAINT `fk_avalproduto_consumidor` FOREIGN KEY (`consumidor_id`) REFERENCES `consumidor` (`utilizador_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_avalproduto_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `carrinho`
--
ALTER TABLE `carrinho`
  ADD CONSTRAINT `fk_carrinho_consumidor` FOREIGN KEY (`consumidor_id`) REFERENCES `consumidor` (`utilizador_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `carrinho_consumivel`
--
ALTER TABLE `carrinho_consumivel`
  ADD CONSTRAINT `fk_ccc_carrinho` FOREIGN KEY (`carrinho_id`) REFERENCES `carrinho` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ccc_consumivel` FOREIGN KEY (`consumivel_id`) REFERENCES `consumivel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `carrinho_peca`
--
ALTER TABLE `carrinho_peca`
  ADD CONSTRAINT `fk_ccp_carrinho` FOREIGN KEY (`carrinho_id`) REFERENCES `carrinho` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ccp_peca` FOREIGN KEY (`peca_id`) REFERENCES `peca` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `carrinho_produto`
--
ALTER TABLE `carrinho_produto`
  ADD CONSTRAINT `fk_cp_carrinho` FOREIGN KEY (`carrinho_id`) REFERENCES `carrinho` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cp_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `cat`
--
ALTER TABLE `cat`
  ADD CONSTRAINT `fk_cat_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizador` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `consumidor`
--
ALTER TABLE `consumidor`
  ADD CONSTRAINT `fk_consumidor_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizador` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `consumivel_subscricao`
--
ALTER TABLE `consumivel_subscricao`
  ADD CONSTRAINT `fk_cs_consumivel` FOREIGN KEY (`consumivel_id`) REFERENCES `consumivel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cs_subscricao` FOREIGN KEY (`subscricao_id`) REFERENCES `subscricao_de_consumiveis` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `conteudo_de_apoio_peca`
--
ALTER TABLE `conteudo_de_apoio_peca`
  ADD CONSTRAINT `fk_capeca_peca` FOREIGN KEY (`peca_id`) REFERENCES `peca` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `conteudo_de_apoio_produto`
--
ALTER TABLE `conteudo_de_apoio_produto`
  ADD CONSTRAINT `fk_cap_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `encomenda`
--
ALTER TABLE `encomenda`
  ADD CONSTRAINT `fk_encomenda_consumidor` FOREIGN KEY (`consumidor_id`) REFERENCES `consumidor` (`utilizador_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_encomenda_loja` FOREIGN KEY (`loja_id`) REFERENCES `loja` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_encomenda_metodo` FOREIGN KEY (`metodo_id`) REFERENCES `metodo_de_pagamento` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limitadores para a tabela `encomenda_consumivel`
--
ALTER TABLE `encomenda_consumivel`
  ADD CONSTRAINT `fk_ec_consumivel` FOREIGN KEY (`consumivel_id`) REFERENCES `consumivel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ec_encomenda` FOREIGN KEY (`encomenda_id`) REFERENCES `encomenda` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `encomenda_peca`
--
ALTER TABLE `encomenda_peca`
  ADD CONSTRAINT `fk_epeca_encomenda` FOREIGN KEY (`encomenda_id`) REFERENCES `encomenda` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_epeca_peca` FOREIGN KEY (`peca_id`) REFERENCES `peca` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `encomenda_produto`
--
ALTER TABLE `encomenda_produto`
  ADD CONSTRAINT `fk_ep_encomenda` FOREIGN KEY (`encomenda_id`) REFERENCES `encomenda` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ep_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `extensao_garantia`
--
ALTER TABLE `extensao_garantia`
  ADD CONSTRAINT `fk_extgarantia_extensao` FOREIGN KEY (`extensao_disponivel_id`) REFERENCES `extensao_disponivel` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_extgarantia_garantia` FOREIGN KEY (`garantia_id`) REFERENCES `garantia` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `garantia`
--
ALTER TABLE `garantia`
  ADD CONSTRAINT `fk_garantia_consumidor` FOREIGN KEY (`consumidor_id`) REFERENCES `consumidor` (`utilizador_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_garantia_produto_unico` FOREIGN KEY (`produto_unico_id`) REFERENCES `produto_unico` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `metodo_pagamento_consumidor`
--
ALTER TABLE `metodo_pagamento_consumidor`
  ADD CONSTRAINT `fk_mpc_consumidor` FOREIGN KEY (`consumidor_id`) REFERENCES `consumidor` (`utilizador_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mpc_metodo` FOREIGN KEY (`id_metodo_pagamento`) REFERENCES `metodo_de_pagamento` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `notificacao`
--
ALTER TABLE `notificacao`
  ADD CONSTRAINT `fk_notif_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizador` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD CONSTRAINT `fk_pagamento_encomenda` FOREIGN KEY (`encomenda_id`) REFERENCES `encomenda` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pagamento_metodo` FOREIGN KEY (`metodo_id`) REFERENCES `metodo_de_pagamento` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limitadores para a tabela `peca_compativel`
--
ALTER TABLE `peca_compativel`
  ADD CONSTRAINT `fk_pc_original` FOREIGN KEY (`peca_original_id`) REFERENCES `peca` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pc_substituta` FOREIGN KEY (`peca_substituta_id`) REFERENCES `peca` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `peca_produto`
--
ALTER TABLE `peca_produto`
  ADD CONSTRAINT `fk_pp_peca` FOREIGN KEY (`peca_id`) REFERENCES `peca` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pp_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `pedido_de_assistencia`
--
ALTER TABLE `pedido_de_assistencia`
  ADD CONSTRAINT `fk_pa_cat` FOREIGN KEY (`cat_id`) REFERENCES `cat` (`utilizador_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pa_consumidor` FOREIGN KEY (`consumidor_id`) REFERENCES `consumidor` (`utilizador_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pa_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limitadores para a tabela `pergunta`
--
ALTER TABLE `pergunta`
  ADD CONSTRAINT `fk_pergunta_utilizador` FOREIGN KEY (`consumidor_id`) REFERENCES `utilizador` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limitadores para a tabela `produto_unico`
--
ALTER TABLE `produto_unico`
  ADD CONSTRAINT `fk_pu_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `responsavel_loja`
--
ALTER TABLE `responsavel_loja`
  ADD CONSTRAINT `fk_resploja_loja` FOREIGN KEY (`loja_id`) REFERENCES `loja` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_resploja_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizador` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `servico_ao_domicilio`
--
ALTER TABLE `servico_ao_domicilio`
  ADD CONSTRAINT `fk_sad_cat` FOREIGN KEY (`cat_id`) REFERENCES `cat` (`utilizador_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sad_consumidor` FOREIGN KEY (`consumidor_id`) REFERENCES `consumidor` (`utilizador_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sad_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limitadores para a tabela `stock_peca`
--
ALTER TABLE `stock_peca`
  ADD CONSTRAINT `fk_stockpeca_loja` FOREIGN KEY (`loja_id`) REFERENCES `loja` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_stockpeca_peca` FOREIGN KEY (`peca_id`) REFERENCES `peca` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `stock_produto`
--
ALTER TABLE `stock_produto`
  ADD CONSTRAINT `fk_stockproduto_loja` FOREIGN KEY (`loja_id`) REFERENCES `loja` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_stockproduto_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `subscricao_de_consumiveis`
--
ALTER TABLE `subscricao_de_consumiveis`
  ADD CONSTRAINT `fk_sub_consumidor` FOREIGN KEY (`consumidor_id`) REFERENCES `consumidor` (`utilizador_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tipo_permissao`
--
ALTER TABLE `tipo_permissao`
  ADD CONSTRAINT `fk_tipo_permissao_codigo` FOREIGN KEY (`permissao_codigo`) REFERENCES `permissao` (`codigo`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
