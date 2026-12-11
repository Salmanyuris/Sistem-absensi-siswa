<?php
require_once __DIR__ . "/../../app-helpers.php";
auth_require_authenticated();
require_once __DIR__ . "/../Models/ActivityLog.php";
require_once __DIR__ . "/../../koneksi.php";

class ActivityController
{
    private $model;

    public function __construct()
    {
        $currentUser = auth_current_user();
        if ($currentUser["role"] !== "admin") {
            show_page_error(403, "Akses ditolak", "Log aktivitas hanya dapat dilihat administrator.", "index.php?page=dashboard");
        }
        if (!$GLOBALS["koneksi"]) {
            show_page_error(
                503,
                "Database belum siap",
                "Log aktivitas tidak dapat dimuat saat ini.",
                "index.php?page=dashboard",
                $GLOBALS["databaseError"]
            );
        }

        $this->model = new ActivityLog($GLOBALS["koneksi"]);
    }

    public function index()
    {
        $pageInput = request_string($_GET, "p");
        $currentPage = 1;
        if ($pageInput !== "") {
            $validatedPage = filter_var(
                $pageInput,
                FILTER_VALIDATE_INT,
                array("options" => array("min_range" => 1))
            );
            if ($validatedPage === false) {
                show_page_error(400, "Halaman tidak valid", "Pilih nomor halaman log aktivitas yang tersedia.", "index.php?page=activity");
            }
            $currentPage = (int) $validatedPage;
        }

        $pageSize = 30;
        try {
            $totalRows = $this->model->countAll();
            $totalPages = max(1, (int) ceil($totalRows / $pageSize));
            $currentPage = min($currentPage, $totalPages);
            $offset = ($currentPage - 1) * $pageSize;
            $activities = $this->model->paginate($pageSize, $offset);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Log aktivitas gagal dimuat", "Coba muat ulang halaman beberapa saat lagi.", "index.php?page=dashboard");
        }

        $firstResult = $totalRows === 0 ? 0 : $offset + 1;
        $lastResult = min($offset + $pageSize, $totalRows);
        $pageUrl = function ($targetPage) {
            return "index.php?" . http_build_query(array("page" => "activity", "p" => $targetPage));
        };
        $actionLabels = array(
            "create" => "Menambahkan",
            "update" => "Memperbarui",
            "delete" => "Menghapus",
        );
        $entityLabels = array(
            "attendance" => "Absensi",
            "student" => "Data siswa",
        );

        include __DIR__ . "/../Views/activity/index.php";
    }
}
