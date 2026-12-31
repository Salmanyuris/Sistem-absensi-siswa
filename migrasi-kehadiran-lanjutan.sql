-- Memilih database absensi yang akan digunakan.
USE `absensi`;


-- Mengubah struktur tabel absen.
ALTER TABLE `absen`

  -- Mengatur pilihan status kehadiran siswa.
  -- Status yang tersedia: Hadir, Terlambat, Izin, Sakit, dan Alpa.
  -- NOT NULL berarti wajib diisi, sedangkan DEFAULT 'Hadir'
  -- menjadikan Hadir sebagai status otomatis jika tidak ditentukan.
  MODIFY COLUMN `status_kehadiran`
    enum('Hadir','Terlambat','Izin','Sakit','Alpa') NOT NULL DEFAULT 'Hadir',

  -- Menambahkan kolom kelas untuk menyimpan kelas siswa
  -- pada saat absensi dicatat.
  -- VARCHAR(30) berarti maksimal 30 karakter.
  -- Nilai awal berupa teks kosong dan kolom ditempatkan setelah nama.
  ADD COLUMN `kelas` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT ''
    AFTER `nama`;


-- Mengisi kolom kelas pada data absensi lama yang masih kosong.
-- Data kelas diambil dari tabel siswa berdasarkan kecocokan NIS.
UPDATE `absen` AS a

  -- Menghubungkan tabel absen dengan tabel siswa
  -- menggunakan NIS sebagai acuan pencocokan data.
  LEFT JOIN `siswa` AS s ON s.`nis` = a.`nis`

-- Mengambil nilai kelas dari tabel siswa.
-- COALESCE digunakan untuk mengisi teks kosong jika kelas bernilai NULL.
SET a.`kelas` = COALESCE(s.`kelas`, '')

-- Pembaruan hanya dilakukan pada data absensi
-- yang kolom kelasnya masih kosong.
WHERE a.`kelas` = '';


-- Membuat tabel activity_logs jika tabel belum tersedia.
-- Tabel ini digunakan untuk menyimpan riwayat aktivitas pengguna
-- terhadap data absensi maupun data siswa.
CREATE TABLE IF NOT EXISTS `activity_logs` (

  -- ID unik setiap aktivitas yang bertambah secara otomatis.
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,

  -- Menyimpan ID pengguna yang melakukan aktivitas.
  -- Boleh NULL jika ID pengguna tidak tersedia.
  `actor_id` int unsigned DEFAULT NULL,

  -- Menyimpan nama pengguna yang melakukan aktivitas.
  `actor_name` varchar(80) NOT NULL,

  -- Menentukan jenis aktivitas yang dilakukan:
  -- create = menambahkan data,
  -- update = mengubah data,
  -- delete = menghapus data.
  `action` enum('create','update','delete') NOT NULL,

  -- Menentukan jenis data yang mengalami perubahan:
  -- attendance = data absensi,
  -- student = data siswa.
  `entity_type` enum('attendance','student') NOT NULL,

  -- Menyimpan ID atau identitas data yang mengalami perubahan.
  `entity_id` varchar(80) NOT NULL,

  -- Menyimpan deskripsi singkat mengenai aktivitas pengguna.
  `description` varchar(120) NOT NULL,

  -- Menyimpan waktu aktivitas dilakukan secara otomatis
  -- menggunakan waktu saat data log dibuat.
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,

  -- Menjadikan kolom id sebagai primary key atau identitas unik.
  PRIMARY KEY (`id`),

  -- Membuat index untuk mempercepat pencarian aktivitas berdasarkan waktu.
  KEY `idx_activity_logs_created_at` (`created_at`),

  -- Membuat index gabungan untuk mempercepat pencarian
  -- berdasarkan jenis data dan ID data yang mengalami perubahan.
  KEY `idx_activity_logs_entity` (`entity_type`,`entity_id`)

-- Menggunakan InnoDB agar mendukung transaksi database.
-- utf8mb4 mendukung berbagai karakter Unicode.
-- utf8mb4_unicode_ci mengatur perbandingan teks berdasarkan Unicode.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;