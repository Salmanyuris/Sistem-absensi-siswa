<div class="page-intro">
    <div>
        <h2>Rekap absensi</h2>
        <p>Filter catatan berdasarkan tanggal, kelas, dan status kehadiran.</p>
    </div>
    <?php if ($filterError === "") { ?>
        <a href="<?= htmlspecialchars($exportUrl, ENT_QUOTES, "UTF-8") ?>" class="btn btn-light">Unduh CSV</a>
    <?php } ?>
</div>

<section class="panel table-panel">
    <form class="attendance-filter-form" method="get" action="index.php">
        <input type="hidden" name="page" value="rekap">
        <div>
            <label class="form-label" for="attendance-from">Dari tanggal</label>
            <input id="attendance-from" class="form-control" type="date" name="dari" value="<?= htmlspecialchars($filters["dari"], ENT_QUOTES, "UTF-8") ?>">
        </div>
        <div>
            <label class="form-label" for="attendance-to">Sampai tanggal</label>
            <input id="attendance-to" class="form-control" type="date" name="sampai" value="<?= htmlspecialchars($filters["sampai"], ENT_QUOTES, "UTF-8") ?>">
        </div>
        <div>
            <label class="form-label" for="attendance-class">Kelas</label>
            <select id="attendance-class" class="form-select" name="kelas">
                <option value="">Semua kelas</option>
                <?php foreach ($classes as $classOption) { ?>
                    <option value="<?= htmlspecialchars($classOption, ENT_QUOTES, "UTF-8") ?>" <?= $filters["kelas"] === $classOption ? "selected" : "" ?>>
                        <?= htmlspecialchars($classOption, ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label class="form-label" for="attendance-status">Status</label>
            <select id="attendance-status" class="form-select" name="status">
                <option value="">Semua status</option>
                <?php foreach ($attendanceStatuses as $statusOption) { ?>
                    <option value="<?= htmlspecialchars($statusOption, ENT_QUOTES, "UTF-8") ?>" <?= $filters["status"] === $statusOption ? "selected" : "" ?>>
                        <?= htmlspecialchars($statusOption, ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="attendance-filter-actions">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="index.php?page=rekap" class="btn btn-light">Reset</a>
        </div>
    </form>

    <?php if ($filterError !== "") { ?>
        <div class="student-filter-error" role="alert"><?= htmlspecialchars($filterError, ENT_QUOTES, "UTF-8") ?></div>
    <?php } ?>
    <?php if (count($classes) === 0) { ?>
        <p class="attendance-filter-note">Belum ada kelas. Lengkapi data kelas pada menu Data siswa.</p>
    <?php } ?>

    <div class="attendance-summary" aria-live="polite">
        <div><span>Catatan absensi</span><strong><?= $summary["records"] ?></strong></div>
        <div><span>Siswa tercatat</span><strong><?= $summary["students"] ?></strong></div>
        <div><span>Hadir</span><strong><?= $summary["present"] ?></strong></div>
        <div><span>Izin</span><strong><?= $summary["excused"] ?></strong></div>
        <div><span>Sakit</span><strong><?= $summary["sick"] ?></strong></div>
        <div><span>Alpa</span><strong><?= $summary["absent"] ?></strong></div>
    </div>

    <div class="table-responsive">
        <table class="table modern-table align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>NIS</th>
                    <th>Nama siswa</th>
                    <th>Kelas</th>
                    <th>Jam masuk</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attendanceRows as $index => $attendance) { ?>
                    <tr>
                        <td class="row-number"><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($attendance["tanggal"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($attendance["nis"], ENT_QUOTES, "UTF-8") ?></td>
                        <td class="student-name"><?= htmlspecialchars($attendance["nama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= $attendance["kelas"] !== null && $attendance["kelas"] !== ""
                            ? htmlspecialchars($attendance["kelas"], ENT_QUOTES, "UTF-8")
                            : "Belum diatur" ?></td>
                        <td><span class="time-badge"><?= htmlspecialchars($attendance["jam_absen"], ENT_QUOTES, "UTF-8") ?></span></td>
                        <td><span class="attendance-status"><?= htmlspecialchars($attendance["status_kehadiran"], ENT_QUOTES, "UTF-8") ?></span></td>
                    </tr>
                <?php } ?>
                <?php if ($filterError === "" && count($attendanceRows) === 0) { ?>
                    <tr><td colspan="7" class="empty-state">Tidak ada catatan absensi yang sesuai dengan filter.</td></tr>
                <?php } elseif ($filterError !== "") { ?>
                    <tr><td colspan="7" class="empty-state">Perbaiki filter untuk menampilkan rekap absensi.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
