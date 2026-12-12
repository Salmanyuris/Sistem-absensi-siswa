<div class="page-intro dashboard-hero mb-6 flex flex-wrap items-end justify-between gap-4 overflow-hidden rounded-2xl bg-blue-800 px-5 py-6 text-white shadow-sm sm:px-7">
    <div class="dashboard-hero-copy">
        <p class="text-[10px] font-semibold tracking-[.16em] text-blue-200">RINGKASAN SEKOLAH</p>
        <h2 class="mt-2 text-xl font-semibold tracking-tight sm:text-2xl">Selamat datang, <?= htmlspecialchars($currentUser["display_name"], ENT_QUOTES, "UTF-8") ?></h2>
        <p class="mt-1.5 text-xs text-blue-100 sm:text-sm">Pantau kehadiran hari ini dan aktivitas sekolah dalam satu tampilan.</p>
    </div>
    <div class="dashboard-hero-actions flex items-center gap-3">
        <span class="date-pill inline-flex items-center rounded-lg border border-white/20 bg-white/10 px-3 py-2 text-xs font-medium text-white">
            <?= htmlspecialchars(date('d M Y'), ENT_QUOTES, 'UTF-8') ?>
        </span>
        <a href="index.php?page=home" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-white px-4 py-2 text-xs font-semibold text-blue-800 no-underline transition hover:bg-blue-50">Catat absensi</a>
    </div>
</div>

<section class="panel table-panel overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="panel-heading panel-heading-between flex items-center justify-between gap-4 px-5 py-5 sm:px-6">
        <div>
            <h3 class="text-sm font-semibold text-slate-800">Ringkasan hari ini</h3>
            <p class="mt-1 text-xs text-slate-500"><?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <span class="table-label rounded-md bg-slate-100 px-2.5 py-1.5 text-[10px] font-semibold tracking-wide text-slate-500">HARI INI</span>
    </div>
    <div class="attendance-summary dashboard-kpis grid grid-cols-2 gap-3 px-5 pb-5 sm:grid-cols-4 sm:px-6" aria-live="polite">
        <div class="dashboard-kpi rounded-lg border border-slate-100 bg-slate-50/70 p-4"><span class="dashboard-kpi-label block text-xs text-slate-500">Total siswa</span><strong class="dashboard-kpi-value mt-2 block text-2xl font-semibold tabular-nums text-slate-800"><?= $summary["students"] ?></strong></div>
        <div class="dashboard-kpi rounded-lg border border-slate-100 bg-slate-50/70 p-4"><span class="dashboard-kpi-label block text-xs text-slate-500">Siswa tercatat</span><strong class="dashboard-kpi-value mt-2 block text-2xl font-semibold tabular-nums text-blue-700"><?= $summary["recorded_students"] ?></strong></div>
        <div class="dashboard-kpi rounded-lg border border-slate-100 bg-slate-50/70 p-4"><span class="dashboard-kpi-label block text-xs text-slate-500">Belum tercatat</span><strong class="dashboard-kpi-value mt-2 block text-2xl font-semibold tabular-nums text-amber-600"><?= $summary["unrecorded_students"] ?></strong></div>
        <div class="dashboard-kpi rounded-lg border border-slate-100 bg-slate-50/70 p-4"><span class="dashboard-kpi-label block text-xs text-slate-500">Catatan hari ini</span><strong class="dashboard-kpi-value mt-2 block text-2xl font-semibold tabular-nums text-slate-800"><?= $summary["records"] ?></strong></div>
        <div class="dashboard-kpi rounded-lg border border-slate-100 bg-slate-50/70 p-4"><span class="dashboard-kpi-label block text-xs text-slate-500">Hadir</span><strong class="dashboard-kpi-value mt-2 block text-2xl font-semibold tabular-nums text-emerald-700"><?= $summary["present"] ?></strong></div>
        <div class="dashboard-kpi rounded-lg border border-slate-100 bg-slate-50/70 p-4"><span class="dashboard-kpi-label block text-xs text-slate-500">Terlambat</span><strong class="dashboard-kpi-value mt-2 block text-2xl font-semibold tabular-nums text-amber-600"><?= $summary["late"] ?></strong></div>
        <div class="dashboard-kpi rounded-lg border border-slate-100 bg-slate-50/70 p-4"><span class="dashboard-kpi-label block text-xs text-slate-500">Izin</span><strong class="dashboard-kpi-value mt-2 block text-2xl font-semibold tabular-nums text-sky-700"><?= $summary["excused"] ?></strong></div>
        <div class="dashboard-kpi rounded-lg border border-slate-100 bg-slate-50/70 p-4"><span class="dashboard-kpi-label block text-xs text-slate-500">Sakit</span><strong class="dashboard-kpi-value mt-2 block text-2xl font-semibold tabular-nums text-violet-700"><?= $summary["sick"] ?></strong></div>
        <div class="dashboard-kpi rounded-lg border border-slate-100 bg-slate-50/70 p-4"><span class="dashboard-kpi-label block text-xs text-slate-500">Alpa</span><strong class="dashboard-kpi-value mt-2 block text-2xl font-semibold tabular-nums text-rose-700"><?= $summary["absent"] ?></strong></div>
    </div>
