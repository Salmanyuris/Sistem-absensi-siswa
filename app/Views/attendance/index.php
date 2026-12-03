<div class="page-intro">
    <div>
        <h2>Ringkasan kehadiran</h2>
        <p>Catat kehadiran dan pantau data absensi siswa.</p>
    </div>
    <span class="date-pill"><?= date('d M Y') ?></span>
</div>

<div class="workspace-grid">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div class="section-icon">＋</div>
            <div>
                <h3>Tambah absensi</h3>
                <p>Lengkapi detail kehadiran siswa</p>
            </div>
        </div>
        <form action="proses-tambah-absensi.php" method="post">
            <div class="mb-3">
                <label class="form-label" for="nis">NIS</label>
                <input id="nis" type="text" class="form-control" name="nis" placeholder="Contoh: 10234" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="nama">Nama siswa</label>
                <input id="nama" type="text" class="form-control" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-row">
                <div class="mb-3">
                    <label class="form-label" for="jam_absen">Jam masuk</label>
                    <input id="jam_absen" type="time" class="form-control" name="jam_absen" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="tanggal">Tanggal</label>
                    <input id="tanggal" type="date" class="form-control" name="tanggal" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="status_kehadiran">Status kehadiran</label>
                <select id="status_kehadiran" class="form-select" name="status_kehadiran" required>
                    <?php foreach ($attendanceStatuses as $status) { ?>
                        <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $status === "Hadir" ? "selected" : "" ?>>
                            <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="simpan" value="simpan">Simpan absensi</button>
        </form>
    </section>

    <section class="panel table-panel">
        <div class="panel-heading panel-heading-between">
            <div>
                <h3>Riwayat absensi</h3>
                <p>Data kehadiran siswa terbaru</p>
            </div>
            <span class="table-label">TERCATAT</span>
        </div>
        <?php if ($filterError !== "") { ?>
            <div class="student-filter-error" role="alert"><?= htmlspecialchars($filterError, ENT_QUOTES, "UTF-8") ?></div>
        <?php } ?>
        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIS</th>
                        <th>Nama siswa</th>
                        <th>Jam masuk</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendanceRows as $index => $attendance) { ?>
                        <tr>
                            <td class="row-number"><?= $firstResult + $index ?></td>
                            <td><?= htmlspecialchars($attendance['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="student-name"><?= htmlspecialchars($attendance['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="time-badge"><?= htmlspecialchars($attendance['jam_absen'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><span class="attendance-status"><?= htmlspecialchars($attendance['status_kehadiran'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars($attendance['tanggal'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="actions">
                                <a href="form-edit-absensi.php?nis=<?= urlencode($attendance['nis']) ?>&amp;tanggal=<?= urlencode($attendance['tanggal']) ?>" class="btn btn-sm btn-soft-primary">Edit</a>
                                <form action="hapus-absensi.php" method="post" onsubmit="return confirm('Hapus data absensi ini?')">
                                    <input type="hidden" name="nis" value="<?= htmlspecialchars($attendance['nis'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="tanggal" value="<?= htmlspecialchars($attendance['tanggal'], ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-sm btn-soft-danger" name="hapus" value="hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (count($attendanceRows) === 0) { ?>
                        <tr><td colspan="7" class="empty-state">Belum ada data absensi.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="student-list-footer">
            <p class="student-results-count">Menampilkan <?= $firstResult ?>–<?= $lastResult ?> dari <?= $totalRows ?> catatan</p>
            <nav class="student-pagination" aria-label="Halaman daftar absensi">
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
</div>
