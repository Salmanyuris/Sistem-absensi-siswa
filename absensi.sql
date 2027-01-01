-- Skema awal dan data contoh untuk aplikasi RuangKelas.
-- Jalankan file ini saat membuat database baru; migrasi terpisah dipakai untuk instalasi lama.
-- Tabel absen menyimpan kehadiran per siswa per tanggal; tabel siswa menyimpan identitas utama.
-- Tabel activity_logs mencatat perubahan, sedangkan tabel attendance_* mendukung absensi QR dan PIN.

-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 27, 2023 at 06:16 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
CREATE DATABASE IF NOT EXISTS `absensi` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `absensi`;
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensi`
--

-- --------------------------------------------------------

--
-- Table structure for table `absen`
--

CREATE TABLE `absen` (
  `nis` int(11) NOT NULL,
  `nama` varchar(25) NOT NULL,
  `kelas` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `jam_absen` time NOT NULL,
  `jam_keluar` time DEFAULT NULL,
  `status_kehadiran` enum('Hadir','Terlambat','Izin','Sakit','Alpa') NOT NULL DEFAULT 'Hadir',
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `absen`
--

INSERT INTO `absen` (`nis`, `nama`, `kelas`, `jam_absen`, `status_kehadiran`, `tanggal`) VALUES
(2102093, 'fia sianatun  maula', '', '10:40:00', 'Hadir', '2023-05-27');

--
-- Activity audit trail
--

-- Catatan audit untuk merekam siapa melakukan perubahan pada data siswa atau absensi.
-- action berisi jenis operasi, entity_type/entity_id menunjuk data terkait, dan created_at mencatat waktunya.
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `actor_id` int unsigned DEFAULT NULL,
  `actor_name` varchar(80) NOT NULL,
  `action` enum('create','update','delete') NOT NULL,
  `entity_type` enum('attendance','student') NOT NULL,
  `entity_id` varchar(80) NOT NULL,
  `description` varchar(120) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_activity_logs_created_at` (`created_at`),
  KEY `idx_activity_logs_entity` (`entity_type`,`entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sesi QR untuk absensi mandiri; token disimpan sebagai hash dan berlaku sampai expires_at.
-- created_by menyimpan ID akun yang membuat sesi.
CREATE TABLE `attendance_qr_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `created_by` int unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_attendance_qr_sessions_token_hash` (`token_hash`),
  KEY `idx_attendance_qr_sessions_expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Penghitung kegagalan PIN untuk membatasi percobaan berulang.
-- attempt_key adalah identitas hash, window_started_at awal periode hitung, locked_until waktu buka blokir.
CREATE TABLE `attendance_pin_attempts` (
  `attempt_key` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `failed_attempts` smallint unsigned NOT NULL DEFAULT 0,
  `window_started_at` datetime NOT NULL,
  `locked_until` datetime DEFAULT NULL,
  PRIMARY KEY (`attempt_key`),
  KEY `idx_attendance_pin_attempts_window` (`window_started_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Konfigurasi absensi yang dapat disimpan sebagai pasangan kunci dan nilai.
-- updated_by mencatat akun pengubah; updated_at diperbarui otomatis saat nilai berubah.
CREATE TABLE `attendance_settings` (
  `setting_key` varchar(40) NOT NULL,
  `setting_value` varchar(255) NOT NULL,
  `updated_by` int unsigned NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

-- Data induk siswa; NIS menjadi identitas unik dan PIN absensi hanya disimpan dalam bentuk hash.
CREATE TABLE `siswa` (
  `nis` int(11) NOT NULL,
  `nama` varchar(25) NOT NULL,
  `kelas` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `alamat` varchar(25) NOT NULL,
  `jenis_kelamin` varchar(10) NOT NULL,
  `agama` varchar(25) NOT NULL,
  `attendance_pin_hash` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`nis`, `nama`, `kelas`, `alamat`, `jenis_kelamin`, `agama`) VALUES
(21098, 'ade nur arifianti', '', 'martoloyo', 'wanita', 'islam'),
(2102094, 'Alya Demo 01', 'X RPL 1', 'Jalan Contoh No. 1', 'wanita', 'islam'),
(2102095, 'Bima Demo 02', 'X RPL 1', 'Jalan Contoh No. 2', 'pria', 'islam'),
(2102096, 'Citra Demo 03', 'XI TKJ 1', 'Jalan Contoh No. 3', 'wanita', 'islam'),
(2102097, 'Damar Demo 04', 'XI TKJ 1', 'Jalan Contoh No. 4', 'pria', 'islam'),
(2102098, 'Elsa Demo 05', 'XII RPL 1', 'Jalan Contoh No. 5', 'wanita', 'islam');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absen`
--
-- Tetapkan pasangan NIS dan tanggal sebagai kunci unik agar tidak ada absensi ganda per hari.
ALTER TABLE `absen`
  ADD PRIMARY KEY (`nis`, `tanggal`);

--
-- Indexes for table `siswa`
--
-- NIS siswa dibuat otomatis bertambah untuk data baru.
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`nis`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `siswa`
--
-- NIS siswa dibuat otomatis bertambah untuk data baru.
ALTER TABLE `siswa`
  MODIFY `nis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2102099;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
