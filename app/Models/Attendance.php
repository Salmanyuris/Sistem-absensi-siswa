<?php
class Attendance
{
    public const STATUSES = array("Hadir", "Izin", "Sakit", "Alpa");

    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function countAll()
    {
        $statement = mysqli_prepare($this->connection, "SELECT COUNT(*) FROM absen");
        if (!$statement || !mysqli_stmt_execute($statement)) {
            $message = $statement ? mysqli_stmt_error($statement) : mysqli_error($this->connection);
            if ($statement) {
                mysqli_stmt_close($statement);
            }
            throw new RuntimeException("Gagal menghitung data absensi: " . $message);
        }

        $count = 0;
        mysqli_stmt_bind_result($statement, $count);
        $fetched = mysqli_stmt_fetch($statement);
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$fetched || $fetchError !== 0) {
            throw new RuntimeException("Gagal membaca jumlah data absensi: " . $fetchMessage);
        }

        return (int) $count;
    }

    public function paginate($limit, $offset)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT nis, nama, jam_absen, tanggal, status_kehadiran
             FROM absen ORDER BY tanggal DESC, jam_absen DESC, nis ASC
             LIMIT ? OFFSET ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan daftar absensi: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "ii", $limit, $offset);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memuat daftar absensi: " . $message);
        }

        $nis = $name = $time = $date = $status = null;
        mysqli_stmt_bind_result($statement, $nis, $name, $time, $date, $status);
        $rows = array();
        while (mysqli_stmt_fetch($statement)) {
            $rows[] = array(
                "nis" => $nis,
                "nama" => $name,
                "jam_absen" => $time,
                "tanggal" => $date,
                "status_kehadiran" => $status,
            );
        }
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($fetchError !== 0) {
            throw new RuntimeException("Gagal membaca daftar absensi: " . $fetchMessage);
        }

        return $rows;
    }

    public function find($nis, $date)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT nis, nama, jam_absen, tanggal, status_kehadiran
             FROM absen WHERE nis = ? AND tanggal = ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan data absensi: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "is", $nis, $date);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memuat data absensi: " . $message);
        }

        $foundNis = $name = $time = $foundDate = $status = null;
        mysqli_stmt_bind_result($statement, $foundNis, $name, $time, $foundDate, $status);
        $found = mysqli_stmt_fetch($statement);
        mysqli_stmt_close($statement);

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
        $statement = mysqli_prepare(
            $this->connection,
            "INSERT INTO absen (nis, nama, jam_absen, tanggal, status_kehadiran)
             VALUES (?, ?, ?, ?, ?)"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan penyimpanan absensi: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "issss", $nis, $name, $time, $date, $status);
        $saved = mysqli_stmt_execute($statement);
        $message = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$saved) {
            throw new RuntimeException("Gagal menyimpan absensi: " . $message);
        }
    }

    public function update($nis, $name, $time, $date, $status, $originalNis, $originalDate)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "UPDATE absen SET nis = ?, nama = ?, jam_absen = ?, tanggal = ?, status_kehadiran = ?
             WHERE nis = ? AND tanggal = ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan perubahan absensi: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "issssis", $nis, $name, $time, $date, $status, $originalNis, $originalDate);
        $saved = mysqli_stmt_execute($statement);
        $message = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$saved) {
            throw new RuntimeException("Gagal menyimpan perubahan absensi: " . $message);
        }
    }

    public function delete($nis, $date)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "DELETE FROM absen WHERE nis = ? AND tanggal = ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan penghapusan absensi: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "is", $nis, $date);
        $deleted = mysqli_stmt_execute($statement);
        $message = mysqli_stmt_error($statement);
        $affectedRows = mysqli_stmt_affected_rows($statement);
        mysqli_stmt_close($statement);
        if (!$deleted) {
            throw new RuntimeException("Gagal menghapus absensi: " . $message);
        }

        return $affectedRows > 0;
    }
}
