<?php
// #section dependencies
// Muat helper dan koneksi sebelum halaman memulai validasi data.
require_once "app-helpers.php";
require_once "koneksi.php";
if (!$koneksi) {
    show_page_error(
        503,
        "Database belum siap",
        "Pastikan MySQL aktif dan database absensi tersedia.",
        "index.php?page=home",
        $databaseError
    );
}

// #section parameter validation
// Validasi parameter URL sebelum dipakai pada prepared statement.
$nis = request_string($_GET, "nis");
$tanggal = request_string($_GET, "tanggal");
if (!is_valid_nis($nis) || !is_valid_date($tanggal)) {
    show_page_error(
        400,
        "NIS tidak valid",
        "Data absensi tidak dapat dimuat karena NIS atau tanggal tidak valid.",
        "index.php?page=home"
    );
}

// #section attendance query
// Ambil tepat satu baris absensi melalui prepared statement agar parameter aman.
$statement = mysqli_prepare(
    $koneksi,
    "SELECT nis, nama, jam_absen, tanggal
     FROM absen
     WHERE nis = ? AND tanggal = ?"
);
if (!$statement) {
    show_page_error(
        500,
        "Data absensi gagal dimuat",
        "Terjadi kesalahan saat menyiapkan permintaan data.",
        "index.php?page=home",
        mysqli_error($koneksi)
    );
}

// #section statement execution
// Ikat parameter pencarian, jalankan query, lalu baca hasil satu-satu.
mysqli_stmt_bind_param($statement, "is", $nis, $tanggal);
if (!mysqli_stmt_execute($statement)) {
    show_page_error(
        500,
        "Data absensi gagal dimuat",
        "Terjadi kesalahan saat membaca data absensi.",
        "index.php?page=home",
        mysqli_stmt_error($statement)
    );
}

// #section data normalization
// Bentuk array data agar nilai tampilan hanya berasal dari satu sumber.
$attendanceNis = $attendanceName = $attendanceTime = $attendanceDate = null;
mysqli_stmt_bind_result($statement, $attendanceNis, $attendanceName, $attendanceTime, $attendanceDate);
$found = mysqli_stmt_fetch($statement);
mysqli_stmt_close($statement);

if (!$found) {
    show_page_error(
        404,
        "Absensi tidak ditemukan",
        "Data absensi dengan NIS tersebut tidak tersedia.",
        "index.php?page=home"
    );
}

$data = array(
    "nis" => $attendanceNis,
    "nama" => $attendanceName,
    "jam_absen" => $attendanceTime,
    "tanggal" => $attendanceDate,
);
?>
<!DOCTYPE html>
<html lang="id">

<!-- #section document head -->
<!-- Konfigurasi dokumen dan aset halaman berada pada blok ini. -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit absensi | Absensi Sekolah</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- #section edit form -->
    <!-- Komponen utama: kartu edit dan formulir perubahan absensi. -->
    <main class="edit-page">
        <section class="edit-card">
            <h1>Edit data absensi</h1>
            <p class="edit-subtitle" id="edit-subtitle">Perbarui detail kehadiran siswa, lalu simpan perubahan.</p>
            <form action="proses-edit-absensi.php" method="post" aria-labelledby="edit-subtitle">
                <!-- #component original identity -->
                <!-- Nilai awal dipakai backend untuk menemukan baris yang akan diperbarui. -->
                <input type="hidden" name="nis_awal" value="<?= htmlspecialchars($data['nis'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="tanggal_awal" value="<?= htmlspecialchars($data['tanggal'], ENT_QUOTES, 'UTF-8') ?>">

                <!-- #component editable fields -->
                <div class="mb-3">
                    <label class="form-label" for="nis">NIS</label>
                    <input id="nis" type="text" class="form-control" name="nis" value="<?= htmlspecialchars($data['nis'], ENT_QUOTES, 'UTF-8') ?>" inputmode="numeric" pattern="[0-9]+" maxlength="10" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama siswa</label>
                    <input id="nama" type="text" class="form-control" name="nama" value="<?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" autocomplete="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="jam_absen">Jam masuk</label>
                    <input id="jam_absen" type="time" class="form-control" name="jam_absen" value="<?= htmlspecialchars($data['jam_absen'], ENT_QUOTES, 'UTF-8') ?>" step="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="tanggal">Tanggal</label>
                    <input id="tanggal" type="date" class="form-control" name="tanggal" value="<?= htmlspecialchars($data['tanggal'], ENT_QUOTES, 'UTF-8') ?>" max="<?= date('Y-m-d') ?>" required>
                </div>

                <!-- #component form actions -->
                <div class="edit-actions">
                    <a href="index.php?page=home" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" name="simpan" value="simpan">Simpan perubahan</button>
                </div>
            </form>
        </section>
    </main>
</body>

</html>
