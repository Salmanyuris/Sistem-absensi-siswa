<?php
require_once __DIR__ . "/../../app-helpers.php";
require_once __DIR__ . "/../../koneksi.php";

class AccessController
{
    private $connection;

    public function __construct()
    {
        auth_require_admin();
        $this->connection = $GLOBALS["koneksi"];
    }

    public function handlePost()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            return;
        }

        require_csrf_token($_POST);
        $action = request_string($_POST, "action");
        $userId = filter_var(
            request_string($_POST, "user_id"),
            FILTER_VALIDATE_INT,
            array("options" => array("min_range" => 1))
        );
        if ($userId === false) {
            $this->flash("error", "Akun yang dipilih tidak valid.");
            redirect_to("index.php?page=access");
        }

        if ($action === "reset_password") {
            $result = $this->resetPassword((int) $userId);
        } elseif ($action === "change_role") {
            $result = $this->changeRole((int) $userId, request_string($_POST, "role"));
        } else {
            $result = $this->changeStatus((int) $userId, $action);
        }

        if (isset($result["temporary_password"])) {
            $_SESSION["access_notice"] = array(
                "type" => "success",
                "message" => $result["message"],
                "display_name" => $result["display_name"],
                "temporary_password" => $result["temporary_password"],
            );
        } else {
            $this->flash($result["success"] ? "success" : "error", $result["message"]);
        }

        redirect_to("index.php?page=access");
    }

    public function index()
    {
        $notice = isset($_SESSION["access_notice"]) && is_array($_SESSION["access_notice"])
            ? $_SESSION["access_notice"]
            : null;
        unset($_SESSION["access_notice"]);

        $users = array();
        $counts = array("active" => 0, "pending" => 0, "disabled" => 0, "rejected" => 0);
        $result = mysqli_query(
            $this->connection,
            "SELECT id, display_name, username, role, status, created_at
             FROM admin_users
             ORDER BY FIELD(status, 'pending', 'active', 'disabled', 'rejected'), display_name, username"
        );
        if (!$result) {
            error_log("Access management account query failed: " . mysqli_error($this->connection));
            show_page_error(503, "Manajemen akses tidak tersedia", "Daftar akun tidak dapat dimuat saat ini.", "index.php?page=dashboard");
        }
        while ($user = mysqli_fetch_assoc($result)) {
            $users[] = $user;
            if (isset($counts[$user["status"]])) {
                $counts[$user["status"]]++;
            }
        }
        mysqli_free_result($result);

        $csrfToken = csrf_token();
        $currentUserId = auth_current_user()["id"];
        include __DIR__ . "/../Views/access/index.php";
    }

    private function changeStatus($userId, $action)
    {
        $statusTransitions = array(
            "approve" => array("pending", "active", "Pendaftaran guru disetujui."),
            "reject" => array("pending", "rejected", "Pendaftaran guru ditolak."),
            "deactivate" => array("active", "disabled", "Akun dinonaktifkan."),
            "activate" => array(array("disabled", "rejected"), "active", "Akun diaktifkan."),
        );
        if (!isset($statusTransitions[$action])) {
            return array("success" => false, "message" => "Aksi manajemen akses tidak dikenal.");
        }

        list($fromStatus, $toStatus, $message) = $statusTransitions[$action];
        if (!$this->acquireManagementLock()) {
            return array("success" => false, "message" => "Manajemen akses sedang sibuk. Coba lagi.");
        }

        try {
            $user = $this->findAccountForUpdate($userId);
            if ($user === false) {
                return array("success" => false, "message" => "Status akun tidak dapat diperbarui saat ini.");
            }
            if ($user === null) {
                return array("success" => false, "message" => "Akun yang dipilih tidak ditemukan.");
            }
            $allowedFrom = is_array($fromStatus) ? $fromStatus : array($fromStatus);
            if (!in_array($user["status"], $allowedFrom, true)) {
                return array("success" => false, "message" => "Status akun sudah berubah. Muat ulang halaman.");
            }
            if ((int) $user["id"] === (int) auth_current_user()["id"]) {
                return array("success" => false, "message" => "Anda tidak dapat mengubah status akun sendiri.");
            }
            if ($user["role"] === "admin" && $user["status"] === "active" && $toStatus !== "active") {
                $activeAdmins = $this->countActiveAdmins();
                if ($activeAdmins === null) {
                    return array("success" => false, "message" => "Jumlah administrator aktif tidak dapat diperiksa.");
                }
                if ($activeAdmins <= 1) {
                    return array("success" => false, "message" => "Administrator aktif terakhir tidak dapat dinonaktifkan.");
                }
            }

            $statement = mysqli_prepare($this->connection, "UPDATE admin_users SET status = ? WHERE id = ?");
            if (!$statement) {
                error_log("Account status update preparation failed: " . mysqli_error($this->connection));
                return array("success" => false, "message" => "Status akun tidak dapat diperbarui saat ini.");
            }
            mysqli_stmt_bind_param($statement, "si", $toStatus, $userId);
            $success = mysqli_stmt_execute($statement) && mysqli_stmt_affected_rows($statement) === 1;
            if (!$success) {
                error_log("Account status update failed: " . mysqli_stmt_error($statement));
            }
            mysqli_stmt_close($statement);

            return array(
                "success" => $success,
                "message" => $success ? $message : "Status akun tidak dapat diperbarui saat ini.",
            );
        } finally {
            $this->releaseManagementLock();
        }
    }

    private function changeRole($userId, $role)
    {
        if (!in_array($role, array("admin", "teacher"), true)) {
            return array("success" => false, "message" => "Peran yang dipilih tidak valid.");
        }
        if (!$this->acquireManagementLock()) {
            return array("success" => false, "message" => "Manajemen akses sedang sibuk. Coba lagi.");
        }

        try {
            $user = $this->findAccountForUpdate($userId);
            if ($user === false) {
                return array("success" => false, "message" => "Peran akun tidak dapat diperbarui saat ini.");
            }
            if ($user === null || $user["status"] !== "active") {
                return array("success" => false, "message" => "Hanya akun aktif yang dapat diubah perannya.");
            }
            if ((int) $user["id"] === (int) auth_current_user()["id"]) {
                return array("success" => false, "message" => "Anda tidak dapat mengubah peran akun sendiri.");
            }
            if ($user["role"] === $role) {
                return array("success" => true, "message" => "Peran akun tidak berubah.");
            }
            if ($user["role"] === "admin" && $role === "teacher") {
                $activeAdmins = $this->countActiveAdmins();
                if ($activeAdmins === null) {
                    return array("success" => false, "message" => "Jumlah administrator aktif tidak dapat diperiksa.");
                }
                if ($activeAdmins <= 1) {
                    return array("success" => false, "message" => "Administrator aktif terakhir tidak dapat diturunkan perannya.");
                }
            }

            $statement = mysqli_prepare($this->connection, "UPDATE admin_users SET role = ? WHERE id = ?");
            if (!$statement) {
                error_log("Account role update preparation failed: " . mysqli_error($this->connection));
                return array("success" => false, "message" => "Peran akun tidak dapat diperbarui saat ini.");
            }
            mysqli_stmt_bind_param($statement, "si", $role, $userId);
            $success = mysqli_stmt_execute($statement) && mysqli_stmt_affected_rows($statement) === 1;
            if (!$success) {
                error_log("Account role update failed: " . mysqli_stmt_error($statement));
            }
            mysqli_stmt_close($statement);

            return array(
                "success" => $success,
                "message" => $success ? "Hak akses akun berhasil diperbarui." : "Peran akun tidak dapat diperbarui saat ini.",
            );
        } finally {
            $this->releaseManagementLock();
        }
    }

    private function resetPassword($userId)
    {
        if ((int) $userId === (int) auth_current_user()["id"]) {
            return array("success" => false, "message" => "Gunakan menu ubah kata sandi untuk akun Anda sendiri.");
        }
        if (!$this->acquireManagementLock()) {
            return array("success" => false, "message" => "Manajemen akses sedang sibuk. Coba lagi.");
        }

        try {
            $user = $this->findAccountForUpdate($userId);
            if ($user === false) {
                return array("success" => false, "message" => "Reset kata sandi tidak tersedia saat ini.");
            }
            if ($user === null || $user["status"] !== "active") {
                return array("success" => false, "message" => "Kata sandi hanya dapat direset untuk akun aktif.");
            }

            $temporaryPassword = bin2hex(random_bytes(12));
            $passwordHash = password_hash($temporaryPassword, PASSWORD_DEFAULT);
            if ($passwordHash === false) {
                error_log("Unable to hash an administrator-issued temporary password.");
                return array("success" => false, "message" => "Reset kata sandi tidak tersedia saat ini.");
            }
            $statement = mysqli_prepare(
                $this->connection,
                "UPDATE admin_users SET password_hash = ?, must_change_password = 1 WHERE id = ? AND status = 'active'"
            );
            if (!$statement) {
                error_log("Temporary password update preparation failed: " . mysqli_error($this->connection));
                return array("success" => false, "message" => "Reset kata sandi tidak tersedia saat ini.");
            }
            mysqli_stmt_bind_param($statement, "si", $passwordHash, $userId);
            $success = mysqli_stmt_execute($statement) && mysqli_stmt_affected_rows($statement) === 1;
            if (!$success) {
                error_log("Temporary password update failed: " . mysqli_stmt_error($statement));
            }
            mysqli_stmt_close($statement);
            if (!$success) {
                return array("success" => false, "message" => "Reset kata sandi tidak dapat disimpan saat ini.");
            }

            return array(
                "message" => "Kata sandi sementara dibuat. Bagikan langsung kepada pengguna melalui saluran tepercaya.",
                "display_name" => $user["display_name"],
                "temporary_password" => $temporaryPassword,
            );
        } finally {
            $this->releaseManagementLock();
        }
    }

    private function findAccountForUpdate($userId)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT id, display_name, username, role, status FROM admin_users WHERE id = ? FOR UPDATE"
        );
        if (!$statement) {
            error_log("Account lookup preparation failed: " . mysqli_error($this->connection));
            return false;
        }
        mysqli_stmt_bind_param($statement, "i", $userId);
        if (!mysqli_stmt_execute($statement)) {
            error_log("Account lookup failed: " . mysqli_stmt_error($statement));
            mysqli_stmt_close($statement);
            return false;
        }
        mysqli_stmt_bind_result($statement, $id, $displayName, $username, $role, $status);
        $found = mysqli_stmt_fetch($statement);
        mysqli_stmt_close($statement);
        if ($found === false) {
            error_log("Account lookup fetch failed.");
            return false;
        }
        if ($found === null) {
            return null;
        }

        return array(
            "id" => (int) $id,
            "display_name" => $displayName,
            "username" => $username,
            "role" => $role,
            "status" => $status,
        );
    }

    private function countActiveAdmins()
    {
        $result = mysqli_query(
            $this->connection,
            "SELECT COUNT(*) AS total FROM admin_users WHERE role = 'admin' AND status = 'active'"
        );
        if (!$result) {
            error_log("Active administrator count failed: " . mysqli_error($this->connection));
            return null;
        }
        $row = mysqli_fetch_assoc($result);
        mysqli_free_result($result);

        return $row ? (int) $row["total"] : null;
    }

    private function acquireManagementLock()
    {
        $result = mysqli_query($this->connection, "SELECT GET_LOCK('absensi_admin_access', 5)");
        if (!$result) {
            error_log("Access management lock failed: " . mysqli_error($this->connection));
            return false;
        }
        $row = mysqli_fetch_row($result);
        mysqli_free_result($result);

        return $row && (int) $row[0] === 1;
    }

    private function releaseManagementLock()
    {
        $result = mysqli_query($this->connection, "SELECT RELEASE_LOCK('absensi_admin_access')");
        if (!$result) {
            error_log("Access management lock release failed: " . mysqli_error($this->connection));
            return;
        }
        mysqli_free_result($result);
    }

    private function flash($type, $message)
    {
        $_SESSION["access_notice"] = array(
            "type" => $type,
            "message" => $message,
        );
    }
}
