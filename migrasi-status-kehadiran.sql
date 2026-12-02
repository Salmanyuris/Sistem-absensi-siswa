USE `absensi`;

ALTER TABLE `absen`
  ADD COLUMN `status_kehadiran` enum('Hadir','Izin','Sakit','Alpa') NOT NULL DEFAULT 'Hadir'
  AFTER `jam_absen`;
