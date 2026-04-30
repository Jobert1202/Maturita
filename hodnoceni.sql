-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Počítač: localhost:3306
-- Vytvořeno: Čtv 30. dub 2026, 12:52
-- Verze serveru: 5.7.24
-- Verze PHP: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Databáze: `maturita`
--

-- --------------------------------------------------------

--
-- Struktura tabulky `hodnoceni`
--

CREATE TABLE `hodnoceni` (
  `id` int(11) NOT NULL,
  `jmeno` varchar(100) COLLATE utf8mb4_czech_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_czech_ci DEFAULT NULL,
  `game` varchar(150) COLLATE utf8mb4_czech_ci DEFAULT NULL,
  `zprava` text COLLATE utf8mb4_czech_ci,
  `datum_vytvoreni` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

--
-- Vypisuji data pro tabulku `hodnoceni`
--

INSERT INTO `hodnoceni` (`id`, `jmeno`, `email`, `game`, `zprava`, `datum_vytvoreni`) VALUES
(1, 'Fikrle', 'fikrle@seznam.cz', 'CS 2 ', 'ahoj', '2026-04-30 08:18:35'),
(2, 'Fikrle', 'fikrle@seznam.cz', 'CS 2 ', 'kk', '2026-04-30 08:19:30'),
(3, 'Fikrle', 'fikrle@seznam.cz', 'CS 2 ', 'nn', '2026-04-30 08:30:01');

--
-- Indexy pro exportované tabulky
--

--
-- Indexy pro tabulku `hodnoceni`
--
ALTER TABLE `hodnoceni`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pro tabulky
--

--
-- AUTO_INCREMENT pro tabulku `hodnoceni`
--
ALTER TABLE `hodnoceni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
