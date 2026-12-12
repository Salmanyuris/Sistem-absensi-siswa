<?php
require_once __DIR__ . "/ActivityLog.php";

class Attendance
{
    public const STATUSES = array("Hadir", "Terlambat", "Izin", "Sakit", "Alpa");

    private $connection;
    private $activityLog;

    public function __construct($connection)
    {
        $this->connection = $connection;
        $this->activityLog = new ActivityLog($connection);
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
            "SELECT a.nis, a.nama, a.jam_absen, a.jam_keluar, a.tanggal, a.status_kehadiran, a.kelas
             FROM absen a
             WHERE " . $gradeCondition . "
             ORDER BY a.tanggal DESC, a.jam_absen DESC, a.nis ASC
             LIMIT ? OFFSET ?",
            "Gagal menyiapkan daftar absensi"
        );
        mysqli_stmt_bind_param($statement, "ii", $limit, $offset);
        $this->executeStatement($statement, "Gagal memuat daftar absensi");

        $nis = $name = $time = $checkoutTime = $date = $status = $class = null;
        mysqli_stmt_bind_result($statement, $nis, $name, $time, $checkoutTime, $date, $status, $class);
        $rows = array();
        while (mysqli_stmt_fetch($statement)) {
            $rows[] = array(
                "nis" => $nis,
                "nama" => $name,
                "jam_absen" => $time,
                "jam_keluar" => $checkoutTime,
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
            "X" => "UPPER(TRIM(COALESCE(a.kelas, ''))) REGEXP '^X([[:space:]]|[-/]|$)'",
            "XI" => "UPPER(TRIM(COALESCE(a.kelas, ''))) REGEXP '^XI([[:space:]]|[-/]|$)'",
            "XII" => "UPPER(TRIM(COALESCE(a.kelas, ''))) REGEXP '^XII([[:space:]]|[-/]|$)'",
        );

        if (isset($conditions[$grade])) {
            return $conditions[$grade];
        }

        if ($grade === "lainnya") {
            return "(TRIM(COALESCE(a.kelas, '')) = ''
                OR NOT (" . implode(" OR ", $conditions) . "))";
        }

