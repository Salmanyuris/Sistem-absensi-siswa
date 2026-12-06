<?php
require_once __DIR__ . "/../../app-helpers.php";
require_once __DIR__ . "/../../koneksi.php";

class AuthController
{
    private $connection;

    public function __construct()
    {
        $this->connection = $GLOBALS["koneksi"];
    }

    public function login()
    {
        $user = auth_current_user();
        if ($user !== null) {
            auth_require_authenticated(true);
            if (auth_current_user()["must_change_password"]) {
                redirect_to("change-password.php");
            }
            redirect_to("index.php?page=dashboard");
        }

        $loginError = "";
        if (isset($_GET["expired"])) {
            $loginError = "Sesi Anda berakhir. Silakan masuk kembali.";
        } elseif (isset($_GET["disabled"])) {
            $loginError = "Akun tidak aktif atau tidak tersedia. Hubungi administrator sekolah.";
        }
        $loginSuccess = isset($_GET["setup"])
            ? "Akun administrator berhasil dibuat. Silakan masuk."
            : (isset($_GET["registered"])
                ? "Pendaftaran berhasil. Akun Anda menunggu persetujuan administrator."
                : "");
        $schemaReady = $this->connection && $this->authTablesReady();
        if (!$this->connection) {
            http_response_code(503);
            $loginError = "Database absensi tidak dapat dihubungkan. Pastikan MySQL aktif dan koneksi database benar.";
        } elseif (!$schemaReady) {
            http_response_code(503);
            $loginError = "Login belum disiapkan. Jalankan migrasi-login.sql, migrasi-manajemen-akses.sql, dan migrasi-pengaturan-profil.sql pada database absensi.";
        }

        $hasAdmin = $schemaReady ? $this->hasAdmin() : null;
        if ($schemaReady && $hasAdmin === null) {
            http_response_code(503);
            $loginError = "Status akun administrator tidak dapat diperiksa. Coba lagi nanti.";
        }
        $hasActiveAdmin = $schemaReady && $hasAdmin !== null ? $this->hasActiveAdmin() : null;
        if ($schemaReady && $hasAdmin !== null && $hasActiveAdmin === null) {
            http_response_code(503);
            $loginError = "Status administrator aktif tidak dapat diperiksa. Coba lagi nanti.";
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && $schemaReady && $hasAdmin !== null) {
            if (!csrf_token_is_valid($_POST)) {
                $loginError = "Form sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.";
            } else {
                $username = strtolower(request_string($_POST, "username"));
                $password = $this->readPassword($_POST, "password");
                $attemptKey = $this->attemptKey($username);
                $blocked = $this->isBlocked($attemptKey);

                if ($blocked === null) {
                    $loginError = "Login tidak tersedia sementara. Coba lagi nanti.";
                } elseif ($blocked) {
                    $loginError = "Login ditahan sementara. Tunggu 15 menit sebelum mencoba kembali.";
                } elseif (preg_match('/^[a-zA-Z0-9._-]{3,32}$/', $username) && strlen($password) <= 72) {
                    $current = $this->findUser($username);
                    if ($current === false) {
                        $loginError = "Login tidak tersedia sementara. Coba lagi nanti.";
                    } elseif ($current !== null && password_verify($password, $current["password_hash"])) {
                        if ($current["status"] !== "active") {
                            $loginError = $current["status"] === "pending"
                                ? "Pendaftaran Anda masih menunggu persetujuan administrator."
                                : "Akun tidak aktif. Hubungi administrator sekolah.";
                        } else {
                            $this->rehashPasswordIfNeeded($current, $password);
                            $this->clearFailedAttempts($attemptKey);
                            auth_set_authenticated_user($current);
                            if ($current["must_change_password"]) {
                                redirect_to("change-password.php");
                            }
                            redirect_to("index.php?page=dashboard");
                        }
                    } else {
                        if ($current === null) {
                            // Keep unknown-user failures close in cost to password verification.
                            password_hash($password, PASSWORD_DEFAULT);
                        }
                        if (!$this->recordAttempt($attemptKey)) {
                            $loginError = "Login tidak tersedia sementara. Coba lagi nanti.";
                        } else {
                            $loginError = "Nama pengguna atau kata sandi tidak cocok.";
                        }
                    }
                } elseif (!$this->recordAttempt($attemptKey)) {
                    $loginError = "Login tidak tersedia sementara. Coba lagi nanti.";
                } else {
                    $loginError = "Nama pengguna atau kata sandi tidak cocok.";
                }
            }
        }

        $showSetupLink = $hasAdmin === false && $this->isLocalRequest();
        $showRegisterLink = $hasActiveAdmin === true;
        $csrfToken = csrf_token();
        include __DIR__ . "/../Views/auth/login.php";
    }

