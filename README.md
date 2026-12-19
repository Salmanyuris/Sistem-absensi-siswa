::: {align="center"}
`<img src="https://capsule-render.vercel.app/api?type=waving&color=0:1D4ED8,50:38BDF8,100:93C5FD&height=210&section=header&text=RuangKelas&fontSize=54&fontColor=FFFFFF&animation=twinkling&fontAlignY=38&desc=Sistem%20Absensi%20Siswa%20%7C%20SMK%20Warna%20Dunia&descAlignY=60&descSize=18" width="100%" alt="Banner RuangKelas">`{=html}

`<img src="https://readme-typing-svg.demolab.com?font=Nunito&weight=800&size=22&duration=2800&pause=800&color=2563EB&center=true&vCenter=true&width=700&lines=Halo%2C+selamat+datang+di+RuangKelas!+%F0%9F%91%8B;Absensi+lebih+praktis%2C+kelas+lebih+tertata+%E2%9C%A8;Scan+QR%2C+catat+kehadiran%2C+selesai!+%F0%9F%93%B2;Semua+data+kehadiran+dalam+satu+tempat+%F0%9F%92%99" alt="Animasi teks RuangKelas">`{=html}

`<br>`{=html}

```{=html}
<p>
```
`<img src="https://img.shields.io/badge/PHP-7.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">`{=html}
`<img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">`{=html}
`<img src="https://img.shields.io/badge/Tailwind_CSS-38BDF8?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">`{=html}
`<img src="https://img.shields.io/badge/Architecture-MVC-0F766E?style=for-the-badge" alt="MVC">`{=html}
`<img src="https://img.shields.io/badge/Status-Stable-16A34A?style=for-the-badge" alt="Stable">`{=html}
```{=html}
</p>
```
### 🏫 Aplikasi administrasi kehadiran sekolah untuk SMK Warna Dunia

```{=html}
<p>
```
`<i>`{=html}Kelola kehadiran dengan lebih mudah, cepat, dan
terorganisasi.`</i>`{=html}
```{=html}
</p>
```
:::

------------------------------------------------------------------------

## 🧭 Daftar Isi

