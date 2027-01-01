-- Tambahkan nama tampil, peran, status akun, dan penanda wajib ganti kata sandi.
-- Peran membedakan admin/guru; status mengatur akses; index mempercepat filter peran dan status.
-- Isi nama tampil akun lama dari username agar tetap memiliki nama yang dapat ditampilkan.
-- Perluas akun agar mendukung nama tampil, peran, status persetujuan, dan ganti kata sandi wajib.
-- Akun lama diberi display_name dari username agar tetap memiliki nama yang dapat ditampilkan.

USE absensi;

ALTER TABLE admin_users
    ADD COLUMN display_name VARCHAR(80) NOT NULL DEFAULT '' AFTER username,
    ADD COLUMN role ENUM('admin', 'teacher') NOT NULL DEFAULT 'admin' AFTER password_hash,
    ADD COLUMN status ENUM('pending', 'active', 'disabled', 'rejected') NOT NULL DEFAULT 'active' AFTER role,
    ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER status,
    ADD KEY idx_admin_users_role_status (role, status);

UPDATE admin_users
SET display_name = username
WHERE display_name = '';
