<div class="page-intro mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="text-xl font-semibold tracking-tight text-slate-800">Rekap absensi</h2>
        <p class="mt-1 text-sm text-slate-500">Filter catatan berdasarkan tanggal, kelas, dan status kehadiran.</p>
    </div>
    <?php if ($filterError === "") { ?>
        <div class="flex flex-wrap gap-2">
            <a href="<?= htmlspecialchars($exportUrl, ENT_QUOTES, "UTF-8") ?>" class="btn btn-light inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 no-underline transition hover:bg-slate-50">Unduh CSV</a>
            <a href="<?= htmlspecialchars($exportPdfUrl, ENT_QUOTES, "UTF-8") ?>" class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-xs font-semibold text-white no-underline transition hover:bg-blue-800">Unduh PDF</a>
        </div>
    <?php } ?>
</div>

<section class="panel table-panel overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <form class="attendance-filter-form grid grid-cols-1 items-end gap-3 border-b border-slate-100 bg-slate-50/60 px-5 py-4 sm:grid-cols-2 xl:grid-cols-[repeat(4,minmax(130px,1fr))_auto]" method="get" action="index.php">
        <input type="hidden" name="page" value="rekap">
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="attendance-from">Dari tanggal</label>
            <input id="attendance-from" class="form-control w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-xs text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" type="date" name="dari" value="<?= htmlspecialchars($filters["dari"], ENT_QUOTES, "UTF-8") ?>">
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="attendance-to">Sampai tanggal</label>
            <input id="attendance-to" class="form-control w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-xs text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" type="date" name="sampai" value="<?= htmlspecialchars($filters["sampai"], ENT_QUOTES, "UTF-8") ?>">
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="attendance-class">Kelas</label>
            <select id="attendance-class" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-xs text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="kelas">
                <option value="">Semua kelas</option>
                <?php foreach ($classes as $classOption) { ?>
                    <option value="<?= htmlspecialchars($classOption, ENT_QUOTES, "UTF-8") ?>" <?= $filters["kelas"] === $classOption ? "selected" : "" ?>>
                        <?= htmlspecialchars($classOption, ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="attendance-status">Status</label>
            <select id="attendance-status" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-xs text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="status">
                <option value="">Semua status</option>
                <?php foreach ($attendanceStatuses as $statusOption) { ?>
                    <option value="<?= htmlspecialchars($statusOption, ENT_QUOTES, "UTF-8") ?>" <?= $filters["status"] === $statusOption ? "selected" : "" ?>>
                        <?= htmlspecialchars($statusOption, ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="attendance-filter-actions flex gap-2">
            <button type="submit" class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-800">Terapkan</button>
            <a href="index.php?page=rekap" class="btn btn-light inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-600 no-underline transition hover:bg-slate-100">Reset</a>
        </div>
    </form>

    <?php if ($filterError !== "") { ?>
        <div class="student-filter-error mx-5 mt-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs text-rose-700" role="alert"><?= htmlspecialchars($filterError, ENT_QUOTES, "UTF-8") ?></div>
    <?php } ?>
    <?php if (count($classes) === 0) { ?>
        <p class="attendance-filter-note mx-5 mt-4 rounded-lg bg-amber-50 px-3 py-2.5 text-xs text-amber-800">Belum ada kelas. Lengkapi data kelas pada menu Data siswa.</p>
    <?php } ?>

    <div class="attendance-summary grid grid-cols-2 gap-3 px-5 py-5 sm:grid-cols-3 xl:grid-cols-7">
        <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-3.5"><span class="block text-xs text-slate-500">Catatan absensi</span><strong class="mt-1.5 block text-xl font-semibold tabular-nums text-slate-800"><?= $summary["records"] ?></strong></div>
        <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-3.5"><span class="block text-xs text-slate-500">Siswa tercatat</span><strong class="mt-1.5 block text-xl font-semibold tabular-nums text-blue-700"><?= $summary["students"] ?></strong></div>
        <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-3.5"><span class="block text-xs text-slate-500">Hadir</span><strong class="mt-1.5 block text-xl font-semibold tabular-nums text-emerald-700"><?= $summary["present"] ?></strong></div>
        <div class="rounded-lg border border-amber-100 bg-amber-50/70 p-3.5"><span class="block text-xs text-amber-700">Terlambat</span><strong class="mt-1.5 block text-xl font-semibold tabular-nums text-amber-700"><?= $summary["late"] ?></strong></div>
        <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-3.5"><span class="block text-xs text-slate-500">Izin</span><strong class="mt-1.5 block text-xl font-semibold tabular-nums text-sky-700"><?= $summary["excused"] ?></strong></div>
        <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-3.5"><span class="block text-xs text-slate-500">Sakit</span><strong class="mt-1.5 block text-xl font-semibold tabular-nums text-violet-700"><?= $summary["sick"] ?></strong></div>
        <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-3.5"><span class="block text-xs text-slate-500">Alpa</span><strong class="mt-1.5 block text-xl font-semibold tabular-nums text-rose-700"><?= $summary["absent"] ?></strong></div>
    </div>

    <div class="table-responsive overflow-x-auto px-4 pb-4 sm:px-5">
        <table class="table modern-table mobile-card-table w-full min-w-[900px] border-collapse text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-3 py-3">No.</th>
                    <th scope="col" class="px-3 py-3">Tanggal</th>
                    <th scope="col" class="px-3 py-3">NIS</th>
                    <th scope="col" class="px-3 py-3">Nama siswa</th>
                    <th scope="col" class="px-3 py-3">Kelas</th>
                    <th scope="col" class="px-3 py-3">Jam masuk</th>
                    <th scope="col" class="px-3 py-3">Jam keluar</th>
                    <th scope="col" class="px-3 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($attendanceRows as $index => $attendance) { ?>
                    <tr class="transition-colors hover:bg-slate-50/80">
                        <td data-label="No." class="row-number px-3 py-3.5 tabular-nums text-slate-400"><?= $index + 1 ?></td>
                        <td data-label="Tanggal" class="whitespace-nowrap px-3 py-3.5 tabular-nums"><?= htmlspecialchars($attendance["tanggal"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="NIS" class="whitespace-nowrap px-3 py-3.5 tabular-nums"><?= htmlspecialchars($attendance["nis"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Nama siswa" class="student-name px-3 py-3.5 font-medium text-slate-700"><?= htmlspecialchars($attendance["nama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Kelas" class="whitespace-nowrap px-3 py-3.5"><?= $attendance["kelas"] !== null && $attendance["kelas"] !== ""
                            ? htmlspecialchars($attendance["kelas"], ENT_QUOTES, "UTF-8")
                            : "Belum diatur" ?></td>
                        <td data-label="Jam masuk" class="whitespace-nowrap px-3 py-3.5"><span class="time-badge rounded-md bg-slate-100 px-2 py-1 font-mono text-[11px] tabular-nums text-slate-600"><?= htmlspecialchars($attendance["jam_absen"], ENT_QUOTES, "UTF-8") ?></span></td>
                        <td data-label="Jam keluar" class="whitespace-nowrap px-3 py-3.5"><span class="time-badge rounded-md bg-slate-100 px-2 py-1 font-mono text-[11px] tabular-nums text-slate-600"><?= htmlspecialchars($attendance["jam_keluar"] === null ? "—" : $attendance["jam_keluar"], ENT_QUOTES, "UTF-8") ?></span></td>
                        <td data-label="Status" class="px-3 py-3.5"><span class="attendance-status inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-medium <?= $attendance["status_kehadiran"] === "Terlambat" ? "bg-amber-50 text-amber-700" : "bg-blue-50 text-blue-700" ?>"><?= htmlspecialchars($attendance["status_kehadiran"], ENT_QUOTES, "UTF-8") ?></span></td>
                    </tr>
                <?php } ?>
                <?php if ($filterError === "" && count($attendanceRows) === 0) { ?>
                    <tr class="mobile-empty-row"><td colspan="8" class="empty-state px-4 py-10 text-center text-xs text-slate-500">Tidak ada catatan absensi yang sesuai dengan filter.</td></tr>
                <?php } elseif ($filterError !== "") { ?>
                    <tr class="mobile-empty-row"><td colspan="8" class="empty-state px-4 py-10 text-center text-xs text-slate-500">Perbaiki filter untuk menampilkan rekap absensi.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
