<?php
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    ini_set("session.use_strict_mode", "1");
    ini_set("session.use_only_cookies", "1");
    session_set_cookie_params(array(
        "lifetime" => 0,
        "path" => "/",
        "secure" => $isHttps,
        "httponly" => true,
        "samesite" => "Lax",
    ));

    if (!session_start()) {
        error_log("Unable to start the authentication session.");
        http_response_code(500);
        exit("Sesi aplikasi tidak dapat dimulai.");
    }
}

header("Cache-Control: no-store, private");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Referrer-Policy: same-origin");

function request_string($source, $key)
{
    if (!isset($source[$key]) || !is_string($source[$key])) {
        return "";
    }

    return trim($source[$key]);
}

function is_valid_nis($nis)
{
    if (!preg_match('/^[0-9]+$/', $nis)) {
        return false;
    }

    $normalizedNis = ltrim($nis, "0");
    if ($normalizedNis === "") {
        return false;
    }

    return filter_var(
        $normalizedNis,
        FILTER_VALIDATE_INT,
        array("options" => array("min_range" => 1, "max_range" => 2147483647))
    ) !== false;
}

function is_valid_time($time)
{
    return preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9](?::[0-5][0-9])?$/', $time) === 1;
}

function is_valid_date($date)
{
    if (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $date, $matches)) {
        return false;
    }

    return checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1]);
}

function is_valid_class($class)
{
    return preg_match('/^[\p{L}\p{N}][\p{L}\p{N} .\/-]{0,29}$/u', $class) === 1;
}

function show_page_error($status, $title, $message, $backUrl, $detail = "")
{
    http_response_code($status);
    $errorTitle = $title;
    $errorMessage = $message;
    $errorBackUrl = $backUrl;
    $errorDetail = $detail;
    include __DIR__ . "/page-error.php";
    exit;
}

function redirect_to($url)
{
    header("Location: " . $url);
    exit;
}

function auth_database_connection()
{
    if (!array_key_exists("koneksi", $GLOBALS)) {
        require_once __DIR__ . "/koneksi.php";
        $GLOBALS["koneksi"] = isset($koneksi) ? $koneksi : false;
        $GLOBALS["databaseError"] = isset($databaseError) ? $databaseError : "Koneksi database tidak tersedia.";
    }

    return $GLOBALS["koneksi"];
}