    public function register()
    {
        if (auth_current_user() !== null) {
            auth_require_authenticated();
            redirect_to("index.php?page=dashboard");
        }

        $registerError = "";
        $schemaReady = $this->connection && $this->authTablesReady();
        if (!$this->connection) {
            http_response_code(503);
            $registerError = "Database absensi tidak dapat dihubungkan. Coba lagi nanti.";
        } elseif (!$schemaReady) {
            http_response_code(503);
            $registerError = "Login belum disiapkan. Jalankan migrasi-login.sql, migrasi-manajemen-akses.sql, dan migrasi-pengaturan-profil.sql.";
        }

        $hasActiveAdmin = $schemaReady ? $this->hasActiveAdmin() : null;
        if ($schemaReady && $hasActiveAdmin === false) {
            http_response_code(403);
            $registerError = "Pendaftaran guru belum dibuka. Administrator pertama harus disiapkan terlebih dahulu.";
        } elseif ($schemaReady && $hasActiveAdmin === null) {
            http_response_code(503);
            $registerError = "Status akun administrator tidak dapat diperiksa. Coba lagi nanti.";
        }

        $registrationAttemptKey = $this->registrationAttemptKey();
        $registrationBlocked = $schemaReady && $hasActiveAdmin === true
            ? $this->isBlocked($registrationAttemptKey)
            : false;
        if ($_SERVER["REQUEST_METHOD"] === "POST" && $schemaReady && $hasActiveAdmin === true) {
            if (!csrf_token_is_valid($_POST)) {
                $registerError = "Form sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.";
            } elseif ($registrationBlocked === null) {
                $registerError = "Pendaftaran tidak tersedia sementara. Coba lagi nanti.";
            } elseif ($registrationBlocked) {
                $registerError = "Terlalu banyak percobaan pendaftaran. Tunggu 15 menit sebelum mencoba kembali.";
            } elseif (!$this->recordAttempt($registrationAttemptKey, 10)) {
                $registerError = "Pendaftaran tidak tersedia sementara. Coba lagi nanti.";
            } else {
                $displayName = request_string($_POST, "display_name");
                $username = strtolower(request_string($_POST, "username"));
                $password = $this->readPassword($_POST, "password");
                $confirmation = $this->readPassword($_POST, "password_confirmation");

                if (!preg_match('/^[\p{L}\p{M}][\p{L}\p{M} .\'-]{1,79}$/u', $displayName)) {
                    $registerError = "Nama lengkap harus terdiri dari 2–80 huruf.";
                } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,32}$/', $username)) {
                    $registerError = "Nama pengguna harus 3–32 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.";
                } elseif (strlen($password) < 12 || strlen($password) > 72) {
                    $registerError = "Kata sandi harus sepanjang 12–72 byte.";
                } elseif (!hash_equals($password, $confirmation)) {
                    $registerError = "Konfirmasi kata sandi tidak cocok.";
                } else {
                    $existingUser = $this->findUser($username);
                    if ($existingUser === false) {
                        $registerError = "Pendaftaran tidak tersedia sementara. Coba lagi nanti.";
                    } elseif ($existingUser !== null) {
                        $registerError = "Nama pengguna sudah dipakai. Pilih nama lain.";
                    } else {
                        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                        if ($passwordHash === false) {
                            error_log("Unable to hash a new teacher password.");
                            $registerError = "Pendaftaran tidak tersedia sementara. Coba lagi nanti.";
                        } else {
                            $statement = mysqli_prepare(
                                $this->connection,
                                "INSERT INTO admin_users (username, display_name, password_hash, role, status) VALUES (?, ?, ?, 'teacher', 'pending')"
                            );
                            if (!$statement) {
                                error_log("Teacher registration preparation failed: " . mysqli_error($this->connection));
                                $registerError = "Pendaftaran tidak tersedia sementara. Coba lagi nanti.";
                            } else {
                                mysqli_stmt_bind_param($statement, "sss", $username, $displayName, $passwordHash);
                                if (mysqli_stmt_execute($statement)) {
                                    mysqli_stmt_close($statement);
                                    redirect_to("login.php?registered=1");
                                }
                                if (mysqli_stmt_errno($statement) === 1062) {
                                    $registerError = "Nama pengguna sudah dipakai. Pilih nama lain.";
                                } else {
                                    error_log("Teacher registration failed: " . mysqli_stmt_error($statement));
                                    $registerError = "Pendaftaran tidak tersedia sementara. Coba lagi nanti.";
                                }
                                mysqli_stmt_close($statement);
                            }
                        }
                    }
                }
            }
        }

        $csrfToken = csrf_token();
        include __DIR__ . "/../Views/auth/register.php";
    }

    public function changePassword()
    {
        auth_require_authenticated(true);
        $currentUser = auth_current_user();
        $changeError = "";
        $isForcedChange = $currentUser["must_change_password"];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (!csrf_token_is_valid($_POST)) {
                $changeError = "Form sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.";
            } else {
                $currentPassword = $this->readPassword($_POST, "current_password");
                $newPassword = $this->readPassword($_POST, "password");
                $confirmation = $this->readPassword($_POST, "password_confirmation");
                $existingUser = $this->findUser($currentUser["username"]);

                if ($existingUser === false) {
                    $changeError = "Perubahan kata sandi tidak tersedia sementara. Coba lagi nanti.";
                } elseif (!password_verify($currentPassword, $existingUser["password_hash"])) {
                    $changeError = "Kata sandi saat ini tidak cocok.";
                } elseif (strlen($newPassword) < 12 || strlen($newPassword) > 72) {
                    $changeError = "Kata sandi baru harus sepanjang 12–72 byte.";
                } elseif (!hash_equals($newPassword, $confirmation)) {
                    $changeError = "Konfirmasi kata sandi baru tidak cocok.";
                } elseif (password_verify($newPassword, $existingUser["password_hash"])) {
                    $changeError = "Gunakan kata sandi yang berbeda dari kata sandi saat ini.";
                } else {
                    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                    if ($passwordHash === false) {
                        error_log("Unable to hash an updated password.");
                        $changeError = "Perubahan kata sandi tidak tersedia sementara. Coba lagi nanti.";
                    } else {
                        $statement = mysqli_prepare(
                            $this->connection,
                            "UPDATE admin_users SET password_hash = ?, must_change_password = 0 WHERE id = ? AND status = 'active'"
                        );
                        if (!$statement) {
                            error_log("Password update preparation failed: " . mysqli_error($this->connection));
                            $changeError = "Perubahan kata sandi tidak tersedia sementara. Coba lagi nanti.";
                        } else {
                            mysqli_stmt_bind_param($statement, "si", $passwordHash, $currentUser["id"]);
                            if (mysqli_stmt_execute($statement) && mysqli_stmt_affected_rows($statement) === 1) {
                                mysqli_stmt_close($statement);
                                $existingUser["must_change_password"] = false;
                                auth_set_authenticated_user($existingUser);
                                redirect_to("index.php?page=dashboard");
                            }
                            error_log("Password update failed: " . mysqli_stmt_error($statement));
                            mysqli_stmt_close($statement);
                            $changeError = "Perubahan kata sandi tidak dapat disimpan. Coba lagi nanti.";
                        }
                    }
                }
            }
        }

        $csrfToken = csrf_token();
        include __DIR__ . "/../Views/auth/change-password.php";
    }

    public function setupAdmin()
    {
        $setupError = "";
        $setupComplete = false;
        $setupAllowed = $this->isLocalRequest();
        if (!$setupAllowed) {
            http_response_code(404);
            $setupError = "Setup akun pertama hanya tersedia dari komputer server.";
        }

        $schemaReady = $this->connection && $this->authTablesReady();
        if (!$this->connection) {
            http_response_code(503);
            $setupError = "Database absensi tidak dapat dihubungkan. Pastikan MySQL aktif dan koneksi database benar.";
        } elseif (!$schemaReady) {
            http_response_code(503);
            $setupError = "Login belum disiapkan. Jalankan migrasi-login.sql, migrasi-manajemen-akses.sql, dan migrasi-pengaturan-profil.sql pada database absensi.";
        }

        $hasAdmin = $schemaReady ? $this->hasAdmin() : null;
        if ($hasAdmin === true) {
            $setupComplete = true;
        } elseif ($hasAdmin === null && $schemaReady) {
            http_response_code(503);
            $setupError = "Status akun administrator tidak dapat diperiksa. Coba lagi nanti.";
        }

        if (
            $setupAllowed
            && !$setupComplete
            && $hasAdmin === false
            && $_SERVER["REQUEST_METHOD"] === "POST"
        ) {
            if (!csrf_token_is_valid($_POST)) {
                $setupError = "Form sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.";
            } else {
                $username = strtolower(request_string($_POST, "username"));
                $displayName = request_string($_POST, "display_name");
                $password = $this->readPassword($_POST, "password");
                $confirmation = $this->readPassword($_POST, "password_confirmation");

                if (!preg_match('/^[\p{L}\p{M}][\p{L}\p{M} .\'-]{1,79}$/u', $displayName)) {
                    $setupError = "Nama lengkap harus terdiri dari 2–80 huruf.";
                } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,32}$/', $username)) {
                    $setupError = "Nama pengguna harus 3–32 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.";
                } elseif (strlen($password) < 12 || strlen($password) > 72) {
                    $setupError = "Kata sandi harus sepanjang 12–72 byte.";
                } elseif (!hash_equals($password, $confirmation)) {
                    $setupError = "Konfirmasi kata sandi tidak cocok.";
                } else {
                    $setupResult = $this->createFirstAdmin($username, $displayName, $password);
                    if ($setupResult === "created") {
                        redirect_to("login.php?setup=complete");
                    }
                    if ($setupResult === "exists") {
                        $setupComplete = true;
                    } else {
                        $setupError = "Akun administrator tidak dapat dibuat saat ini. Periksa log server.";
                    }
                }
            }
        }

        $csrfToken = csrf_token();
        include __DIR__ . "/../Views/auth/setup.php";
    }

    public function logout()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            show_page_error(405, "Permintaan tidak valid", "Keluar harus dilakukan melalui tombol pada aplikasi.", "index.php?page=dashboard");
        }
        auth_require_authenticated(true);
        require_csrf_token($_POST);
        auth_clear_session();
        redirect_to("login.php");
    }

    private function authTablesReady()
    {
        if (!$this->connection) {
            return false;
        }

        foreach (array(
            "SELECT 1 FROM auth_login_attempts LIMIT 0",
            "SELECT display_name, job_title, profile_photo, role, status, must_change_password FROM admin_users LIMIT 0",
        ) as $query) {
            $result = mysqli_query($this->connection, $query);
            if (!$result) {
                error_log("Authentication schema check failed: " . mysqli_error($this->connection));
                return false;
            }
            mysqli_free_result($result);
        }

        return true;
    }

    private function hasAdmin()
    {
        $result = mysqli_query($this->connection, "SELECT id FROM admin_users WHERE role = 'admin' LIMIT 1");
        if (!$result) {
            error_log("Administrator lookup failed: " . mysqli_error($this->connection));
            return null;
        }
        $exists = mysqli_num_rows($result) > 0;
        mysqli_free_result($result);

        return $exists;
    }

    private function hasActiveAdmin()
    {
        $result = mysqli_query($this->connection, "SELECT id FROM admin_users WHERE role = 'admin' AND status = 'active' LIMIT 1");
        if (!$result) {
            error_log("Active administrator lookup failed: " . mysqli_error($this->connection));
            return null;
        }
        $exists = mysqli_num_rows($result) > 0;
        mysqli_free_result($result);

        return $exists;
    }

    private function findUser($username)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT id, username, display_name, password_hash, job_title, profile_photo, role, status, must_change_password
             FROM admin_users WHERE username = ? LIMIT 1"
        );
        if (!$statement) {
            error_log("Administrator query preparation failed: " . mysqli_error($this->connection));
            return false;
        }
        mysqli_stmt_bind_param($statement, "s", $username);
        if (!mysqli_stmt_execute($statement)) {
            error_log("Administrator query failed: " . mysqli_stmt_error($statement));
            mysqli_stmt_close($statement);
            return false;
        }

        mysqli_stmt_bind_result($statement, $id, $storedUsername, $displayName, $passwordHash, $jobTitle, $profilePhoto, $role, $status, $mustChangePassword);
        $user = null;
        $fetched = mysqli_stmt_fetch($statement);
        if ($fetched === false) {
            error_log("Administrator query fetch failed: " . mysqli_stmt_error($statement));
            mysqli_stmt_close($statement);
            return false;
        }
        if ($fetched === true) {
            $user = array(
                "id" => (int) $id,
                "username" => $storedUsername,
                "display_name" => $displayName,
                "password_hash" => $passwordHash,
                "job_title" => $jobTitle,
                "profile_photo" => $profilePhoto,
                "role" => $role,
                "status" => $status,
                "must_change_password" => (bool) $mustChangePassword,
            );
        }
        mysqli_stmt_close($statement);

        return $user;
    }

    private function isBlocked($attemptKey)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT blocked_until IS NOT NULL AND blocked_until > NOW() FROM auth_login_attempts WHERE attempt_key = ?"
        );
        if (!$statement) {
            error_log("Login throttle query preparation failed: " . mysqli_error($this->connection));
            return null;
        }
        mysqli_stmt_bind_param($statement, "s", $attemptKey);
        if (!mysqli_stmt_execute($statement)) {
            error_log("Login throttle query failed: " . mysqli_stmt_error($statement));
            mysqli_stmt_close($statement);
            return null;
        }

        mysqli_stmt_bind_result($statement, $blocked);
        $hasAttempt = mysqli_stmt_fetch($statement);
        if ($hasAttempt === false) {
            error_log("Login throttle result fetch failed: " . mysqli_stmt_error($statement));
            mysqli_stmt_close($statement);
            return null;
        }
        mysqli_stmt_close($statement);

        return $hasAttempt === true && (int) $blocked === 1;
    }

    private function recordAttempt($attemptKey, $limit = 5)
    {
        $cleanup = mysqli_query(
            $this->connection,
            "DELETE FROM auth_login_attempts WHERE window_started_at < DATE_SUB(NOW(), INTERVAL 1 DAY)"
        );
        if (!$cleanup) {
            error_log("Expired login attempts cleanup failed: " . mysqli_error($this->connection));
        }

        $statement = mysqli_prepare(
            $this->connection,
            "INSERT INTO auth_login_attempts (attempt_key, attempts, window_started_at, blocked_until)
             VALUES (?, 1, NOW(), NULL)
             ON DUPLICATE KEY UPDATE
                attempts = IF(window_started_at < DATE_SUB(NOW(), INTERVAL 15 MINUTE), 1, LEAST(attempts + 1, 255)),
                blocked_until = IF(window_started_at < DATE_SUB(NOW(), INTERVAL 15 MINUTE), NULL, IF(attempts >= ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE), blocked_until)),
                window_started_at = IF(window_started_at < DATE_SUB(NOW(), INTERVAL 15 MINUTE), NOW(), window_started_at)"
        );
        if (!$statement) {
            error_log("Login attempt recording preparation failed: " . mysqli_error($this->connection));
            return false;
        }
        mysqli_stmt_bind_param($statement, "si", $attemptKey, $limit);
        $success = mysqli_stmt_execute($statement);
        if (!$success) {
            error_log("Login attempt recording failed: " . mysqli_stmt_error($statement));
        }
        mysqli_stmt_close($statement);

        return $success;
    }

    private function clearFailedAttempts($attemptKey)
    {
        $statement = mysqli_prepare($this->connection, "DELETE FROM auth_login_attempts WHERE attempt_key = ?");
        if (!$statement) {
            error_log("Login attempt cleanup preparation failed: " . mysqli_error($this->connection));
            return;
        }
        mysqli_stmt_bind_param($statement, "s", $attemptKey);
        if (!mysqli_stmt_execute($statement)) {
            error_log("Login attempt cleanup failed: " . mysqli_stmt_error($statement));
        }
        mysqli_stmt_close($statement);
    }

    private function rehashPasswordIfNeeded($user, $password)
    {
        if (!password_needs_rehash($user["password_hash"], PASSWORD_DEFAULT)) {
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        if ($passwordHash === false) {
            error_log("Unable to rehash administrator password.");
            return;
        }

        $statement = mysqli_prepare(
            $this->connection,
            "UPDATE admin_users SET password_hash = ? WHERE id = ?"
        );
        if (!$statement) {
            error_log("Administrator password rehash preparation failed: " . mysqli_error($this->connection));
            return;
        }
        mysqli_stmt_bind_param($statement, "si", $passwordHash, $user["id"]);
        if (!mysqli_stmt_execute($statement)) {
            error_log("Administrator password rehash failed: " . mysqli_stmt_error($statement));
        }
        mysqli_stmt_close($statement);
    }

    private function createFirstAdmin($username, $displayName, $password)
    {
        $lockResult = mysqli_query($this->connection, "SELECT GET_LOCK('absensi_admin_setup', 5)");
        if (!$lockResult) {
            error_log("Administrator setup lock failed: " . mysqli_error($this->connection));
            return "error";
        }
        $lockRow = mysqli_fetch_row($lockResult);
        mysqli_free_result($lockResult);
        if (!$lockRow || (int) $lockRow[0] !== 1) {
            return "error";
        }

        $result = "error";
        $hasAdmin = $this->hasAdmin();
        if ($hasAdmin === true) {
            $result = "exists";
        } elseif ($hasAdmin === false) {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            if ($passwordHash === false) {
                error_log("Unable to hash the initial administrator password.");
            } else {
                $statement = mysqli_prepare(
                    $this->connection,
                    "INSERT INTO admin_users (username, display_name, password_hash, role, status) VALUES (?, ?, ?, 'admin', 'active')"
                );
                if (!$statement) {
                    error_log("Administrator setup preparation failed: " . mysqli_error($this->connection));
                } else {
                    mysqli_stmt_bind_param($statement, "sss", $username, $displayName, $passwordHash);
                    if (mysqli_stmt_execute($statement)) {
                        $result = "created";
                    } else {
                        error_log("Administrator setup insert failed: " . mysqli_stmt_error($statement));
                    }
                    mysqli_stmt_close($statement);
                }
            }
        }

        $releaseResult = mysqli_query($this->connection, "SELECT RELEASE_LOCK('absensi_admin_setup')");
        if (!$releaseResult) {
            error_log("Administrator setup lock release failed: " . mysqli_error($this->connection));
        } else {
            mysqli_free_result($releaseResult);
        }

        return $result;
    }

    private function attemptKey($username)
    {
        $remoteAddress = isset($_SERVER["REMOTE_ADDR"]) ? $_SERVER["REMOTE_ADDR"] : "unknown";

        return hash("sha256", strtolower($username) . "\0" . $remoteAddress);
    }

    private function registrationAttemptKey()
    {
        $remoteAddress = isset($_SERVER["REMOTE_ADDR"]) ? $_SERVER["REMOTE_ADDR"] : "unknown";

        return hash("sha256", "teacher-registration\0" . $remoteAddress);
    }

    private function readPassword($source, $key)
    {
        return isset($source[$key]) && is_string($source[$key]) ? $source[$key] : "";
    }

    private function isLocalRequest()
    {
        return isset($_SERVER["REMOTE_ADDR"])
            && in_array($_SERVER["REMOTE_ADDR"], array("127.0.0.1", "::1", "::ffff:127.0.0.1"), true);
    }
}
