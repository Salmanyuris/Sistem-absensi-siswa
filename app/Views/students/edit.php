<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit siswa | Absensi Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/tailwind.css">
</head>
<body class="min-h-screen bg-slate-50 px-4 py-8">
    <main class="edit-page mx-auto flex min-h-[calc(100vh-4rem)] w-full max-w-xl items-center justify-center">
        <section class="edit-card w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-xl font-semibold tracking-tight text-slate-800">Edit data siswa</h1>
            <p class="edit-subtitle mt-2 text-sm text-slate-500">Perbarui informasi siswa, lalu simpan perubahan.</p>
            <form action="proses-edit.php" method="post" class="mt-6 space-y-4">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, "UTF-8") ?>">
                <input type="hidden" name="nis_awal" value="<?= htmlspecialchars($student["nis"], ENT_QUOTES, "UTF-8") ?>">
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="nis">NIS</label>
                    <input id="nis" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="nis" value="<?= htmlspecialchars($student["nis"], ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="nama">Nama siswa</label>
                    <input id="nama" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="nama" value="<?= htmlspecialchars($student["nama"], ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="kelas">Kelas</label>
                    <input id="kelas" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="kelas" maxlength="30" value="<?= htmlspecialchars($student["kelas"], ENT_QUOTES, "UTF-8") ?>" placeholder="Contoh: XI RPL 1" required>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="attendance_pin">Atur ulang PIN absensi (opsional)</label>
                    <input id="attendance_pin" type="password" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm tracking-[.25em] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="attendance_pin" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="new-password" placeholder="PIN baru 6 digit">
                    <p class="mt-1 text-[11px] leading-5 text-slate-500"><?= $student["has_attendance_pin"] ? "PIN sudah diatur. Kosongkan jika tidak ingin mengubahnya." : "Belum ada PIN. Atur PIN untuk mengaktifkan absensi mandiri." ?></p>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="alamat">Alamat</label>
                    <input id="alamat" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="alamat" value="<?= htmlspecialchars($student["alamat"], ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="jenis_kelamin">Jenis kelamin</label>
                    <select id="jenis_kelamin" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="jenis_kelamin" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="pria" <?= $student["jenis_kelamin"] === "pria" ? "selected" : "" ?>>Pria</option>
                        <option value="wanita" <?= $student["jenis_kelamin"] === "wanita" ? "selected" : "" ?>>Wanita</option>
                    </select>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="agama">Agama</label>
                    <select id="agama" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="agama" required>
                        <option value="">Pilih agama</option>
                        <option value="islam" <?= $student["agama"] === "islam" ? "selected" : "" ?>>Islam</option>
                        <option value="kristen" <?= $student["agama"] === "kristen" ? "selected" : "" ?>>Kristen</option>
                        <option value="budha" <?= $student["agama"] === "budha" ? "selected" : "" ?>>Budha</option>
                        <option value="katholik" <?= $student["agama"] === "katholik" ? "selected" : "" ?>>Katholik</option>
                    </select>
                </div>
                <div class="edit-actions flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                    <a href="index.php?page=data" class="btn btn-light inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-600 no-underline transition hover:bg-slate-50">Batal</a>
                    <button type="submit" class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-800" name="simpan" value="simpan">Simpan perubahan</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
