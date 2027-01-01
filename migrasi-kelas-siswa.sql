-- Tambahkan kolom kelas pada data siswa untuk mencatat kelas setiap siswa.
-- Jadikan pasangan NIS dan tanggal sebagai identitas unik catatan absensi.
-- Tambahkan kolom kelas pada data siswa dan jadikan pasangan NIS-tanggal unik pada absensi.
-- Jalankan hanya jika kolom kelas pada siswa belum ada dan tabel absen belum memakai primary key tersebut.

USE `absensi`;

ALTER TABLE `siswa`
  ADD COLUMN `kelas` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' AFTER `nama`;

ALTER TABLE `absen`
  DROP PRIMARY KEY,
  ADD PRIMARY KEY (`nis`, `tanggal`);
