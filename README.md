# Sistem Absensi Siswa — RuangKelas

Aplikasi administrasi kehadiran sekolah untuk SMK Warna Dunia. Dibangun dengan PHP prosedural dan MySQLi tanpa framework, dengan antarmuka responsif berbasis Tailwind CSS hasil build lokal.

## Gambaran Umum

Aplikasi mencatat kehadiran harian, mengelola data siswa, menampilkan ringkasan dashboard, merekap kehadiran, dan menyediakan absensi mandiri melalui QR. Akses dibedakan menjadi akun **Superadmin** dan **Guru**, dengan alur persetujuan serta pengelolaan sesi login.

## Fitur Utama

- Dashboard harian dengan jumlah siswa, catatan hari ini, status kehadiran, dan tren tujuh hari.
- CRUD siswa beserta pencarian, filter jenis kelamin, pengurutan, dan pagination.
- Detail siswa dengan ringkasan serta riwayat kehadiran terbaru.
- CRUD absensi dengan jam masuk, jam keluar, tanggal, kelas snapshot, dan status.
- Status kehadiran: **Hadir**, **Terlambat**, **Izin**, **Sakit**, dan **Alpa**.
- Rekap absensi berdasarkan rentang tanggal, kelas, dan status.
- Ekspor rekap ke CSV dan PDF.
- QR absensi dinamis untuk check-in/check-out siswa menggunakan NIS dan PIN 6 digit.
- Pengaturan batas keterlambatan dan alamat aplikasi untuk perangkat siswa.
- Log aktivitas untuk perubahan siswa dan absensi.
- Login, logout, perubahan password, sesi kedaluwarsa, serta CSRF protection.
- Pendaftaran guru yang menunggu persetujuan Superadmin.
- Manajemen akun: peran, status, reset password sementara, aktivasi, dan penonaktifan.
- Profil pengguna dengan nama tampil, jabatan, dan foto profil JPG/PNG/WebP.
- Tampilan mobile menggunakan kartu tabel untuk menghindari tata letak horizontal yang tidak nyaman.

## Teknologi

- **Backend:** PHP 7.3+ dengan MySQLi dan session PHP.
- **Database:** MySQL 8 atau MariaDB.
- **PDF:** Dompdf melalui Composer.
- **QR:** BaconQrCode melalui Composer.
- **Frontend:** HTML, CSS, JavaScript, dan Tailwind CSS lokal.
- **Animasi:** Anime.js lokal.
- **Arsitektur:** MVC ringan pada `app/Controllers`, `app/Models`, dan `app/Views`.
- **Entrypoint:** Berkas PHP pada root dipertahankan sebagai adapter agar URL lama tetap bekerja.

## Persyaratan

- PHP 7.3 atau lebih baru.
- Ekstensi PHP `mysqli`, `fileinfo`, `dom`, dan `iconv`.
- Composer untuk Dompdf dan BaconQrCode.
- MySQL atau MariaDB aktif.
- Laragon, XAMPP, atau PHP built-in server.
- Node.js/npm hanya diperlukan saat membangun ulang Tailwind CSS.

## Instalasi

1. Clone repository ke komputer Anda:

   ```bash
   git clone https://github.com/Salmanyuris/Sistem-absensi-siswa.git
   cd Sistem-absensi-siswa
   ```

   Pasang dependensi PDF dan QR sebelum menjalankan aplikasi:

   ```bash
   composer install --no-interaction
   ```

   Folder `vendor/` dibuat oleh Composer dan tidak perlu dimasukkan ke repository.

2. Jalankan MySQL/MariaDB.

3. Buat database beserta tabel dengan mengimpor file [`absensi.sql`](./absensi.sql) melalui phpMyAdmin atau MySQL client. File ini membuat database `absensi`, tabel `siswa` dan `absen`, serta beberapa data contoh. Impor file satu kali untuk instalasi baru.
   
   Untuk database yang sudah ada:
   - Jalankan [`migrasi-kelas-siswa.sql`](./migrasi-kelas-siswa.sql) sekali untuk menambah informasi kelas.
   - Jalankan [`migrasi-status-kehadiran.sql`](./migrasi-status-kehadiran.sql) sekali untuk menambahkan status kehadiran.
   - Setelah kedua migrasi tersebut, jalankan [`migrasi-kehadiran-lanjutan.sql`](./migrasi-kehadiran-lanjutan.sql) sekali untuk menambahkan status terlambat, snapshot kelas absensi, dan tabel log aktivitas. Migrasi ini menyalin kelas siswa saat ini ke catatan absensi lama; jalankan hanya satu kali.
   
   Data absensi lama akan otomatis diberi status `Hadir`.

