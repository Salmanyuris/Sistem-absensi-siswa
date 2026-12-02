<div class="page-intro">
    <div>
        <h2>Data siswa</h2>
        <p>Kelola informasi siswa yang terdaftar di sekolah.</p>
    </div>
    <a href="index.php?page=tambah" class="btn btn-primary">＋ Tambah siswa</a>
</div>

<section class="panel table-panel">
    <div class="panel-heading panel-heading-between">
        <div>
            <h3>Daftar siswa</h3>
            <p>Informasi dasar seluruh siswa</p>
        </div>
        <span class="table-label">DATA SISWA</span>
    </div>

    <?php if ($filterError !== "") { ?>
        <div class="student-filter-error" role="alert"><?= htmlspecialchars($filterError, ENT_QUOTES, "UTF-8") ?></div>
    <?php } ?>

    <form class="student-filter-form" method="get" action="index.php">
        <input type="hidden" name="page" value="data">
        <div class="student-search-field">
            <label class="form-label" for="student-search">Cari siswa</label>
            <input id="student-search" class="form-control" type="search" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES, "UTF-8") ?>" placeholder="Cari berdasarkan NIS atau nama">
        </div>
        <div>
            <label class="form-label" for="student-gender">Jenis kelamin</label>
            <select id="student-gender" class="form-select" name="gender">
                <option value="">Semua</option>
                <option value="pria" <?= $gender === "pria" ? "selected" : "" ?>>Pria</option>
                <option value="wanita" <?= $gender === "wanita" ? "selected" : "" ?>>Wanita</option>
            </select>
        </div>
        <div>
            <label class="form-label" for="student-sort">Urutkan</label>
            <select id="student-sort" class="form-select" name="sort">
                <?php foreach ($sortOptions as $sortKey => $sortOption) { ?>
                    <option value="<?= htmlspecialchars($sortKey, ENT_QUOTES, "UTF-8") ?>" <?= $sort === $sortKey ? "selected" : "" ?>>
                        <?= htmlspecialchars($sortOption["label"], ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="student-filter-actions">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="index.php?page=data" class="btn btn-light">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table modern-table align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NIS</th>
                    <th>Nama siswa</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>Jenis kelamin</th>
                    <th>Agama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $index => $student) { ?>
                    <tr>
                        <td class="row-number"><?= $firstResult + $index ?></td>
                        <td><?= htmlspecialchars($student["nis"], ENT_QUOTES, "UTF-8") ?></td>
                        <td class="student-name"><?= htmlspecialchars($student["nama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= $student["kelas"] !== ""
                            ? htmlspecialchars($student["kelas"], ENT_QUOTES, "UTF-8")
                            : "Belum diatur" ?></td>
                        <td><?= htmlspecialchars($student["alamat"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($student["jenis_kelamin"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($student["agama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td class="actions">
                            <a href="index.php?page=detail&amp;id=<?= urlencode($student["nis"]) ?>" class="btn btn-sm btn-light">Detail</a>
                            <a href="form-edit.php?id=<?= urlencode($student["nis"]) ?>" class="btn btn-sm btn-soft-primary">Edit</a>
                            <a href="hapus.php?id=<?= urlencode($student["nis"]) ?>" class="btn btn-sm btn-soft-danger" onclick="return confirm('Hapus data siswa ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if ($totalRows === 0) { ?>
                    <tr><td colspan="8" class="empty-state">Tidak ada siswa yang cocok dengan pencarian.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="student-list-footer">
        <p class="student-results-count">Menampilkan <?= $firstResult ?>–<?= $lastResult ?> dari <?= $totalRows ?> siswa</p>
        <nav class="student-pagination" aria-label="Halaman daftar siswa">
            <?php if ($currentPage > 1) { ?>
                <a class="btn btn-light" href="<?= htmlspecialchars($pageUrl($currentPage - 1), ENT_QUOTES, "UTF-8") ?>">Sebelumnya</a>
            <?php } else { ?>
                <span class="btn btn-light disabled" aria-disabled="true">Sebelumnya</span>
            <?php } ?>
            <span class="student-page-number">Halaman <?= $currentPage ?> dari <?= $totalPages ?></span>
            <?php if ($currentPage < $totalPages) { ?>
                <a class="btn btn-light" href="<?= htmlspecialchars($pageUrl($currentPage + 1), ENT_QUOTES, "UTF-8") ?>">Selanjutnya</a>
            <?php } else { ?>
                <span class="btn btn-light disabled" aria-disabled="true">Selanjutnya</span>
            <?php } ?>
        </nav>
    </div>
</section>
