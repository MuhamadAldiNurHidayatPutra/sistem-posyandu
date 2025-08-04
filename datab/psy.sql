-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Feb 2025 pada 00.32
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
-- Database: `psy`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `balita`
--

CREATE TABLE `balita` (
  `id` int(11) NOT NULL,
  `nama_balita` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` char(1) DEFAULT NULL,
  `nama_orang_tua` varchar(100) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `nomor_kms` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `balita`
--

INSERT INTO `balita` (`id`, `nama_balita`, `tanggal_lahir`, `jenis_kelamin`, `nama_orang_tua`, `alamat`, `nomor_kms`) VALUES
(1, 'Anda Saputri', '2020-05-12', 'l', 'Budi Saputra', 'Jl. Merdeka No. 10, Jakarta', 'KMS001'),
(2, 'Siti Aisyah', '2019-08-25', 'P', 'Ahmad Fauzi', 'Jl. Mawar No. 5, Bandung', 'KMS002'),
(3, 'Rizky Ramadhan', '2021-02-14', 'L', 'Dewi Ramadhani', 'Jl. Melati No. 8, Surabaya', 'KMS003'),
(4, 'Nabila Zahra', '2020-11-30', 'P', 'Hendra Putra', 'Jl. Anggrek No. 12, Yogyakarta', 'KMS004'),
(5, 'Daffa Pratama', '2018-06-21', 'L', 'Siti Aminah', 'Jl. Kenanga No. 3, Semarang', 'KMS005'),
(6, 'popowi', '2025-02-13', 'l', 'suep', 'Jl.in dulu aja RT03 RW 05', '45534'),
(8, 'popowi', '2025-02-19', 'l', 'dadang', 'asdada', '45534'),
(9, 'popowi', '2025-02-12', 'l', 'dadang', 'asdada', '45534'),
(10, 'popowi', '2025-02-12', 'l', 'dadang', 'asdada', '45534'),
(11, 'tutung', '2025-02-12', 'l', 'dudung', 'asddas', '45534'),
(12, 'abimanyu', '2025-02-19', 'l', 'dudung', 'asddas', '45534'),
(13, 'popowi', '2025-02-19', 'l', 'suep', 'asdada', '2312312'),
(14, 'neneng', '2025-02-04', 'l', 'suep', 'asddas', '45534'),
(15, 'neneng', '2025-02-12', 'p', 'suep', 'sds', '2312312'),
(16, 'neneng', '2025-02-18', 'p', 'suep', 'asddas', '45534'),
(17, 'popowi', '2025-02-12', 'l', 'suep', 'asddas', '45534'),
(18, 'syahrian abimanyu', '2025-02-18', 'l', 'suep', 'asddas', '45534'),
(19, 'neneng', '2025-02-20', 'l', 'suep', 'asddas', '45534'),
(20, 'dadang', '2025-02-18', 'l', 'suep', 'asddas', '45534'),
(21, 'popowi', '2025-02-12', 'l', 'suep', 'asddas', '45534'),
(22, 'dadang', '2025-02-12', 'l', 'dadang', 'asddas', '45534'),
(23, 'neneng', '2025-02-12', 'l', 'suep', 'asddas', '45534'),
(24, 'tatang', '2025-02-12', 'l', 'dadang', 'Jl.in dulu aja RT03 RW 05', '45534'),
(25, 'dadang', '2025-02-11', 'l', 'dudung', 'asddas', '45534'),
(28, 'syah', '2025-02-03', 'p', 'awa', 'asddas', '12312'),
(29, 'popowi', '2025-02-12', 'l', 'dadang', 'Jl.in dulu aja RT03 RW 05', '45534'),
(30, 'popowi', '2025-02-12', 'l', 'dadang', 'Jl.in dulu aja RT03 RW 05', '45534'),
(31, 'popowi', '2025-02-12', 'l', 'dadang', 'asddas', '45534'),
(32, 'popowi', '2025-02-04', 'l', 'suep', 'sa', '2312312'),
(35, 'dadung', '2025-02-11', 'l', 'suep', 'asddas', '45534'),
(36, 'dasda', '2025-02-19', 'l', 'suep', 'asddas', '45534'),
(37, 'neneng', '2025-02-18', 'l', 'uwu', 'asddas', '45534');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokter`
--

CREATE TABLE `dokter` (
  `id` int(11) NOT NULL,
  `nama_dokter` varchar(100) DEFAULT NULL,
  `spesialisasi` varchar(100) DEFAULT NULL,
  `nomor_hp` varchar(15) DEFAULT NULL,
  `jadwal_konsultasi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dokter`
--

INSERT INTO `dokter` (`id`, `nama_dokter`, `spesialisasi`, `nomor_hp`, `jadwal_konsultasi`) VALUES
(1, 'Dr. Andi Wijaya', 'Anak', '081234567890', 'Senin & Kamis 09:00-12:00'),
(2, 'Dr. Siti Rahma', 'Gizi', '082345678901', 'Selasa & Jumat 10:00-13:00'),
(3, 'Dr. Budi Santoso', 'Anak', '083456789012', 'Rabu & Sabtu 08:00-11:00'),
(4, 'Dr. Indah Lestari', 'Kandungan', '084567890123', 'Senin & Rabu 13:00-16:00'),
(5, 'Dr. Rudi Hartono', 'Umum', '085678901234', 'Selasa & Kamis 14:00-17:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_posyandu`
--

CREATE TABLE `jadwal_posyandu` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `waktu` varchar(50) DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `kegiatan` varchar(100) DEFAULT NULL,
  `kader_bertugas` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_posyandu`
--

INSERT INTO `jadwal_posyandu` (`id`, `tanggal`, `waktu`, `lokasi`, `kegiatan`, `kader_bertugas`) VALUES
(4, '2025-02-18', '10.00 - 13.00', 'jl.wakanda', 'asdasda', 'dadamh'),
(5, '2025-02-20', '08.00 - 11.00', 'di pinggir jalan', 'imunisasi', 'wawan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kader_posyandu`
--

CREATE TABLE `kader_posyandu` (
  `id` int(11) NOT NULL,
  `nama_kader` varchar(100) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `nomor_hp` varchar(15) DEFAULT NULL,
  `tugas` varchar(100) DEFAULT NULL,
  `posyandu` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kader_posyandu`
--

INSERT INTO `kader_posyandu` (`id`, `nama_kader`, `nik`, `alamat`, `nomor_hp`, `tugas`, `posyandu`) VALUES
(28, 'wawan', '123214', 'asddas', '235234', 'peminbang', 40178),
(37, 'dsfg', '123214', 'asddas', '235234', 'peminbang', 40177),
(38, 'wawan', '123214', 'asddas', '235234', 'peminbang', 2134),
(39, 'dadamh', '123143', 'Jl.in dulu aja RT03 RW 05', '235234', 'pencatat', 40179),
(41, 'wawan', '123214', 'asddas', '235234', 'pencatat', 40186),
(43, 'wawan', '123214', 'asddas', '234533', 'peminbang', 40176),
(44, 'tata', '123214', 'asddas', '235234', 'pencatat', 234);

-- --------------------------------------------------------

--
-- Struktur dari tabel `konsultasi`
--

CREATE TABLE `konsultasi` (
  `id` int(11) NOT NULL,
  `tanggal_konsultasi` date DEFAULT NULL,
  `nama_balita` varchar(100) DEFAULT NULL,
  `nama_dokter` varchar(100) DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `saran_dokter` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `konsultasi`
--

INSERT INTO `konsultasi` (`id`, `tanggal_konsultasi`, `nama_balita`, `nama_dokter`, `keluhan`, `saran_dokter`) VALUES
(2, '2025-02-18', 'Siti Aisyah', 'Dr. Andi Wijaya', 'dssss', 'sdddddddd'),
(3, '2025-02-12', 'popowi', 'Dr. Siti Rahma', 'dsadas', 'asdsadas'),
(4, '2025-02-11', 'abimanyu', 'Dr. Siti Rahma', 'dfsf', 'dasfds'),
(5, '2025-02-12', 'syahrian abimanyu', 'Dr. Budi Santoso', 'sfdsda', 'asdas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeriksaan`
--

CREATE TABLE `pemeriksaan` (
  `id` int(11) NOT NULL,
  `tanggal_pemeriksaan` date DEFAULT NULL,
  `nama_balita` varchar(50) DEFAULT NULL,
  `umur` int(11) DEFAULT NULL,
  `berat_badan` decimal(5,2) DEFAULT NULL,
  `tinggi_badan` decimal(5,2) DEFAULT NULL,
  `lingkar_kepala` decimal(5,2) DEFAULT NULL,
  `status_gizi` varchar(50) DEFAULT NULL,
  `imunisasi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemeriksaan`
--

INSERT INTO `pemeriksaan` (`id`, `tanggal_pemeriksaan`, `nama_balita`, `umur`, `berat_badan`, `tinggi_badan`, `lingkar_kepala`, `status_gizi`, `imunisasi`) VALUES
(2, '2025-02-19', 'Andi Saputra', 12, 65.00, 176.00, 23.00, 'Gizi Kurang', 'Polio');

-- --------------------------------------------------------

--
-- Struktur dari tabel `posyandu`
--

CREATE TABLE `posyandu` (
  `kode_posyandu` int(50) NOT NULL,
  `nama_posyandu` varchar(50) DEFAULT NULL,
  `alamat_posyandu` varchar(255) DEFAULT NULL,
  `nama_ketua_posyandu` varchar(100) DEFAULT NULL,
  `nomor_telepon_posyandu` varchar(15) DEFAULT NULL,
  `wilayah_kerja` varchar(100) DEFAULT NULL,
  `jadwal_pelayanan` varchar(100) DEFAULT NULL,
  `jenis_layanan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `posyandu`
--

INSERT INTO `posyandu` (`kode_posyandu`, `nama_posyandu`, `alamat_posyandu`, `nama_ketua_posyandu`, `nomor_telepon_posyandu`, `wilayah_kerja`, `jadwal_pelayanan`, `jenis_layanan`) VALUES
(1, 'asd', 'asd', 'asd', '23', 'asdwe', 'asd', 'asd'),
(88, 'salep88', 'jl.wakanda', 'asd', '089833243223', 'cimahi', 'selasa, 08.00-15.00', 'sadasdas'),
(234, 'sdf', 'jl.wakanda', 'sdf', '089833243223', 'Arab Barat', 'selasa, 08.00-15.00', 'sdf'),
(555, 'ty', 'jl.wakanda', 'asd', '089833243223', 'Arab Barat', 'selasa, 08.00-15.00', 'sdfsfsd'),
(666, 'sata', 'jl.wakanda', 'wawan', '089833243223', 'cimahi', 'selasa, 08.00-15.00', 'asdadad'),
(998, 'asow', 'asda', 'asdas', '21312', 'asdas', 'sadasd', 'asdasda'),
(999, 'tre', 'jl.wakanda', 'qwerty', '089833243223', 'Arab Barat', 'selasa, 08.00-15.00', 'sadsada'),
(2134, 'lurd pos', 'jl.wakanda', 'wawan', '089833243223', 'Arab Barat', 'selasa, 08.00-15.00', 'asdasd'),
(4545, 'rt', 'rt', 'rara', '34353345', 'cimahi', 'selasa, 08.00-15.00', 'adasda'),
(7777, 'waw', 'jl.wakanda', 'qwerty', '089833243223', 'Arab Barat', 'selasa, 08.00-15.00', 'asdasda'),
(7890, 'yow', 'jl.wakanda', 'qwerty', '089833243223', 'Arab Barat', 'selasa, 08.00-15.00', 'asdasda'),
(9999, 'edankeun', 'jl.wakanda', 'qwerty', '089833243223', 'cimahi', 'selasa, 08.00-15.00', 'asdasda'),
(40000, 'wakwaw', 'jl.wakanda', 'Hendra Putri', '089833243223', 'cimahi', 'selasa, 08.00-15.00', 'asdasdas'),
(40170, 'lurd pos', 'Cimindi Gg karya 3', 'qwerty', '12321321', 'Arab Barat', 'selasa, 08.00-15.00', 'asdasda'),
(40176, 'kitabisa pos', 'Jl. Merdeka No. 10, Jakarta', 'Siti Aisyah', '081234567890', 'Jakarta Pusat', 'Senin & Kamis 08:00-12:00', 'Imunisasi, Pemeriksaan Balita, Konsultasi Gizi'),
(40177, 'yandupos', 'Jl. Mawar No. 5, Bandung', 'Budi Santoso', '082345678901', 'Bandung Selatan', 'Selasa & Jumat 09:00-13:00', 'Pemeriksaan Ibu Hamil, Konsultasi Gizi, Imunisasi'),
(40178, 'barudak posyandu', 'Jl. Melati No. 8, Surabaya', 'Dewi Ramadhani', '083456789012', 'Surabaya Timur', 'Rabu & Sabtu 08:00-11:00', 'Pengukuran Berat Badan, Konsultasi Dokter, Imunisasi'),
(40179, 'pos', 'Jl. Anggrek No. 12, Yogyakarta', 'Hendra Putrii', '084567890123', 'Yogyakarta Utara', 'Senin & Rabu 13:00-16:00', 'Pemeriksaan Ibu dan Anak, Konsultasi Gizi, Penyuluhan Kesehatan'),
(40186, 'lurd pos', 'jl.wakanda', 'Hendra Putri', '089833243223', 'Arab Barat', 'selasa, 08.00-15.00', 'sqdasda'),
(47654, 'rtrtr', 'jl.wakanda', 'Hendra Putra', '089833243223', 'cimahi', 'selasa, 08.00-15.00', 'safasdfsa'),
(324234, 'edankeun', 'jl.wakanda', 'asd', '089833243223', 'wakanda timur', 'dasdas', 'asdada');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kader','dokter') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(10, 'admin', '$2y$10$nTpF/nTWh0JV5tmik/v99e0.YWHQz2FF1JUzeH11FRAVC92vyoApu', 'admin'),
(11, 'dokter', '$2y$10$y0aSCH9USF9idFMEvAUTl.c/T8F6OLt8gEkfsGeJCKW0V1u3hEkh.', 'dokter'),
(12, 'kader', '$2y$10$dO4e4cO7r/GY58FhbII4hOdq8CFb6p8m9fiZcfNlwtrGUD.OuC9t6', 'kader');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `balita`
--
ALTER TABLE `balita`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jadwal_posyandu`
--
ALTER TABLE `jadwal_posyandu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kader_posyandu`
--
ALTER TABLE `kader_posyandu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posyandu` (`posyandu`);

--
-- Indeks untuk tabel `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_balita` (`nama_balita`);

--
-- Indeks untuk tabel `posyandu`
--
ALTER TABLE `posyandu`
  ADD PRIMARY KEY (`kode_posyandu`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `balita`
--
ALTER TABLE `balita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT untuk tabel `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `jadwal_posyandu`
--
ALTER TABLE `jadwal_posyandu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `kader_posyandu`
--
ALTER TABLE `kader_posyandu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT untuk tabel `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `posyandu`
--
ALTER TABLE `posyandu`
  MODIFY `kode_posyandu` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=401879;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