        return "1 = 1";
    }

    public function find($nis, $date)
    {
        $statement = $this->prepareStatement(
            "SELECT nis, nama, jam_absen, jam_keluar, tanggal, status_kehadiran, kelas
             FROM absen WHERE nis = ? AND tanggal = ?",
            "Gagal menyiapkan data absensi"
        );
        mysqli_stmt_bind_param($statement, "is", $nis, $date);
        $this->executeStatement($statement, "Gagal memuat data absensi");

        $foundNis = $name = $time = $checkoutTime = $foundDate = $status = $class = null;
        mysqli_stmt_bind_result($statement, $foundNis, $name, $time, $checkoutTime, $foundDate, $status, $class);
        $found = mysqli_stmt_fetch($statement);
        $this->closeAfterFetch($statement, "Gagal membaca data absensi");

        return $found ? array(
            "nis" => $foundNis,
            "nama" => $name,
            "jam_absen" => $time,
            "jam_keluar" => $checkoutTime,
            "tanggal" => $foundDate,
            "status_kehadiran" => $status,
            "kelas" => $class,
        ) : null;
    }

    public function create($nis, $name, $time, $date, $status, $actor)
    {
        $this->beginTransaction("Gagal memulai pencatatan absensi");
        try {
            $class = $this->studentClass($nis);
            $statement = $this->prepareStatement(
                "INSERT INTO absen (nis, nama, kelas, jam_absen, tanggal, status_kehadiran)
                 VALUES (?, ?, ?, ?, ?, ?)",
                "Gagal menyiapkan penyimpanan absensi"
            );
            mysqli_stmt_bind_param($statement, "isssss", $nis, $name, $class, $time, $date, $status);
            $this->executeStatement($statement, "Gagal menyimpan absensi");
            mysqli_stmt_close($statement);

            $this->activityLog->record(
                $actor,
                "create",
                "attendance",
                $nis . "|" . $date,
                "Absensi ditambahkan"
            );
            $this->commitTransaction("Gagal menyelesaikan pencatatan absensi");
        } catch (RuntimeException $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }
    }

    public function update($nis, $name, $time, $checkoutTime, $date, $status, $originalNis, $originalDate, $actor)
    {
        $this->beginTransaction("Gagal memulai perubahan absensi");
        try {
            $originalClass = $this->attendanceClass($originalNis, $originalDate);
            if ($originalClass === null) {
                throw new RuntimeException("Absensi yang akan diubah sudah tidak tersedia.");
            }
            $class = (int) $nis === (int) $originalNis
                ? $originalClass
                : $this->studentClass($nis);

            $statement = $this->prepareStatement(
                "UPDATE absen
                 SET nis = ?, nama = ?, jam_absen = ?, jam_keluar = ?, tanggal = ?, status_kehadiran = ?, kelas = ?
                 WHERE nis = ? AND tanggal = ?",
                "Gagal menyiapkan perubahan absensi"
            );
            mysqli_stmt_bind_param(
                $statement,
                "issssssis",
                $nis,
                $name,
                $time,
                $checkoutTime,
                $date,
                $status,
                $class,
                $originalNis,
                $originalDate
            );
            $this->executeStatement($statement, "Gagal menyimpan perubahan absensi");
            mysqli_stmt_close($statement);

            $this->activityLog->record(
                $actor,
                "update",
                "attendance",
                $originalNis . "|" . $originalDate,
                "Absensi diperbarui"
            );
            $this->commitTransaction("Gagal menyelesaikan perubahan absensi");
        } catch (RuntimeException $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }
    }

    public function delete($nis, $date, $actor)
    {
        $this->beginTransaction("Gagal memulai penghapusan absensi");
        try {
            $statement = $this->prepareStatement(
                "DELETE FROM absen WHERE nis = ? AND tanggal = ?",
                "Gagal menyiapkan penghapusan absensi"
            );
            mysqli_stmt_bind_param($statement, "is", $nis, $date);
            $this->executeStatement($statement, "Gagal menghapus absensi");

            $deleted = mysqli_stmt_affected_rows($statement) > 0;
            mysqli_stmt_close($statement);
            if ($deleted) {
                $this->activityLog->record(
                    $actor,
                    "delete",
                    "attendance",
                    $nis . "|" . $date,
                    "Absensi dihapus"
                );
            }
            $this->commitTransaction("Gagal menyelesaikan penghapusan absensi");

            return $deleted;
        } catch (RuntimeException $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }
    }

    private function studentClass($nis)
    {
        $statement = $this->prepareStatement(
            "SELECT kelas FROM siswa WHERE nis = ?",
            "Gagal menyiapkan pembacaan kelas siswa"
        );
        mysqli_stmt_bind_param($statement, "i", $nis);
        $this->executeStatement($statement, "Gagal membaca kelas siswa");
        $class = null;
        mysqli_stmt_bind_result($statement, $class);
        $found = mysqli_stmt_fetch($statement);
        $this->closeAfterFetch($statement, "Gagal membaca kelas siswa");

        return $found && $class !== null ? $class : "";
    }

    private function attendanceClass($nis, $date)
    {
        $statement = $this->prepareStatement(
            "SELECT kelas FROM absen WHERE nis = ? AND tanggal = ? FOR UPDATE",
            "Gagal menyiapkan pembacaan kelas absensi"
        );
        mysqli_stmt_bind_param($statement, "is", $nis, $date);
        $this->executeStatement($statement, "Gagal membaca kelas absensi");
        $class = null;
        mysqli_stmt_bind_result($statement, $class);
        $found = mysqli_stmt_fetch($statement);
        $this->closeAfterFetch($statement, "Gagal membaca kelas absensi");

        return $found ? $class : null;
    }

    private function beginTransaction($failureMessage)
    {
        if (!mysqli_begin_transaction($this->connection)) {
            throw new RuntimeException($failureMessage . ": " . mysqli_error($this->connection));
        }
    }

    private function commitTransaction($failureMessage)
    {
        if (!mysqli_commit($this->connection)) {
            $message = mysqli_error($this->connection);
            mysqli_rollback($this->connection);
            throw new RuntimeException($failureMessage . ": " . $message);
        }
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
