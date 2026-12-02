<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit siswa | Absensi Sekolah</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="edit-page">
        <section class="edit-card">
            <h1>Edit data siswa</h1>
            <p class="edit-subtitle">Perbarui informasi siswa, lalu simpan perubahan.</p>
            <form action="proses-edit.php" method="post">
                <input type="hidden" name="nis_awal" value="<?= htmlspecialchars($student["nis"], ENT_QUOTES, "UTF-8") ?>">
                <div class="mb-3">
                    <label class="form-label" for="nis">NIS</label>
                    <input id="nis" type="text" class="form-control" name="nis" value="<?= htmlspecialchars($student["nis"], ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama siswa</label>
                    <input id="nama" type="text" class="form-control" name="nama" value="<?= htmlspecialchars($student["nama"], ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="kelas">Kelas</label>
                    <input id="kelas" type="text" class="form-control" name="kelas" maxlength="30" value="<?= htmlspecialchars($student["kelas"], ENT_QUOTES, "UTF-8") ?>" placeholder="Contoh: XI RPL 1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="alamat">Alamat</label>
                    <input id="alamat" type="text" class="form-control" name="alamat" value="<?= htmlspecialchars($student["alamat"], ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="jenis_kelamin">Jenis kelamin</label>
                    <select id="jenis_kelamin" class="form-select" name="jenis_kelamin" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="pria" <?= $student["jenis_kelamin"] === "pria" ? "selected" : "" ?>>Pria</option>
                        <option value="wanita" <?= $student["jenis_kelamin"] === "wanita" ? "selected" : "" ?>>Wanita</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="agama">Agama</label>
                    <select id="agama" class="form-select" name="agama" required>
                        <option value="">Pilih agama</option>
                        <option value="islam" <?= $student["agama"] === "islam" ? "selected" : "" ?>>Islam</option>
                        <option value="kristen" <?= $student["agama"] === "kristen" ? "selected" : "" ?>>Kristen</option>
                        <option value="budha" <?= $student["agama"] === "budha" ? "selected" : "" ?>>Budha</option>
                        <option value="katholik" <?= $student["agama"] === "katholik" ? "selected" : "" ?>>Katholik</option>
                    </select>
                </div>
                <div class="edit-actions">
                    <a href="index.php?page=data" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" name="simpan" value="simpan">Simpan perubahan</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