</section>

<section class="panel table-panel dashboard-week-panel mt-5 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="panel-heading px-5 py-5 sm:px-6">
        <h3 class="text-sm font-semibold text-slate-800">Tren tujuh hari</h3>
        <p class="mt-1 text-xs text-slate-500">Jumlah catatan absensi per hari dan rincian statusnya.</p>
    </div>
    <div class="table-responsive overflow-x-auto px-4 pb-2 sm:px-6">
        <table class="table modern-table mobile-card-table dashboard-week-table w-full min-w-[720px] table-fixed border-collapse text-xs text-slate-600">
            <thead>
                <tr class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-500">
                    <th scope="col" class="w-[28%] rounded-l-lg px-4 py-3 text-left">Tanggal</th>
                    <th scope="col" class="w-[12%] px-2 py-3 text-center">Total catatan</th>
                    <th scope="col" class="w-[12%] px-2 py-3 text-center">Hadir</th>
                    <th scope="col" class="w-[12%] px-2 py-3 text-center">Terlambat</th>
                    <th scope="col" class="w-[12%] px-2 py-3 text-center">Izin</th>
                    <th scope="col" class="w-[12%] px-2 py-3 text-center">Sakit</th>
                    <th scope="col" class="w-[12%] rounded-r-lg px-2 py-3 text-center">Alpa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($weeklyAttendance as $day) { ?>
                    <tr class="transition-colors hover:bg-slate-50/80">
                        <td data-label="Tanggal" class="whitespace-nowrap px-4 py-3.5 text-left font-medium text-slate-700"><?= htmlspecialchars($day["tanggal"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Total catatan" class="px-2 py-3.5 text-center tabular-nums"><?= $day["summary"]["records"] ?></td>
                        <td data-label="Hadir" class="px-2 py-3.5 text-center tabular-nums"><?= $day["summary"]["present"] ?></td>
                        <td data-label="Terlambat" class="px-2 py-3.5 text-center tabular-nums"><?= $day["summary"]["late"] ?></td>
                        <td data-label="Izin" class="px-2 py-3.5 text-center tabular-nums"><?= $day["summary"]["excused"] ?></td>
                        <td data-label="Sakit" class="px-2 py-3.5 text-center tabular-nums"><?= $day["summary"]["sick"] ?></td>
                        <td data-label="Alpa" class="px-2 py-3.5 text-center tabular-nums"><?= $day["summary"]["absent"] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="dashboard-links flex flex-wrap gap-2 px-5 py-4 sm:px-6">
        <a href="index.php?page=home" class="dashboard-primary-link inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white no-underline transition hover:bg-blue-800">Catat absensi</a>
        <a href="index.php?page=qr" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 no-underline transition hover:bg-slate-50">QR absensi</a>
        <a href="index.php?page=rekap" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 no-underline transition hover:bg-slate-50">Buka rekap</a>
    </div>
</section>
