-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 05/10/2025 às 01:24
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
-- Banco de dados: `uni9_flix`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `filmes`
--

CREATE TABLE `filmes` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `genero_id` int(11) DEFAULT NULL,
  `tipo` enum('filme','serie') NOT NULL,
  `capa_url` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `filmes`
--

INSERT INTO `filmes` (`id`, `titulo`, `genero_id`, `tipo`, `capa_url`, `video_url`) VALUES
(1, 'Anonimo', 1, 'filme', 'anonimo.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(2, 'Linha', 1, 'filme', 'linha.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(3, 'Missao', 1, 'filme', 'missao.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(4, 'Perseguido', 1, 'filme', 'perseguido.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(5, 'Sequestro', 1, 'filme', 'sequestro.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(6, 'Hora do Mal', 23, 'filme', 'horadomal.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(7, 'Invocacao', 23, 'filme', 'invocacao.jpg', 'https://diariodacidade.online/proximo-artigo-com-mais-de-800-palavras-por-favor/'),
(8, 'Malditos', 23, 'filme', 'malditos.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(9, 'Pantano', 23, 'filme', 'pantano.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(10, 'Zombies', 23, 'filme', 'zombies.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(11, 'Amanda', 5, 'filme', 'amanda.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(12, 'Amor', 5, 'filme', 'amor.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(13, 'Paris', 5, 'filme', 'paris.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(14, 'Setembro', 5, 'filme', 'setembro.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(15, 'Uma Comedia', 5, 'filme', 'umacomedia.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(16, 'Furia', 3, 'filme', 'furia.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(17, 'Missao Impossivel', 3, 'filme', 'missaoimpossivel.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(18, 'Quarteto', 3, 'filme', 'quarteto.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(19, 'Tropical', 3, 'filme', 'tropical.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette'),
(20, 'Unicornio', 3, 'filme', 'unicornio.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette');

-- --------------------------------------------------------

--
-- Estrutura para tabela `genero`
--

CREATE TABLE `genero` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `genero`
--

INSERT INTO `genero` (`id`, `nome`) VALUES
(1, 'Ação'),
(3, 'Aventura'),
(5, 'Comédia'),
(23, 'Terror');

-- --------------------------------------------------------

--
-- Estrutura para tabela `series`
--

CREATE TABLE `series` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `genero_id` int(11) DEFAULT NULL,
  `capa_url` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `temporadas` int(11) DEFAULT 1,
  `episodios` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `series`
--

INSERT INTO `series` (`id`, `titulo`, `genero_id`, `capa_url`, `video_url`, `temporadas`, `episodios`) VALUES
(1, 'Além', 3, 'alem.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette', 1, 10),
(2, 'Chefe', 5, 'chefe.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette', 1, 8),
(3, 'Dexter', 23, 'dexter.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette', 8, 96),
(4, 'Invasão', 1, 'invasao.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette', 2, 20),
(5, 'Pacificador', 1, 'pacificador.jpg', 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette', 1, 8);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `filmes`
--
ALTER TABLE `filmes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `genero_id` (`genero_id`);

--
-- Índices de tabela `genero`
--
ALTER TABLE `genero`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `series`
--
ALTER TABLE `series`
  ADD PRIMARY KEY (`id`),
  ADD KEY `genero_id` (`genero_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `filmes`
--
ALTER TABLE `filmes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `genero`
--
ALTER TABLE `genero`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de tabela `series`
--
ALTER TABLE `series`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `filmes`
--
ALTER TABLE `filmes`
  ADD CONSTRAINT `filmes_ibfk_1` FOREIGN KEY (`genero_id`) REFERENCES `genero` (`id`);

--
-- Restrições para tabelas `series`
--
ALTER TABLE `series`
  ADD CONSTRAINT `series_ibfk_1` FOREIGN KEY (`genero_id`) REFERENCES `genero` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
