<?php
require_once __DIR__ . "/ActivityLog.php";

class AttendanceQr
{
    const TOKEN_LIFETIME_SECONDS = 90;
    const MAX_PIN_ATTEMPTS = 5;

    private $connection;
    private $activityLog;

    public function __construct($connection)
    {
        $this->connection = $connection;
        $this->activityLog = new ActivityLog($connection);
    }

    public function settings()
    {
        $result = mysqli_query(
            $this->connection,
            "SELECT setting_key, setting_value FROM attendance_settings"
        );
        if (!$result) {
            throw new RuntimeException("Gagal memuat pengaturan absensi QR: " . mysqli_error($this->connection));
        }

        $settings = array("late_cutoff" => "", "site_base_url" => "");
        while ($row = mysqli_fetch_assoc($result)) {
            if (array_key_exists($row["setting_key"], $settings)) {
                $settings[$row["setting_key"]] = $row["setting_value"];
            }
        }
        mysqli_free_result($result);

        return $settings;
    }

    public function saveSettings($lateCutoff, $siteBaseUrl, $actorId)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "INSERT INTO attendance_settings (setting_key, setting_value, updated_by)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE
                setting_value = VALUES(setting_value),
                updated_by = VALUES(updated_by)"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan pengaturan absensi QR: " . mysqli_error($this->connection));
        }

        foreach (array(
            "late_cutoff" => $lateCutoff,
            "site_base_url" => $siteBaseUrl,
        ) as $key => $value) {
            mysqli_stmt_bind_param($statement, "ssi", $key, $value, $actorId);
            if (!mysqli_stmt_execute($statement)) {
                $message = mysqli_stmt_error($statement);
                mysqli_stmt_close($statement);
                throw new RuntimeException("Gagal menyimpan pengaturan absensi QR: " . $message);
            }
        }
        mysqli_stmt_close($statement);
    }

    public function createSession($createdBy)
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash("sha256", $token);

        if (!mysqli_query(
            $this->connection,
            "DELETE FROM attendance_qr_sessions
             WHERE expires_at <= NOW()"
        )) {
            throw new RuntimeException("Gagal membersihkan sesi QR lama: " . mysqli_error($this->connection));
        }
        if (!mysqli_query(
            $this->connection,
            "DELETE FROM attendance_pin_attempts
             WHERE window_started_at < DATE_SUB(NOW(), INTERVAL 1 DAY)"
        )) {
            throw new RuntimeException("Gagal membersihkan percobaan PIN lama: " . mysqli_error($this->connection));
        }

        $statement = mysqli_prepare(
            $this->connection,
            "INSERT INTO attendance_qr_sessions (token_hash, created_by, expires_at)
             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 90 SECOND))"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan sesi QR: " . mysqli_error($this->connection));
        }
        mysqli_stmt_bind_param($statement, "si", $tokenHash, $createdBy);
        $created = mysqli_stmt_execute($statement);
        $message = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$created) {
            throw new RuntimeException("Gagal membuat sesi QR: " . $message);
        }

        return $token;
    }

    public function isSessionValid($token)
    {
        if (!is_string($token) || preg_match('/^[a-f0-9]{64}$/', $token) !== 1) {
            return false;
        }

        $tokenHash = hash("sha256", $token);
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT id FROM attendance_qr_sessions
             WHERE token_hash = ? AND expires_at > NOW() LIMIT 1"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal memeriksa sesi QR: " . mysqli_error($this->connection));
        }
        mysqli_stmt_bind_param($statement, "s", $tokenHash);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memeriksa sesi QR: " . $message);
        }

        mysqli_stmt_bind_result($statement, $sessionId);
        $found = mysqli_stmt_fetch($statement);
        $errorNumber = mysqli_stmt_errno($statement);
        $errorMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($errorNumber !== 0) {
            throw new RuntimeException("Gagal membaca sesi QR: " . $errorMessage);
        }

        return $found === true;
    }

    public function markAttendance($token, $nis, $pin, $action, $remoteAddress, $lateCutoff)
    {
        if (!in_array($action, array("checkin", "checkout"), true)) {
            return array("success" => false, "message" => "Pilih check-in atau check-out.");
        }
        if (!$this->isSessionValid($token)) {
            return array("success" => false, "message" => "QR sudah kedaluwarsa. Minta pengelola menampilkan QR terbaru.");
        }

        $attemptKey = hash(
            "sha256",
            "attendance-pin|" . (string) $remoteAddress . "|" . (string) (int) $nis
        );
        if ($this->lockSecondsRemaining($attemptKey) > 0) {
            return array("success" => false, "message" => "Terlalu banyak percobaan. Coba lagi dalam 15 menit.");
        }

        if (!mysqli_begin_transaction($this->connection)) {
            throw new RuntimeException("Gagal memulai pencatatan absensi mandiri: " . mysqli_error($this->connection));
        }

        try {
            if (!$this->isSessionValid($token)) {
                $this->commitTransaction();
                return array("success" => false, "message" => "QR sudah kedaluwarsa. Minta pengelola menampilkan QR terbaru.");
            }

            $student = $this->studentForUpdate($nis);
            $pinHash = $student && is_string($student["attendance_pin_hash"])
                ? $student["attendance_pin_hash"]
                : '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
            if (!$student || $student["attendance_pin_hash"] === null || !password_verify($pin, $pinHash)) {
                password_verify($pin, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');
                $this->recordFailedAttempt($attemptKey);
                $this->commitTransaction();

                return array("success" => false, "message" => "NIS atau PIN tidak sesuai.");
            }

            if ($this->lockSecondsRemaining($attemptKey) > 0) {
                $this->commitTransaction();
                return array("success" => false, "message" => "Terlalu banyak percobaan. Coba lagi dalam 15 menit.");
            }

            $this->clearFailedAttempts($attemptKey);
            $today = $this->databaseDate();
            $attendance = $this->attendanceForUpdate($nis, $today);
            if ($action === "checkin") {
                if ($attendance !== null) {
                    $this->commitTransaction();
                    return array(
                        "success" => false,
                        "message" => "Check-in hari ini sudah tercatat pada pukul " . $attendance["jam_absen"] . ".",
                    );
                }

                $time = $this->databaseTime();
                $status = $lateCutoff !== "" && substr($time, 0, 5) >= $lateCutoff
                    ? "Terlambat"
                    : "Hadir";
                $class = $student["kelas"] === null ? "" : $student["kelas"];
                $statement = mysqli_prepare(
                    $this->connection,
                    "INSERT INTO absen (nis, nama, kelas, jam_absen, jam_keluar, tanggal, status_kehadiran)
                     VALUES (?, ?, ?, ?, NULL, ?, ?)"
                );
                if (!$statement) {
                    throw new RuntimeException("Gagal menyiapkan check-in QR: " . mysqli_error($this->connection));
                }
                mysqli_stmt_bind_param(
                    $statement,
                    "isssss",
                    $nis,
                    $student["nama"],
                    $class,
                    $time,
                    $today,
                    $status
                );
                $saved = mysqli_stmt_execute($statement);
                $message = mysqli_stmt_error($statement);
                mysqli_stmt_close($statement);
                if (!$saved) {
                    throw new RuntimeException("Gagal menyimpan check-in QR: " . $message);
                }

                $this->activityLog->record(
                    array("display_name" => $student["nama"] . " (Siswa)"),
                    "create",
                    "attendance",
                    (int) $nis . "|" . $today,
                    "Check-in melalui QR"
                );
                $this->commitTransaction();

                return array(
                    "success" => true,
                    "action" => "checkin",
                    "name" => $student["nama"],
                    "class" => $class,
                    "time" => $time,
                    "status" => $status,
                    "message" => "Check-in berhasil dicatat.",
                );
            }

            if ($attendance === null) {
                $this->commitTransaction();
                return array("success" => false, "message" => "Check-in hari ini belum tercatat. Lakukan check-in terlebih dahulu.");
            }
            if ($attendance["jam_keluar"] !== null) {
                $this->commitTransaction();
                return array(
                    "success" => false,
                    "message" => "Check-out hari ini sudah tercatat pada pukul " . $attendance["jam_keluar"] . ".",
                );
            }

            $time = $this->databaseTime();
            $statement = mysqli_prepare(
                $this->connection,
                "UPDATE absen SET jam_keluar = ?
                 WHERE nis = ? AND tanggal = ? AND jam_keluar IS NULL"
            );
            if (!$statement) {
                throw new RuntimeException("Gagal menyiapkan check-out QR: " . mysqli_error($this->connection));
            }
            mysqli_stmt_bind_param($statement, "sis", $time, $nis, $today);
            $saved = mysqli_stmt_execute($statement);
            $message = mysqli_stmt_error($statement);
            $updated = mysqli_stmt_affected_rows($statement) === 1;
            mysqli_stmt_close($statement);
            if (!$saved || !$updated) {
                throw new RuntimeException("Gagal menyimpan check-out QR: " . $message);
            }

            $this->activityLog->record(
                array("display_name" => $student["nama"] . " (Siswa)"),
                "update",
                "attendance",
                (int) $nis . "|" . $today,
                "Check-out melalui QR"
            );
            $this->commitTransaction();

            return array(
                "success" => true,
                "action" => "checkout",
                "name" => $student["nama"],
                "class" => $student["kelas"],
                "time" => $time,
                "status" => $attendance["status_kehadiran"],
                "message" => "Check-out berhasil dicatat.",
            );
        } catch (\Throwable $exception) {
            mysqli_rollback($this->connection);
            throw $exception;
        }
    }

    private function studentForUpdate($nis)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT nama, kelas, attendance_pin_hash
             FROM siswa WHERE nis = ? FOR UPDATE"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan verifikasi siswa: " . mysqli_error($this->connection));
        }
        mysqli_stmt_bind_param($statement, "i", $nis);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memuat siswa untuk verifikasi: " . $message);
        }

        mysqli_stmt_bind_result($statement, $name, $class, $pinHash);
        $found = mysqli_stmt_fetch($statement);
        $errorNumber = mysqli_stmt_errno($statement);
        $errorMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($errorNumber !== 0) {
            throw new RuntimeException("Gagal membaca siswa untuk verifikasi: " . $errorMessage);
        }
        if ($found !== true) {
            return null;
        }

        return array(
            "nama" => $name,
            "kelas" => $class,
            "attendance_pin_hash" => $pinHash,
        );
    }

    private function attendanceForUpdate($nis, $date)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT jam_absen, jam_keluar, status_kehadiran
             FROM absen WHERE nis = ? AND tanggal = ? FOR UPDATE"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan pemeriksaan absensi QR: " . mysqli_error($this->connection));
        }
        mysqli_stmt_bind_param($statement, "is", $nis, $date);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memeriksa absensi QR: " . $message);
        }

        mysqli_stmt_bind_result($statement, $checkinTime, $checkoutTime, $status);
        $found = mysqli_stmt_fetch($statement);
        $errorNumber = mysqli_stmt_errno($statement);
        $errorMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($errorNumber !== 0) {
            throw new RuntimeException("Gagal membaca absensi QR: " . $errorMessage);
        }
        if ($found !== true) {
            return null;
        }

        return array(
            "jam_absen" => $checkinTime,
            "jam_keluar" => $checkoutTime,
            "status_kehadiran" => $status,
        );
    }

    private function databaseDate()
    {
        return $this->databaseValue("SELECT CURDATE()", "Gagal membaca tanggal server database");
    }

    private function databaseTime()
    {
        return $this->databaseValue("SELECT CURTIME()", "Gagal membaca waktu server database");
    }

    private function databaseValue($sql, $failureMessage)
    {
        $result = mysqli_query($this->connection, $sql);
        if (!$result) {
            throw new RuntimeException($failureMessage . ": " . mysqli_error($this->connection));
        }
        $row = mysqli_fetch_row($result);
        mysqli_free_result($result);
        if (!$row || !isset($row[0])) {
            throw new RuntimeException($failureMessage . ".");
        }

        return $row[0];
    }

    private function lockSecondsRemaining($attemptKey)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT GREATEST(0, TIMESTAMPDIFF(SECOND, NOW(), locked_until))
             FROM attendance_pin_attempts
             WHERE attempt_key = ? AND locked_until > NOW()"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal memeriksa pembatasan PIN: " . mysqli_error($this->connection));
        }
        mysqli_stmt_bind_param($statement, "s", $attemptKey);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memeriksa pembatasan PIN: " . $message);
        }

        mysqli_stmt_bind_result($statement, $remaining);
        $found = mysqli_stmt_fetch($statement);
        $errorNumber = mysqli_stmt_errno($statement);
        $errorMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($errorNumber !== 0) {
            throw new RuntimeException("Gagal membaca pembatasan PIN: " . $errorMessage);
        }

        return $found === true ? max(1, (int) $remaining) : 0;
    }

    private function recordFailedAttempt($attemptKey)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "INSERT INTO attendance_pin_attempts (attempt_key, failed_attempts, window_started_at)
             VALUES (?, 0, NOW())
             ON DUPLICATE KEY UPDATE attempt_key = VALUES(attempt_key)"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan pembatasan PIN: " . mysqli_error($this->connection));
        }
        mysqli_stmt_bind_param($statement, "s", $attemptKey);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memperbarui pembatasan PIN: " . $message);
        }
        mysqli_stmt_close($statement);

        $statement = mysqli_prepare(
            $this->connection,
            "SELECT failed_attempts,
                    window_started_at <= DATE_SUB(NOW(), INTERVAL 15 MINUTE),
                    locked_until > NOW()
             FROM attendance_pin_attempts
             WHERE attempt_key = ? FOR UPDATE"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal memeriksa percobaan PIN: " . mysqli_error($this->connection));
        }
        mysqli_stmt_bind_param($statement, "s", $attemptKey);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal membaca percobaan PIN: " . $message);
        }

        mysqli_stmt_bind_result($statement, $failedAttempts, $windowExpired, $alreadyLocked);
        $found = mysqli_stmt_fetch($statement);
        $errorNumber = mysqli_stmt_errno($statement);
        $errorMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($found !== true || $errorNumber !== 0) {
            throw new RuntimeException("Gagal membaca percobaan PIN: " . $errorMessage);
        }
        if ((int) $alreadyLocked === 1) {
            return;
        }

        $windowExpired = (int) $windowExpired === 1;
        $failedAttempts = $windowExpired ? 1 : (int) $failedAttempts + 1;
        $lockNow = $failedAttempts >= self::MAX_PIN_ATTEMPTS ? 1 : 0;
        $statement = mysqli_prepare(
            $this->connection,
            "UPDATE attendance_pin_attempts
             SET failed_attempts = ?,
                 window_started_at = IF(?, NOW(), window_started_at),
                 locked_until = IF(?, DATE_ADD(NOW(), INTERVAL 15 MINUTE), NULL)
             WHERE attempt_key = ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan pembatasan PIN: " . mysqli_error($this->connection));
        }
        mysqli_stmt_bind_param($statement, "iiis", $failedAttempts, $windowExpired, $lockNow, $attemptKey);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal menyimpan pembatasan PIN: " . $message);
        }
        mysqli_stmt_close($statement);
    }

    private function clearFailedAttempts($attemptKey)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "DELETE FROM attendance_pin_attempts WHERE attempt_key = ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan penghapusan percobaan PIN: " . mysqli_error($this->connection));
        }
        mysqli_stmt_bind_param($statement, "s", $attemptKey);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal menghapus percobaan PIN: " . $message);
        }
        mysqli_stmt_close($statement);
    }

    private function commitTransaction()
    {
        if (!mysqli_commit($this->connection)) {
            throw new RuntimeException("Gagal menyelesaikan absensi melalui QR: " . mysqli_error($this->connection));
        }
    }
}
