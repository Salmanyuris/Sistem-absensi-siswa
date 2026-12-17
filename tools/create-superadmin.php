<?php

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/../koneksi.php";

$options = getopt("", array("username:", "name:", "password::"));
$username = isset($options["username"]) ? strtolower(trim($options["username"])) : "";
$displayName = isset($options["name"]) ? trim($options["name"]) : "";
$password = isset($options["password"]) ? (string) $options["password"] : "";

if (!preg_match('/^[a-zA-Z0-9._-]{3,32}$/', $username)) {
    fwrite(STDERR, "Gunakan --username dengan 3-32 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.\n");
    exit(1);
}

if (!preg_match('/^[\p{L}\p{M}][\p{L}\p{M} .\'-]{1,79}$/u', $displayName)) {
    fwrite(STDERR, "Gunakan --name dengan nama tampilan 2-80 karakter.\n");
    exit(1);
}

if ($password === "") {
    $password = rtrim(strtr(base64_encode(random_bytes(18)), "+/", "-_"), "=");
}

if (strlen($password) < 12 || strlen($password) > 72) {
    fwrite(STDERR, "Password harus 12-72 byte.\n");
    exit(1);
}

if (!$GLOBALS["koneksi"]) {
    fwrite(STDERR, "Koneksi database gagal: " . $GLOBALS["databaseError"] . "\n");
    exit(1);
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
if ($passwordHash === false) {
    fwrite(STDERR, "Gagal membuat hash password.\n");
    exit(1);
}

$connection = $GLOBALS["koneksi"];
$statement = mysqli_prepare(
    $connection,
    "INSERT INTO admin_users
        (username, display_name, password_hash, role, status, must_change_password)
     VALUES (?, ?, ?, 'admin', 'active', 1)
     ON DUPLICATE KEY UPDATE
        display_name = VALUES(display_name),
        password_hash = VALUES(password_hash),
        role = 'admin',
        status = 'active',
        must_change_password = 1"
);

if (!$statement) {
    fwrite(STDERR, "Gagal menyiapkan akun: " . mysqli_error($connection) . "\n");
    exit(1);
}

mysqli_stmt_bind_param($statement, "sss", $username, $displayName, $passwordHash);
if (!mysqli_stmt_execute($statement)) {
    fwrite(STDERR, "Gagal menyimpan akun: " . mysqli_stmt_error($statement) . "\n");
    mysqli_stmt_close($statement);
    exit(1);
}

mysqli_stmt_close($statement);
echo "Superadmin aktif: " . $username . "\n";
echo "Password sementara: " . $password . "\n";
echo "Password wajib diganti saat login pertama.\n";
