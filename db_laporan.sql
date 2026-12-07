-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Des 2026 pada 14.21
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
-- Database: `db_laporan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_laporan`
--

CREATE TABLE `tb_laporan` (
  `id_laporan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `pelapor` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_laporan`
--

INSERT INTO `tb_laporan` (`id_laporan`, `tanggal`, `kelas`, `kategori`, `judul`, `deskripsi`, `pelapor`, `status`) VALUES
(1234573, '2026-09-29', 'XI BR 3', 'Fasilitas', 'Kursi', 'Kursinya banyak yang keropos dan banyak  coretan dan banyak yang sudah tidak layak dipakai', 'Anita Hendrawan', 'Diproses'),
(1234575, '2026-10-26', 'XI RPL 2', 'Fasilitas', 'Hidup Jokowi', 'Hari ini tidak ada mbg saya akan lawan', 'Pejuang Mbg', 'Selesai'),
(1234576, '2024-04-04', 'XI BR 2', 'Fasilitas', 'saya ingin duit saya', 'Duit always dihati', 'Harta tahta duit', 'Selesai'),
(1234577, '2026-10-26', 'XI BR 3', 'Fasilitas', 'dia sangat cantik', 'aku terkesima', 'asep mamba', 'Diproses'),
(1234578, '2026-10-26', 'XI BR 3', 'Fasilitas', 'dia sangat TAMPAN', 'AKU TERKELEPEK LEPEK', 'asep MAMBO', 'Diproses'),
(1234579, '2026-10-02', 'XI RPL 2', 'Fasilitas', 'RAFA SUKA DANI', 'CRAZY', 'RAJIBULOH', 'Selesai'),
(1234580, '2026-10-02', 'XI RPL 5', 'Kebersihan', 'kilo', 'idk', 'rendi ganteng', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_laporan`
--
ALTER TABLE `tb_laporan`
  ADD PRIMARY KEY (`id_laporan`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_laporan`
--
ALTER TABLE `tb_laporan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1234581;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
