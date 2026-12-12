<?php
class AttendanceReport
{
    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function classes()
    {
        $result = mysqli_query(
            $this->connection,
            "SELECT kelas
             FROM (
                SELECT kelas FROM siswa WHERE TRIM(kelas) <> ''
                UNION
                SELECT kelas FROM absen WHERE TRIM(kelas) <> ''
             ) AS available_classes
             ORDER BY kelas ASC"
        );
        if (!$result) {
            throw new RuntimeException("Gagal memuat pilihan kelas: " . mysqli_error($this->connection));
        }

        $classes = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $classes[] = $row["kelas"];
        }
        mysqli_free_result($result);
        return $classes;
    }

    public function summary($dateFrom, $dateTo, $class, $status)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT COUNT(*), COUNT(DISTINCT a.nis),
                SUM(a.status_kehadiran = 'Hadir'),
                SUM(a.status_kehadiran = 'Terlambat'),
                SUM(a.status_kehadiran = 'Izin'),
                SUM(a.status_kehadiran = 'Sakit'),
                SUM(a.status_kehadiran = 'Alpa')
             FROM absen a
             WHERE (? = '' OR a.tanggal >= ?)
               AND (? = '' OR a.tanggal <= ?)
               AND (? = '' OR a.kelas = ?)
               AND (? = '' OR a.status_kehadiran = ?)"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan ringkasan rekap: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param(
            $statement,
            "ssssssss",
            $dateFrom,
            $dateFrom,
            $dateTo,
            $dateTo,
            $class,
            $class,
            $status,
            $status
        );
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal menghitung ringkasan rekap: " . $message);
        }

        $records = $students = $present = $late = $excused = $sick = $absent = 0;
        mysqli_stmt_bind_result($statement, $records, $students, $present, $late, $excused, $sick, $absent);
        $fetched = mysqli_stmt_fetch($statement);
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$fetched || $fetchError !== 0) {
            throw new RuntimeException("Gagal membaca ringkasan rekap: " . $fetchMessage);
        }

        return array(
            "records" => (int) $records,
            "students" => (int) $students,
            "present" => (int) $present,
            "late" => (int) $late,
            "excused" => (int) $excused,
            "sick" => (int) $sick,
            "absent" => (int) $absent,
        );
    }

    public function rows($dateFrom, $dateTo, $class, $status)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT a.nis, a.nama, a.jam_absen, a.jam_keluar, a.tanggal, a.status_kehadiran, a.kelas
             FROM absen a
             WHERE (? = '' OR a.tanggal >= ?)
               AND (? = '' OR a.tanggal <= ?)
               AND (? = '' OR a.kelas = ?)
               AND (? = '' OR a.status_kehadiran = ?)
             ORDER BY a.tanggal DESC, a.jam_absen DESC, a.nis ASC"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan daftar rekap: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param(
            $statement,
            "ssssssss",
            $dateFrom,
            $dateFrom,
            $dateTo,
            $dateTo,
            $class,
            $class,
            $status,
            $status
        );
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memuat daftar rekap: " . $message);
        }

        $nis = $name = $time = $checkoutTime = $date = $attendanceStatus = $studentClass = null;
        mysqli_stmt_bind_result($statement, $nis, $name, $time, $checkoutTime, $date, $attendanceStatus, $studentClass);
        $rows = array();
        while (mysqli_stmt_fetch($statement)) {
            $rows[] = array(
                "nis" => $nis,
                "nama" => $name,
                "jam_absen" => $time,
                "jam_keluar" => $checkoutTime,
                "tanggal" => $date,
                "status_kehadiran" => $attendanceStatus,
                "kelas" => $studentClass,
            );
        }
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($fetchError !== 0) {
            throw new RuntimeException("Gagal membaca daftar rekap: " . $fetchMessage);
        }

        return $rows;
    }
}
