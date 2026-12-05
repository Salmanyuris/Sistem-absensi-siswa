# Sistem Absensi Siswa

Sistem Absensi Siswa adalah aplikasi web untuk mencatat kehadiran, mengelola data siswa, dan membuat rekap kehadiran. Aplikasi dibangun dengan PHP, MySQL/MariaDB, dan Bootstrap 5.

## Gambaran Umum

Aplikasi ini mendukung pencatatan status hadir, izin, sakit, atau alpa, serta menyediakan dashboard ringkasan dan ekspor rekap dalam format CSV.

## Fitur

- Mencatat, melihat, mengubah, dan menghapus data absensi.
- Mencatat status kehadiran Hadir, Izin, Sakit, atau Alpa pada setiap absensi.
- Menelusuri daftar absensi dengan pagination agar riwayat panjang tetap ringan.
- Melihat ringkasan harian dan tren absensi tujuh hari terakhir pada dashboard.
- Merekap absensi berdasarkan rentang tanggal dan kelas, dengan jumlah catatan dan siswa tercatat.
- Memfilter rekap menurut status dan mengunduhnya sebagai CSV.
- Menambah, melihat detail dan riwayat kehadiran, mengubah, dan menghapus data siswa.
- Menyimpan kelas pada data siswa untuk mendukung filter rekap absensi.
- Mencari siswa berdasarkan NIS atau nama, memfilter jenis kelamin, mengurutkan, dan menelusuri data dengan pagination.
- Menampilkan informasi saat koneksi database bermasalah.

## Teknologi

- PHP dengan ekstensi MySQLi
- MySQL atau MariaDB
- Bootstrap 5 (tersedia di folder `assets/`)

## Persyaratan

- PHP 7.3 atau lebih baru dengan ekstensi `mysqli`. PHP CLI 8.2.12 tersedia di lingkungan pengembangan saat ini; versi minimum belum diuji langsung.
- MySQL atau MariaDB
- Web server lokal, seperti Laragon atau XAMPP. PHP built-in server juga dapat digunakan.

## Instalasi

1. Clone repository ke komputer Anda:

   ```bash
   git clone https://github.com/Salmanyuris/Sistem-absensi-siswa.git
   cd Sistem-absensi-siswa
   ```

2. Jalankan MySQL/MariaDB.

3. Buat database beserta tabel dengan mengimpor file [`absensi.sql`](./absensi.sql) melalui phpMyAdmin atau MySQL client. File ini membuat database `absensi`, tabel `siswa` dan `absen`, serta beberapa data contoh. Impor file satu kali untuk instalasi baru.
   Jika database sudah terpasang, jalankan [`migrasi-kelas-siswa.sql`](./migrasi-kelas-siswa.sql) satu kali bila migrasi kelas belum pernah diterapkan, lalu jalankan [`migrasi-status-kehadiran.sql`](./migrasi-status-kehadiran.sql) satu kali untuk menambahkan status absensi. Data absensi lama otomatis mendapat status `Hadir`.

4. Sesuaikan pengaturan koneksi di [`koneksi.php`](./koneksi.php) jika konfigurasi MySQL lokal Anda berbeda. Nilai bawaan:

   | Pengaturan | Nilai |
   | --- | --- |
   | Host | `localhost` |
   | User | `root` |
   | Password | kosong |
   | Database | `absensi` |

5. Buka aplikasi melalui web server. Contoh URL jika menggunakan Laragon:

   ```text
   http://localhost/Sistem-absensi-siswa/
   ```

### Menjalankan dengan PHP built-in server

Dari folder proyek, jalankan:

```bash
php -S 127.0.0.1:8089
```

Pastikan MySQL/MariaDB tetap berjalan, lalu buka `http://127.0.0.1:8089/`.

## Navigasi

- **Absensi** (`index.php?page=home`): mencatat dan mengelola kehadiran siswa.
- **Dashboard** (`index.php?page=dashboard`): menampilkan ringkasan dan tren kehadiran.
- **Data siswa** (`index.php?page=data`): melihat dan mengelola informasi siswa.
- **Rekap absensi** (`index.php?page=rekap`): menyaring catatan berdasarkan tanggal mulai, tanggal akhir, dan kelas.
- **Ekspor rekap** (`export-rekap.php`): mengunduh hasil filter rekap dalam format CSV.
- **Detail siswa** (`index.php?page=detail&id=<NIS>`): melihat identitas dan ringkasan catatan kehadiran.
- **Tambah siswa** (`index.php?page=tambah`): memasukkan data siswa baru.

## Catatan

- Konfigurasi bawaan menggunakan akun database lokal tanpa password. Gunakan kredensial yang aman untuk lingkungan selain pengembangan lokal.
- Aplikasi belum menyediakan autentikasi pengguna.
- Seluruh alur data siswa, absensi, dashboard, dan rekap menggunakan struktur MVC ringan di folder `app/` (`Models`, `Controllers`, dan `Views`). Berkas PHP di root dipertahankan sebagai adapter untuk menjaga URL lama.
