-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql101.infinityfree.com
-- Tempo de geração: 05/03/2026 às 18:08
-- Versão do servidor: 11.4.10-MariaDB
-- Versão do PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `if0_41306932_pinterest`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `title`, `description`, `image_name`, `created_at`) VALUES
(10, 10, 'Red Dead Redemption 2', 'Red Dead Redemption 2 Ã© um jogo eletrÃ´nico de aÃ§Ã£o-aventura desenvolvido e publicado pela Rockstar Games. Ã‰ o terceiro tÃ­tulo da sÃ©rie Red Dead e uma prequela de Red Dead Redemption, tendo sido lanÃ§ado em outubro de 2018 para PlayStation 4 e Xbox One e em novembro de 2019 para Microsoft Windows e Google Stadia.', '69a7d243ca433.jpg', '2026-03-04 11:33:39'),
(11, 11, 'Elden Ring', 'Elden Ring Ã© um jogo eletrÃ´nico de RPG de aÃ§Ã£o em terceira pessoa, desenvolvido pela FromSoftware e publicado pela Bandai Namco Entertainment. O jogo Ã© um projeto colaborativo entre o diretor Hidetaka Miyazaki e o romancista de fantasia George R. R. Martin.', '69a89a5333e7e.jpg', '2026-03-04 20:47:15'),
(12, 12, 'GTA 6', 'Grand Theft Auto VI Ã© um futuro jogo eletrÃ´nico de aÃ§Ã£o e aventura desenvolvido pela Rockstar Studios e publicado pela Rockstar Games. SerÃ¡ o oitavo tÃ­tulo principal da franquia Grand Theft Auto, sendo o sucessor de Grand Theft Auto V e o dÃ©cimo sexto jogo eletrÃ´nico da sÃ©rie.', '69a8b39dd206a.jpeg', '2026-03-04 22:35:09'),
(14, 13, 'Tiscoberto', 'Alberto Dogao', '69a8d7a6bc4a7.jpeg', '2026-03-05 01:08:55'),
(15, 10, 'Watch Dogs', 'Watch Dogs (estilizado como WATCH_DOGS) Ã© uma sÃ©rie de jogos eletrÃ´nicos do gÃªnero aÃ§Ã£o e aventura, publicada pela Ubisoft e desenvolvida principalmente pelos estÃºdios Montreal e Toronto, utilizando o motor grÃ¡fico Disrupt.[1] O primeiro tÃ­tulo homÃ´nimo da sÃ©rie, Watch Dogs, foi lanÃ§ado em 2014, sendo seguido por duas sequÃªncias: Watch Dogs 2 (2016) e Watch Dogs: Legion (2020). A franquia tambÃ©m inclui diversos romances derivados, minissÃ©ries de histÃ³rias em quadrinhos e um futuro filme live-action ambientado no universo fictÃ­cio dos jogos.', '69a8d7dc66aad.jpg', '2026-03-05 01:09:48'),
(23, 13, 'Casa', 'Teste 2', '69a8f9f497f41.jpeg', '2026-03-05 03:35:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `nome`, `email`, `senha`) VALUES
(10, 'Matheus Tiburcio', 'matheus@dev.com', '123'),
(11, 'Administrador', 'admin@teste.com', '123'),
(12, 'Victor Hugo', 'victor.titon99999999@gmail.com', '123456789'),
(13, 'Debora Teste', 'deb_camargo@outlook.com', '102030');

--
-- Índices de tabelas apagadas
--

--
-- Índices de tabela `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_images_user` (`user_id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas apagadas
--

--
-- AUTO_INCREMENT de tabela `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restrições para dumps de tabelas
--

--
-- Restrições para tabelas `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_images_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
