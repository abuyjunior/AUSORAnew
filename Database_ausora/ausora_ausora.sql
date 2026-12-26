-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 26, 2026 at 09:06 AM
-- Server version: 10.11.14-MariaDB-0ubuntu0.24.04.1
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ausora_ausora`
--

-- --------------------------------------------------------

--
-- Table structure for table `aula`
--

CREATE TABLE `aula` (
  `id_aula` int(10) UNSIGNED NOT NULL,
  `nama_aula` varchar(80) NOT NULL,
  `kapasitas_maksimal` int(10) UNSIGNED NOT NULL,
  `jumlah_kursi` int(10) UNSIGNED NOT NULL,
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aula`
--

INSERT INTO `aula` (`id_aula`, `nama_aula`, `kapasitas_maksimal`, `jumlah_kursi`, `diperbarui_pada`) VALUES
(1, 'Aula 1', 150, 150, '2026-12-08 11:23:45');

-- --------------------------------------------------------

--
-- Table structure for table `catatan_kesiapan`
--

CREATE TABLE `catatan_kesiapan` (
  `id_catatan` int(10) UNSIGNED NOT NULL,
  `id_permohonan` int(10) UNSIGNED NOT NULL,
  `id_tu` int(10) UNSIGNED NOT NULL,
  `catatan` text NOT NULL,
  `jumlah_kursi_disiapkan` int(10) UNSIGNED NOT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_pendukung`
--

CREATE TABLE `dokumen_pendukung` (
  `id_dokumen` int(10) UNSIGNED NOT NULL,
  `id_permohonan` int(10) UNSIGNED NOT NULL,
  `nama_dokumen` varchar(255) NOT NULL,
  `lokasi_dokumen` varchar(255) NOT NULL,
  `tipe_dokumen` varchar(100) NOT NULL,
  `ukuran_dokumen` int(10) UNSIGNED NOT NULL,
  `diunggah_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `keputusan`
--

CREATE TABLE `keputusan` (
  `id_keputusan` int(10) UNSIGNED NOT NULL,
  `id_permohonan` int(10) UNSIGNED NOT NULL,
  `id_kepala_unit` int(10) UNSIGNED NOT NULL,
  `alasan_penolakan` text DEFAULT NULL,
  `waktu_keputusan` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(10) UNSIGNED NOT NULL,
  `ident` varchar(150) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `at_time` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int(10) UNSIGNED NOT NULL,
  `id_penerima` int(10) UNSIGNED NOT NULL,
  `id_permohonan` int(10) UNSIGNED NOT NULL,
  `jenis_notifikasi` enum('Permohonan_Baru','Diteruskan','Disetujui','Ditolak','Dibatalkan') NOT NULL,
  `kanal` enum('Aplikasi','Email') NOT NULL,
  `pesan` text NOT NULL,
  `status_baca` tinyint(1) NOT NULL DEFAULT 0,
  `status_kirim` enum('Terkirim','Gagal') NOT NULL DEFAULT 'Terkirim',
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otp_reset`
--

CREATE TABLE `otp_reset` (
  `id_otp` int(10) UNSIGNED NOT NULL,
  `id_pengguna` int(10) UNSIGNED DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `kode_hash` varchar(255) DEFAULT NULL,
  `ip` varchar(45) NOT NULL,
  `percobaan_salah` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `terpakai` tinyint(1) NOT NULL DEFAULT 0,
  `waktu_dibuat` int(10) UNSIGNED NOT NULL,
  `waktu_kedaluwarsa` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(10) UNSIGNED NOT NULL,
  `id_unit` int(10) UNSIGNED DEFAULT NULL,
  `nama_lengkap` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `kata_sandi_hash` varchar(255) NOT NULL,
  `peran` enum('Pemohon','TU','Kepala_Unit') NOT NULL,
  `status_akun` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `foto_profil` varchar(255) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `id_unit`, `nama_lengkap`, `email`, `kata_sandi_hash`, `peran`, `status_akun`, `foto_profil`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, NULL, 'Admin (TU)', 'aslsabo4+tu@gmail.com', '$2y$10$JSTlpp2K1oXs8L45RzcuDOttf46CGKE8INv4VRPUH2LJ6LBfoi3ly', 'TU', 'Aktif', NULL, '2026-11-13 14:38:47', '2026-12-24 13:06:07'),
(2, NULL, 'Admin (Kepala Unit)', 'syaasheilaagatha+kepalaunit@gmail.com', '$2y$10$7N5lqsZoIkE.xSVzU62d6OlK0/ULND7T3JvkBlnTcMPWGyeMsEAyK', 'Kepala_Unit', 'Aktif', NULL, '2026-11-13 14:38:47', '2026-12-24 14:41:35'),
(3, 1, 'Ahmad Fauzan', 'sheilasyahagatha+guru1@gmail.com', '$2y$10$XH.7WXaY43iH/6XvkA.ZIOZS5UOhPljSopWx0A5PztBcTeGr.6mrG', 'Pemohon', 'Aktif', NULL, '2026-12-17 16:45:24', '2026-12-24 13:06:08'),
(4, 2, 'Nina', 'agathasheilasyah77+guru2@gmail.com', '$2y$10$XpTuJKAAI9LGf9AFRG5lMO/Y7UaHwZm/IUoHRpyP9gqVzgoctqb.G', 'Pemohon', 'Aktif', NULL, '2026-12-17 16:46:25', '2026-12-24 13:06:08'),
(5, 4, 'Bintang', 'fatihn181+guru3@gmail.com', '$2y$10$VjvSESOXFE8UQzcIy8NP.ey99fE9VYkAlaf73zJeuMofWV2Jiy62i', 'Pemohon', 'Aktif', NULL, '2026-12-17 16:53:59', '2026-12-26 15:57:57'),
(6, 3, 'Silva', 'fatihnurhidayat13+guru4@gmail.com', '$2y$10$wx12.OBMRXEXX4Us6WlkBeuYwBkEONbbvvnrVWAfalhonpdiX3hHK', 'Pemohon', 'Aktif', NULL, '2026-12-17 17:02:32', '2026-12-26 16:00:15');

-- --------------------------------------------------------

--
-- Table structure for table `permohonan`
--

CREATE TABLE `permohonan` (
  `id_permohonan` int(10) UNSIGNED NOT NULL,
  `id_pemohon` int(10) UNSIGNED NOT NULL,
  `id_aula` int(10) UNSIGNED NOT NULL,
  `nama_kegiatan` varchar(200) NOT NULL,
  `tanggal_peminjaman` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `jumlah_peserta` int(10) UNSIGNED NOT NULL,
  `jumlah_kursi_diajukan` int(10) UNSIGNED NOT NULL,
  `status` enum('Menunggu','Diteruskan','Disetujui','Ditolak','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  `id_tu_penerus` int(10) UNSIGNED DEFAULT NULL,
  `waktu_diteruskan` datetime DEFAULT NULL,
  `waktu_dibatalkan` datetime DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `unit`
--

CREATE TABLE `unit` (
  `id_unit` int(10) UNSIGNED NOT NULL,
  `nama_unit` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unit`
--

INSERT INTO `unit` (`id_unit`, `nama_unit`) VALUES
(2, 'SD'),
(4, 'SMA'),
(3, 'SMP'),
(5, 'Tata Usaha'),
(1, 'TK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aula`
--
ALTER TABLE `aula`
  ADD PRIMARY KEY (`id_aula`),
  ADD UNIQUE KEY `uk_aula_nama` (`nama_aula`);

--
-- Indexes for table `catatan_kesiapan`
--
ALTER TABLE `catatan_kesiapan`
  ADD PRIMARY KEY (`id_catatan`),
  ADD UNIQUE KEY `uk_catatan_permohonan` (`id_permohonan`),
  ADD KEY `fk_catatan_tu` (`id_tu`);

--
-- Indexes for table `dokumen_pendukung`
--
ALTER TABLE `dokumen_pendukung`
  ADD PRIMARY KEY (`id_dokumen`),
  ADD UNIQUE KEY `uk_dokumen_permohonan` (`id_permohonan`);

--
-- Indexes for table `keputusan`
--
ALTER TABLE `keputusan`
  ADD PRIMARY KEY (`id_keputusan`),
  ADD UNIQUE KEY `uk_keputusan_permohonan` (`id_permohonan`),
  ADD KEY `fk_keputusan_kepala` (`id_kepala_unit`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_la_ip` (`ip`,`at_time`),
  ADD KEY `ix_la_ident` (`ident`,`at_time`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `ix_notifikasi_penerima` (`id_penerima`,`status_baca`),
  ADD KEY `ix_notifikasi_permohonan` (`id_permohonan`);

--
-- Indexes for table `otp_reset`
--
ALTER TABLE `otp_reset`
  ADD PRIMARY KEY (`id_otp`),
  ADD KEY `ix_otp_email` (`email`,`waktu_dibuat`),
  ADD KEY `ix_otp_ip` (`ip`,`waktu_dibuat`),
  ADD KEY `fk_otp_pengguna` (`id_pengguna`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `uk_pengguna_email` (`email`),
  ADD KEY `ix_pengguna_peran` (`peran`,`status_akun`),
  ADD KEY `fk_pengguna_unit` (`id_unit`);

--
-- Indexes for table `permohonan`
--
ALTER TABLE `permohonan`
  ADD PRIMARY KEY (`id_permohonan`),
  ADD KEY `ix_permohonan_jadwal` (`id_aula`,`tanggal_peminjaman`,`jam_mulai`,`jam_selesai`),
  ADD KEY `ix_permohonan_pemohon` (`id_pemohon`),
  ADD KEY `ix_permohonan_status` (`status`),
  ADD KEY `fk_permohonan_tu` (`id_tu_penerus`);

--
-- Indexes for table `unit`
--
ALTER TABLE `unit`
  ADD PRIMARY KEY (`id_unit`),
  ADD UNIQUE KEY `uk_unit_nama` (`nama_unit`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aula`
--
ALTER TABLE `aula`
  MODIFY `id_aula` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `catatan_kesiapan`
--
ALTER TABLE `catatan_kesiapan`
  MODIFY `id_catatan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dokumen_pendukung`
--
ALTER TABLE `dokumen_pendukung`
  MODIFY `id_dokumen` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `keputusan`
--
ALTER TABLE `keputusan`
  MODIFY `id_keputusan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otp_reset`
--
ALTER TABLE `otp_reset`
  MODIFY `id_otp` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `permohonan`
--
ALTER TABLE `permohonan`
  MODIFY `id_permohonan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `unit`
--
ALTER TABLE `unit`
  MODIFY `id_unit` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `catatan_kesiapan`
--
ALTER TABLE `catatan_kesiapan`
  ADD CONSTRAINT `fk_catatan_permohonan` FOREIGN KEY (`id_permohonan`) REFERENCES `permohonan` (`id_permohonan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_catatan_tu` FOREIGN KEY (`id_tu`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE;

--
-- Constraints for table `dokumen_pendukung`
--
ALTER TABLE `dokumen_pendukung`
  ADD CONSTRAINT `fk_dokumen_permohonan` FOREIGN KEY (`id_permohonan`) REFERENCES `permohonan` (`id_permohonan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `keputusan`
--
ALTER TABLE `keputusan`
  ADD CONSTRAINT `fk_keputusan_kepala` FOREIGN KEY (`id_kepala_unit`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_keputusan_permohonan` FOREIGN KEY (`id_permohonan`) REFERENCES `permohonan` (`id_permohonan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `fk_notifikasi_penerima` FOREIGN KEY (`id_penerima`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_notifikasi_permohonan` FOREIGN KEY (`id_permohonan`) REFERENCES `permohonan` (`id_permohonan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `otp_reset`
--
ALTER TABLE `otp_reset`
  ADD CONSTRAINT `fk_otp_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD CONSTRAINT `fk_pengguna_unit` FOREIGN KEY (`id_unit`) REFERENCES `unit` (`id_unit`) ON UPDATE CASCADE;

--
-- Constraints for table `permohonan`
--
ALTER TABLE `permohonan`
  ADD CONSTRAINT `fk_permohonan_aula` FOREIGN KEY (`id_aula`) REFERENCES `aula` (`id_aula`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_permohonan_pemohon` FOREIGN KEY (`id_pemohon`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_permohonan_tu` FOREIGN KEY (`id_tu_penerus`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
