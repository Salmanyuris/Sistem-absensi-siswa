<div class="page-intro mb-6">
    <h2 class="text-xl font-semibold tracking-tight text-slate-800">Log aktivitas</h2>
    <p class="mt-1 text-sm text-slate-500">Riwayat perubahan absensi dan data siswa oleh pengguna.</p>
</div>

<section class="panel table-panel overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="panel-heading flex items-center justify-between gap-4 px-5 py-5">
        <div>
            <h3 class="text-sm font-semibold text-slate-800">Aktivitas terbaru</h3>
            <p class="mt-1 text-xs text-slate-500">Log menyimpan identitas pengguna, jenis perubahan, dan waktu.</p>
        </div>
        <span class="rounded-md bg-slate-100 px-2.5 py-1.5 text-[10px] font-semibold tracking-wide text-slate-500">ADMIN</span>
    </div>

    <div class="table-responsive overflow-x-auto px-4 pb-2 sm:px-5">
        <table class="table modern-table mobile-card-table w-full min-w-[820px] border-collapse text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-3 py-3">Waktu</th>
                    <th scope="col" class="px-3 py-3">Pengguna</th>
                    <th scope="col" class="px-3 py-3">Aksi</th>
                    <th scope="col" class="px-3 py-3">Jenis data</th>
                    <th scope="col" class="px-3 py-3">ID data</th>
                    <th scope="col" class="px-3 py-3">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($activities as $activity) { ?>
                    <tr class="transition-colors hover:bg-slate-50/80">
                        <td data-label="Waktu" class="whitespace-nowrap px-3 py-3.5 tabular-nums"><?= htmlspecialchars($activity["created_at"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Pengguna" class="px-3 py-3.5 font-medium text-slate-700"><?= htmlspecialchars($activity["actor_name"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Aksi" class="whitespace-nowrap px-3 py-3.5"><?= htmlspecialchars($actionLabels[$activity["action"]], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Jenis data" class="whitespace-nowrap px-3 py-3.5"><?= htmlspecialchars($entityLabels[$activity["entity_type"]], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="ID data" class="whitespace-nowrap px-3 py-3.5 font-mono text-[11px]"><?= htmlspecialchars($activity["entity_id"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Keterangan" class="px-3 py-3.5"><?= htmlspecialchars($activity["description"], ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php } ?>
                <?php if (count($activities) === 0) { ?>
                    <tr class="mobile-empty-row">
                        <td colspan="6" class="empty-state px-4 py-10 text-center text-xs text-slate-500">Belum ada aktivitas yang tercatat.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-slate-500">Menampilkan <?= $firstResult ?>–<?= $lastResult ?> dari <?= $totalRows ?> aktivitas</p>
        <nav class="responsive-pagination flex items-center gap-2" aria-label="Halaman log aktivitas">
            <?php if ($currentPage > 1) { ?>
                <a class="inline-flex min-h-9 items-center rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-medium text-slate-600 no-underline hover:bg-slate-50" href="<?= htmlspecialchars($pageUrl($currentPage - 1), ENT_QUOTES, "UTF-8") ?>">Sebelumnya</a>
            <?php } else { ?>
                <span class="inline-flex min-h-9 items-center rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-medium text-slate-400" aria-disabled="true">Sebelumnya</span>
            <?php } ?>
            <span class="px-1 text-[11px] text-slate-500">Halaman <?= $currentPage ?> dari <?= $totalPages ?></span>
            <?php if ($currentPage < $totalPages) { ?>
                <a class="inline-flex min-h-9 items-center rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-medium text-slate-600 no-underline hover:bg-slate-50" href="<?= htmlspecialchars($pageUrl($currentPage + 1), ENT_QUOTES, "UTF-8") ?>">Selanjutnya</a>
            <?php } else { ?>
                <span class="inline-flex min-h-9 items-center rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-medium text-slate-400" aria-disabled="true">Selanjutnya</span>
            <?php } ?>
        </nav>
    </div>
</section>
