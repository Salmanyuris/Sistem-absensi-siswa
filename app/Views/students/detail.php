<div class="page-intro mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="text-xl font-semibold tracking-tight text-slate-800">Detail siswa</h2>
        <p class="mt-1 text-sm text-slate-500">Identitas dan ringkasan catatan kehadiran siswa.</p>
    </div>
    <div class="page-intro-actions flex gap-2">
        <a href="index.php?page=data" class="btn btn-light inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-600 no-underline transition hover:bg-slate-50">Kembali</a>
        <a href="form-edit.php?id=<?= urlencode($student["nis"]) ?>" class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white no-underline transition hover:bg-blue-800">Edit siswa</a>
    </div>
</div>

<div class="student-detail-grid mb-5 grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(0,1.5fr)_minmax(260px,.8fr)]">
    <section class="panel student-detail-panel rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="panel-heading mb-5 flex items-center gap-3">
            <div class="section-icon inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-lg text-blue-700" aria-hidden="true">▦</div>
            <div>
                <h3 class="text-sm font-semibold text-slate-800">Identitas siswa</h3>
                <p class="mt-1 text-xs text-slate-500">Informasi yang tersimpan pada data siswa</p>
            </div>
        </div>
        <dl class="student-details grid grid-cols-1 gap-x-6 sm:grid-cols-2">
            <div class="border-b border-slate-100 py-3"><dt class="text-[11px] font-medium text-slate-500">NIS</dt><dd class="mt-1 text-sm font-medium tabular-nums text-slate-800"><?= htmlspecialchars($student["nis"], ENT_QUOTES, "UTF-8") ?></dd></div>
            <div class="border-b border-slate-100 py-3"><dt class="text-[11px] font-medium text-slate-500">Nama lengkap</dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= htmlspecialchars($student["nama"], ENT_QUOTES, "UTF-8") ?></dd></div>
            <div class="border-b border-slate-100 py-3"><dt class="text-[11px] font-medium text-slate-500">Kelas</dt><dd class="mt-1 text-sm text-slate-700"><?= $student["kelas"] !== "" ? htmlspecialchars($student["kelas"], ENT_QUOTES, "UTF-8") : "Belum diatur" ?></dd></div>
            <div class="border-b border-slate-100 py-3"><dt class="text-[11px] font-medium text-slate-500">Jenis kelamin</dt><dd class="mt-1 text-sm capitalize text-slate-700"><?= htmlspecialchars($student["jenis_kelamin"], ENT_QUOTES, "UTF-8") ?></dd></div>
            <div class="border-b border-slate-100 py-3"><dt class="text-[11px] font-medium text-slate-500">Agama</dt><dd class="mt-1 text-sm capitalize text-slate-700"><?= htmlspecialchars($student["agama"], ENT_QUOTES, "UTF-8") ?></dd></div>
            <div class="border-b border-slate-100 py-3"><dt class="text-[11px] font-medium text-slate-500">PIN absensi</dt><dd class="mt-1 text-sm text-slate-700"><?= $student["has_attendance_pin"] ? "Sudah diatur" : "Belum diatur" ?></dd></div>
            <div class="student-detail-address border-b border-slate-100 py-3 sm:col-span-2"><dt class="text-[11px] font-medium text-slate-500">Alamat</dt><dd class="mt-1 text-sm text-slate-700"><?= htmlspecialchars($student["alamat"], ENT_QUOTES, "UTF-8") ?></dd></div>
        </dl>
    </section>

    <section class="panel student-attendance-summary rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <span class="student-summary-label text-[10px] font-semibold tracking-[.12em] text-slate-500">CATATAN KEHADIRAN</span>
        <strong class="mt-3 block text-3xl font-semibold tabular-nums text-slate-800"><?= $attendanceSummary["count"] ?></strong>
        <span class="mt-1 block text-xs text-slate-500">catatan tersimpan</span>
        <div class="student-latest-attendance mt-5 border-t border-slate-100 pt-4">
            <span class="block text-[11px] font-medium text-slate-500">Terakhir tercatat</span>
            <strong class="mt-1 block text-sm font-medium text-slate-800"><?= $attendanceSummary["latest"]
                ? htmlspecialchars($attendanceSummary["latest"], ENT_QUOTES, "UTF-8")
                : "Belum ada catatan" ?></strong>
        </div>
    </section>
</div>

<section class="panel table-panel overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="panel-heading panel-heading-between flex items-center justify-between gap-4 px-5 py-5 sm:px-6">
        <div>
            <h3 class="text-sm font-semibold text-slate-800">Riwayat kehadiran</h3>
            <p class="mt-1 text-xs text-slate-500">Menampilkan hingga 10 catatan terbaru untuk siswa ini.</p>
        </div>
        <span class="table-label hidden shrink-0 rounded-md bg-slate-100 px-2.5 py-1.5 text-[10px] font-semibold tracking-wide text-slate-500 sm:inline-flex">RIWAYAT</span>
    </div>
    <div class="table-responsive overflow-x-auto px-4 pb-4 sm:px-5">
        <table class="table modern-table mobile-card-table w-full min-w-[740px] border-collapse text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-500">
                <tr><th scope="col" class="px-3 py-3">No.</th><th scope="col" class="px-3 py-3">Tanggal</th><th scope="col" class="px-3 py-3">Kelas saat itu</th><th scope="col" class="px-3 py-3">Jam masuk</th><th scope="col" class="px-3 py-3">Jam keluar</th><th scope="col" class="px-3 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($attendanceHistory as $index => $attendance) { ?>
                    <tr class="transition-colors hover:bg-slate-50/80">
                        <td data-label="No." class="row-number px-3 py-3.5 tabular-nums text-slate-400"><?= $index + 1 ?></td>
                        <td data-label="Tanggal" class="whitespace-nowrap px-3 py-3.5 tabular-nums"><?= htmlspecialchars($attendance["tanggal"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Kelas saat itu" class="whitespace-nowrap px-3 py-3.5"><?= $attendance["kelas"] !== ""
                            ? htmlspecialchars($attendance["kelas"], ENT_QUOTES, "UTF-8")
                            : "Belum diatur" ?></td>
                        <td data-label="Jam masuk" class="px-3 py-3.5"><span class="time-badge rounded-md bg-slate-100 px-2 py-1 font-mono text-[11px] tabular-nums text-slate-600"><?= htmlspecialchars($attendance["jam_absen"], ENT_QUOTES, "UTF-8") ?></span></td>
                        <td data-label="Jam keluar" class="px-3 py-3.5"><span class="time-badge rounded-md bg-slate-100 px-2 py-1 font-mono text-[11px] tabular-nums text-slate-600"><?= htmlspecialchars($attendance["jam_keluar"] === null ? "—" : $attendance["jam_keluar"], ENT_QUOTES, "UTF-8") ?></span></td>
                        <td data-label="Status" class="px-3 py-3.5"><span class="attendance-status inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-medium <?= $attendance["status_kehadiran"] === "Terlambat" ? "bg-amber-50 text-amber-700" : "bg-blue-50 text-blue-700" ?>"><?= htmlspecialchars($attendance["status_kehadiran"], ENT_QUOTES, "UTF-8") ?></span></td>
                    </tr>
                <?php } ?>
                <?php if (count($attendanceHistory) === 0) { ?>
                    <tr class="mobile-empty-row"><td colspan="6" class="empty-state px-4 py-10 text-center text-xs text-slate-500">Belum ada riwayat kehadiran untuk siswa ini.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
