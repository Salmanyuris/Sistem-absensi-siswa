<div class="page-intro mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="text-xl font-semibold tracking-tight text-slate-800">Data siswa</h2>
        <p class="mt-1 text-sm text-slate-500">Kelola informasi siswa yang terdaftar di sekolah.</p>
    </div>
    <a href="index.php?page=tambah" class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-xs font-semibold text-white no-underline transition hover:bg-blue-800">＋ Tambah siswa</a>
</div>

<section class="panel table-panel overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="panel-heading panel-heading-between flex items-center justify-between gap-4 px-5 py-5">
        <div>
            <h3 class="text-sm font-semibold text-slate-800">Daftar siswa</h3>
            <p class="mt-1 text-xs text-slate-500">Informasi dasar seluruh siswa</p>
        </div>
        <span class="table-label shrink-0 rounded-md bg-slate-100 px-2.5 py-1.5 text-[10px] font-semibold tracking-wide text-slate-500">DATA SISWA</span>
    </div>

    <?php if ($filterError !== "") { ?>
        <div class="student-filter-error mx-5 mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs text-rose-700" role="alert"><?= htmlspecialchars($filterError, ENT_QUOTES, "UTF-8") ?></div>
    <?php } ?>

    <form class="student-filter-form grid grid-cols-1 items-end gap-3 border-y border-slate-100 bg-slate-50/60 px-5 py-4 md:grid-cols-2 xl:grid-cols-[minmax(220px,1fr)_minmax(140px,170px)_minmax(140px,170px)_minmax(140px,170px)_auto]" method="get" action="index.php">
        <input type="hidden" name="page" value="data">
        <div class="student-search-field min-w-0">
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="student-search">Cari siswa</label>
            <input id="student-search" class="form-control w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-xs text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" type="search" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES, "UTF-8") ?>" placeholder="Cari berdasarkan NIS atau nama">
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="student-gender">Jenis kelamin</label>
            <select id="student-gender" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-xs text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="gender">
                <option value="">Semua</option>
                <option value="pria" <?= $gender === "pria" ? "selected" : "" ?>>Pria</option>
                <option value="wanita" <?= $gender === "wanita" ? "selected" : "" ?>>Wanita</option>
            </select>
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="student-class">Kelas</label>
            <select id="student-class" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-xs text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="class">
                <option value="">Semua kelas</option>
                <?php foreach ($classes as $classOption) { ?>
                    <option value="<?= htmlspecialchars($classOption, ENT_QUOTES, "UTF-8") ?>" <?= $class === $classOption ? "selected" : "" ?>><?= htmlspecialchars($classOption, ENT_QUOTES, "UTF-8") ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="student-sort">Urutkan</label>
            <select id="student-sort" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-xs text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="sort">
                <?php foreach ($sortOptions as $sortKey => $sortOption) { ?>
                    <option value="<?= htmlspecialchars($sortKey, ENT_QUOTES, "UTF-8") ?>" <?= $sort === $sortKey ? "selected" : "" ?>>
                        <?= htmlspecialchars($sortOption["label"], ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="student-filter-actions flex gap-2">
            <button type="submit" class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-800">Terapkan</button>
            <a href="index.php?page=data" class="btn btn-light inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-600 no-underline transition hover:bg-slate-100">Reset</a>
        </div>
    </form>

    <div class="table-responsive overflow-x-auto px-4 py-2 sm:px-5">
        <table class="table modern-table mobile-card-table student-mobile-table w-full min-w-[980px] border-collapse text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-3 py-3">No.</th>
                    <th scope="col" class="px-3 py-3">NIS</th>
                    <th scope="col" class="px-3 py-3">Nama siswa</th>
                    <th scope="col" class="px-3 py-3">Kelas</th>
                    <th scope="col" class="px-3 py-3">Alamat</th>
                    <th scope="col" class="px-3 py-3">Jenis kelamin</th>
                    <th scope="col" class="px-3 py-3">Agama</th>
                    <th scope="col" class="px-3 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($students as $index => $student) { ?>
                    <tr class="transition-colors hover:bg-slate-50/80">
                        <td data-label="No." class="row-number px-3 py-3.5 tabular-nums text-slate-400"><?= $firstResult + $index ?></td>
                        <td data-label="NIS" class="whitespace-nowrap px-3 py-3.5 tabular-nums"><?= htmlspecialchars($student["nis"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Nama siswa" class="student-name px-3 py-3.5 font-medium text-slate-700"><?= htmlspecialchars($student["nama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Kelas" class="whitespace-nowrap px-3 py-3.5"><?= $student["kelas"] !== ""
                            ? htmlspecialchars($student["kelas"], ENT_QUOTES, "UTF-8")
                            : "Belum diatur" ?></td>
                        <td data-label="Alamat" class="max-w-[240px] truncate px-3 py-3.5"><?= htmlspecialchars($student["alamat"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Jenis kelamin" class="whitespace-nowrap px-3 py-3.5"><?= htmlspecialchars($student["jenis_kelamin"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Agama" class="whitespace-nowrap px-3 py-3.5"><?= htmlspecialchars($student["agama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td data-label="Aksi" class="actions whitespace-nowrap px-3 py-3.5">
                            <a href="index.php?page=detail&amp;id=<?= urlencode($student["nis"]) ?>" class="btn btn-light inline-flex items-center rounded-md border border-slate-200 px-2.5 py-1.5 text-[11px] font-medium text-slate-600 no-underline transition hover:bg-slate-50">Detail</a>
                            <a href="form-edit.php?id=<?= urlencode($student["nis"]) ?>" class="btn btn-soft-primary ml-1 inline-flex items-center rounded-md border border-blue-100 bg-blue-50 px-2.5 py-1.5 text-[11px] font-medium text-blue-700 no-underline transition hover:bg-blue-100">Edit</a>
                            <form action="hapus.php" method="post" class="ml-1 inline-flex" onsubmit="return confirm('Hapus data siswa ini?')">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($student["nis"], ENT_QUOTES, "UTF-8") ?>">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, "UTF-8") ?>">
                                <button type="submit" name="hapus" value="hapus" class="btn btn-soft-danger inline-flex items-center rounded-md border border-rose-100 bg-rose-50 px-2.5 py-1.5 text-[11px] font-medium text-rose-700 transition hover:bg-rose-100">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                <?php if ($totalRows === 0) { ?>
                    <tr class="mobile-empty-row"><td colspan="8" class="empty-state px-4 py-10 text-center text-xs text-slate-500">Tidak ada siswa yang cocok dengan pencarian.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="student-list-footer flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="student-results-count text-xs text-slate-500">Menampilkan <?= $firstResult ?>–<?= $lastResult ?> dari <?= $totalRows ?> siswa</p>
        <nav class="student-pagination flex items-center gap-2" aria-label="Halaman daftar siswa">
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
