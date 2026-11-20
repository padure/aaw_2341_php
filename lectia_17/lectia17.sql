-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2026 at 08:33 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lectia17`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `make` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `year` int(11) NOT NULL,
  `color` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `make`, `model`, `year`, `color`, `price`, `created_at`, `updated_at`) VALUES
(1, 'Toyota', 'Corolla', 2020, 'White', 15000.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03'),
(2, 'BMW', '320d', 2019, 'Black', 22000.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03'),
(3, 'Mercedes-Benz', 'C-Class', 2021, 'Silver', 28000.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03'),
(4, 'Audi', 'A4', 2018, 'Blue', 19500.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03'),
(5, 'Volkswagen', 'Golf 7', 2017, 'Red', 12000.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03'),
(6, 'Ford', 'Focus', 2022, 'Gray', 18000.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03'),
(7, 'Honda', 'Civic', 2020, 'Black', 16500.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03'),
(8, 'Dacia', 'Duster', 2023, 'Orange', 21000.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03'),
(9, 'Hyundai', 'Tucson', 2021, 'White', 24000.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03'),
(10, 'Skoda', 'Octavia', 2019, 'Green', 17500.00, '2026-11-18 07:30:03', '2026-11-18 07:30:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
