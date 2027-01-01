-- Tambahkan jabatan serta referensi nama/path foto profil yang dikelola aplikasi.
-- Kolom foto hanya menyimpan referensi berkas, bukan konten gambar.
-- Tambahkan jabatan dan referensi foto profil pada akun pengguna.
-- profile_photo menyimpan nama/path berkas yang dikelola aplikasi, bukan isi gambar.

USE absensi;

ALTER TABLE admin_users
    ADD COLUMN job_title VARCHAR(80) NOT NULL DEFAULT '' AFTER display_name,
    ADD COLUMN profile_photo VARCHAR(48) NULL AFTER job_title;
