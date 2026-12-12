<?php
require_once __DIR__ . "/../../app-helpers.php";
auth_require_authenticated();
require_once __DIR__ . "/../Models/Attendance.php";
require_once __DIR__ . "/../Models/AttendanceReport.php";
require_once __DIR__ . "/../../koneksi.php";

class ReportController
{
    private $model;

    public function __construct()
    {
        if (!$GLOBALS["koneksi"]) {
            include __DIR__ . "/../../database-error.php";
            exit;
        }

        $this->model = new AttendanceReport($GLOBALS["koneksi"]);
    }

    public function index()
    {
        $filters = $this->readFilters();
        $attendanceStatuses = $this->attendanceStatuses();
        try {
            $classes = $this->model->classes();
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Rekap gagal dimuat", "Pilihan kelas tidak dapat dimuat saat ini.", "index.php?page=rekap");
        }

        $filterError = $this->validateFilters($filters, $classes);
        $summary = array(
            "records" => 0,
            "students" => 0,
            "present" => 0,
            "late" => 0,
            "excused" => 0,
            "sick" => 0,
            "absent" => 0,
        );
        $attendanceRows = array();
        if ($filterError === "") {
            try {
                $summary = $this->model->summary(
                    $filters["dari"],
                    $filters["sampai"],
                    $filters["kelas"],
                    $filters["status"]
                );
                $attendanceRows = $this->model->rows(
                    $filters["dari"],
                    $filters["sampai"],
                    $filters["kelas"],
                    $filters["status"]
                );
            } catch (RuntimeException $exception) {
                error_log($exception->getMessage());
                show_page_error(500, "Rekap gagal dimuat", "Data rekap tidak dapat dimuat saat ini.", "index.php?page=rekap");
            }
        } else {
            http_response_code(400);
        }

        $exportUrl = "export-rekap.php?" . http_build_query($filters);
        $exportPdfUrl = "export-rekap-pdf.php?" . http_build_query($filters);
        include __DIR__ . "/../Views/reports/index.php";
    }

    public function exportCsv()
    {
        $filters = $this->readFilters();
        $rows = $this->loadExportRows($filters);

        $output = fopen("php://output", "w");
        if (!$output) {
            show_page_error(500, "Ekspor gagal", "Berkas CSV tidak dapat dibuat saat ini.", "index.php?page=rekap");
        }

        header("Content-Type: text/csv; charset=UTF-8");
        header("Content-Disposition: attachment; filename=\"rekap-absensi-" . date("Ymd-His") . ".csv\"");
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, array("Tanggal", "NIS", "Nama siswa", "Kelas", "Jam masuk", "Jam keluar", "Status"));
        foreach ($rows as $row) {
            fputcsv($output, array(
                $this->safeCsvCell($row["tanggal"]),
                $this->safeCsvCell($row["nis"]),
                $this->safeCsvCell($row["nama"]),
                $this->safeCsvCell($row["kelas"] === null ? "" : $row["kelas"]),
                $this->safeCsvCell($row["jam_absen"]),
                $this->safeCsvCell($row["jam_keluar"] === null ? "" : $row["jam_keluar"]),
                $this->safeCsvCell($row["status_kehadiran"]),
            ));
        }
        fclose($output);
    }

    public function exportPdf()
    {
        $filters = $this->readFilters();
        $rows = $this->loadExportRows($filters);
        try {
            $summary = $this->model->summary(
                $filters["dari"],
                $filters["sampai"],
                $filters["kelas"],
                $filters["status"]
            );
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Ekspor gagal", "Ringkasan rekap tidak dapat dimuat saat ini.", "index.php?page=rekap");
        }

        require_once __DIR__ . "/../../vendor/autoload.php";
        $options = new \Dompdf\Options();
        $options->set("isRemoteEnabled", false);
        $options->set("isPhpEnabled", false);
        $options->set("isJavascriptEnabled", false);
        $options->set("chroot", realpath(__DIR__ . "/../.."));

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->setPaper("A4", "landscape");
        ob_start();
        include __DIR__ . "/../Views/reports/pdf.php";
        $html = ob_get_clean();

        try {
            $dompdf->loadHtml($html, "UTF-8");
            $dompdf->render();
            $pdf = $dompdf->output();
        } catch (Exception $exception) {
            error_log("Gagal membuat PDF rekap: " . $exception->getMessage());
            show_page_error(500, "Ekspor gagal", "Berkas PDF tidak dapat dibuat saat ini.", "index.php?page=rekap");
        }

        $filename = "rekap-absensi-" . date("Ymd-His") . ".pdf";
        header("Content-Type: application/pdf");
        header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
        header("Content-Length: " . strlen($pdf));
        echo $pdf;
    }

    private function loadExportRows($filters)
    {
        try {
            $classes = $this->model->classes();
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Ekspor gagal", "Pilihan kelas tidak dapat dimuat saat ini.", "index.php?page=rekap");
        }

        $filterError = $this->validateFilters($filters, $classes);
        if ($filterError !== "") {
            show_page_error(400, "Filter tidak valid", $filterError, "index.php?page=rekap");
        }

        try {
            return $this->model->rows(
                $filters["dari"],
                $filters["sampai"],
                $filters["kelas"],
                $filters["status"]
            );
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Ekspor gagal", "Data rekap tidak dapat diekspor saat ini.", "index.php?page=rekap");
        }
    }

    private function readFilters()
    {
        return array(
            "dari" => request_string($_GET, "dari"),
            "sampai" => request_string($_GET, "sampai"),
            "kelas" => request_string($_GET, "kelas"),
            "status" => request_string($_GET, "status"),
        );
    }

    private function validateFilters($filters, $classes)
    {
        if (
            ($filters["dari"] !== "" && !is_valid_date($filters["dari"]))
            || ($filters["sampai"] !== "" && !is_valid_date($filters["sampai"]))
        ) {
            return "Format tanggal tidak valid. Pilih tanggal yang tersedia.";
        }
        if ($filters["dari"] !== "" && $filters["sampai"] !== "" && $filters["dari"] > $filters["sampai"]) {
            return "Tanggal mulai tidak boleh melewati tanggal akhir.";
        }
        if ($filters["kelas"] !== "" && !in_array($filters["kelas"], $classes, true)) {
            return "Kelas yang dipilih tidak ditemukan. Pilih kelas yang tersedia.";
        }
        if ($filters["status"] !== "" && !in_array($filters["status"], $this->attendanceStatuses(), true)) {
            return "Status kehadiran tidak valid. Pilih status yang tersedia.";
        }

        return "";
    }

    private function attendanceStatuses()
    {
        return Attendance::STATUSES;
    }

    private function safeCsvCell($value)
    {
        $value = (string) $value;
        if (preg_match('/^[\t\r\n ]*[=+\-@]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}
