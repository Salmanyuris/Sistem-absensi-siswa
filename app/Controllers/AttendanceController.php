<?php
require_once __DIR__ . "/../../app-helpers.php";
auth_require_authenticated();
require_once __DIR__ . "/../Models/Attendance.php";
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
        $gradeInput = request_string($_GET, "tingkat");
        $gradeOptions = array(
            "all" => "Semua tingkat",
            "X" => "Kelas X",
            "XI" => "Kelas XI",
            "XII" => "Kelas XII",
            "lainnya" => "Lainnya",
        );
        $attendanceGrade = $gradeInput === "" ? "all" : $gradeInput;
        $currentPage = 1;
        $filterError = "";
        if (!isset($gradeOptions[$attendanceGrade])) {
            $filterError = "Tingkat kelas tidak valid. Pilih kelas yang tersedia.";
            $attendanceGrade = "all";
        }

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
            $gradeCounts = $this->model->countsByGrade();
            $totalRows = $gradeCounts[$attendanceGrade];
            $totalPages = max(1, (int) ceil($totalRows / $pageSize));
            $currentPage = min($currentPage, $totalPages);
            $offset = ($currentPage - 1) * $pageSize;
            $attendanceRows = $this->model->paginate($pageSize, $offset, $attendanceGrade);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Absensi gagal dimuat", "Daftar absensi tidak dapat dimuat saat ini.", "index.php?page=home");
        }

        $totalRows = (int) $totalRows;
        $firstResult = $totalRows === 0 ? 0 : $offset + 1;
        $lastResult = min($offset + $pageSize, $totalRows);
        $pageUrl = function ($targetPage) use ($attendanceGrade) {
            $parameters = array("page" => "home", "p" => $targetPage);
            if ($attendanceGrade !== "all") {
                $parameters["tingkat"] = $attendanceGrade;
            }

            return "index.php?" . http_build_query($parameters);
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
            $attendance = $this->model->find($nis, $date);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Data absensi gagal dimuat", "Data absensi tidak dapat dimuat saat ini.", "index.php?page=home");
        }
        if (!$attendance) {
            show_page_error(404, "Absensi tidak ditemukan", "Data absensi dengan NIS tersebut tidak tersedia.", "index.php?page=home");
        }

        include __DIR__ . "/../Views/attendance/edit.php";
    }

    public function create()
    {
        $this->requirePost("Formulir absensi harus dikirim melalui halaman absensi.");
        $attendance = $this->readAttendanceInput($_POST);
        if (!$this->hasValidAttendanceFields($attendance)) {
            show_page_error(400, "Data absensi belum lengkap", "Periksa kembali NIS, nama, jam, dan tanggal absensi.", "index.php?page=home");
        }

        try {
            $this->model->create(
                $attendance["nis"],
                $attendance["nama"],
                $attendance["jam_absen"],
                $attendance["jam_keluar"] !== "" ? $attendance["jam_keluar"] : null,
                $attendance["tanggal"],
                $attendance["status_kehadiran"],
                auth_current_user()
            );
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Absensi gagal disimpan", "Periksa NIS dan data yang dimasukkan, lalu coba lagi.", "index.php?page=home");
        }
        redirect_to("index.php?page=home");
    }

    public function update()
    {
        $this->requirePost("Formulir perubahan absensi harus dikirim melalui halaman edit.");
        $attendance = $this->readAttendanceInput($_POST);
        $originalNis = request_string($_POST, "nis_awal");
        $originalDate = request_string($_POST, "tanggal_awal");
        if (
            !$this->hasValidAttendanceFields($attendance)
            || !is_valid_nis($originalNis)
            || !is_valid_date($originalDate)
        ) {
            show_page_error(400, "Data absensi belum lengkap", "Periksa kembali NIS, nama, jam, dan tanggal absensi.", "index.php?page=home");
        }

        try {
            $this->model->update(
                $attendance["nis"],
                $attendance["nama"],
                $attendance["jam_absen"],
                $attendance["jam_keluar"] !== "" ? $attendance["jam_keluar"] : null,
                $attendance["tanggal"],
                $attendance["status_kehadiran"],
                $originalNis,
                $originalDate,
                auth_current_user()
            );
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
            $deleted = $this->model->delete($nis, $date, auth_current_user());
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
        require_csrf_token($_POST);
    }

    private function readAttendanceInput($source)
    {
        return array(
            "nis" => request_string($source, "nis"),
            "nama" => request_string($source, "nama"),
            "jam_absen" => request_string($source, "jam_absen"),
            "jam_keluar" => request_string($source, "jam_keluar"),
            "tanggal" => request_string($source, "tanggal"),
            "status_kehadiran" => request_string($source, "status_kehadiran"),
        );
    }

    private function hasValidAttendanceFields($attendance)
    {
        return is_valid_nis($attendance["nis"])
            && $attendance["nama"] !== ""
            && is_valid_time($attendance["jam_absen"])
            && ($attendance["jam_keluar"] === "" || is_valid_time($attendance["jam_keluar"]))
            && is_valid_date($attendance["tanggal"])
            && in_array($attendance["status_kehadiran"], Attendance::STATUSES, true);
    }
}
