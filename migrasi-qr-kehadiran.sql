-- Simpan hash PIN siswa dan waktu keluar pada catatan absensi.
-- Simpan sesi QR dalam bentuk hash token beserta waktu kedaluwarsanya.
-- Catat kegagalan PIN per kunci anonim dan waktu penguncian untuk pembatasan percobaan.
-- Simpan pengaturan absensi beserta pengguna dan waktu perubahan terakhir.
-- Aktifkan absensi mandiri melalui QR: PIN siswa, jam keluar, sesi QR, dan pengaturan.
-- Token QR disimpan sebagai hash dan memiliki waktu kedaluwarsa; percobaan PIN gagal dicatat untuk pembatasan akses.

USE `absensi`;

ALTER TABLE `siswa`
  ADD COLUMN `attendance_pin_hash` varchar(255) DEFAULT NULL AFTER `agama`;

ALTER TABLE `absen`
  ADD COLUMN `jam_keluar` time DEFAULT NULL AFTER `jam_absen`;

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

CREATE TABLE `attendance_pin_attempts` (
  `attempt_key` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `failed_attempts` smallint unsigned NOT NULL DEFAULT 0,
  `window_started_at` datetime NOT NULL,
  `locked_until` datetime DEFAULT NULL,
  PRIMARY KEY (`attempt_key`),
  KEY `idx_attendance_pin_attempts_window` (`window_started_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `attendance_settings` (
  `setting_key` varchar(40) NOT NULL,
  `setting_value` varchar(255) NOT NULL,
  `updated_by` int unsigned NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
