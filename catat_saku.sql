-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Des 2026 pada 07.37
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `catat_saku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `nominal` int(11) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `foto_struk` varchar(255) DEFAULT NULL,
  `dibuat` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengeluaran`
--

INSERT INTO `pengeluaran` (`id`, `user_id`, `tanggal`, `nominal`, `kategori`, `catatan`, `foto_struk`, `dibuat`) VALUES
(1, 2, '2026-12-11', 15000, 'Makan', 'Makan siang di kantin', NULL, '2026-12-11 20:34:19'),
(2, 2, '2026-12-11', 5000, 'Transport', 'Parkir kampus', NULL, '2026-12-11 20:34:19'),
(3, 3, '2026-12-11', 10000, 'Jajan', 'Jajan di sekolah', NULL, '2026-12-11 20:34:19'),
(4, 2, '2026-12-13', 13, 'Makanan', 'aku maem karo nasipadang', NULL, '2026-12-13 21:11:55'),
(5, 2, '2026-12-13', 20, 'Tagihan', 'paketan', NULL, '2026-12-13 21:12:35'),
(6, 2, '2026-12-13', 15000, 'Belanja', 'jajan', NULL, '2026-12-13 21:39:32'),
(7, 3, '2026-12-14', 13000, 'Transportasi', 'gojek', NULL, '2026-12-14 20:47:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('anak','orangtua') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `user`, `pass`, `role`) VALUES
(1, 'Bapak', 'orangtua1', '$2y$10$99gL8bj8vHrpr3ftqOAXdO1KIBUV6BhnZsMBYNK4pMueOzqmxnDwS', 'orangtua'),
(2, 'AZFA', 'anak1', '$2y$10$q3H2fF6s57i.d9ck56uC7eMB/ydj/pmdKB6tsNt57qr6bs5yhzuim', 'anak'),
(3, 'Adik 1', 'anak2', '$2y$10$q3H2fF6s57i.d9ck56uC7eMB/ydj/pmdKB6tsNt57qr6bs5yhzuim', 'anak'),
(4, 'Adik 2', 'anak3', '$2y$10$mvoZYqvucrWTs1hEYdMuye/SBpYkcYQzpwmsM6rdQKi.TSYhcKQue', 'anak'),
(6, 'Ibu', 'orangtua2', '$2y$10$dYG696vBKNhXcmsZm5UteeX6ugnA3E7EjjkgiYF2AVPV6CclfaY8.', 'orangtua');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tanggal` (`tanggal`),
  ADD KEY `fk_pengeluaran_user` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user` (`user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD CONSTRAINT `fk_pengeluaran_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
