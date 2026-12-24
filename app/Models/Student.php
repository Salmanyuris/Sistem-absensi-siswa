<?php

require_once __DIR__ . "/DatabaseModel.php";
require_once __DIR__ . "/ActivityLog.php";

class Student extends DatabaseModel
{
    private $activityLog;

    public function __construct($connection)
    {
        parent::__construct($connection);
        $this->activityLog = new ActivityLog($connection);
    }

    public function classes()
    {
        $result = mysqli_query(
            $this->connection,
            "SELECT DISTINCT kelas FROM siswa WHERE TRIM(kelas) <> '' ORDER BY kelas ASC",
        );
        if (!$result) {
            throw new RuntimeException("Gagal memuat pilihan kelas: " . mysqli_error($this->connection));
        }

        $classes = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $classes[] = $row["kelas"];
        }
        mysqli_free_result($result);

        return $classes;
    }

    public function countMatching($search, $gender, $class)
    {
        $searchPattern = "%" . $search . "%";
        $statement = $this->prepareStatement(
            "SELECT COUNT(*) FROM siswa
             WHERE (? = '' OR CAST(nis AS CHAR) LIKE ? OR nama LIKE ?)
               AND (? = '' OR jenis_kelamin = ?)
               AND (? = '' OR kelas = ?)",
            "Gagal menyiapkan jumlah data siswa",
        );
        mysqli_stmt_bind_param($statement, "sssssss", $search, $searchPattern, $searchPattern, $gender, $gender, $class, $class);
        $this->executeStatement($statement, "Gagal menghitung data siswa");

        $total = 0;
        mysqli_stmt_bind_result($statement, $total);
        $fetched = mysqli_stmt_fetch($statement);
        $this->closeAfterFetch($statement, "Gagal membaca jumlah data siswa");
        if (!$fetched) {
            throw new RuntimeException("Gagal membaca jumlah data siswa.");
        }

        return (int) $total;
    }

    public function search($search, $gender, $class, $orderBy, $limit, $offset)
    {
        $searchPattern = "%" . $search . "%";
        $statement = $this->prepareStatement(
            "SELECT nis, nama, kelas, alamat, jenis_kelamin, agama FROM siswa
             WHERE (? = '' OR CAST(nis AS CHAR) LIKE ? OR nama LIKE ?)
               AND (? = '' OR jenis_kelamin = ?)
               AND (? = '' OR kelas = ?)
             ORDER BY " . $orderBy . " LIMIT ? OFFSET ?",
            "Gagal menyiapkan daftar siswa",
        );

        mysqli_stmt_bind_param(
            $statement,
            "sssssssii",
            $search,
            $searchPattern,
            $searchPattern,
            $gender,
            $gender,
            $class,
            $class,
            $limit,
            $offset,
        );
        $this->executeStatement($statement, "Gagal memuat daftar siswa");

        $nis = $name = $class = $address = $studentGender = $religion = null;
        mysqli_stmt_bind_result($statement, $nis, $name, $class, $address, $studentGender, $religion);
        $students = [];
        while (mysqli_stmt_fetch($statement)) {
            $students[] = [
                "nis" => $nis,
                "nama" => $name,
                "kelas" => $class,
                "alamat" => $address,
                "jenis_kelamin" => $studentGender,
                "agama" => $religion,
            ];
        }
        $this->closeAfterFetch($statement, "Gagal membaca daftar siswa");

        return $students;
    }

    public function find($nis)
    {
        $statement = $this->prepareStatement(
            "SELECT nis, nama, kelas, alamat, jenis_kelamin, agama,
                    attendance_pin_hash IS NOT NULL AS has_attendance_pin
             FROM siswa WHERE nis = ?",
            "Gagal menyiapkan detail siswa",
        );

        mysqli_stmt_bind_param($statement, "i", $nis);
        $this->executeStatement($statement, "Gagal memuat detail siswa");

        $foundNis = $name = $class = $address = $gender = $religion = $hasAttendancePin = null;
        mysqli_stmt_bind_result($statement, $foundNis, $name, $class, $address, $gender, $religion, $hasAttendancePin);
        $found = mysqli_stmt_fetch($statement);
        $this->closeAfterFetch($statement, "Gagal membaca detail siswa");
        if (!$found) {
            return null;
        }

        return [
            "nis" => $foundNis,
            "nama" => $name,
            "kelas" => $class,
            "alamat" => $address,
            "jenis_kelamin" => $gender,
            "agama" => $religion,
            "has_attendance_pin" => (bool) $hasAttendancePin,
        ];
    }

    public function attendanceSummary($nis)
    {
        $statement = $this->prepareStatement(
            "SELECT COUNT(*), MAX(tanggal) FROM absen WHERE nis = ?",
            "Gagal menyiapkan ringkasan absensi siswa",
        );

        mysqli_stmt_bind_param($statement, "i", $nis);
        $this->executeStatement($statement, "Gagal menghitung ringkasan absensi siswa");

        $count = 0;
        $latest = null;
        mysqli_stmt_bind_result($statement, $count, $latest);
        $fetched = mysqli_stmt_fetch($statement);
        $this->closeAfterFetch($statement, "Gagal membaca ringkasan absensi siswa");
        if (!$fetched) {
            throw new RuntimeException("Gagal membaca ringkasan absensi siswa.");
        }

        return ["count" => (int) $count, "latest" => $latest];
    }

    public function attendanceHistory($nis)
    {
        $statement = $this->prepareStatement(
            "SELECT tanggal, kelas, jam_absen, jam_keluar, status_kehadiran
             FROM absen WHERE nis = ? ORDER BY tanggal DESC, jam_absen DESC LIMIT 10",
            "Gagal menyiapkan riwayat absensi siswa",
        );

        mysqli_stmt_bind_param($statement, "i", $nis);
        $this->executeStatement($statement, "Gagal memuat riwayat absensi siswa");

        $date = $class = $time = $checkoutTime = $status = null;
        mysqli_stmt_bind_result($statement, $date, $class, $time, $checkoutTime, $status);
        $history = [];
        while (mysqli_stmt_fetch($statement)) {
            $history[] = [
                "tanggal" => $date,
                "kelas" => $class,
                "jam_absen" => $time,
                "jam_keluar" => $checkoutTime,
                "status_kehadiran" => $status,
            ];
        }
        $this->closeAfterFetch($statement, "Gagal membaca riwayat absensi siswa");

        return $history;
    }

    public function create($nis, $name, $class, $address, $gender, $religion, $attendancePinHash, $actor)
    {
        $this->beginTransaction("Gagal memulai penyimpanan siswa");
        try {
            $statement = $this->prepareStatement(
                "INSERT INTO siswa (nis, nama, kelas, alamat, jenis_kelamin, agama, attendance_pin_hash)
                 VALUES (?, ?, ?, ?, ?, ?, ?)",
                "Gagal menyiapkan penyimpanan siswa",
            );

            mysqli_stmt_bind_param(
                $statement,
                "issssss",
                $nis,
                $name,
                $class,
                $address,
                $gender,
                $religion,
                $attendancePinHash,
            );
            $this->executeStatement($statement, "Gagal menyimpan siswa");
            mysqli_stmt_close($statement);

            $this->activityLog->record($actor, "create", "student", (string) $nis, "Data siswa ditambahkan");
            $this->commitTransaction("Gagal menyelesaikan penyimpanan siswa");
        } catch (RuntimeException $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }
    }

    public function update($nis, $originalNis, $name, $class, $address, $gender, $religion, $attendancePinHash, $actor)
    {
        $this->beginTransaction("Gagal memulai perubahan data siswa");
        try {
            $updatePin = $attendancePinHash !== null;
            $studentStatement = $this->prepareStatement(
                $updatePin
                    ? "UPDATE siswa
                       SET nis = ?, nama = ?, kelas = ?, alamat = ?, jenis_kelamin = ?, agama = ?,
                           attendance_pin_hash = ?
                       WHERE nis = ?"
                    : "UPDATE siswa
                       SET nis = ?, nama = ?, kelas = ?, alamat = ?, jenis_kelamin = ?, agama = ?
                       WHERE nis = ?",
                "Gagal menyiapkan perubahan siswa",
            );

            if ($updatePin) {
                mysqli_stmt_bind_param(
                    $studentStatement,
                    "issssssi",
                    $nis,
                    $name,
                    $class,
                    $address,
                    $gender,
                    $religion,
                    $attendancePinHash,
                    $originalNis,
                );
            } else {
                mysqli_stmt_bind_param(
                    $studentStatement,
                    "isssssi",
                    $nis,
                    $name,
                    $class,
                    $address,
                    $gender,
                    $religion,
                    $originalNis,
                );
            }
            $this->executeStatement($studentStatement, "Gagal menyimpan perubahan siswa");
            mysqli_stmt_close($studentStatement);

            if ($nis !== $originalNis) {
                $attendanceStatement = $this->prepareStatement(
                    "UPDATE absen SET nis = ? WHERE nis = ?",
                    "Gagal menyiapkan pemindahan riwayat absensi",
                );
                mysqli_stmt_bind_param($attendanceStatement, "ii", $nis, $originalNis);
                $this->executeStatement($attendanceStatement, "Gagal memperbarui riwayat absensi siswa");
                mysqli_stmt_close($attendanceStatement);
            }

            $this->activityLog->record(
                $actor,
                "update",
                "student",
                (string) $originalNis,
                "Data siswa diperbarui",
            );
            $this->commitTransaction("Gagal menyelesaikan perubahan siswa");
        } catch (RuntimeException $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }
    }

    public function delete($nis, $actor)
    {
        $this->beginTransaction("Gagal memulai penghapusan siswa");
        try {
            $statement = $this->prepareStatement(
                "DELETE FROM siswa WHERE nis = ?",
                "Gagal menyiapkan penghapusan siswa",
            );

            mysqli_stmt_bind_param($statement, "i", $nis);
            $this->executeStatement($statement, "Gagal menghapus siswa");
            $affectedRows = mysqli_stmt_affected_rows($statement);
            mysqli_stmt_close($statement);

            if ($affectedRows > 0) {
                $this->activityLog->record($actor, "delete", "student", (string) $nis, "Data siswa dihapus");
            }
            $this->commitTransaction("Gagal menyelesaikan penghapusan siswa");

            return $affectedRows > 0;
        } catch (RuntimeException $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }
    }
}
