<?php
class Dashboard
{
    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function dailySummary($date)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT
                (SELECT COUNT(*) FROM siswa),
                COUNT(*),
                COUNT(DISTINCT nis),
                SUM(status_kehadiran = 'Hadir'),
                SUM(status_kehadiran = 'Terlambat'),
                SUM(status_kehadiran = 'Izin'),
                SUM(status_kehadiran = 'Sakit'),
                SUM(status_kehadiran = 'Alpa')
             FROM absen
             WHERE tanggal = ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan ringkasan dashboard: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "s", $date);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal menghitung ringkasan dashboard: " . $message);
        }

        $students = $records = $recordedStudents = $present = $late = $excused = $sick = $absent = 0;
        mysqli_stmt_bind_result(
            $statement,
            $students,
            $records,
            $recordedStudents,
            $present,
            $late,
            $excused,
            $sick,
            $absent
        );
        $fetched = mysqli_stmt_fetch($statement);
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$fetched || $fetchError !== 0) {
            throw new RuntimeException("Gagal membaca ringkasan dashboard: " . $fetchMessage);
        }

        return array(
            "students" => (int) $students,
            "records" => (int) $records,
            "recorded_students" => (int) $recordedStudents,
            "unrecorded_students" => max(0, (int) $students - (int) $recordedStudents),
            "present" => (int) $present,
            "late" => (int) $late,
            "excused" => (int) $excused,
            "sick" => (int) $sick,
            "absent" => (int) $absent,
        );
    }

    public function lastSevenDays($from, $to)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT tanggal, COUNT(*),
                SUM(status_kehadiran = 'Hadir'),
                SUM(status_kehadiran = 'Terlambat'),
                SUM(status_kehadiran = 'Izin'),
                SUM(status_kehadiran = 'Sakit'),
                SUM(status_kehadiran = 'Alpa')
             FROM absen
             WHERE tanggal >= ? AND tanggal <= ?
             GROUP BY tanggal
             ORDER BY tanggal ASC"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan tren kehadiran: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "ss", $from, $to);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memuat tren kehadiran: " . $message);
        }

        $date = $records = $present = $late = $excused = $sick = $absent = null;
        mysqli_stmt_bind_result($statement, $date, $records, $present, $late, $excused, $sick, $absent);
        $days = array();
        while (mysqli_stmt_fetch($statement)) {
            $days[$date] = array(
                "records" => (int) $records,
                "present" => (int) $present,
                "late" => (int) $late,
                "excused" => (int) $excused,
                "sick" => (int) $sick,
                "absent" => (int) $absent,
            );
        }
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($fetchError !== 0) {
            throw new RuntimeException("Gagal membaca tren kehadiran: " . $fetchMessage);
        }

        return $days;
    }
}