4. Pada database baru maupun yang sudah ada, jalankan [`migrasi-login.sql`](./migrasi-login.sql) sekali untuk membuat tabel administrator dan pembatasan percobaan login.

5. Jalankan [`migrasi-manajemen-akses.sql`](./migrasi-manajemen-akses.sql) sekali untuk menambahkan nama tampilan, peran, status persetujuan, dan penggantian sandi wajib pada akun. Migrasi ini mempertahankan akun administrator yang sudah ada.

6. Jalankan [`migrasi-pengaturan-profil.sql`](./migrasi-pengaturan-profil.sql) sekali untuk mengaktifkan penyimpanan jabatan dan foto profil.

7. Untuk database yang sudah ada, jalankan [`migrasi-qr-kehadiran.sql`](./migrasi-qr-kehadiran.sql) sekali untuk menambahkan PIN absensi, check-out, sesi QR, pembatasan percobaan PIN, dan pengaturan absensi. Skema baru dari `absensi.sql` sudah menyertakan tabel dan kolom tersebut. Jangan jalankan migrasi ini pada database baru.

8. Sesuaikan pengaturan koneksi di [`koneksi.php`](./koneksi.php) jika konfigurasi MySQL lokal Anda berbeda. Nilai bawaan:

   | Pengaturan | Nilai |
   | --- | --- |
   | Host | `localhost` |
   | User | `root` |
   | Password | kosong |
   | Database | `absensi` |

9. Buka aplikasi melalui web server. Contoh URL untuk Laragon:

   ```text
   http://localhost/Sistem-absensi-siswa/
   ```

10. Buka `setup-admin.php` dari komputer yang menjalankan web server. Buat nama, nama pengguna, dan kata sandi administrator pertama. Halaman setup hanya tersedia dari localhost dan terkunci setelah akun dibuat. Setelah administrator aktif, guru lain dapat mendaftar melalui `register.php`; aksesnya menunggu persetujuan di halaman Manajemen akses.

   Tidak ada akun atau kata sandi bawaan. Kata sandi disimpan menggunakan `password_hash`; gunakan HTTPS saat aplikasi diakses melalui jaringan.

### Pemulihan superadmin

Jika semua akun superadmin tidak dapat login, buat atau reset akun melalui terminal pada komputer server:

```bash
php tools/create-superadmin.php --username=nama_pengguna --name="Nama Tampilan"
```

Tool CLI akan membuat password sementara acak. Password tersebut hanya ditampilkan sekali dan harus diganti saat login pertama. Jangan menyimpan password sementara di source code atau Git.

Periksa daftar akun superadmin tanpa mengubah password:

```bash
php tools/check-superadmin.php
```

Tool `create-superadmin.php` dan `check-superadmin.php` hanya berjalan melalui CLI dan mengembalikan 404 jika dibuka lewat browser.

11. Untuk menggunakan absensi QR:
    - Dari **Data siswa**, atur PIN absensi enam digit untuk setiap siswa yang akan menggunakan fitur ini. PIN tidak ditampilkan kembali setelah disimpan.
    - Buka **QR absensi** sebagai administrator. Simpan alamat aplikasi yang dapat dijangkau HP dan, bila diperlukan, atur batas waktu mulai terlambat.
    - Untuk jaringan lokal, gunakan alamat IP komputer server yang bisa diakses HP melalui Wi-Fi yang sama. Alamat `localhost` atau `127.0.0.1` pada QR hanya menunjuk ke HP siswa sendiri, bukan komputer server.
    - QR aktif selama 90 detik dan diperbarui otomatis sebelum kedaluwarsa. Siswa pindai QR dengan kamera HP, masukkan NIS dan PIN, lalu pilih **Check-in** atau **Check-out**. Setelah berhasil, pindai kembali QR aktif untuk tindakan berikutnya.
    - Jangan bagikan PIN siswa. Untuk akses melalui internet, gunakan HTTPS dan batasi akses sesuai kebijakan sekolah.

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
php -S 0.0.0.0:8089
```

Pastikan MySQL/MariaDB tetap berjalan, lalu buka `http://127.0.0.1:8089/` pada komputer server. Agar HP dapat terhubung, gunakan alamat IPv4 komputer server pada jaringan lokal di pengaturan QR, pastikan HP memakai jaringan yang sama, dan izinkan koneksi pada firewall. Server bawaan PHP ini hanya untuk pengembangan lokal; jangan paparkan langsung ke internet.

## Navigasi