-   [✨ Tentang RuangKelas](#-tentang-ruangkelas)
-   [🚀 Fitur Utama](#-fitur-utama)
-   [👥 Hak Akses Pengguna](#-hak-akses-pengguna)
-   [🧰 Teknologi](#-teknologi)
-   [📋 Persyaratan Sistem](#-persyaratan-sistem)
-   [⚡ Mulai Cepat](#-mulai-cepat)
-   [🛠️ Instalasi](#️-instalasi)
-   [📱 Panduan Absensi QR](#-panduan-absensi-qr)
-   [🗺️ Navigasi Aplikasi](#️-navigasi-aplikasi)
-   [📁 Struktur Proyek](#-struktur-proyek)
-   [🔐 Keamanan dan Catatan](#-keamanan-dan-catatan)
-   [🧯 Pemecahan Masalah](#-pemecahan-masalah)
-   [🧪 Validasi dan Build](#-validasi-dan-build)

------------------------------------------------------------------------

## ✨ Tentang RuangKelas

**RuangKelas** adalah aplikasi berbasis web untuk membantu pengelolaan
administrasi kehadiran siswa di **SMK Warna Dunia**. Aplikasi ini
menyediakan pencatatan absensi harian, pengelolaan data siswa, rekap
kehadiran, dashboard, serta absensi mandiri menggunakan QR Code.

RuangKelas memiliki dua jenis akun, yaitu **Superadmin** dan **Guru**,
dengan hak akses yang disesuaikan. Pengelolaan akun, persetujuan
pendaftaran guru, dan sesi login juga tersedia untuk mendukung
administrasi aplikasi.

::: {align="center"}
  -----------------------------------------------------------------------
       📝 Pencatatan          🧑‍🎓 Pengelolaan           📊 Pelaporan
  ----------------------- ----------------------- -----------------------
  QR dinamis dan absensi  Siswa, kelas, akun, dan Dashboard, CSV, dan PDF
          manual                  profil          

  -----------------------------------------------------------------------
:::

### 🔄 Gambaran Alur Sistem

``` mermaid
flowchart TD
    S([🧑‍🎓 Siswa]) -->|NIS + PIN| QR[📱 Halaman QR Mandiri]
    G([👨‍🏫 Guru]) --> ABS[📝 Kelola Absensi]
    SA([🛡️ Superadmin]) --> DASH[📊 Dashboard & Manajemen]
    QR --> VALID[🔐 Validasi Token & Sesi]
    ABS --> DB[(🗄️ Database MySQL)]
    DASH --> DB
    VALID --> DB
```

------------------------------------------------------------------------

## 🚀 Fitur Utama

### 📊 Dashboard dan Rekap

-   Dashboard harian yang menampilkan jumlah siswa, catatan hari ini,
    status kehadiran, dan tren kehadiran tujuh hari.
-   Rekap absensi berdasarkan rentang tanggal, kelas, dan status
    kehadiran.
-   Ekspor data rekap ke format **CSV** dan **PDF**.

### 🧑‍🎓 Manajemen Data Siswa

-   Tambah, lihat, ubah, dan hapus data siswa (CRUD).
-   Pencarian, filter jenis kelamin, pengurutan, dan pagination.
-   Halaman detail siswa yang menampilkan ringkasan serta riwayat
    kehadiran terbaru.

### 📝 Manajemen Absensi

-   Pencatatan absensi secara manual.
-   Pengelolaan jam masuk, jam keluar, tanggal, kelas snapshot, dan
    status kehadiran.
-   Status kehadiran: **Hadir**, **Terlambat**, **Izin**, **Sakit**, dan
    **Alpa**.

### 📱 Absensi Mandiri dengan QR Code

-   QR absensi dinamis untuk proses check-in dan check-out.
-   Validasi siswa menggunakan NIS dan PIN enam digit.
-   QR aktif selama 90 detik dan diperbarui otomatis sebelum
    kedaluwarsa.
-   Pengaturan alamat aplikasi yang dapat dijangkau perangkat siswa
    serta batas waktu mulai terlambat.

### 👤 Manajemen Akun dan Profil

-   Login, logout, perubahan password, dan pengelolaan sesi.
-   Pendaftaran akun Guru dengan persetujuan Superadmin.
-   Pengaturan peran dan status akun, reset password sementara,
    aktivasi, serta penonaktifan akun.
-   Pengaturan nama tampil, jabatan, dan foto profil JPG/PNG/WebP.

### 🛡️ Aktivitas dan Keamanan

-   Log aktivitas untuk perubahan data siswa dan absensi.
-   Perlindungan CSRF pada formulir perubahan data.
-   Sesi kedaluwarsa otomatis dan pembatasan percobaan login.
-   Password akun dan PIN siswa disimpan dalam bentuk hash.

------------------------------------------------------------------------

## 👥 Hak Akses Pengguna

  Kemampuan                        Guru   Superadmin
  ------------------------------- ------ ------------
  Melihat dashboard dan absensi     ✅        ✅
  Mengelola data siswa              ✅        ✅
  Mengekspor rekap                  ✅        ✅
  Menyetujui dan mengelola akun     ❌        ✅
  Mengatur QR absensi               ❌        ✅
  Melihat log aktivitas             ❌        ✅

------------------------------------------------------------------------

## 🧰 Teknologi

  Bagian             Teknologi
  ------------------ ------------------------------------------
  Backend            PHP 7.3+
  Database           MySQL 8 / MariaDB
  Database Driver    MySQLi
  Frontend           HTML, CSS, JavaScript
  CSS Framework      Tailwind CSS lokal
  PDF Generator      Dompdf melalui Composer
  QR Code            BaconQrCode melalui Composer
  Animasi            Anime.js lokal
  Arsitektur         MVC ringan
  Web Server Lokal   Laragon, XAMPP, atau PHP built-in server

Struktur MVC utama berada di direktori `app/Controllers`, `app/Models`,
dan `app/Views`. Berkas PHP pada root dipertahankan sebagai adapter agar
URL lama tetap dapat digunakan.

------------------------------------------------------------------------

## 📋 Persyaratan Sistem

Pastikan perangkat pengembangan memiliki:

-   PHP **7.3 atau lebih baru**.
-   Ekstensi PHP: `mysqli`, `fileinfo`, `dom`, dan `iconv`.
-   Composer untuk memasang Dompdf dan BaconQrCode.
-   MySQL atau MariaDB yang aktif.
-   Laragon, XAMPP, atau PHP built-in server.
-   Node.js/npm hanya jika ingin membangun ulang stylesheet Tailwind
    CSS.

------------------------------------------------------------------------

## ⚡ Mulai Cepat

Untuk menjalankan proyek pada lingkungan lokal menggunakan Laragon:

``` bash
composer install --no-interaction
npm install
npm run build:css
```

Setelah dependensi terpasang:

1.  Jalankan MySQL/MariaDB.
2.  Impor file `absensi.sql`.
3.  Periksa konfigurasi database pada `koneksi.php`.
4.  Jalankan proyek melalui Virtual Host Laragon.
5.  Buka alamat lokal proyek melalui browser.

------------------------------------------------------------------------

## 🛠️ Instalasi

### 1. Clone Repository

``` bash
git clone https://github.com/Salmanyuris/Sistem-absensi-siswa.git
cd Sistem-absensi-siswa
```

### 2. Instal Dependensi PHP

``` bash
composer install --no-interaction
```

> Folder `vendor/` dibuat oleh Composer dan tidak perlu dikomit ke
> repository.

### 3. Jalankan Database

Pastikan layanan MySQL/MariaDB sudah aktif melalui Laragon atau XAMPP.

### 4. Impor Database

Impor file [`absensi.sql`](./absensi.sql) melalui phpMyAdmin atau MySQL
client. File tersebut membuat database `absensi`, tabel, dan data contoh
yang dibutuhkan oleh skema saat ini.

### 5. Konfigurasi Koneksi

Sesuaikan file [`koneksi.php`](./koneksi.php) apabila konfigurasi
database lokal berbeda.

Konfigurasi bawaan:

  Pengaturan   Nilai
  ------------ -------------
  Host         `localhost`
  User         `root`
  Password     Kosong
  Database     `absensi`

### 6. Jalankan Aplikasi

Jalankan aplikasi melalui Laragon, XAMPP, atau PHP built-in server.

Contoh URL Laragon berdasarkan nama folder:

``` text
http://localhost/absen_siswa/
```

### 🔁 Upgrade Database Lama

**Jangan mengimpor ulang `absensi.sql` ke database yang sudah
digunakan.** Backup database terlebih dahulu, kemudian jalankan migrasi
yang belum pernah diterapkan dengan urutan berikut:

1.  [`migrasi-kelas-siswa.sql`](./migrasi-kelas-siswa.sql)
2.  [`migrasi-status-kehadiran.sql`](./migrasi-status-kehadiran.sql)
3.  [`migrasi-kehadiran-lanjutan.sql`](./migrasi-kehadiran-lanjutan.sql)
4.  [`migrasi-login.sql`](./migrasi-login.sql)
5.  [`migrasi-manajemen-akses.sql`](./migrasi-manajemen-akses.sql)
6.  [`migrasi-pengaturan-profil.sql`](./migrasi-pengaturan-profil.sql)
7.  [`migrasi-qr-kehadiran.sql`](./migrasi-qr-kehadiran.sql)

> Migrasi tidak boleh dijalankan berulang pada kolom atau tabel yang
> sudah tersedia. Selalu buat backup sebelum mengubah skema database.

### 🛡️ Pemulihan Superadmin

Untuk membuat akun Superadmin pertama, buka `setup-admin.php` dari
komputer server. Halaman setup hanya tersedia dari localhost dan dikunci
setelah akun Superadmin dibuat.

Tidak ada username atau password bawaan. Password disimpan menggunakan
`password_hash`.

Jika seluruh akun Superadmin tidak dapat login, buat atau reset akun
melalui terminal komputer server:

``` bash
php tools/create-superadmin.php --username=nama_pengguna --name="Nama Tampilan"
```

Tool CLI akan membuat password sementara secara acak. Password hanya
ditampilkan satu kali dan wajib diganti saat login pertama. Jangan
menyimpan password sementara di source code atau Git.

Untuk memeriksa daftar akun Superadmin tanpa mengubah password:

``` bash
php tools/check-superadmin.php
```

`create-superadmin.php` dan `check-superadmin.php` hanya dapat
dijalankan melalui CLI dan akan mengembalikan 404 jika dibuka melalui
browser.

------------------------------------------------------------------------

## 📱 Panduan Absensi QR

Ikuti langkah berikut untuk menggunakan fitur absensi mandiri siswa:

1.  Buka menu **Data Siswa**, lalu atur PIN absensi enam digit untuk
    setiap siswa yang akan menggunakan fitur ini.
2.  Login sebagai **Superadmin**, kemudian buka menu **QR Absensi**.
3.  Simpan alamat aplikasi yang dapat dijangkau oleh HP siswa. Jika
    diperlukan, atur batas waktu mulai terlambat.
4.  Untuk penggunaan jaringan lokal, gunakan alamat IP komputer server
    yang dapat diakses HP melalui Wi-Fi yang sama.
5.  Siswa memindai QR menggunakan kamera HP, memasukkan NIS dan PIN,
    lalu memilih **Check-in** atau **Check-out**.
6.  Setelah proses berhasil, siswa perlu memindai kembali QR aktif untuk
    melakukan tindakan berikutnya.

**Hal yang perlu diperhatikan:** - QR aktif selama **90 detik** dan
diperbarui otomatis sebelum kedaluwarsa. - Jangan menggunakan
`localhost` atau `127.0.0.1` pada QR yang dipindai dari HP siswa. Alamat
tersebut menunjuk ke perangkat HP itu sendiri, bukan komputer server. -
Jangan membagikan PIN siswa kepada orang lain. - Untuk akses melalui
internet, gunakan HTTPS dan batasi akses sesuai kebijakan sekolah.

### Menjalankan dengan PHP Built-in Server

Jalankan perintah berikut dari folder proyek:

``` bash
php -S 0.0.0.0:8089
```

Pastikan MySQL/MariaDB tetap berjalan, lalu buka alamat berikut pada
komputer server:

``` text
http://127.0.0.1:8089/
```

Agar HP dapat terhubung, gunakan alamat IPv4 komputer server pada
jaringan lokal di pengaturan QR. Pastikan HP dan komputer server berada
pada jaringan yang sama serta koneksi diizinkan oleh firewall.

> PHP built-in server hanya ditujukan untuk pengembangan lokal. Jangan
> memaparkannya secara langsung ke internet.

### Membangun Ulang Stylesheet

Jika class Tailwind pada template diubah, jalankan perintah berikut dari
folder proyek:

``` bash
npm install
npm run build:css
```

Hasil CSS tersimpan di `assets/css/tailwind.css` dan sudah disertakan di
repository. Node.js tidak diperlukan hanya untuk menjalankan aplikasi.

------------------------------------------------------------------------

## 🗺️ Navigasi Aplikasi

  -----------------------------------------------------------------------------------
  Halaman                 URL                                 Fungsi
  ----------------------- ----------------------------------- -----------------------
  Login                   `login.php`                         Masuk sebagai
                                                              Superadmin atau Guru

  Setup Superadmin        `setup-admin.php`                   Membuat akun pertama
                                                              dari localhost

  Pendaftaran Guru        `register.php`                      Mengirim pendaftaran
                                                              yang menunggu
                                                              persetujuan Superadmin

  Pengaturan Profil       `index.php?page=profile`            Mengubah nama lengkap,
                                                              jabatan, dan foto
                                                              profil

  Ubah Kata Sandi         `change-password.php`               Mengganti kata sandi
                                                              akun yang sedang masuk

  Manajemen Akses         `index.php?page=access`             Menyetujui Guru,
                                                              mengatur peran/status,
                                                              dan reset kata sandi

  Absensi                 `index.php?page=home`               Mencatat dan mengelola
                                                              kehadiran siswa

  QR Absensi              `index.php?page=qr`                 Menampilkan QR dinamis
                                                              dan mengatur alamat HP
                                                              serta batas
                                                              keterlambatan

  Absensi Mandiri Siswa   `absen-mandiri.php?token=<token>`   Check-in/check-out
                                                              menggunakan NIS dan PIN
                                                              dari HP

  Dashboard               `index.php?page=dashboard`          Menampilkan ringkasan
                                                              dan tren kehadiran

  Data Siswa              `index.php?page=data`               Melihat dan mengelola
                                                              informasi siswa

  Rekap                   `index.php?page=rekap`              Memfilter catatan
                                                              berdasarkan tanggal,
                                                              kelas, dan status

  Ekspor Rekap            `export-rekap.php`                  Mengunduh hasil filter
                                                              rekap sebagai CSV

  Ekspor PDF              `export-rekap-pdf.php`              Mengunduh hasil filter
                                                              rekap sebagai PDF

  Log Aktivitas           `index.php?page=activity`           Melihat perubahan data
                                                              siswa dan absensi
                                                              (Superadmin)

  Detail Siswa            `index.php?page=detail&id=<NIS>`    Melihat identitas dan
                                                              riwayat kehadiran

  Tambah Siswa            `index.php?page=tambah`             Memasukkan data siswa
                                                              baru
  -----------------------------------------------------------------------------------

------------------------------------------------------------------------

## 📁 Struktur Proyek

Gambaran direktori utama proyek:

``` text
Sistem-absensi-siswa/
│
├── app/
│   ├── Controllers/       # Pengendali alur aplikasi
│   ├── Models/            # Akses dan logika data
│   └── Views/             # Tampilan aplikasi
│
├── assets/
│   ├── css/               # Stylesheet Tailwind hasil build
│   ├── images/            # Logo sekolah PNG transparan
│   ├── js/                # Interaksi antarmuka
│   └── uploads/           # Foto profil yang diunggah pengguna
│
├── tools/
│   ├── create-superadmin.php  # Pemulihan akun Superadmin lewat CLI
│   └── check-superadmin.php   # Pemeriksaan akun Superadmin lewat CLI
│
├── absensi.sql            # Skema database dan data awal
├── index.php              # Titik masuk utama
├── koneksi.php            # Konfigurasi koneksi database
└── README.md
```

------------------------------------------------------------------------

## 🔐 Keamanan dan Catatan

-   Konfigurasi bawaan menggunakan akun database lokal tanpa password.
    Gunakan kredensial yang aman untuk lingkungan produksi atau jaringan
    publik.
-   Sesi pengguna berakhir setelah **30 menit** tidak aktif.
-   Lima percobaan login yang gagal akan menahan percobaan berikutnya
    selama **15 menit**.
-   Password akun dan PIN siswa disimpan sebagai hash.
-   Formulir perubahan data memerlukan CSRF token.
-   Query yang menggunakan input pengguna menggunakan prepared
    statements.
-   Gunakan HTTPS untuk jaringan selain lokal.
-   Jangan mengunggah password, password hash, foto pengguna, atau
    backup database ke repository.
-   Berkas PHP di root merupakan adapter URL lama. Perubahan logika
    utama dilakukan di direktori `app/`.

------------------------------------------------------------------------

## 🧯 Pemecahan Masalah

  -----------------------------------------------------------------------------------------------------
  Kendala                             Solusi
  ----------------------------------- -----------------------------------------------------------------
  Koneksi database gagal              Pastikan MySQL/MariaDB aktif dan konfigurasi pada `koneksi.php`
                                      sudah sesuai.

  Foto profil gagal disimpan          Pastikan ekstensi PHP `fileinfo` aktif dan folder
                                      `assets/uploads/profiles` dapat ditulis oleh web server.

  Login atau manajemen akun belum     Jalankan migrasi login, akses, dan profil sesuai urutan, lalu
  disiapkan                           buat Superadmin melalui `setup-admin.php` atau tool CLI.

  Guru lupa kata sandi                Minta Superadmin melakukan reset melalui Manajemen Akses.
                                      Sampaikan kata sandi sementara secara pribadi dan minta pengguna
                                      menggantinya saat login.

  Semua Superadmin terkunci           Jalankan `php tools/check-superadmin.php`, lalu gunakan
                                      `php tools/create-superadmin.php --username=nama --name="Nama"`
                                      untuk membuat/reset akun aktif.

  Tabel atau kolom tidak ditemukan    Untuk instalasi baru, impor `absensi.sql`. Untuk database lama,
                                      jalankan file migrasi yang sesuai dan belum pernah diterapkan.

  Ekspor PDF gagal                    Pastikan `composer install --no-interaction` sudah dijalankan dan
                                      ekstensi PHP `dom` aktif.

  QR tidak dapat dibuka dari HP       Gunakan IP komputer/server yang dapat dijangkau HP, bukan
                                      `localhost`. Periksa Wi-Fi dan firewall.

  QR atau gambar QR gagal dibuat      Jalankan `composer install --no-interaction` dan pastikan
                                      ekstensi PHP `iconv` aktif.

  Siswa tidak dapat check-in          Pastikan migrasi QR sudah diterapkan untuk database lama, PIN
                                      enam digit sudah diatur, dan QR belum kedaluwarsa.

  Halaman tidak dapat dibuka          Pastikan folder proyek berada di document root Laragon/XAMPP atau
                                      jalankan PHP server dari folder proyek.
  -----------------------------------------------------------------------------------------------------

------------------------------------------------------------------------

## 🧪 Validasi dan Build

### Pemeriksaan Sintaks PHP

Periksa file utama:

``` bash
php -l index.php
```

Untuk memeriksa seluruh file PHP menggunakan PowerShell:

``` powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

### Pemeriksaan JavaScript dan Build CSS

``` bash
npm run check:js
npm install
npm run build:css
```

------------------------------------------------------------------------

::: {align="center"}
`<img src="https://readme-typing-svg.demolab.com?font=Nunito&weight=800&size=19&duration=3000&pause=1000&color=2563EB&center=true&vCenter=true&width=600&lines=Terima+kasih+telah+mengunjungi+RuangKelas!+%F0%9F%92%99;Semoga+pengelolaan+absensi+jadi+lebih+mudah!+%F0%9F%8E%89" alt="Animasi penutup">`{=html}

`<img src="https://capsule-render.vercel.app/api?type=waving&color=0:93C5FD,50:38BDF8,100:1D4ED8&height=110&section=footer" width="100%" alt="Footer RuangKelas">`{=html}
:::
