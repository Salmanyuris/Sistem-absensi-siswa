-- Migrasi lanjutan untuk database absensi yang sudah memiliki tabel absen dan siswa.
-- Tambahkan snapshot kelas pada catatan kehadiran, lalu isi data lama dari tabel siswa.
-- Tabel activity_logs menyimpan jejak perubahan data oleh pengguna.

USE `absensi`;

ALTER TABLE `absen`
  MODIFY COLUMN `status_kehadiran`
    enum('Hadir','Terlambat','Izin','Sakit','Alpa') NOT NULL DEFAULT 'Hadir',
  ADD COLUMN `kelas` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT ''
    AFTER `nama`;

UPDATE `absen` AS a
LEFT JOIN `siswa` AS s ON s.`nis` = a.`nis`
SET a.`kelas` = COALESCE(s.`kelas`, '')
WHERE a.`kelas` = '';

CREATE TABLE IF NOT EXISTS `activity_logs` (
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