| Halaman | URL | Fungsi |
| --- | --- | --- |
| Login | `login.php` | Masuk sebagai administrator atau guru |
| Setup administrator | `setup-admin.php` | Membuat akun pertama sekali dari localhost |
| Pendaftaran guru | `register.php` | Mengirim pendaftaran yang menunggu persetujuan admin |
| Pengaturan profil | `index.php?page=profile` | Mengubah nama lengkap, jabatan, dan foto profil |
| Ubah kata sandi | `change-password.php` | Mengganti kata sandi akun yang sedang masuk |
| Manajemen akses | `index.php?page=access` | Menyetujui guru, mengatur peran, status, dan reset sandi |
| Absensi | `index.php?page=home` | Mencatat dan mengelola kehadiran siswa |
| QR absensi | `index.php?page=qr` | Menampilkan QR berganti otomatis dan mengatur alamat HP serta batas keterlambatan |
| Absensi mandiri siswa | `absen-mandiri.php?token=<token>` | Check-in atau check-out menggunakan NIS dan PIN dari HP |
| Dashboard | `index.php?page=dashboard` | Menampilkan ringkasan dan tren kehadiran |
| Data siswa | `index.php?page=data` | Melihat dan mengelola informasi siswa |
| Rekap | `index.php?page=rekap` | Memfilter catatan berdasarkan tanggal, kelas, dan status |
| Ekspor rekap | `export-rekap.php` | Mengunduh hasil filter rekap sebagai CSV |
| Ekspor PDF | `export-rekap-pdf.php` | Mengunduh hasil filter rekap sebagai PDF |
| Log aktivitas | `index.php?page=activity` | Melihat perubahan data siswa dan absensi (administrator) |
| Detail siswa | `index.php?page=detail&id=<NIS>` | Melihat identitas dan riwayat kehadiran |
| Tambah siswa | `index.php?page=tambah` | Memasukkan data siswa baru |

## Struktur Proyek

```text
app/
  Controllers/  # Pengendali alur aplikasi
  Models/       # Akses dan logika data
  Views/        # Tampilan aplikasi
assets/
  css/          # Stylesheet Tailwind hasil build
  images/       # Logo sekolah PNG transparan
  js/           # Interaksi antarmuka
  uploads/      # Foto profil yang diunggah pengguna
absensi.sql     # Skema database dan data awal
index.php       # Titik masuk utama
koneksi.php     # Konfigurasi koneksi database
```

## Pemecahan Masalah

- **Koneksi database gagal:** Pastikan MySQL/MariaDB aktif dan nilai pada [`koneksi.php`](./koneksi.php) sesuai dengan konfigurasi lokal.
- **Foto profil gagal disimpan:** Pastikan ekstensi PHP `fileinfo` aktif dan folder `assets/uploads/profiles` dapat ditulis oleh web server.
- **Login atau manajemen akun belum disiapkan:** Jalankan migrasi login, akses, dan profil sesuai urutan di bagian Instalasi, lalu buat akun administrator dari komputer server melalui `setup-admin.php`.
- **Guru lupa kata sandi:** Minta administrator meresetnya melalui Manajemen akses. Bagikan sandi sementara secara pribadi; pengguna wajib menggantinya saat masuk.
- **Tabel atau kolom tidak ditemukan:** Jalankan [`absensi.sql`](./absensi.sql) untuk instalasi baru atau jalankan file migrasi yang sesuai untuk database lama.
- **Ekspor PDF gagal:** Pastikan `composer install --no-interaction` sudah dijalankan dan ekstensi PHP `dom` aktif.
- **QR tidak dapat dibuka dari HP:** Pastikan alamat pada halaman QR memakai IP komputer/server yang bisa dijangkau HP, bukan `localhost`; periksa juga koneksi Wi-Fi dan firewall.
- **QR atau gambar QR gagal dibuat:** Jalankan `composer install --no-interaction` dan pastikan ekstensi PHP `iconv` aktif.
- **Siswa tidak dapat check-in:** Pastikan migrasi QR sudah diterapkan untuk database lama, PIN enam digit sudah diatur, dan QR belum kedaluwarsa.
- **Halaman tidak dapat dibuka:** Pastikan folder proyek berada di document root Laragon/XAMPP atau jalankan server PHP dari folder proyek.

## Catatan

- Konfigurasi bawaan menggunakan akun database lokal tanpa password. Gunakan kredensial yang aman untuk lingkungan selain pengembangan lokal.
- Sesi pengguna berakhir setelah 30 menit tidak aktif. Lima percobaan login yang gagal menahan percobaan berikutnya selama 15 menit.
- Seluruh alur data siswa, absensi, dashboard, dan rekap menggunakan struktur MVC ringan di folder `app/` (`Models`, `Controllers`, dan `Views`). Berkas PHP di root dipertahankan sebagai adapter untuk menjaga URL lama.
