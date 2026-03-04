-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Nov 2024 pada 13.59
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `brianara_cafe`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `tax_rate` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `menu` varchar(50) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `sweetness` varchar(20) DEFAULT NULL,
  `temperature` varchar(20) DEFAULT NULL,
  `dairy` varchar(20) DEFAULT NULL,
  `toppings` varchar(50) DEFAULT NULL,
  `note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `menu`, `size`, `sweetness`, `temperature`, `dairy`, `toppings`, `note`) VALUES
(19, 'Hazelnut Latte', 'Regular', 'Normal Sweet', 'Ice', 'None', 'None', 'KOSONG'),
(20, 'Mochaccino', 'Regular', 'Normal Sweet', 'Ice', 'None', 'None', 'KOSONG'),
(21, 'Mochaccino', 'Regular', 'Normal Sweet', 'Ice', 'None', 'None', 'KOSONG'),
(22, 'Mochaccino', 'Regular', 'Normal Sweet', 'Ice', 'None', 'None', 'KOSONG'),
(23, 'Mochaccino', 'Regular', 'Normal Sweet', 'Ice', 'None', 'None', 'KOSONG'),
(24, 'Americano', 'Regular', 'Normal Sweet', 'Ice', 'None', 'None', 'KOSONG'),
(25, 'Mochaccino', 'Regular', 'Normal Sweet', 'Ice', 'None', 'None', 'ha'),
(26, 'Mochaccino', 'Regular', 'Normal Sweet', 'Ice', 'None', 'None', 'KOSONG'),
(27, 'Mochaccino', 'Regular', 'Less Sweet', 'Ice', 'Oat Milk', 'None', 'asd');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_users` int(9) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_users`, `username`, `password`) VALUES
(111111113, 'nara', 'tampan');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_users`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_users` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111111114;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
