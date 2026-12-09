<?php
class Attendance
{
    public const STATUSES = array("Hadir", "Izin", "Sakit", "Alpa");

    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function countsByGrade()
    {
        $gradeCase = "CASE
            WHEN " . $this->gradeCondition("XII") . " THEN 'XII'
            WHEN " . $this->gradeCondition("XI") . " THEN 'XI'
            WHEN " . $this->gradeCondition("X") . " THEN 'X'
            ELSE 'lainnya'
        END";
        $result = mysqli_query(
            $this->connection,
            "SELECT " . $gradeCase . " AS tingkat, COUNT(*) AS jumlah
             FROM absen a
             LEFT JOIN siswa s ON s.nis = a.nis
             GROUP BY tingkat"
        );
        if (!$result) {
            throw new RuntimeException("Gagal menghitung absensi per tingkat: " . mysqli_error($this->connection));
        }

        $counts = array(
            "all" => 0,
            "X" => 0,
            "XI" => 0,
            "XII" => 0,
            "lainnya" => 0,
        );
        while ($row = mysqli_fetch_assoc($result)) {
            $counts[$row["tingkat"]] = (int) $row["jumlah"];
            $counts["all"] += (int) $row["jumlah"];
        }
        mysqli_free_result($result);

        return $counts;
    }

    public function paginate($limit, $offset, $grade = "all")
    {
        $gradeCondition = $this->gradeCondition($grade);
        $statement = $this->prepareStatement(
            "SELECT a.nis, a.nama, a.jam_absen, a.tanggal, a.status_kehadiran, s.kelas
             FROM absen a
             LEFT JOIN siswa s ON s.nis = a.nis
             WHERE " . $gradeCondition . "
             ORDER BY a.tanggal DESC, a.jam_absen DESC, a.nis ASC
             LIMIT ? OFFSET ?",
            "Gagal menyiapkan daftar absensi"
        );
        mysqli_stmt_bind_param($statement, "ii", $limit, $offset);
        $this->executeStatement($statement, "Gagal memuat daftar absensi");

        $nis = $name = $time = $date = $status = $class = null;
        mysqli_stmt_bind_result($statement, $nis, $name, $time, $date, $status, $class);
        $rows = array();
        while (mysqli_stmt_fetch($statement)) {
            $rows[] = array(
                "nis" => $nis,
                "nama" => $name,
                "jam_absen" => $time,
                "tanggal" => $date,
                "status_kehadiran" => $status,
                "kelas" => $class,
            );
        }
        $this->closeAfterFetch($statement, "Gagal membaca daftar absensi");

        return $rows;
    }

    private function gradeCondition($grade)
    {
        $conditions = array(
            "X" => "UPPER(TRIM(COALESCE(s.kelas, ''))) REGEXP '^X([[:space:]]|[-/]|$)'",
            "XI" => "UPPER(TRIM(COALESCE(s.kelas, ''))) REGEXP '^XI([[:space:]]|[-/]|$)'",
            "XII" => "UPPER(TRIM(COALESCE(s.kelas, ''))) REGEXP '^XII([[:space:]]|[-/]|$)'",
        );

        if (isset($conditions[$grade])) {
            return $conditions[$grade];
        }

        if ($grade === "lainnya") {
            return "(s.nis IS NULL
                OR TRIM(COALESCE(s.kelas, '')) = ''
                OR NOT (" . implode(" OR ", $conditions) . "))";
        }

        return "1 = 1";
    }

    public function find($nis, $date)
    {
        $statement = $this->prepareStatement(
            "SELECT nis, nama, jam_absen, tanggal, status_kehadiran
             FROM absen WHERE nis = ? AND tanggal = ?",
            "Gagal menyiapkan data absensi"
        );
        mysqli_stmt_bind_param($statement, "is", $nis, $date);
        $this->executeStatement($statement, "Gagal memuat data absensi");

        $foundNis = $name = $time = $foundDate = $status = null;
        mysqli_stmt_bind_result($statement, $foundNis, $name, $time, $foundDate, $status);
        $found = mysqli_stmt_fetch($statement);
        $this->closeAfterFetch($statement, "Gagal membaca data absensi");

        return $found ? array(
            "nis" => $foundNis,
            "nama" => $name,
            "jam_absen" => $time,
            "tanggal" => $foundDate,
            "status_kehadiran" => $status,
        ) : null;
    }

    public function create($nis, $name, $time, $date, $status)
    {
        $statement = $this->prepareStatement(
            "INSERT INTO absen (nis, nama, jam_absen, tanggal, status_kehadiran)
             VALUES (?, ?, ?, ?, ?)",
            "Gagal menyiapkan penyimpanan absensi"
        );
        mysqli_stmt_bind_param($statement, "issss", $nis, $name, $time, $date, $status);
        $this->executeStatement($statement, "Gagal menyimpan absensi");
        mysqli_stmt_close($statement);
    }

    public function update($nis, $name, $time, $date, $status, $originalNis, $originalDate)
    {
        $statement = $this->prepareStatement(
            "UPDATE absen SET nis = ?, nama = ?, jam_absen = ?, tanggal = ?, status_kehadiran = ?
             WHERE nis = ? AND tanggal = ?",
            "Gagal menyiapkan perubahan absensi"
        );
        mysqli_stmt_bind_param(
            $statement,
            "issssis",
            $nis,
            $name,
            $time,
            $date,
            $status,
            $originalNis,
            $originalDate
        );
        $this->executeStatement($statement, "Gagal menyimpan perubahan absensi");
        mysqli_stmt_close($statement);
    }

    public function delete($nis, $date)
    {
        $statement = $this->prepareStatement(
            "DELETE FROM absen WHERE nis = ? AND tanggal = ?",
            "Gagal menyiapkan penghapusan absensi"
        );
        mysqli_stmt_bind_param($statement, "is", $nis, $date);
        $this->executeStatement($statement, "Gagal menghapus absensi");

        $affectedRows = mysqli_stmt_affected_rows($statement);
        mysqli_stmt_close($statement);

        return $affectedRows > 0;
    }

    private function prepareStatement($sql, $failureMessage)
    {
        $statement = mysqli_prepare($this->connection, $sql);
        if (!$statement) {
            throw new RuntimeException($failureMessage . ": " . mysqli_error($this->connection));
        }

        return $statement;
    }

    private function executeStatement($statement, $failureMessage)
    {
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException($failureMessage . ": " . $message);
        }
    }

    private function closeAfterFetch($statement, $failureMessage)
    {
        $errorNumber = mysqli_stmt_errno($statement);
        $errorMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($errorNumber !== 0) {
            throw new RuntimeException($failureMessage . ": " . $errorMessage);
        }
    }
}
