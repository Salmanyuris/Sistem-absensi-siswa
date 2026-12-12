<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit absensi | Absensi Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/tailwind.css">
</head>
<body class="min-h-screen bg-slate-50 px-4 py-8">
    <main class="edit-page mx-auto flex min-h-[calc(100vh-4rem)] w-full max-w-xl items-center justify-center">
        <section class="edit-card w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-xl font-semibold tracking-tight text-slate-800">Edit data absensi</h1>
            <p class="edit-subtitle mt-2 text-sm text-slate-500" id="edit-subtitle">Perbarui detail kehadiran siswa, lalu simpan perubahan.</p>
            <form action="proses-edit-absensi.php" method="post" class="mt-6 space-y-4" aria-labelledby="edit-subtitle">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="nis_awal" value="<?= htmlspecialchars($attendance['nis'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="tanggal_awal" value="<?= htmlspecialchars($attendance['tanggal'], ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="nis">NIS</label>
                    <input id="nis" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="nis" value="<?= htmlspecialchars($attendance['nis'], ENT_QUOTES, 'UTF-8') ?>" inputmode="numeric" pattern="[0-9]+" maxlength="10" required>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="nama">Nama siswa</label>
                    <input id="nama" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="nama" value="<?= htmlspecialchars($attendance['nama'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" autocomplete="name" required>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="jam_absen">Jam masuk</label>
                    <input id="jam_absen" type="time" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="jam_absen" value="<?= htmlspecialchars($attendance['jam_absen'], ENT_QUOTES, 'UTF-8') ?>" step="1" required>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="jam_keluar">Jam keluar</label>
                    <input id="jam_keluar" type="time" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="jam_keluar" value="<?= htmlspecialchars($attendance['jam_keluar'] === null ? "" : $attendance['jam_keluar'], ENT_QUOTES, 'UTF-8') ?>" step="1">
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="tanggal">Tanggal</label>
                    <input id="tanggal" type="date" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="tanggal" value="<?= htmlspecialchars($attendance['tanggal'], ENT_QUOTES, 'UTF-8') ?>" max="<?= date('Y-m-d') ?>" required>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="status_kehadiran">Status kehadiran</label>
                    <select id="status_kehadiran" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="status_kehadiran" required>
                        <?php foreach ($attendanceStatuses as $status) { ?>
                            <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $attendance['status_kehadiran'] === $status ? "selected" : "" ?>>
                                <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="edit-actions flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                    <a href="index.php?page=home" class="btn btn-light inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-600 no-underline transition hover:bg-slate-50">Batal</a>
                    <button type="submit" class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-800" name="simpan" value="simpan">Simpan perubahan</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
