<?php
require_once __DIR__ . "/ActivityLog.php";

class Student
{
    private $connection;
    private $activityLog;

    public function __construct($connection)
    {
        $this->connection = $connection;
        $this->activityLog = new ActivityLog($connection);
    }

    public function countMatching($search, $gender)
    {
        $searchPattern = "%" . $search . "%";
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT COUNT(*) FROM siswa
             WHERE (? = '' OR CAST(nis AS CHAR) LIKE ? OR nama LIKE ?)
               AND (? = '' OR jenis_kelamin = ?)"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan jumlah data siswa: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "sssss", $search, $searchPattern, $searchPattern, $gender, $gender);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal menghitung data siswa: " . $message);
        }

        $total = 0;
        mysqli_stmt_bind_result($statement, $total);
        $fetched = mysqli_stmt_fetch($statement);
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$fetched || $fetchError !== 0) {
            throw new RuntimeException("Gagal membaca jumlah data siswa: " . $fetchMessage);
        }

        return (int) $total;
    }

    public function search($search, $gender, $orderBy, $limit, $offset)
    {
        $searchPattern = "%" . $search . "%";
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT nis, nama, kelas, alamat, jenis_kelamin, agama FROM siswa
             WHERE (? = '' OR CAST(nis AS CHAR) LIKE ? OR nama LIKE ?)
               AND (? = '' OR jenis_kelamin = ?)
             ORDER BY " . $orderBy . " LIMIT ? OFFSET ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan daftar siswa: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param(
            $statement,
            "sssssii",
            $search,
            $searchPattern,
            $searchPattern,
            $gender,
            $gender,
            $limit,
            $offset
        );
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memuat daftar siswa: " . $message);
        }

        $nis = $name = $class = $address = $studentGender = $religion = null;
        mysqli_stmt_bind_result($statement, $nis, $name, $class, $address, $studentGender, $religion);
        $students = array();
        while (mysqli_stmt_fetch($statement)) {
            $students[] = array(
                "nis" => $nis,
                "nama" => $name,
                "kelas" => $class,
                "alamat" => $address,
                "jenis_kelamin" => $studentGender,
                "agama" => $religion,
            );
        }
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($fetchError !== 0) {
            throw new RuntimeException("Gagal membaca daftar siswa: " . $fetchMessage);
        }

        return $students;
    }

    public function find($nis)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT nis, nama, kelas, alamat, jenis_kelamin, agama,
                    attendance_pin_hash IS NOT NULL AS has_attendance_pin
             FROM siswa WHERE nis = ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan detail siswa: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "i", $nis);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memuat detail siswa: " . $message);
        }

        $foundNis = $name = $class = $address = $gender = $religion = $hasAttendancePin = null;
        mysqli_stmt_bind_result($statement, $foundNis, $name, $class, $address, $gender, $religion, $hasAttendancePin);
        $found = mysqli_stmt_fetch($statement);
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($fetchError !== 0) {
            throw new RuntimeException("Gagal membaca detail siswa: " . $fetchMessage);
        }
        if (!$found) {
            return null;
        }

        return array(
            "nis" => $foundNis,
            "nama" => $name,
            "kelas" => $class,
            "alamat" => $address,
            "jenis_kelamin" => $gender,
            "agama" => $religion,
            "has_attendance_pin" => (bool) $hasAttendancePin,
        );
    }

    public function attendanceSummary($nis)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT COUNT(*), MAX(tanggal) FROM absen WHERE nis = ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan ringkasan absensi siswa: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "i", $nis);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal menghitung ringkasan absensi siswa: " . $message);
        }

        $count = 0;
        $latest = null;
        mysqli_stmt_bind_result($statement, $count, $latest);
        $fetched = mysqli_stmt_fetch($statement);
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$fetched || $fetchError !== 0) {
            throw new RuntimeException("Gagal membaca ringkasan absensi siswa: " . $fetchMessage);
        }

        return array("count" => (int) $count, "latest" => $latest);
    }

    public function attendanceHistory($nis)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT tanggal, kelas, jam_absen, jam_keluar, status_kehadiran
             FROM absen WHERE nis = ? ORDER BY tanggal DESC, jam_absen DESC LIMIT 10"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan riwayat absensi siswa: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "i", $nis);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memuat riwayat absensi siswa: " . $message);
        }

        $date = $class = $time = $checkoutTime = $status = null;
        mysqli_stmt_bind_result($statement, $date, $class, $time, $checkoutTime, $status);
        $history = array();
        while (mysqli_stmt_fetch($statement)) {
            $history[] = array(
                "tanggal" => $date,
                "kelas" => $class,
                "jam_absen" => $time,
                "jam_keluar" => $checkoutTime,
                "status_kehadiran" => $status,
            );
        }
        $fetchError = mysqli_stmt_errno($statement);
        $fetchMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($fetchError !== 0) {
            throw new RuntimeException("Gagal membaca riwayat absensi siswa: " . $fetchMessage);
        }

        return $history;
    }

    public function create($nis, $name, $class, $address, $gender, $religion, $attendancePinHash, $actor)
    {
        if (!mysqli_begin_transaction($this->connection)) {
            throw new RuntimeException("Gagal memulai penyimpanan siswa: " . mysqli_error($this->connection));
        }

        try {
            $statement = mysqli_prepare(
                $this->connection,
                "INSERT INTO siswa (nis, nama, kelas, alamat, jenis_kelamin, agama, attendance_pin_hash)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            if (!$statement) {
                throw new RuntimeException("Gagal menyiapkan penyimpanan siswa: " . mysqli_error($this->connection));
            }

            mysqli_stmt_bind_param(
                $statement,
                "issssss",
                $nis,
                $name,
                $class,
                $address,
                $gender,
                $religion,
                $attendancePinHash
            );
            $saved = mysqli_stmt_execute($statement);
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            if (!$saved) {
                throw new RuntimeException("Gagal menyimpan siswa: " . $message);
            }

            $this->activityLog->record($actor, "create", "student", (string) $nis, "Data siswa ditambahkan");
            if (!mysqli_commit($this->connection)) {
                throw new RuntimeException("Gagal menyelesaikan penyimpanan siswa: " . mysqli_error($this->connection));
            }
        } catch (RuntimeException $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }
    }

    public function update($nis, $originalNis, $name, $class, $address, $gender, $religion, $attendancePinHash, $actor)
    {
        if (!mysqli_begin_transaction($this->connection)) {
            throw new RuntimeException("Gagal memulai perubahan data siswa: " . mysqli_error($this->connection));
        }

        $updatePin = $attendancePinHash !== null;
        $studentStatement = mysqli_prepare(
            $this->connection,
            $updatePin
                ? "UPDATE siswa
                   SET nis = ?, nama = ?, kelas = ?, alamat = ?, jenis_kelamin = ?, agama = ?,
                       attendance_pin_hash = ?
                   WHERE nis = ?"
                : "UPDATE siswa
                   SET nis = ?, nama = ?, kelas = ?, alamat = ?, jenis_kelamin = ?, agama = ?
                   WHERE nis = ?"
        );
        if (!$studentStatement) {
            mysqli_rollback($this->connection);
            throw new RuntimeException("Gagal menyiapkan perubahan siswa: " . mysqli_error($this->connection));
        }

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
                $originalNis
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
                $originalNis
            );
        }
        $saved = mysqli_stmt_execute($studentStatement);
        $message = mysqli_stmt_error($studentStatement);
        mysqli_stmt_close($studentStatement);
        if (!$saved) {
            mysqli_rollback($this->connection);
            throw new RuntimeException("Gagal menyimpan perubahan siswa: " . $message);
        }

        if ($nis !== $originalNis) {
            $attendanceStatement = mysqli_prepare(
                $this->connection,
                "UPDATE absen SET nis = ? WHERE nis = ?"
            );
            if (!$attendanceStatement) {
                mysqli_rollback($this->connection);
                throw new RuntimeException("Gagal menyiapkan pemindahan riwayat absensi: " . mysqli_error($this->connection));
            }

            mysqli_stmt_bind_param($attendanceStatement, "ii", $nis, $originalNis);
            $historySaved = mysqli_stmt_execute($attendanceStatement);
            $message = mysqli_stmt_error($attendanceStatement);
            mysqli_stmt_close($attendanceStatement);
            if (!$historySaved) {
                mysqli_rollback($this->connection);
                throw new RuntimeException("Gagal memperbarui riwayat absensi siswa: " . $message);
            }
        }

        try {
            $this->activityLog->record(
                $actor,
                "update",
                "student",
                (string) $originalNis,
                "Data siswa diperbarui"
            );
        } catch (RuntimeException $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }

        if (!mysqli_commit($this->connection)) {
            $message = mysqli_error($this->connection);
            mysqli_rollback($this->connection);
            throw new RuntimeException("Gagal menyelesaikan perubahan siswa: " . $message);
        }
    }

    public function delete($nis, $actor)
    {
        if (!mysqli_begin_transaction($this->connection)) {
            throw new RuntimeException("Gagal memulai penghapusan siswa: " . mysqli_error($this->connection));
        }

        try {
            $statement = mysqli_prepare($this->connection, "DELETE FROM siswa WHERE nis = ?");
            if (!$statement) {
                throw new RuntimeException("Gagal menyiapkan penghapusan siswa: " . mysqli_error($this->connection));
            }

            mysqli_stmt_bind_param($statement, "i", $nis);
            $deleted = mysqli_stmt_execute($statement);
            $message = mysqli_stmt_error($statement);
            $affectedRows = mysqli_stmt_affected_rows($statement);
            mysqli_stmt_close($statement);
            if (!$deleted) {
                throw new RuntimeException("Gagal menghapus siswa: " . $message);
            }

            if ($affectedRows > 0) {
                $this->activityLog->record($actor, "delete", "student", (string) $nis, "Data siswa dihapus");
            }
            if (!mysqli_commit($this->connection)) {
                throw new RuntimeException("Gagal menyelesaikan penghapusan siswa: " . mysqli_error($this->connection));
            }

            return $affectedRows > 0;
        } catch (RuntimeException $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }
    }
}
