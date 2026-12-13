-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Des 2026 pada 19.29
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `daunku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `jenis` enum('pemasukan','pengeluaran') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `id_user`, `nama_kategori`, `jenis`) VALUES
(1, NULL, 'Uang Saku', 'pemasukan'),
(2, NULL, 'Beasiswa', 'pemasukan'),
(3, NULL, 'Gaji', 'pemasukan'),
(6, NULL, 'Makanan & Minuman', 'pengeluaran'),
(7, NULL, 'Transportasi', 'pengeluaran'),
(8, NULL, 'Belanja', 'pengeluaran'),
(14, 1, 'keperluan kuliah', 'pengeluaran'),
(16, 2, 'kos', 'pengeluaran'),
(17, 2, 'nongki', 'pengeluaran'),
(18, 2, 'kado', 'pengeluaran'),
(19, 2, 'service hp', 'pengeluaran'),
(20, 2, 'iuran', 'pengeluaran'),
(21, 2, 'top up', 'pengeluaran'),
(22, 1, 'nongki', 'pengeluaran'),
(23, 2, 'teman bayar', 'pemasukan'),
(24, 2, 'jajan', 'pengeluaran'),
(25, 1, 'jajan', 'pengeluaran');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `jenis_transaksi` enum('pemasukan','pengeluaran') NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text NOT NULL,
  `nominal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_user`, `id_kategori`, `jenis_transaksi`, `tanggal`, `keterangan`, `nominal`) VALUES
(1, 1, 3, 'pemasukan', '2026-12-11', 'gaji bulan desember', 5000000.00),
(3, 1, 6, 'pengeluaran', '2026-12-11', 'makan malam', 80000.00),
(4, 1, 14, 'pengeluaran', '2026-12-11', 'isi binder, pen, pengaris', 18000.00),
(5, 2, 3, 'pemasukan', '2026-07-05', 'gaji bulan juli', 3000000.00),
(6, 2, 16, 'pengeluaran', '2026-07-10', 'kos juli', 450000.00),
(7, 2, 17, 'pengeluaran', '2026-12-11', 'kopken', 50000.00),
(8, 2, 7, 'pengeluaran', '2026-07-21', 'gojek', 15000.00),
(9, 2, 18, 'pengeluaran', '2026-07-30', 'kado teman', 52000.00),
(10, 2, 3, 'pemasukan', '2026-08-05', 'gaji agustus', 3000000.00),
(11, 2, 16, 'pengeluaran', '2026-08-10', 'kos agustus', 450000.00),
(12, 2, 17, 'pengeluaran', '2026-08-12', 'kopken', 35000.00),
(13, 2, 6, 'pengeluaran', '2026-08-15', 'makan siang', 32500.00),
(14, 2, 8, 'pengeluaran', '2026-08-17', 'belanja 17an', 24500.00),
(15, 2, 8, 'pengeluaran', '2026-08-21', 'me time', 250000.00),
(16, 2, 8, 'pengeluaran', '2026-08-27', 'co outfit', 210000.00),
(17, 2, 7, 'pengeluaran', '2026-09-02', 'bensin', 30000.00),
(18, 2, 17, 'pengeluaran', '2026-09-05', 'kopken', 27000.00),
(19, 2, 3, 'pemasukan', '2026-09-05', 'gaji september', 3000000.00),
(20, 2, 16, 'pengeluaran', '2026-09-10', 'kos september', 450000.00),
(21, 2, 8, 'pengeluaran', '2026-09-12', 'stok makan', 342000.00),
(22, 2, 18, 'pengeluaran', '2026-09-15', 'kado temen', 50000.00),
(23, 2, 17, 'pengeluaran', '2026-09-26', 'janji jiwa', 54000.00),
(24, 2, 19, 'pengeluaran', '2026-09-27', 'lcd', 350000.00),
(25, 2, 8, 'pengeluaran', '2026-10-03', 'co celana', 110000.00),
(26, 2, 3, 'pemasukan', '2026-10-05', 'gaji oktober', 3000000.00),
(27, 2, 18, 'pengeluaran', '2026-10-06', 'kado temen', 50000.00),
(28, 2, 20, 'pengeluaran', '2026-10-08', 'iuran kas', 15000.00),
(29, 2, 16, 'pengeluaran', '2026-10-10', 'kos oktober', 450000.00),
(30, 2, 17, 'pengeluaran', '2026-10-12', 'janji jiwa', 54000.00),
(31, 2, 17, 'pengeluaran', '2026-10-15', 'kopken', 30000.00),
(32, 2, 8, 'pengeluaran', '2026-10-31', 'me time', 268000.00),
(33, 2, 17, 'pengeluaran', '2026-11-05', 'kopken', 68000.00),
(34, 2, 3, 'pemasukan', '2026-11-05', 'gaji november', 3000000.00),
(35, 2, 16, 'pengeluaran', '2026-11-10', 'kos november', 450000.00),
(36, 2, 8, 'pengeluaran', '2026-11-14', 'me time', 186000.00),
(37, 2, 8, 'pengeluaran', '2026-11-21', 'co jaket', 175000.00),
(38, 2, 7, 'pengeluaran', '2026-11-30', 'gojek', 22000.00),
(39, 2, 3, 'pemasukan', '2026-12-05', 'gaji desember', 3000000.00),
(40, 2, 17, 'pengeluaran', '2026-12-08', 'kopken', 65000.00),
(41, 2, 16, 'pengeluaran', '2026-12-10', 'kos desember', 450000.00),
(42, 2, 17, 'pengeluaran', '2026-12-11', 'kopken', 22000.00),
(44, 2, 8, 'pengeluaran', '2026-12-12', 'jam tangan', 65000.00),
(45, 1, 22, 'pengeluaran', '2026-12-12', 'janji jiwa', 56000.00),
(46, 2, 23, 'pemasukan', '2026-12-13', 'teman bayar makan', 25000.00),
(47, 2, 24, 'pengeluaran', '2026-12-13', 'tahu kocek, cipak, cireng isi, basreng, es jeruk', 25000.00),
(48, 1, 25, 'pengeluaran', '2026-12-13', 'pisang keju, basreng', 20000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `umur` int(3) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `universitas` varchar(150) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `umur`, `jenis_kelamin`, `universitas`, `created_at`) VALUES
(1, 'Naswa Sabrina Irani', 'naswasani', '$2y$10$fEujdiPXMBWcF4jXXazIuuUJFuiB..dfnVbUVP7vWkKA06kmEDqdK', 20, 'Perempuan', 'Universitas Trunodjoyo Madura', '2026-12-11 12:52:38'),
(2, 'Ryan Revaldo', 'ryanrev', '$2y$10$IjgRFaoUC/hgYRUwKXib2uKOCZqBhktBOw/mUnfXGdu27FhStEQNe', 21, 'Laki-laki', 'Universitas WR Supratman', '2026-12-11 15:41:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD KEY `fk_kategori_user` (`id_user`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `fk_transaksi_user` (`id_user`),
  ADD KEY `fk_transaksi_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD CONSTRAINT `fk_kategori_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
