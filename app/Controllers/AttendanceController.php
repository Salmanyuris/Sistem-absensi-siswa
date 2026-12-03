<?php
require_once __DIR__ . "/../Models/Attendance.php";
require_once __DIR__ . "/../../app-helpers.php";
require_once __DIR__ . "/../../koneksi.php";

class AttendanceController
{
    private $model;

    public function __construct()
    {
        if (!$GLOBALS["koneksi"]) {
            show_page_error(
                503,
                "Database belum siap",
                "Pastikan MySQL aktif dan database absensi tersedia.",
                "index.php?page=home",
                $GLOBALS["databaseError"]
            );
        }

        $this->model = new Attendance($GLOBALS["koneksi"]);
    }

    public function index()
    {
        $attendanceStatuses = Attendance::STATUSES;
        $pageSize = 10;
        $pageInput = request_string($_GET, "p");
        $currentPage = 1;
        $filterError = "";
        if ($pageInput !== "") {
            $validatedPage = filter_var(
                $pageInput,
                FILTER_VALIDATE_INT,
                array("options" => array("min_range" => 1))
            );
            if ($validatedPage === false) {
                $filterError = "Nomor halaman tidak valid. Kembali ke halaman pertama.";
            } else {
                $currentPage = (int) $validatedPage;
            }
        }
        if ($filterError !== "") {
            http_response_code(400);
        }

        try {
            $totalRows = $this->model->countAll();
            $totalPages = max(1, (int) ceil($totalRows / $pageSize));
            $currentPage = min($currentPage, $totalPages);
            $offset = ($currentPage - 1) * $pageSize;
            $attendanceRows = $this->model->paginate($pageSize, $offset);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Absensi gagal dimuat", "Daftar absensi tidak dapat dimuat saat ini.", "index.php?page=home");
        }

        $totalRows = (int) $totalRows;
        $firstResult = $totalRows === 0 ? 0 : $offset + 1;
        $lastResult = min($offset + $pageSize, $totalRows);
        $pageUrl = function ($targetPage) {
            return "index.php?" . http_build_query(array("page" => "home", "p" => $targetPage));
        };

        include __DIR__ . "/../Views/attendance/index.php";
    }

    public function editForm()
    {
        $attendanceStatuses = Attendance::STATUSES;
        $nis = request_string($_GET, "nis");
        $date = request_string($_GET, "tanggal");
        if (!is_valid_nis($nis) || !is_valid_date($date)) {
            show_page_error(400, "Data absensi tidak valid", "NIS atau tanggal absensi tidak valid.", "index.php?page=home");
        }

        try {
            $data = $this->model->find($nis, $date);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Data absensi gagal dimuat", "Data absensi tidak dapat dimuat saat ini.", "index.php?page=home");
        }
        if (!$data) {
            show_page_error(404, "Absensi tidak ditemukan", "Data absensi dengan NIS tersebut tidak tersedia.", "index.php?page=home");
        }

        include __DIR__ . "/../Views/attendance/edit.php";
    }

    public function create()
    {
        $this->requirePost("Formulir absensi harus dikirim melalui halaman absensi.");
        $nis = request_string($_POST, "nis");
        $name = request_string($_POST, "nama");
        $time = request_string($_POST, "jam_absen");
        $date = request_string($_POST, "tanggal");
        $status = request_string($_POST, "status_kehadiran");
        if (
            !is_valid_nis($nis) || $name === "" || !is_valid_time($time)
            || !is_valid_date($date) || !in_array($status, Attendance::STATUSES, true)
        ) {
            show_page_error(400, "Data absensi belum lengkap", "Periksa kembali NIS, nama, jam, dan tanggal absensi.", "index.php?page=home");
        }

        try {
            $this->model->create($nis, $name, $time, $date, $status);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Absensi gagal disimpan", "Periksa NIS dan data yang dimasukkan, lalu coba lagi.", "index.php?page=home");
        }
        redirect_to("index.php?page=home");
    }

    public function update()
    {
        $this->requirePost("Formulir perubahan absensi harus dikirim melalui halaman edit.");
        $nis = request_string($_POST, "nis");
        $originalNis = request_string($_POST, "nis_awal");
        $name = request_string($_POST, "nama");
        $time = request_string($_POST, "jam_absen");
        $date = request_string($_POST, "tanggal");
        $status = request_string($_POST, "status_kehadiran");
        $originalDate = request_string($_POST, "tanggal_awal");
        if (
            !is_valid_nis($nis) || !is_valid_nis($originalNis) || $name === ""
            || !is_valid_time($time) || !is_valid_date($date) || !is_valid_date($originalDate)
            || !in_array($status, Attendance::STATUSES, true)
        ) {
            show_page_error(400, "Data absensi belum lengkap", "Periksa kembali NIS, nama, jam, dan tanggal absensi.", "index.php?page=home");
        }

        try {
            $this->model->update($nis, $name, $time, $date, $status, $originalNis, $originalDate);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Perubahan absensi gagal disimpan", "Periksa data yang dimasukkan, lalu coba lagi.", "index.php?page=home");
        }
        redirect_to("index.php?page=home");
    }

    public function delete()
    {
        $this->requirePost(
            "Penghapusan absensi harus dikirim melalui formulir konfirmasi.",
            "hapus"
        );
        $nis = request_string($_POST, "nis");
        $date = request_string($_POST, "tanggal");
        if (!is_valid_nis($nis) || !is_valid_date($date)) {
            show_page_error(400, "Data absensi tidak valid", "NIS atau tanggal absensi tidak valid.", "index.php?page=home");
        }

        try {
            $deleted = $this->model->delete($nis, $date);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Absensi gagal dihapus", "Terjadi kesalahan saat menghapus data absensi.", "index.php?page=home");
        }
        if (!$deleted) {
            show_page_error(404, "Absensi tidak ditemukan", "Data absensi yang ingin dihapus sudah tidak tersedia.", "index.php?page=home");
        }
        redirect_to("index.php?page=home");
    }

    private function requirePost($message, $submitField = "simpan")
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST[$submitField])) {
            show_page_error(405, "Permintaan tidak valid", $message, "index.php?page=home");
        }
    }
}
