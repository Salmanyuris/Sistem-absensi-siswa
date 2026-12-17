<?php

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/../koneksi.php";

if (!$GLOBALS["koneksi"]) {
    fwrite(STDERR, "Koneksi database gagal: " . $GLOBALS["databaseError"] . "\n");
    exit(1);
}

$connection = $GLOBALS["koneksi"];
$result = mysqli_query(
    $connection,
    "SELECT id, username, display_name, role, status, must_change_password
     FROM admin_users
     WHERE role = 'admin'
     ORDER BY id"
);

if (!$result) {
    fwrite(STDERR, "Gagal membaca akun superadmin: " . mysqli_error($connection) . "\n");
    exit(1);
}

$found = false;
while ($row = mysqli_fetch_assoc($result)) {
    $found = true;
    echo implode(" | ", array(
        "id=" . $row["id"],
        "username=" . $row["username"],
        "nama=" . $row["display_name"],
        "role=" . $row["role"],
        "status=" . $row["status"],
        "ganti_password=" . ($row["must_change_password"] ? "ya" : "tidak"),
    )) . "\n";
}
mysqli_free_result($result);

if (!$found) {
    fwrite(STDERR, "Belum ada akun superadmin aktif.\n");
    exit(1);
}
