# Sistem Absensi Siswa

Sistem Absensi Siswa adalah aplikasi web untuk mencatat kehadiran, mengelola data siswa, dan membuat rekap kehadiran. Aplikasi dibangun dengan PHP, MySQL/MariaDB, dan Tailwind CSS.

## Gambaran Umum

Aplikasi ini mendukung pencatatan status hadir, izin, sakit, atau alpa, serta menyediakan dashboard ringkasan dan ekspor rekap dalam format CSV.

## Fitur

- Mengelola data absensi melalui alur tambah, lihat, ubah, dan hapus.
- Mencatat status kehadiran: **Hadir**, **Izin**, **Sakit**, atau **Alpa**.
- Menampilkan ringkasan harian dan tren kehadiran tujuh hari terakhir.
- Memfilter dan merekap absensi berdasarkan rentang tanggal, kelas, serta status.
- Mengunduh hasil rekap dalam format CSV.
- Mengelola data siswa beserta kelas, riwayat kehadiran, dan informasi detail.
- Mencari siswa berdasarkan NIS atau nama dengan filter jenis kelamin.
- Mengurutkan dan membagi daftar siswa serta absensi ke dalam halaman.
- Menampilkan pesan yang informatif ketika koneksi database bermasalah.

## Teknologi

- **Bahasa:** PHP dengan ekstensi MySQLi
- **Database:** MySQL atau MariaDB
- **Antarmuka:** Tailwind CSS (stylesheet lokal, tanpa CDN)
- **Arsitektur:** MVC ringan dalam folder `app/`

## Persyaratan

- PHP 7.3 atau lebih baru beserta ekstensi `mysqli`
- MySQL atau MariaDB
- Web server lokal, seperti Laragon atau XAMPP
- PHP built-in server dapat digunakan sebagai alternatif
- Node.js dan npm hanya diperlukan jika ingin membangun ulang stylesheet Tailwind

## Instalasi

1. Clone repository ke komputer Anda:

   ```bash
   git clone https://github.com/Salmanyuris/Sistem-absensi-siswa.git
   cd Sistem-absensi-siswa
   ```

2. Jalankan MySQL/MariaDB.

3. Buat database beserta tabel dengan mengimpor file [`absensi.sql`](./absensi.sql) melalui phpMyAdmin atau MySQL client. File ini membuat database `absensi`, tabel `siswa` dan `absen`, serta beberapa data contoh. Impor file satu kali untuk instalasi baru.
   
   Untuk database yang sudah ada:
   - Jalankan [`migrasi-kelas-siswa.sql`](./migrasi-kelas-siswa.sql) sekali untuk menambah informasi kelas.
   - Jalankan [`migrasi-status-kehadiran.sql`](./migrasi-status-kehadiran.sql) sekali untuk menambahkan status kehadiran.
   
   Data absensi lama akan otomatis diberi status `Hadir`.

4. Sesuaikan pengaturan koneksi di [`koneksi.php`](./koneksi.php) jika konfigurasi MySQL lokal Anda berbeda. Nilai bawaan:

   | Pengaturan | Nilai |
   | --- | --- |
   | Host | `localhost` |
   | User | `root` |
   | Password | kosong |
   | Database | `absensi` |

5. Buka aplikasi melalui web server. Contoh URL untuk Laragon:

   ```text
   http://localhost/Sistem-absensi-siswa/
   ```

### Membangun ulang stylesheet

Jika mengubah class Tailwind pada template, jalankan perintah berikut dari folder proyek:

```bash
npm install
npm run build:css
```

Hasil CSS tersimpan di `assets/css/tailwind.css` dan sudah disertakan di repository; Node.js tidak diperlukan untuk menjalankan aplikasi.

### Menjalankan dengan PHP built-in server

Dari folder proyek, jalankan:

```bash
php -S 127.0.0.1:8089
```

Pastikan MySQL/MariaDB tetap berjalan, lalu buka `http://127.0.0.1:8089/`.

## Navigasi

| Halaman | URL | Fungsi |
| --- | --- | --- |
| Absensi | `index.php?page=home` | Mencatat dan mengelola kehadiran siswa |
| Dashboard | `index.php?page=dashboard` | Menampilkan ringkasan dan tren kehadiran |
| Data siswa | `index.php?page=data` | Melihat dan mengelola informasi siswa |
| Rekap | `index.php?page=rekap` | Memfilter catatan berdasarkan tanggal, kelas, dan status |
| Ekspor rekap | `export-rekap.php` | Mengunduh hasil filter rekap sebagai CSV |
| Detail siswa | `index.php?page=detail&id=<NIS>` | Melihat identitas dan riwayat kehadiran |
| Tambah siswa | `index.php?page=tambah` | Memasukkan data siswa baru |

## Struktur Proyek

```text
app/
  Controllers/  # Pengendali alur aplikasi
  Models/       # Akses dan logika data
  Views/        # Tampilan aplikasi
assets/         # Stylesheet Tailwind hasil build dan aset pendukung
absensi.sql     # Skema database dan data awal
index.php       # Titik masuk utama
koneksi.php     # Konfigurasi koneksi database
```

## Pemecahan Masalah

- **Koneksi database gagal:** Pastikan MySQL/MariaDB aktif dan nilai pada [`koneksi.php`](./koneksi.php) sesuai dengan konfigurasi lokal.
- **Tabel atau kolom tidak ditemukan:** Jalankan [`absensi.sql`](./absensi.sql) untuk instalasi baru atau jalankan file migrasi yang sesuai untuk database lama.
- **Halaman tidak dapat dibuka:** Pastikan folder proyek berada di document root Laragon/XAMPP atau jalankan server PHP dari folder proyek.

## Catatan

- Konfigurasi bawaan menggunakan akun database lokal tanpa password. Gunakan kredensial yang aman untuk lingkungan selain pengembangan lokal.
- Aplikasi belum menyediakan autentikasi pengguna.
- Seluruh alur data siswa, absensi, dashboard, dan rekap menggunakan struktur MVC ringan di folder `app/` (`Models`, `Controllers`, dan `Views`). Berkas PHP di root dipertahankan sebagai adapter untuk menjaga URL lama.
