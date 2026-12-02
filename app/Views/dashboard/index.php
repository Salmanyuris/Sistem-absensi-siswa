<div class="page-intro">
    <div>
        <h2>Dashboard kehadiran</h2>
        <p>Ringkasan absensi hari ini dan tren tujuh hari terakhir.</p>
    </div>
    <span class="date-pill"><?= htmlspecialchars(date('d M Y'), ENT_QUOTES, 'UTF-8') ?></span>
</div>

<section class="panel table-panel">
    <div class="panel-heading panel-heading-between">
        <div>
            <h3>Ringkasan hari ini</h3>
            <p><?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <span class="table-label">DASHBOARD</span>
    </div>
    <div class="attendance-summary dashboard-kpis" aria-live="polite">
        <div><span>Total siswa</span><strong><?= $summary["students"] ?></strong></div>
        <div><span>Siswa tercatat</span><strong><?= $summary["recorded_students"] ?></strong></div>
        <div><span>Belum tercatat</span><strong><?= $summary["unrecorded_students"] ?></strong></div>
        <div><span>Catatan hari ini</span><strong><?= $summary["records"] ?></strong></div>
        <div><span>Hadir</span><strong><?= $summary["present"] ?></strong></div>
        <div><span>Izin</span><strong><?= $summary["excused"] ?></strong></div>
        <div><span>Sakit</span><strong><?= $summary["sick"] ?></strong></div>
        <div><span>Alpa</span><strong><?= $summary["absent"] ?></strong></div>
    </div>
</section>

<section class="panel table-panel dashboard-week-panel">
    <div class="panel-heading">
        <div>
            <h3>Tren tujuh hari</h3>
            <p>Jumlah catatan absensi per hari dan rincian statusnya.</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table modern-table align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Total catatan</th>
                    <th>Hadir</th>
                    <th>Izin</th>
                    <th>Sakit</th>
                    <th>Alpa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($weeklyAttendance as $day) { ?>
                    <tr>
                        <td><?= htmlspecialchars($day["tanggal"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= $day["summary"]["records"] ?></td>
                        <td><?= $day["summary"]["present"] ?></td>
                        <td><?= $day["summary"]["excused"] ?></td>
                        <td><?= $day["summary"]["sick"] ?></td>
                        <td><?= $day["summary"]["absent"] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="dashboard-links">
        <a href="index.php?page=home" class="btn btn-primary">Catat absensi</a>
        <a href="index.php?page=rekap" class="btn btn-light">Buka rekap</a>
    </div>
</section>
