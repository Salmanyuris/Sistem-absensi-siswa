<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 24px 28px;
        }
        body {
            color: #1e293b;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9px;
        }
        h1 {
            margin: 0 0 5px;
            font-size: 18px;
        }
        .subtitle {
            margin: 0 0 14px;
            color: #64748b;
            font-size: 9px;
        }
        .filters {
            margin-bottom: 12px;
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .summary {
            margin-bottom: 14px;
            color: #334155;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 7px 6px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        th {
            background: #eff6ff;
            color: #1e3a8a;
            font-size: 8px;
            text-transform: uppercase;
        }
        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        thead {
            display: table-header-group;
        }
        tr {
            page-break-inside: avoid;
        }
        .center {
            text-align: center;
        }
        .muted {
            color: #64748b;
        }
    </style>
</head>
<body>
    <h1>Rekap Absensi Siswa</h1>
    <p class="subtitle">Dicetak pada <?= htmlspecialchars(date("d-m-Y H:i"), ENT_QUOTES, "UTF-8") ?></p>

    <div class="filters">
        <strong>Periode:</strong>
        <?= htmlspecialchars($filters["dari"] !== "" ? $filters["dari"] : "Semua tanggal", ENT_QUOTES, "UTF-8") ?>
        &ndash;
        <?= htmlspecialchars($filters["sampai"] !== "" ? $filters["sampai"] : "Semua tanggal", ENT_QUOTES, "UTF-8") ?>
        &nbsp;&nbsp; <strong>Kelas:</strong>
        <?= htmlspecialchars($filters["kelas"] !== "" ? $filters["kelas"] : "Semua kelas", ENT_QUOTES, "UTF-8") ?>
        &nbsp;&nbsp; <strong>Status:</strong>
        <?= htmlspecialchars($filters["status"] !== "" ? $filters["status"] : "Semua status", ENT_QUOTES, "UTF-8") ?>
    </div>

    <p class="summary">
        <strong><?= $summary["records"] ?></strong> catatan
        &nbsp; | &nbsp; Hadir: <?= $summary["present"] ?>
        &nbsp; | &nbsp; Terlambat: <?= $summary["late"] ?>
        &nbsp; | &nbsp; Izin: <?= $summary["excused"] ?>
        &nbsp; | &nbsp; Sakit: <?= $summary["sick"] ?>
        &nbsp; | &nbsp; Alpa: <?= $summary["absent"] ?>
    </p>

    <table>
        <thead>
            <tr>
                <th class="center">No.</th>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama siswa</th>
                <th>Kelas</th>
                <th>Jam masuk</th>
                <th>Jam keluar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $index => $attendance) { ?>
                <tr>
                    <td class="center"><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($attendance["tanggal"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($attendance["nis"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($attendance["nama"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($attendance["kelas"] !== null && $attendance["kelas"] !== "" ? $attendance["kelas"] : "Belum diatur", ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($attendance["jam_absen"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($attendance["jam_keluar"] === null ? "—" : $attendance["jam_keluar"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($attendance["status_kehadiran"], ENT_QUOTES, "UTF-8") ?></td>
                </tr>
            <?php } ?>
            <?php if (count($rows) === 0) { ?>
                <tr>
                    <td class="center muted" colspan="8">Tidak ada catatan absensi yang sesuai dengan filter.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
