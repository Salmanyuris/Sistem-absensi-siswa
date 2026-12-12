<?php
require_once __DIR__ . "/../../app-helpers.php";
require_once __DIR__ . "/../Models/AttendanceQr.php";
require_once __DIR__ . "/../../koneksi.php";

class AttendanceQrController
{
    private $model;

    public function __construct()
    {
        if (!$GLOBALS["koneksi"]) {
            show_page_error(
                503,
                "Database belum siap",
                "Pastikan MySQL aktif dan jalankan migrasi QR absensi.",
                "index.php?page=dashboard",
                $GLOBALS["databaseError"]
            );
        }

        $this->model = new AttendanceQr($GLOBALS["koneksi"]);
    }

    public function handleAdminPost()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            return;
        }

        auth_require_admin();
        require_csrf_token($_POST);
        $lateCutoff = request_string($_POST, "late_cutoff");
        $siteBaseUrl = $this->validatedSiteBaseUrl(request_string($_POST, "site_base_url"));
        if (
            ($lateCutoff !== "" && preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/', $lateCutoff) !== 1)
            || $siteBaseUrl === ""
        ) {
            $this->setAdminNotice("error", "Periksa kembali batas waktu dan alamat aplikasi untuk QR.");
            redirect_to("index.php?page=qr");
        }

        try {
            $this->model->saveSettings($lateCutoff, $siteBaseUrl, (int) auth_current_user()["id"]);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->setAdminNotice("error", "Pengaturan QR tidak dapat disimpan saat ini.");
            redirect_to("index.php?page=qr");
        }

        $this->setAdminNotice("success", "Pengaturan absensi QR berhasil disimpan.");
        redirect_to("index.php?page=qr");
    }

    public function adminIndex()
    {
        auth_require_authenticated();
        try {
            $settings = $this->model->settings();
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "QR absensi gagal dimuat", "Pengaturan QR tidak dapat dimuat saat ini.", "index.php?page=dashboard");
        }

        $notice = isset($_SESSION["qr_admin_notice"]) && is_array($_SESSION["qr_admin_notice"])
            ? $_SESSION["qr_admin_notice"]
            : null;
        unset($_SESSION["qr_admin_notice"]);
        $csrfToken = csrf_token();
        $isAdmin = auth_current_user()["role"] === "admin";
        $siteBaseUrl = $settings["site_base_url"] !== ""
            ? $settings["site_base_url"]
            : $this->currentSiteBaseUrl();
        $canGenerateQr = $settings["site_base_url"] !== "";
        include __DIR__ . "/../Views/attendance/qr-admin.php";
    }

    public function createSession()
    {
        auth_require_authenticated();
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->respondJson(405, array("error" => "Metode permintaan tidak didukung."));
        }
        if (!csrf_token_is_valid($_POST)) {
            $this->respondJson(403, array("error" => "Sesi halaman berakhir. Muat ulang halaman QR."));
        }

        try {
            $settings = $this->model->settings();
            if ($settings["site_base_url"] === "") {
                $this->respondJson(400, array("error" => "Administrator perlu menyimpan alamat aplikasi untuk HP terlebih dahulu."));
            }

            $token = $this->model->createSession((int) auth_current_user()["id"]);
            $scanUrl = rtrim($settings["site_base_url"], "/")
                . "/absen-mandiri.php?token="
                . rawurlencode($token);
            $this->respondJson(200, array(
                "token" => $token,
                "scan_url" => $scanUrl,
                "expires_in" => AttendanceQr::TOKEN_LIFETIME_SECONDS,
            ));
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $this->respondJson(500, array("error" => "QR baru tidak dapat dibuat saat ini."));
        }
    }

    public function qrImage()
    {
        auth_require_authenticated();
        $token = request_string($_GET, "token");
        try {
            if (!$this->model->isSessionValid($token)) {
                http_response_code(410);
                header("Content-Type: text/plain; charset=UTF-8");
                exit("QR sudah kedaluwarsa.");
            }
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            header("Content-Type: text/plain; charset=UTF-8");
            exit("QR tidak dapat dimuat saat ini.");
        }

        require_once __DIR__ . "/../../vendor/autoload.php";
        $renderer = new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(320, 8),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
        );
        $writer = new \BaconQrCode\Writer($renderer);
        try {
            $settings = $this->model->settings();
            $scanUrl = rtrim($settings["site_base_url"], "/")
                . "/absen-mandiri.php?token="
                . rawurlencode($token);
            $svg = $writer->writeString($scanUrl);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            header("Content-Type: text/plain; charset=UTF-8");
            exit("QR tidak dapat dibuat saat ini.");
        } catch (\Throwable $exception) {
            error_log("QR image rendering failed: " . $exception->getMessage());
            http_response_code(500);
            header("Content-Type: text/plain; charset=UTF-8");
            exit("QR tidak dapat dibuat saat ini.");
        }

        header("Content-Type: image/svg+xml; charset=UTF-8");
        header("Cache-Control: no-store, private");
        header("Content-Disposition: inline; filename=\"absensi-qr.svg\"");
        echo $svg;
    }

    public function studentPage()
    {
        $token = request_string($_GET, "token");
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $token = request_string($_POST, "token");
            if (!csrf_token_is_valid($_POST)) {
                $this->setStudentNotice($token, array(
                    "success" => false,
                    "message" => "Sesi formulir berakhir. Muat ulang halaman lalu coba lagi.",
                ));
            } else {
                $nis = request_string($_POST, "nis");
                $pin = request_string($_POST, "pin");
                $action = request_string($_POST, "action");
                if (!is_valid_nis($nis) || preg_match('/^[0-9]{6}$/', $pin) !== 1) {
                    $result = array("success" => false, "message" => "Masukkan NIS dan PIN absensi 6 digit yang benar.");
                } else {
                    try {
                        $settings = $this->model->settings();
                        $remoteAddress = isset($_SERVER["REMOTE_ADDR"])
                            && filter_var($_SERVER["REMOTE_ADDR"], FILTER_VALIDATE_IP)
                            ? $_SERVER["REMOTE_ADDR"]
                            : "unknown";
                        $result = $this->model->markAttendance(
                            $token,
                            (int) $nis,
                            $pin,
                            $action,
                            $remoteAddress,
                            $settings["late_cutoff"]
                        );
                    } catch (RuntimeException $exception) {
                        error_log($exception->getMessage());
                        $result = array("success" => false, "message" => "Absensi belum dapat dicatat. Coba lagi atau hubungi guru.");
                    }
                }

                $this->setStudentNotice($token, $result);
            }

            redirect_to("absen-mandiri.php?token=" . rawurlencode($token));
        }

        $notice = null;
        $storedNotice = isset($_SESSION["qr_student_notice"]) && is_array($_SESSION["qr_student_notice"])
            ? $_SESSION["qr_student_notice"]
            : null;
        unset($_SESSION["qr_student_notice"]);
        if (
            $storedNotice !== null
            && isset($storedNotice["token_hash"])
            && hash_equals($storedNotice["token_hash"], hash("sha256", $token))
        ) {
            $notice = $storedNotice["result"];
        }

        try {
            $tokenIsValid = $this->model->isSessionValid($token);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $tokenIsValid = false;
            if ($notice === null) {
                $notice = array("success" => false, "message" => "Layanan absensi sedang tidak tersedia.");
            }
        }
        if (!$tokenIsValid && $notice === null) {
            $notice = array("success" => false, "message" => "QR sudah kedaluwarsa. Minta pengelola menampilkan QR terbaru.");
        }

        $csrfToken = csrf_token();
        include __DIR__ . "/../Views/attendance/qr-student.php";
    }

    private function validatedSiteBaseUrl($url)
    {
        if (
            $url === ""
            || preg_match('/[\r\n\\\\]/', $url)
            || filter_var($url, FILTER_VALIDATE_URL) === false
        ) {
            return "";
        }

        $parts = parse_url($url);
        if (
            !is_array($parts)
            || !isset($parts["scheme"], $parts["host"])
            || !in_array(strtolower($parts["scheme"]), array("http", "https"), true)
            || isset($parts["user"])
            || isset($parts["pass"])
            || isset($parts["query"])
            || isset($parts["fragment"])
            || (isset($parts["port"]) && ((int) $parts["port"] < 1 || (int) $parts["port"] > 65535))
        ) {
            return "";
        }

        $path = isset($parts["path"]) ? $parts["path"] : "";
        foreach (explode("/", rawurldecode($path)) as $segment) {
            if ($segment === "." || $segment === "..") {
                return "";
            }
        }

        return rtrim($url, "/");
    }

    private function currentSiteBaseUrl()
    {
        $isHttps = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "" && $_SERVER["HTTPS"] !== "off";
        $scheme = $isHttps ? "https" : "http";
        $host = isset($_SERVER["HTTP_HOST"]) && preg_match('/^[A-Za-z0-9.:[\]-]+$/', $_SERVER["HTTP_HOST"])
            ? $_SERVER["HTTP_HOST"]
            : "localhost";
        $scriptPath = isset($_SERVER["SCRIPT_NAME"]) ? str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]) : "/";
        $basePath = rtrim(dirname($scriptPath), "/.");

        return $scheme . "://" . $host . ($basePath !== "" ? $basePath : "");
    }

    private function setAdminNotice($type, $message)
    {
        $_SESSION["qr_admin_notice"] = array("type" => $type, "message" => $message);
    }

    private function setStudentNotice($token, $result)
    {
        $_SESSION["qr_student_notice"] = array(
            "token_hash" => hash("sha256", $token),
            "result" => $result,
        );
    }

    private function respondJson($status, $payload)
    {
        http_response_code($status);
        header("Content-Type: application/json; charset=UTF-8");
        header("Cache-Control: no-store, private");
        echo json_encode($payload);
        exit;
    }
}
