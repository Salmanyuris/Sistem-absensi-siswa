# Sistem Absensi Siswa

Sistem Absensi Siswa adalah aplikasi web untuk mencatat kehadiran, mengelola data siswa, dan membuat rekap kehadiran. Aplikasi dibangun dengan PHP, MySQL/MariaDB, dan Tailwind CSS.

## Gambaran Umum

Aplikasi ini mendukung pencatatan status hadir, terlambat, izin, sakit, atau alpa, serta menyediakan dashboard ringkasan, log aktivitas, dan ekspor rekap dalam format CSV maupun PDF.

## Fitur

- Mengelola data absensi melalui alur tambah, lihat, ubah, dan hapus.
- Mencatat status kehadiran: **Hadir**, **Terlambat**, **Izin**, **Sakit**, atau **Alpa**.
- Menyimpan snapshot kelas pada setiap absensi agar laporan historis tetap akurat saat siswa naik kelas.
- Menampilkan ringkasan harian dan tren kehadiran tujuh hari terakhir.
- Memfilter dan merekap absensi berdasarkan rentang tanggal, kelas, serta status.
- Mengunduh hasil rekap dalam format CSV atau PDF dengan filter yang sama.
- Mencatat aktivitas tambah, ubah, dan hapus data siswa maupun absensi; log tersedia untuk administrator.
- Mengelola data siswa beserta kelas, riwayat kehadiran, dan informasi detail.
- Menyediakan absensi mandiri lewat QR dinamis di HP, dengan verifikasi NIS dan PIN siswa untuk check-in serta check-out.
- Memperbarui QR secara otomatis, menyimpan check-in/check-out pada catatan hari yang sama, dan membatasi percobaan PIN yang gagal.
- Menentukan status Terlambat otomatis berdasarkan batas waktu yang diatur administrator.
- Mendukung PIN absensi enam digit yang disimpan dalam bentuk hash, bukan teks biasa.
- Menampilkan tabel data sebagai kartu pada layar ponsel agar halaman utama tetap mudah dibaca tanpa menggulir tabel ke samping.
- Mencari siswa berdasarkan NIS atau nama dengan filter jenis kelamin.
- Mengurutkan dan membagi daftar siswa serta absensi ke dalam halaman.
- Menampilkan pesan yang informatif ketika koneksi database bermasalah.
- Melindungi dashboard dan fitur pengelolaan dengan login administrator.
- Mengizinkan guru mendaftar dengan persetujuan administrator, serta mengatur peran dan status akun.
- Menyediakan reset sandi oleh administrator dengan sandi sementara yang wajib diganti saat login.
- Membatasi percobaan login dan pendaftaran, mengamankan sesi, dan memvalidasi token CSRF pada aksi perubahan data.
- Menampilkan logo sekolah pada sidebar, halaman login, dan halaman pendaftaran.
- Menyediakan menu profil untuk pengaturan akun, manajemen akses, dan keluar.
- Mengizinkan pengguna memperbarui nama lengkap, jabatan sekolah, dan foto profil JPG/PNG/WebP hingga 2 MB; jenis akses tetap dikelola administrator.
- Menggunakan animasi transisi lokal dengan Anime.js pada halaman autentikasi dan menu profil.

## Teknologi

- **Bahasa:** PHP dengan ekstensi MySQLi, Fileinfo, dan iconv
- **Database:** MySQL atau MariaDB
- **PDF dan QR:** Dompdf serta BaconQrCode melalui Composer
- **Antarmuka:** Tailwind CSS (stylesheet lokal, tanpa CDN)
- **Animasi:** Anime.js (file lokal, tanpa CDN)
- **Arsitektur:** MVC ringan dalam folder `app/`

## Persyaratan

- PHP 7.3 atau lebih baru beserta ekstensi `mysqli`, `fileinfo`, `dom`, dan `iconv`
- Composer untuk memasang Dompdf dan BaconQrCode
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
