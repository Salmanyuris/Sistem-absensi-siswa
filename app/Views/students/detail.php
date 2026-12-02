<div class="page-intro">
    <div>
        <h2>Detail siswa</h2>
        <p>Identitas dan ringkasan catatan kehadiran siswa.</p>
    </div>
    <div class="page-intro-actions">
        <a href="index.php?page=data" class="btn btn-light">Kembali</a>
        <a href="form-edit.php?id=<?= urlencode($student["nis"]) ?>" class="btn btn-primary">Edit siswa</a>
    </div>
</div>

<div class="student-detail-grid">
    <section class="panel student-detail-panel">
        <div class="panel-heading">
            <div class="section-icon">▦</div>
            <div>
                <h3>Identitas siswa</h3>
                <p>Informasi yang tersimpan pada data siswa</p>
            </div>
        </div>
        <dl class="student-details">
            <div><dt>NIS</dt><dd><?= htmlspecialchars($student["nis"], ENT_QUOTES, "UTF-8") ?></dd></div>
            <div><dt>Nama lengkap</dt><dd><?= htmlspecialchars($student["nama"], ENT_QUOTES, "UTF-8") ?></dd></div>
            <div><dt>Kelas</dt><dd><?= $student["kelas"] !== "" ? htmlspecialchars($student["kelas"], ENT_QUOTES, "UTF-8") : "Belum diatur" ?></dd></div>
            <div><dt>Jenis kelamin</dt><dd><?= htmlspecialchars($student["jenis_kelamin"], ENT_QUOTES, "UTF-8") ?></dd></div>
            <div><dt>Agama</dt><dd><?= htmlspecialchars($student["agama"], ENT_QUOTES, "UTF-8") ?></dd></div>
            <div class="student-detail-address"><dt>Alamat</dt><dd><?= htmlspecialchars($student["alamat"], ENT_QUOTES, "UTF-8") ?></dd></div>
        </dl>
    </section>

    <section class="panel student-attendance-summary">
        <span class="student-summary-label">CATATAN KEHADIRAN</span>
        <strong><?= $attendanceSummary["count"] ?></strong>
        <span>catatan tersimpan</span>
        <div class="student-latest-attendance">
            <span>Terakhir tercatat</span>
            <strong><?= $attendanceSummary["latest"]
                ? htmlspecialchars($attendanceSummary["latest"], ENT_QUOTES, "UTF-8")
                : "Belum ada catatan" ?></strong>
        </div>
    </section>
</div>

<section class="panel table-panel">
    <div class="panel-heading panel-heading-between">
        <div>
            <h3>Riwayat kehadiran</h3>
            <p>Menampilkan hingga 10 catatan terbaru untuk siswa ini.</p>
        </div>
        <span class="table-label">TANGGAL, JAM &amp; STATUS</span>
    </div>
    <div class="table-responsive">
        <table class="table modern-table align-middle">
            <thead><tr><th>No.</th><th>Tanggal</th><th>Jam masuk</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($attendanceHistory as $index => $attendance) { ?>
                    <tr>
                        <td class="row-number"><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($attendance["tanggal"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><span class="time-badge"><?= htmlspecialchars($attendance["jam_absen"], ENT_QUOTES, "UTF-8") ?></span></td>
                        <td><span class="attendance-status"><?= htmlspecialchars($attendance["status_kehadiran"], ENT_QUOTES, "UTF-8") ?></span></td>
                    </tr>
                <?php } ?>
                <?php if (count($attendanceHistory) === 0) { ?>
                    <tr><td colspan="4" class="empty-state">Belum ada riwayat kehadiran untuk siswa ini.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
