-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Počítač: 127.0.0.1
-- Vytvořeno: Stř 10. zář 2025, 23:08
-- Verze serveru: 10.4.32-MariaDB
-- Verze PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Databáze: `spirek-ankety`
--

-- --------------------------------------------------------

--
-- Struktura tabulky `answer_votes`
--

CREATE TABLE `answer_votes` (
  `id` int(11) NOT NULL,
  `answer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vypisuji data pro tabulku `answer_votes`
--

INSERT INTO `answer_votes` (`id`, `answer_id`, `user_id`) VALUES
(2, 1, 3),
(1, 2, 2),
(6, 2, 4),
(3, 4, 2),
(4, 4, 3),
(5, 5, 4),
(7, 9, 4);

-- --------------------------------------------------------

--
-- Struktura tabulky `polls`
--

CREATE TABLE `polls` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `creator` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vypisuji data pro tabulku `polls`
--

INSERT INTO `polls` (`id`, `title`, `description`, `creator`) VALUES
(1, 'Je lepší škola, práce nebo nezaměstnání?', NULL, 2),
(2, 'Je tohle funkční?', 'Popisek je k hovnu.', 2),
(3, 'Koho volíte?', '', 4);

-- --------------------------------------------------------

--
-- Struktura tabulky `poll_answers`
--

CREATE TABLE `poll_answers` (
  `id` int(11) NOT NULL,
  `parent` int(11) NOT NULL,
  `answer` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vypisuji data pro tabulku `poll_answers`
--

INSERT INTO `poll_answers` (`id`, `parent`, `answer`) VALUES
(1, 1, 'Škola'),
(2, 1, 'Práce'),
(3, 1, 'Nezaměstnání'),
(4, 2, 'Ano'),
(5, 2, 'Ne'),
(6, 3, 'Spolu'),
(7, 3, 'ANO'),
(8, 3, 'SPD'),
(9, 3, 'Stačilo!'),
(10, 3, 'Motoristé sobě'),
(11, 3, 'Piráti');

-- --------------------------------------------------------

--
-- Struktura tabulky `poll_votes`
--

CREATE TABLE `poll_votes` (
  `id` int(11) NOT NULL,
  `poll_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vypisuji data pro tabulku `poll_votes`
--

INSERT INTO `poll_votes` (`id`, `poll_id`, `user_id`) VALUES
(1, 1, 2);

-- --------------------------------------------------------

--
-- Struktura tabulky `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(40) NOT NULL,
  `bio` varchar(255) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `session_token` char(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vypisuji data pro tabulku `users`
--

INSERT INTO `users` (`id`, `username`, `bio`, `profile_picture`, `email`, `password_hash`, `session_token`) VALUES
(2, 'wagic', 'Jsem z Roudného a mám rád hotdogy.', NULL, '', '$2y$10$hJSS7RAXhh6FeOWY42QY6.HsXOjufb8sv8Ip6QANJbNKhs65VSVCW', NULL),
(3, 'david', NULL, NULL, '', '$2y$10$sBQ41tICnfMHRZ4dNYYZhewaJDjEGYyttIbapjJezFDhe95Qlugbe', '54f167e4951a3247c1005609694d5db503b8476665848ce6f54ac66f74454af3'),
(4, 'AdamKujal', 'Jezdím na motorce.', NULL, '', '$2y$10$3iQL11HWlr0Fog5YHezcpeT2WLc4aG5hi8sF9AD9J6JMLgcaZDA6u', '0b2d48220b88b9cd210dcd888e049a4ff1f49f7b913c41c21aa6db84a3afed9f');

--
-- Indexy pro exportované tabulky
--

--
-- Indexy pro tabulku `answer_votes`
--
ALTER TABLE `answer_votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `answer_user_unique` (`answer_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexy pro tabulku `polls`
--
ALTER TABLE `polls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `creator` (`creator`);

--
-- Indexy pro tabulku `poll_answers`
--
ALTER TABLE `poll_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent` (`parent`);

--
-- Indexy pro tabulku `poll_votes`
--
ALTER TABLE `poll_votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `poll_user_unique` (`poll_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexy pro tabulku `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pro tabulky
--

--
-- AUTO_INCREMENT pro tabulku `answer_votes`
--
ALTER TABLE `answer_votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pro tabulku `polls`
--
ALTER TABLE `polls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pro tabulku `poll_answers`
--
ALTER TABLE `poll_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pro tabulku `poll_votes`
--
ALTER TABLE `poll_votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pro tabulku `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Omezení pro exportované tabulky
--

--
-- Omezení pro tabulku `answer_votes`
--
ALTER TABLE `answer_votes`
  ADD CONSTRAINT `answer_votes_ibfk_1` FOREIGN KEY (`answer_id`) REFERENCES `poll_answers` (`id`),
  ADD CONSTRAINT `answer_votes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Omezení pro tabulku `polls`
--
ALTER TABLE `polls`
  ADD CONSTRAINT `polls_ibfk_1` FOREIGN KEY (`creator`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Omezení pro tabulku `poll_answers`
--
ALTER TABLE `poll_answers`
  ADD CONSTRAINT `poll_answers_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `polls` (`id`) ON DELETE CASCADE;

--
-- Omezení pro tabulku `poll_votes`
--
ALTER TABLE `poll_votes`
  ADD CONSTRAINT `poll_votes_ibfk_1` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `poll_votes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
