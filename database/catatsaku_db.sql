-- CatatSaku: Sistem manajemen pengeluaran uang harian keluarga
-- Cara pakai: phpMyAdmin > tab Import > pilih file ini > Go

CREATE DATABASE IF NOT EXISTS `catatsaku_db`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `catatsaku_db`;

-- Tabel pengguna: anak (mencatat) dan orangtua (memantau)
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `user` varchar(50) NOT NULL UNIQUE,
  `pass` varchar(255) NOT NULL,
  `role` enum('anak','orangtua') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel pengeluaran: dicatat oleh anak, dilihat oleh orangtua
CREATE TABLE `pengeluaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `nominal` int NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `foto_struk` varchar(255) DEFAULT NULL,
  `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tanggal` (`tanggal`),
  CONSTRAINT `fk_pengeluaran_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal. Password disimpan sebagai hash bcrypt (cek dengan password_verify di PHP)
--   orangtua1 / orangtua123
--   anak1     / anak123
--   anak2     / anak123
INSERT INTO `users` (`nama`, `user`, `pass`, `role`) VALUES
('Orang Tua', 'orangtua1', '$2y$10$99gL8bj8vHrpr3ftqOAXdO1KIBUV6BhnZsMBYNK4pMueOzqmxnDwS', 'orangtua'),
('Ipann',     'anak1',     '$2y$10$q3H2fF6s57i.d9ck56uC7eMB/ydj/pmdKB6tsNt57qr6bs5yhzuim', 'anak'),
('Adik',      'anak2',     '$2y$10$q3H2fF6s57i.d9ck56uC7eMB/ydj/pmdKB6tsNt57qr6bs5yhzuim', 'anak');

-- Contoh data pengeluaran untuk uji coba
INSERT INTO `pengeluaran` (`user_id`, `tanggal`, `nominal`, `kategori`, `catatan`) VALUES
(2, CURDATE(), 15000, 'Makan',     'Makan siang di kantin'),
(2, CURDATE(), 5000,  'Transport', 'Parkir kampus'),
(3, CURDATE(), 10000, 'Jajan',     'Jajan di sekolah');
