<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit absensi | Absensi Sekolah</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="edit-page">
        <section class="edit-card">
            <h1>Edit data absensi</h1>
            <p class="edit-subtitle" id="edit-subtitle">Perbarui detail kehadiran siswa, lalu simpan perubahan.</p>
            <form action="proses-edit-absensi.php" method="post" aria-labelledby="edit-subtitle">
                <input type="hidden" name="nis_awal" value="<?= htmlspecialchars($attendance['nis'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="tanggal_awal" value="<?= htmlspecialchars($attendance['tanggal'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="mb-3">
                    <label class="form-label" for="nis">NIS</label>
                    <input id="nis" type="text" class="form-control" name="nis" value="<?= htmlspecialchars($attendance['nis'], ENT_QUOTES, 'UTF-8') ?>" inputmode="numeric" pattern="[0-9]+" maxlength="10" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama siswa</label>
                    <input id="nama" type="text" class="form-control" name="nama" value="<?= htmlspecialchars($attendance['nama'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" autocomplete="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="jam_absen">Jam masuk</label>
                    <input id="jam_absen" type="time" class="form-control" name="jam_absen" value="<?= htmlspecialchars($attendance['jam_absen'], ENT_QUOTES, 'UTF-8') ?>" step="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="tanggal">Tanggal</label>
                    <input id="tanggal" type="date" class="form-control" name="tanggal" value="<?= htmlspecialchars($attendance['tanggal'], ENT_QUOTES, 'UTF-8') ?>" max="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="status_kehadiran">Status kehadiran</label>
                    <select id="status_kehadiran" class="form-select" name="status_kehadiran" required>
                        <?php foreach ($attendanceStatuses as $status) { ?>
                            <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $attendance['status_kehadiran'] === $status ? "selected" : "" ?>>
                                <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="edit-actions">
                    <a href="index.php?page=home" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" name="simpan" value="simpan">Simpan perubahan</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
