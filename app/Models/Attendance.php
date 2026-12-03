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
        $statement = $this->prepareStatement(
            "SELECT COUNT(*) FROM absen",
            "Gagal menyiapkan jumlah data absensi"
        );
        $this->executeStatement($statement, "Gagal menghitung data absensi");

        $count = 0;
        mysqli_stmt_bind_result($statement, $count);
        $fetched = mysqli_stmt_fetch($statement);
        $this->closeAfterFetch($statement, "Gagal membaca jumlah data absensi");
        if (!$fetched) {
            throw new RuntimeException("Jumlah data absensi tidak tersedia.");
        }

        return (int) $count;
    }

    public function paginate($limit, $offset)
    {
        $statement = $this->prepareStatement(
            "SELECT nis, nama, jam_absen, tanggal, status_kehadiran
             FROM absen ORDER BY tanggal DESC, jam_absen DESC, nis ASC
             LIMIT ? OFFSET ?",
            "Gagal menyiapkan daftar absensi"
        );
        mysqli_stmt_bind_param($statement, "ii", $limit, $offset);
        $this->executeStatement($statement, "Gagal memuat daftar absensi");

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
        $this->closeAfterFetch($statement, "Gagal membaca daftar absensi");

        return $rows;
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
