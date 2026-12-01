-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gazdă: 127.0.0.1
-- Timp de generare: oct. 12, 2026 la 09:47 AM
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
-- Bază de date: `lectia10`
--

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `produse`
--

CREATE TABLE `produse` (
  `id` int(11) NOT NULL,
  `nume` varchar(100) NOT NULL,
  `pret` decimal(10,2) NOT NULL,
  `cantitate` int(11) NOT NULL,
  `categorie` varchar(50) NOT NULL,
  `producator` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Eliminarea datelor din tabel `produse`
--

INSERT INTO `produse` (`id`, `nume`, `pret`, `cantitate`, `categorie`, `producator`) VALUES
(1, 'Tableta X100', 3499.99, 25, 'Electronice', 'TechNova'),
(2, 'Mouse Logitech M185', 149.50, 30, 'Accesorii PC', 'Logitech'),
(3, 'Tastatura Redragon K552', 399.99, 12, 'Accesorii PC', 'Redragon'),
(4, 'Monitor Samsung 24 inch', 1899.00, 8, 'Electronice', 'Samsung'),
(5, 'Casti Sony WH-CH520', 799.90, 20, 'Audio', 'Sony'),
(6, 'Telefon Xiaomi Redmi Note 13', 4999.00, 10, 'Telefoane', 'Xiaomi'),
(7, 'Imprimanta HP DeskJet 2710', 1299.99, 5, 'Imprimante', 'HP'),
(8, 'Boxa JBL Go 3', 599.50, 18, 'Audio', 'JBL'),
(9, 'SSD Kingston 1TB', 1099.00, 25, 'Componente PC', 'Kingston'),
(11, 'Laptop Lenovo IdeaPad', 3299.99, 15, 'Electronice', 'Lenovo'),
(12, 'Tastatura HP', 578.00, 12, 'Electronice', 'HP');

--
-- Indexuri pentru tabele eliminate
--

--
-- Indexuri pentru tabele `produse`
--
ALTER TABLE `produse`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pentru tabele eliminate
--

--
-- AUTO_INCREMENT pentru tabele `produse`
--
ALTER TABLE `produse`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
