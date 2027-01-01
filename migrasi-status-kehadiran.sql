-- Tambahkan status ke catatan absensi; data lama otomatis mendapat status Hadir.
-- Status yang dapat dipilih: Hadir, Izin, Sakit, dan Alpa.
-- Tambahkan status kehadiran pada catatan absensi yang sudah ada.
-- Nilai awal Hadir menjaga catatan lama tetap valid; status lain mencakup Izin, Sakit, dan Alpa.

USE `absensi`;

ALTER TABLE `absen`
  ADD COLUMN `status_kehadiran` enum('Hadir','Izin','Sakit','Alpa') NOT NULL DEFAULT 'Hadir'
  AFTER `jam_absen`;
