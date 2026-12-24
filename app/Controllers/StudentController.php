<?php

require_once __DIR__ . "/BaseController.php";
auth_require_authenticated();
require_once __DIR__ . "/../Models/Student.php";
require_once __DIR__ . "/../../koneksi.php";

class StudentController extends BaseController
{
    private $model;

    public function __construct()
    {
        if (!$GLOBALS["koneksi"]) {
            show_page_error(
                503,
                "Database belum siap",
                "Pastikan MySQL aktif dan database absensi tersedia.",
                "index.php?page=data",
                $GLOBALS["databaseError"],
            );
        }

        $this->model = new Student($GLOBALS["koneksi"]);
    }

    public function index()
    {
        $sortOptions = [
            "nama_asc" => ["label" => "Nama A-Z", "sql" => "nama ASC, nis ASC"],
            "nama_desc" => ["label" => "Nama Z-A", "sql" => "nama DESC, nis DESC"],
            "nis_asc" => ["label" => "NIS terkecil", "sql" => "nis ASC"],
            "nis_desc" => ["label" => "NIS terbesar", "sql" => "nis DESC"],
        ];
        $search = request_string($_GET, "q");
        $gender = request_string($_GET, "gender");
        $class = request_string($_GET, "class");
        $sort = request_string($_GET, "sort");
        $pageInput = request_string($_GET, "p");
        $filterError = "";
        if (!in_array($gender, ["", "pria", "wanita"], true)) {
            $filterError = "Filter jenis kelamin tidak valid. Pilih opsi yang tersedia.";
            $gender = "";
        }
        if ($sort === "") {
            $sort = "nama_asc";
        }
        if (!isset($sortOptions[$sort])) {
            if ($filterError === "") {
                $filterError = "Urutan data tidak valid. Pilih opsi yang tersedia.";
            }
            $sort = "nama_asc";
        }

        $currentPage = 1;
        if ($pageInput !== "") {
            $validatedPage = filter_var(
                $pageInput,
                FILTER_VALIDATE_INT,
                ["options" => ["min_range" => 1]],
            );
            if ($validatedPage === false) {
                if ($filterError === "") {
                    $filterError = "Nomor halaman tidak valid. Kembali ke halaman pertama.";
                }
            } else {
                $currentPage = (int) $validatedPage;
            }
        }
        if ($filterError !== "") {
            http_response_code(400);
        }

        $pageSize = 10;
        try {
            $classes = $this->model->classes();
            if ($class !== "" && !in_array($class, $classes, true)) {
                $filterError = "Filter kelas tidak valid. Pilih kelas yang tersedia.";
                $class = "";
                http_response_code(400);
            }
            $totalRows = $this->model->countMatching($search, $gender, $class);
            $totalPages = max(1, (int) ceil($totalRows / $pageSize));
            $currentPage = min($currentPage, $totalPages);
            $offset = ($currentPage - 1) * $pageSize;
            $students = $this->model->search($search, $gender, $class, $sortOptions[$sort]["sql"], $pageSize, $offset);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Data siswa gagal dimuat", "Daftar siswa tidak dapat dimuat saat ini.", "index.php?page=data");
        }

        $totalRows = (int) $totalRows;
        $firstResult = $totalRows === 0 ? 0 : $offset + 1;
        $lastResult = min($offset + $pageSize, $totalRows);
        $pageUrl = function ($targetPage) use ($search, $gender, $class, $sort) {
            return "index.php?" . http_build_query([
                "page" => "data",
                "q" => $search,
                "gender" => $gender,
                "class" => $class,
                "sort" => $sort,
                "p" => $targetPage,
            ]);
        };

        include __DIR__ . "/../Views/students/index.php";
    }

    public function detail()
    {
        $nis = request_string($_GET, "id");
        if (!is_valid_nis($nis)) {
            show_page_error(400, "NIS tidak valid", "Periksa kembali alamat halaman detail siswa.", "index.php?page=data");
        }

        try {
            $student = $this->model->find($nis);
            if (!$student) {
                show_page_error(404, "Siswa tidak ditemukan", "Data siswa yang diminta tidak tersedia.", "index.php?page=data");
            }
            $attendanceSummary = $this->model->attendanceSummary($nis);
            $attendanceHistory = $this->model->attendanceHistory($nis);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Detail siswa gagal dimuat", "Data siswa dan riwayat kehadiran tidak dapat dimuat saat ini.", "index.php?page=data");
        }

        include __DIR__ . "/../Views/students/detail.php";
    }

    public function createForm()
    {
        include __DIR__ . "/../Views/students/create.php";
    }