function csrf_token()
{
    if (!isset($_SESSION["csrf_token"]) || !is_string($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function csrf_token_is_valid($source)
{
    $submittedToken = isset($source["csrf_token"]) && is_string($source["csrf_token"])
        ? $source["csrf_token"]
        : "";

    return $submittedToken !== ""
        && isset($_SESSION["csrf_token"])
        && is_string($_SESSION["csrf_token"])
        && hash_equals($_SESSION["csrf_token"], $submittedToken);
}

function require_csrf_token($source)
{
    if (!csrf_token_is_valid($source)) {
        show_page_error(403, "Permintaan tidak valid", "Muat ulang halaman, lalu kirim formulir kembali.", "index.php?page=dashboard");
    }
}

function auth_current_user()
{
    if (
        !isset($_SESSION["auth_user"])
        || !is_array($_SESSION["auth_user"])
        || !isset($_SESSION["auth_user"]["id"], $_SESSION["auth_user"]["username"])
    ) {
        return null;
    }

    return $_SESSION["auth_user"];
}

function auth_require_authenticated($allowPasswordChange = false)
{
    if (auth_current_user() === null) {
        redirect_to("login.php");
    }

    $lastActivity = isset($_SESSION["auth_last_activity"])
        ? (int) $_SESSION["auth_last_activity"]
        : 0;
    if ($lastActivity === 0 || time() - $lastActivity > 1800) {
        auth_clear_session();
        redirect_to("login.php?expired=1");
    }

    $connection = auth_database_connection();
    if (!$connection) {
        show_page_error(
            503,
            "Database belum siap",
            "Status akun tidak dapat diperiksa. Pastikan MySQL aktif dan koneksi database benar.",
            "login.php",
            isset($GLOBALS["databaseError"]) ? $GLOBALS["databaseError"] : ""
        );
    }

    $statement = mysqli_prepare(
        $connection,
        "SELECT username, display_name, job_title, profile_photo, role, status, must_change_password
         FROM admin_users WHERE id = ? LIMIT 1"
    );
    if (!$statement) {
        error_log("Authenticated user lookup preparation failed: " . mysqli_error($connection));
        show_page_error(503, "Akun tidak dapat diperiksa", "Coba lagi nanti.", "login.php");
    }

    $userId = (int) $_SESSION["auth_user"]["id"];
    mysqli_stmt_bind_param($statement, "i", $userId);
    if (!mysqli_stmt_execute($statement)) {
        error_log("Authenticated user lookup failed: " . mysqli_stmt_error($statement));
        mysqli_stmt_close($statement);
        show_page_error(503, "Akun tidak dapat diperiksa", "Coba lagi nanti.", "login.php");
    }

    mysqli_stmt_bind_result($statement, $username, $displayName, $jobTitle, $profilePhoto, $role, $status, $mustChangePassword);
    $userFetch = mysqli_stmt_fetch($statement);
    mysqli_stmt_close($statement);
    if ($userFetch === false) {
        error_log("Authenticated user lookup fetch failed.");
        show_page_error(503, "Akun tidak dapat diperiksa", "Coba lagi nanti.", "login.php");
    }
    if ($userFetch === null || $status !== "active") {
        auth_clear_session();
        redirect_to("login.php?disabled=1");
    }

    $_SESSION["auth_user"] = array(
        "id" => $userId,
        "username" => $username,
        "display_name" => $displayName,
        "job_title" => $jobTitle,
        "profile_photo" => $profilePhoto,
        "role" => $role,
        "must_change_password" => (bool) $mustChangePassword,
    );
    $_SESSION["auth_last_activity"] = time();

    if ($_SESSION["auth_user"]["must_change_password"] && !$allowPasswordChange) {
        redirect_to("change-password.php");
    }
}

function auth_require_admin($allowPasswordChange = false)
{
    auth_require_authenticated($allowPasswordChange);
    if (auth_current_user()["role"] !== "admin") {
        show_page_error(403, "Akses dibatasi", "Halaman ini hanya dapat dibuka oleh administrator.", "index.php?page=dashboard");
    }
}

function auth_set_authenticated_user($user)
{
    if (!session_regenerate_id(true)) {
        error_log("Unable to regenerate session ID after authentication.");
        show_page_error(500, "Login tidak berhasil", "Sesi aman tidak dapat dibuat. Coba lagi.", "login.php");
    }

    $_SESSION = array();
    $_SESSION["auth_user"] = array(
        "id" => (int) $user["id"],
        "username" => $user["username"],
        "display_name" => $user["display_name"],
        "job_title" => isset($user["job_title"]) ? $user["job_title"] : "",
        "profile_photo" => isset($user["profile_photo"]) ? $user["profile_photo"] : null,
        "role" => $user["role"],
        "must_change_password" => (bool) $user["must_change_password"],
    );
    $_SESSION["auth_last_activity"] = time();
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function auth_profile_photo_url($filename)
{
    if (!is_string($filename) || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $filename)) {
        return "";
    }

    $path = __DIR__ . "/assets/uploads/profiles/" . $filename;
    return is_file($path) ? "assets/uploads/profiles/" . $filename : "";
}

function auth_clear_session()
{
    $_SESSION = array();
    if (!session_regenerate_id(true)) {
        error_log("Unable to rotate the session ID while clearing authentication.");
        http_response_code(500);
        exit("Sesi aplikasi tidak dapat diperbarui.");
    }
}
