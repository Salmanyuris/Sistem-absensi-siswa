<div class="page-intro mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="text-xl font-semibold tracking-tight text-slate-800">Ringkasan kehadiran</h2>
        <p class="mt-1 text-sm text-slate-500">Catat kehadiran dan pantau data absensi siswa.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="index.php?page=qr" class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white no-underline transition hover:bg-blue-800">Buka QR absensi</a>
        <span class="date-pill inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-600"><?= htmlspecialchars(date('d M Y'), ENT_QUOTES, 'UTF-8') ?></span>
    </div>
</div>

<div class="workspace-grid grid grid-cols-1 items-start gap-5 xl:grid-cols-[320px_minmax(0,1fr)]">
    <section class="panel form-panel rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="panel-heading mb-5 flex items-center gap-3">
            <div class="section-icon inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-lg font-medium text-blue-700" aria-hidden="true">＋</div>
            <div>
                <h3 class="text-sm font-semibold text-slate-800">Tambah absensi</h3>
                <p class="mt-1 text-xs text-slate-500">Lengkapi detail kehadiran siswa</p>
            </div>
        </div>
        <form action="proses-tambah-absensi.php" method="post" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, "UTF-8") ?>">
            <div>
                <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="nis">NIS</label>
                <input id="nis" type="text" class="form-control w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="nis" placeholder="Contoh: 10234" required>
            </div>
            <div>
                <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="nama">Nama siswa</label>
                <input id="nama" type="text" class="form-control w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-row grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-1 2xl:grid-cols-2">
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="jam_absen">Jam masuk</label>
                    <input id="jam_absen" type="time" class="form-control w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="jam_absen" required>
                </div>
                <div>
                    <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="tanggal">Tanggal</label>
                    <input id="tanggal" type="date" class="form-control w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="tanggal" required>
                </div>
            </div>
            <div>
                <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="status_kehadiran">Status kehadiran</label>
                <select id="status_kehadiran" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="status_kehadiran" required>
                    <?php foreach ($attendanceStatuses as $status) { ?>
                        <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $status === "Hadir" ? "selected" : "" ?>>
                            <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn inline-flex min-h-10 w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-800" name="simpan" value="simpan">Simpan absensi</button>
        </form>
    </section>

    <section class="panel table-panel min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="panel-heading panel-heading-between flex items-center justify-between gap-4 px-5 py-5">
            <div>
                <h3 class="text-sm font-semibold text-slate-800">Riwayat absensi</h3>
                <p class="mt-1 text-xs text-slate-500"><?= htmlspecialchars($gradeOptions[$attendanceGrade], ENT_QUOTES, "UTF-8") ?> · data kehadiran siswa terbaru</p>
            </div>
            <span class="table-label shrink-0 rounded-md bg-slate-100 px-2.5 py-1.5 text-[10px] font-semibold tracking-wide text-slate-500">TERCATAT</span>
        </div>
        <?php if ($filterError !== "") { ?>
            <div class="student-filter-error mx-5 mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs text-rose-700" role="alert"><?= htmlspecialchars($filterError, ENT_QUOTES, "UTF-8") ?></div>
        <?php } ?>
        <nav class="flex flex-wrap gap-2 border-y border-slate-100 bg-slate-50/60 px-5 py-3" aria-label="Kelompok tingkat kelas">
            <?php foreach ($gradeOptions as $gradeValue => $gradeLabel) { ?>
                <?php
                $gradeUrl = $gradeValue === "all"
                    ? "index.php?page=home"
                    : "index.php?" . http_build_query(array("page" => "home", "tingkat" => $gradeValue));
                $gradeIsSelected = $attendanceGrade === $gradeValue;
                ?>
                <a
                    href="<?= htmlspecialchars($gradeUrl, ENT_QUOTES, "UTF-8") ?>"
                    class="inline-flex min-h-9 items-center rounded-lg border px-3 py-2 text-xs font-medium no-underline transition <?= $gradeIsSelected
                        ? "border-blue-700 bg-blue-700 text-white"
                        : "border-slate-200 bg-white text-slate-600 hover:bg-slate-100" ?>"
                    <?= $gradeIsSelected ? 'aria-current="page"' : "" ?>
                >
                    <?= htmlspecialchars($gradeLabel, ENT_QUOTES, "UTF-8") ?>
                    <span class="ml-2 rounded-full px-1.5 py-0.5 text-[10px] tabular-nums <?= $gradeIsSelected ? "bg-white/15 text-white" : "bg-slate-100 text-slate-500" ?>">
                        <?= (int) $gradeCounts[$gradeValue] ?>
                    </span>
                </a>
            <?php } ?>
        </nav>
        <div class="table-responsive overflow-x-auto px-4 sm:px-5">
            <table class="table modern-table mobile-card-table w-full min-w-[940px] border-collapse text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="px-3 py-3">No.</th>
                        <th scope="col" class="px-3 py-3">NIS</th>
                        <th scope="col" class="px-3 py-3">Nama siswa</th>
                        <th scope="col" class="px-3 py-3">Kelas</th>
                        <th scope="col" class="px-3 py-3">Jam masuk</th>
                        <th scope="col" class="px-3 py-3">Jam keluar</th>
                        <th scope="col" class="px-3 py-3">Status</th>
                        <th scope="col" class="px-3 py-3">Tanggal</th>
                        <th scope="col" class="px-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($attendanceRows as $index => $attendance) { ?>
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td data-label="No." class="row-number px-3 py-3.5 tabular-nums text-slate-400"><?= $firstResult + $index ?></td>
                            <td data-label="NIS" class="whitespace-nowrap px-3 py-3.5 tabular-nums"><?= htmlspecialchars($attendance['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Nama siswa" class="student-name px-3 py-3.5 font-medium text-slate-700"><?= htmlspecialchars($attendance['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Kelas" class="whitespace-nowrap px-3 py-3.5"><?= $attendance["kelas"] !== null && trim($attendance["kelas"]) !== ""
                                ? htmlspecialchars($attendance["kelas"], ENT_QUOTES, "UTF-8")
                                : "Belum diatur" ?></td>
                            <td data-label="Jam masuk" class="px-3 py-3.5"><span class="time-badge rounded-md bg-slate-100 px-2 py-1 font-mono text-[11px] tabular-nums text-slate-600"><?= htmlspecialchars($attendance['jam_absen'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Jam keluar" class="px-3 py-3.5"><span class="time-badge rounded-md bg-slate-100 px-2 py-1 font-mono text-[11px] tabular-nums text-slate-600"><?= htmlspecialchars($attendance['jam_keluar'] === null ? "—" : $attendance['jam_keluar'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Status" class="px-3 py-3.5"><span class="attendance-status inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-medium <?= $attendance["status_kehadiran"] === "Terlambat" ? "bg-amber-50 text-amber-700" : "bg-blue-50 text-blue-700" ?>"><?= htmlspecialchars($attendance['status_kehadiran'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Tanggal" class="whitespace-nowrap px-3 py-3.5 tabular-nums"><?= htmlspecialchars($attendance['tanggal'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Aksi" class="actions whitespace-nowrap px-3 py-3.5">
                                <a href="form-edit-absensi.php?nis=<?= urlencode($attendance['nis']) ?>&amp;tanggal=<?= urlencode($attendance['tanggal']) ?>" class="btn btn-sm btn-soft-primary inline-flex items-center rounded-md border border-blue-100 bg-blue-50 px-2.5 py-1.5 text-[11px] font-medium text-blue-700 no-underline transition hover:bg-blue-100">Edit</a>
                                <form action="hapus-absensi.php" method="post" class="inline-flex" onsubmit="return confirm('Hapus data absensi ini?')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, "UTF-8") ?>">
                                    <input type="hidden" name="nis" value="<?= htmlspecialchars($attendance['nis'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="tanggal" value="<?= htmlspecialchars($attendance['tanggal'], ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-sm btn-soft-danger ml-1 inline-flex items-center rounded-md border border-rose-100 bg-rose-50 px-2.5 py-1.5 text-[11px] font-medium text-rose-700 transition hover:bg-rose-100" name="hapus" value="hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (count($attendanceRows) === 0) { ?>
                        <tr class="mobile-empty-row"><td colspan="9" class="empty-state px-4 py-10 text-center text-xs text-slate-500">Belum ada catatan absensi untuk <?= htmlspecialchars($gradeOptions[$attendanceGrade], ENT_QUOTES, "UTF-8") ?>.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="student-list-footer flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="student-results-count text-xs text-slate-500">Menampilkan <?= $firstResult ?>–<?= $lastResult ?> dari <?= $totalRows ?> catatan</p>
            <nav class="student-pagination flex items-center gap-2" aria-label="Halaman daftar absensi">
                <?php if ($currentPage > 1) { ?>
                    <a class="btn btn-light inline-flex min-h-9 items-center rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-medium text-slate-600 no-underline hover:bg-slate-50" href="<?= htmlspecialchars($pageUrl($currentPage - 1), ENT_QUOTES, "UTF-8") ?>">Sebelumnya</a>
                <?php } else { ?>
                    <span class="btn btn-light inline-flex min-h-9 items-center rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-medium text-slate-400" aria-disabled="true">Sebelumnya</span>
                <?php } ?>
                <span class="student-page-number px-1 text-[11px] text-slate-500">Halaman <?= $currentPage ?> dari <?= $totalPages ?></span>
                <?php if ($currentPage < $totalPages) { ?>
                    <a class="btn btn-light inline-flex min-h-9 items-center rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-medium text-slate-600 no-underline hover:bg-slate-50" href="<?= htmlspecialchars($pageUrl($currentPage + 1), ENT_QUOTES, "UTF-8") ?>">Selanjutnya</a>
                <?php } else { ?>
                    <span class="btn btn-light inline-flex min-h-9 items-center rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-medium text-slate-400" aria-disabled="true">Selanjutnya</span>
                <?php } ?>
            </nav>
        </div>
    </section>
</div>
