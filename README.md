<div align="center">

# Sistem Absensi Siswa - RuangKelas

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=700&size=24&duration=3000&pause=900&color=38BDF8&center=true&vCenter=true&width=700&lines=Kelola+Absensi+Lebih+Cepat;Dashboard+Realtime+%26+Responsif;Absensi+Mandiri+dengan+QR;Aman%2C+Ringkas%2C+dan+Modern">
  <img alt="Animasi judul RuangKelas" src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=700&size=24&duration=3000&pause=900&color=2563EB&center=true&vCenter=true&width=700&lines=Kelola+Absensi+Lebih+Cepat;Dashboard+Realtime+%26+Responsif;Absensi+Mandiri+dengan+QR;Aman%2C+Ringkas%2C+dan+Modern">
</picture>

[![PHP](https://img.shields.io/badge/PHP-7.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Status](https://img.shields.io/badge/Status-Stable-22C55E?style=for-the-badge)](#)

**Aplikasi administrasi kehadiran sekolah untuk SMK Warna Dunia**

<img src="https://capsule-render.vercel.app/api?type=waving&height=120&section=header&color=0:2563EB,100:0EA5E9&text=RuangKelas&fontSize=38&fontColor=FFFFFF&animation=twinkling" alt="Banner RuangKelas" width="100%">

</div>

## Daftar Isi

- [Gambaran Umum](#gambaran-umum)
- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Mulai Cepat](#mulai-cepat)
- [Instalasi](#instalasi)
- [Navigasi](#navigasi)
- [Struktur Proyek](#struktur-proyek)
- [Pemecahan Masalah](#pemecahan-masalah)
- [Validasi dan Build](#validasi-dan-build)

<p align="center">
  <img src="https://readme-typing-svg.demolab.com?font=Fira+Code&size=16&duration=2400&pause=700&color=22C55E&center=true&vCenter=true&width=550&lines=Siap+digunakan+untuk+SMK+Warna+Dunia;Satu+dasbor.+Satu+database.+Semua+hadir." alt="Subtitle animasi">
</p>

## Gambaran Umum

Aplikasi mencatat kehadiran harian, mengelola data siswa, menampilkan ringkasan dashboard, merekap kehadiran, dan menyediakan absensi mandiri melalui QR. Akses dibedakan menjadi akun **Superadmin** dan **Guru**, dengan alur persetujuan serta pengelolaan sesi login.

<div align="center">

| Pencatatan | Pengelolaan | Pelaporan |
|:---:|:---:|:---:|
| QR dinamis dan absensi manual | Siswa, kelas, akun, dan profil | Dashboard, CSV, dan PDF |

</div>

```mermaid
flowchart LR
    S[("Siswa")] -->|NIS + PIN| Q["Halaman QR Mandiri"]
    G["Guru"] --> A["Kelola Absensi"]
    SA["Superadmin"] --> D["Dashboard & Manajemen"]
    Q --> API["Validasi Token + Sesi"]
    A --> DB[("Database MySQL")]
    D --> DB
    API --> DB
```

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

### Ringkasan Peran

| Kemampuan | Guru | Superadmin |
| --- | :---: | :---: |
| Melihat dashboard dan absensi | Ya | Ya |
| Mengelola siswa | Ya | Ya |
| Mengekspor rekap | Ya | Ya |
| Menyetujui dan mengelola akun | Tidak | Ya |
| Mengatur QR absensi | Tidak | Ya |
| Melihat log aktivitas | Tidak | Ya |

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

## Mulai Cepat

Untuk pengembangan lokal dengan Laragon:

```bash
composer install --no-interaction
npm install
npm run build:css
```

Kemudian impor `absensi.sql` melalui MySQL/MariaDB, pastikan kredensial pada `koneksi.php`, dan buka repositori melalui Virtual Host Laragon.

## Instalasi

### Instalasi baru

1. Clone repository:

   ```bash
   git clone https://github.com/Salmanyuris/Sistem-absensi-siswa.git
   cd Sistem-absensi-siswa
   ```

2. Pasang dependensi PHP:

   ```bash
   composer install --no-interaction
   ```

   Folder `vendor/` tidak perlu dikomit.

3. Jalankan MySQL/MariaDB.

4. Impor [`absensi.sql`](./absensi.sql) melalui phpMyAdmin atau MySQL client. File ini membuat database `absensi` beserta tabel dan data contoh yang dibutuhkan skema saat ini.

5. Sesuaikan [`koneksi.php`](./koneksi.php) bila kredensial database berbeda. Nilai bawaan:

   | Pengaturan | Nilai |
   | --- | --- |
   | Host | `localhost` |
   | User | `root` |
   | Password | kosong |
   | Database | `absensi` |

6. Jalankan aplikasi melalui Laragon, XAMPP, atau PHP built-in server.

### Upgrade database lama

Jangan mengimpor ulang `absensi.sql` ke database lama. Backup database terlebih dahulu, lalu jalankan migrasi yang belum pernah dijalankan dalam urutan berikut:

1. [`migrasi-kelas-siswa.sql`](./migrasi-kelas-siswa.sql)
2. [`migrasi-status-kehadiran.sql`](./migrasi-status-kehadiran.sql)
3. [`migrasi-kehadiran-lanjutan.sql`](./migrasi-kehadiran-lanjutan.sql)
4. [`migrasi-login.sql`](./migrasi-login.sql)
5. [`migrasi-manajemen-akses.sql`](./migrasi-manajemen-akses.sql)
6. [`migrasi-pengaturan-profil.sql`](./migrasi-pengaturan-profil.sql)
7. [`migrasi-qr-kehadiran.sql`](./migrasi-qr-kehadiran.sql)

Migrasi tidak boleh dijalankan berulang pada kolom atau tabel yang sudah ada. Buat backup sebelum mengubah skema.

### Pemulihan superadmin

Buka `setup-admin.php` dari komputer server untuk membuat superadmin pertama. Halaman setup hanya tersedia dari localhost dan dikunci setelah akun superadmin dibuat.

Tidak ada username atau password bawaan. Password disimpan dengan `password_hash`.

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
    - Buka **QR absensi** sebagai Superadmin. Simpan alamat aplikasi yang dapat dijangkau HP dan, bila diperlukan, atur batas waktu mulai terlambat.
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

Pada Laragon, URL bawaan sesuai folder repositori, misalnya `http://localhost/absen_siswa/`.

## Navigasi

| Halaman | URL | Fungsi |
| --- | --- | --- |
| Login | `login.php` | Masuk sebagai Superadmin atau Guru |
| Setup superadmin | `setup-admin.php` | Membuat akun pertama sekali dari localhost |
| Pendaftaran guru | `register.php` | Mengirim pendaftaran yang menunggu persetujuan Superadmin |
| Pengaturan profil | `index.php?page=profile` | Mengubah nama lengkap, jabatan, dan foto profil |
| Ubah kata sandi | `change-password.php` | Mengganti kata sandi akun yang sedang masuk |
| Manajemen akses | `index.php?page=access` | Menyetujui guru, mengatur peran/status, dan reset sandi |
| Absensi | `index.php?page=home` | Mencatat dan mengelola kehadiran siswa |
| QR absensi | `index.php?page=qr` | Menampilkan QR berganti otomatis dan mengatur alamat HP serta batas keterlambatan |
| Absensi mandiri siswa | `absen-mandiri.php?token=<token>` | Check-in atau check-out menggunakan NIS dan PIN dari HP |
| Dashboard | `index.php?page=dashboard` | Menampilkan ringkasan dan tren kehadiran |
| Data siswa | `index.php?page=data` | Melihat dan mengelola informasi siswa |
| Rekap | `index.php?page=rekap` | Memfilter catatan berdasarkan tanggal, kelas, dan status |
| Ekspor rekap | `export-rekap.php` | Mengunduh hasil filter rekap sebagai CSV |
| Ekspor PDF | `export-rekap-pdf.php` | Mengunduh hasil filter rekap sebagai PDF |
| Log aktivitas | `index.php?page=activity` | Melihat perubahan data siswa dan absensi (Superadmin) |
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
tools/
  create-superadmin.php  # Pemulihan akun superadmin lewat CLI
  check-superadmin.php   # Pemeriksaan akun superadmin lewat CLI
absensi.sql     # Skema database dan data awal
index.php       # Titik masuk utama
koneksi.php     # Konfigurasi koneksi database
```

## Pemecahan Masalah

- **Koneksi database gagal:** Pastikan MySQL/MariaDB aktif dan nilai pada [`koneksi.php`](./koneksi.php) sesuai dengan konfigurasi lokal.
- **Foto profil gagal disimpan:** Pastikan ekstensi PHP `fileinfo` aktif dan folder `assets/uploads/profiles` dapat ditulis oleh web server.
- **Login atau manajemen akun belum disiapkan:** Jalankan migrasi login, akses, dan profil sesuai urutan instalasi, lalu buat superadmin dari `setup-admin.php` atau tool CLI.
- **Guru lupa kata sandi:** Minta Superadmin meresetnya melalui Manajemen akses. Bagikan sandi sementara secara pribadi; pengguna wajib menggantinya saat masuk.
- **Semua superadmin terkunci:** Jalankan `php tools/check-superadmin.php` untuk memeriksa akun, lalu `php tools/create-superadmin.php --username=nama --name="Nama"` untuk membuat/reset akun aktif.
- **Tabel atau kolom tidak ditemukan:** Jalankan [`absensi.sql`](./absensi.sql) untuk instalasi baru atau jalankan file migrasi yang sesuai untuk database lama.
- **Ekspor PDF gagal:** Pastikan `composer install --no-interaction` sudah dijalankan dan ekstensi PHP `dom` aktif.
- **QR tidak dapat dibuka dari HP:** Pastikan alamat pada halaman QR memakai IP komputer/server yang bisa dijangkau HP, bukan `localhost`; periksa juga koneksi Wi-Fi dan firewall.
- **QR atau gambar QR gagal dibuat:** Jalankan `composer install --no-interaction` dan pastikan ekstensi PHP `iconv` aktif.
- **Siswa tidak dapat check-in:** Pastikan migrasi QR sudah diterapkan untuk database lama, PIN enam digit sudah diatur, dan QR belum kedaluwarsa.
- **Halaman tidak dapat dibuka:** Pastikan folder proyek berada di document root Laragon/XAMPP atau jalankan server PHP dari folder proyek.

## Catatan

- Konfigurasi bawaan menggunakan akun database lokal tanpa password. Gunakan kredensial yang aman untuk lingkungan produksi atau jaringan publik.
- Sesi pengguna berakhir setelah 30 menit tidak aktif. Lima percobaan login yang gagal menahan percobaan berikutnya selama 15 menit.
- Password akun dan PIN siswa disimpan sebagai hash.
- Formulir perubahan data memerlukan CSRF token, dan query input pengguna menggunakan prepared statements.
- Gunakan HTTPS untuk jaringan bukan lokal. Jangan mengunggah password, password hash, foto pengguna, atau backup database ke repository.
- Berkas PHP di root merupakan adapter URL lama; perubahan logika utama berada di `app/`.

## Validasi dan Build

Periksa sintaks PHP:

```bash
php -l index.php
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Periksa JavaScript dan bangun ulang stylesheet:

```bash
npm run check:js
npm install
npm run build:css
```
