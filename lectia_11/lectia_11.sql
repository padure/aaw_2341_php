-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gazdă: 127.0.0.1
-- Timp de generare: oct. 20, 2026 la 11:29 AM
-- Versiune server: 10.4.32-MariaDB
-- Versiune PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Bază de date: `lectia_11`
--

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `echipamente`
--

CREATE TABLE `echipamente` (
  `id` int(11) NOT NULL,
  `denumire` varchar(100) NOT NULL,
  `categorie` varchar(50) NOT NULL,
  `cantitate` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Eliminarea datelor din tabel `echipamente`
--

INSERT INTO `echipamente` (`id`, `denumire`, `categorie`, `cantitate`, `created_at`) VALUES
(1, 'Monitor HP 1024', 'Periferice', 5, '2026-10-19 07:15:05'),
(2, 'Telefon', 'Altele', 2, '2026-10-20 07:47:44'),
(3, 'Boxe', 'Periferice', 9, '2026-10-20 07:48:30');

--
-- Indexuri pentru tabele eliminate
--

--
-- Indexuri pentru tabele `echipamente`
--
ALTER TABLE `echipamente`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pentru tabele eliminate
--

--
-- AUTO_INCREMENT pentru tabele `echipamente`
--
ALTER TABLE `echipamente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