    public function editForm()
    {
        $nis = request_string($_GET, "id");
        if (!is_valid_nis($nis)) {
            show_page_error(400, "NIS tidak valid", "Data siswa tidak dapat dimuat karena NIS tidak valid.", "index.php?page=data");
        }

        try {
            $student = $this->model->find($nis);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Data siswa gagal dimuat", "Data siswa tidak dapat dimuat saat ini.", "index.php?page=data");
        }
        if (!$student) {
            show_page_error(404, "Siswa tidak ditemukan", "Data siswa dengan NIS tersebut tidak tersedia.", "index.php?page=data");
        }

        include __DIR__ . "/../Views/students/edit.php";
    }

    public function create()
    {
        $this->requirePost(
            "Formulir penambahan siswa harus dikirim melalui halaman siswa.",
            "simpan",
            "index.php?page=data",
        );
        $data = $this->readStudentInput($_POST);
        $this->validateStudentInput($data, "index.php?page=tambah");
        try {
            $this->model->create(
                $data["nis"],
                $data["nama"],
                $data["kelas"],
                $data["alamat"],
                $data["jenis_kelamin"],
                $data["agama"],
                $this->hashAttendancePin($data["attendance_pin"]),
                auth_current_user(),
            );
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Siswa gagal disimpan", "Periksa NIS dan data yang dimasukkan, lalu coba lagi.", "index.php?page=tambah");
        }
        redirect_to("index.php?page=data");
    }

    public function update()
    {
        $this->requirePost(
            "Formulir perubahan siswa harus dikirim melalui halaman edit.",
            "simpan",
            "index.php?page=data",
        );
        $data = $this->readStudentInput($_POST);
        $originalNis = request_string($_POST, "nis_awal");
        if (!is_valid_nis($originalNis)) {
            show_page_error(400, "Data siswa tidak valid", "NIS awal tidak valid.", "index.php?page=data");
        }
        $this->validateStudentInput($data, "index.php?page=data");
        try {
            $this->model->update(
                (int) $data["nis"],
                (int) $originalNis,
                $data["nama"],
                $data["kelas"],
                $data["alamat"],
                $data["jenis_kelamin"],
                $data["agama"],
                $this->hashAttendancePin($data["attendance_pin"]),
                auth_current_user(),
            );
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Perubahan siswa gagal disimpan", "Periksa data yang dimasukkan, lalu coba lagi.", "index.php?page=data");
        }
        redirect_to("index.php?page=data");
    }

    public function delete()
    {
        $this->requirePost(
            "Penghapusan siswa harus dikirim melalui formulir konfirmasi.",
            "hapus",
            "index.php?page=data",
        );
        $nis = request_string($_POST, "id");
        if (!is_valid_nis($nis)) {
            show_page_error(400, "NIS tidak valid", "Data siswa tidak dapat dihapus karena NIS tidak valid.", "index.php?page=data");
        }
        try {
            $deleted = $this->model->delete($nis, auth_current_user());
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Siswa gagal dihapus", "Terjadi kesalahan saat menghapus data siswa.", "index.php?page=data");
        }
        if (!$deleted) {
            show_page_error(404, "Siswa tidak ditemukan", "Data siswa yang ingin dihapus sudah tidak tersedia.", "index.php?page=data");
        }
        redirect_to("index.php?page=data");
    }

    private function readStudentInput($source)
    {
        return [
            "nis" => request_string($source, "nis"),
            "nama" => request_string($source, "nama"),
            "kelas" => request_string($source, "kelas"),
            "alamat" => request_string($source, "alamat"),
            "jenis_kelamin" => request_string($source, "jenis_kelamin"),
            "agama" => request_string($source, "agama"),
            "attendance_pin" => request_string($source, "attendance_pin"),
        ];
    }

    private function validateStudentInput($data, $backUrl)
    {
        if (
            !is_valid_nis($data["nis"]) || $data["nama"] === ""
            || !is_valid_class($data["kelas"]) || $data["alamat"] === ""
            || !in_array($data["jenis_kelamin"], ["pria", "wanita"], true)
            || !in_array($data["agama"], ["islam", "kristen", "budha", "katholik"], true)
            || ($data["attendance_pin"] !== "" && preg_match('/^[0-9]{6}$/', $data["attendance_pin"]) !== 1)
        ) {
            show_page_error(400, "Data siswa belum lengkap", "Periksa kembali seluruh kolom, NIS, dan PIN absensi 6 digit jika diisi.", $backUrl);
        }
    }

    private function hashAttendancePin($pin)
    {
        if ($pin === "") {
            return null;
        }

        $hash = password_hash($pin, PASSWORD_DEFAULT);
        if ($hash === false) {
            throw new RuntimeException("Gagal mengamankan PIN absensi siswa.");
        }

        return $hash;
    }

}
