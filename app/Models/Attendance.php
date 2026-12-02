<?php
class Attendance
{
    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function all()
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT nis, nama, jam_absen, tanggal FROM absen ORDER BY tanggal DESC, jam_absen DESC, nis ASC"
        );
        if (!$statement || !mysqli_stmt_execute($statement)) {
            $message = $statement ? mysqli_stmt_error($statement) : mysqli_error($this->connection);
            if ($statement) {
                mysqli_stmt_close($statement);
            }
            throw new RuntimeException("Gagal memuat daftar absensi: " . $message);
        }

        $nis = $name = $time = $date = null;
        mysqli_stmt_bind_result($statement, $nis, $name, $time, $date);
        $rows = array();
        while (mysqli_stmt_fetch($statement)) {
            $rows[] = array(
                "nis" => $nis,
                "nama" => $name,
                "jam_absen" => $time,
                "tanggal" => $date,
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
            "SELECT nis, nama, jam_absen, tanggal FROM absen WHERE nis = ? AND tanggal = ?"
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

        $foundNis = $name = $time = $foundDate = null;
        mysqli_stmt_bind_result($statement, $foundNis, $name, $time, $foundDate);
        $found = mysqli_stmt_fetch($statement);
        mysqli_stmt_close($statement);

        return $found ? array(
            "nis" => $foundNis,
            "nama" => $name,
            "jam_absen" => $time,
            "tanggal" => $foundDate,
        ) : null;
    }

    public function create($nis, $name, $time, $date)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "INSERT INTO absen (nis, nama, jam_absen, tanggal) VALUES (?, ?, ?, ?)"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan penyimpanan absensi: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "isss", $nis, $name, $time, $date);
        $saved = mysqli_stmt_execute($statement);
        $message = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$saved) {
            throw new RuntimeException("Gagal menyimpan absensi: " . $message);
        }
    }

    public function update($nis, $name, $time, $date, $originalNis, $originalDate)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "UPDATE absen SET nis = ?, nama = ?, jam_absen = ?, tanggal = ? WHERE nis = ? AND tanggal = ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan perubahan absensi: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "isssis", $nis, $name, $time, $date, $originalNis, $originalDate);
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
