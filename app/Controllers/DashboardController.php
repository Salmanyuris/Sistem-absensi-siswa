<?php
require_once __DIR__ . "/../../app-helpers.php";
auth_require_authenticated();
require_once __DIR__ . "/../Models/Dashboard.php";
require_once __DIR__ . "/../../koneksi.php";

class DashboardController
{
    public function index()
    {
        if (!$GLOBALS["koneksi"]) {
            include __DIR__ . "/../../database-error.php";
            return;
        }

        $today = date("Y-m-d");
        $currentUser = auth_current_user();
        $weekStart = date("Y-m-d", strtotime("-6 days"));
        try {
            $model = new Dashboard($GLOBALS["koneksi"]);
            $summary = $model->dailySummary($today);
            $weeklyRows = $model->lastSevenDays($weekStart, $today);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            show_page_error(500, "Dashboard gagal dimuat", "Ringkasan kehadiran tidak dapat dimuat saat ini.", "index.php?page=dashboard");
        }

        $weeklyAttendance = array();
        for ($offset = 6; $offset >= 0; $offset--) {
            $date = date("Y-m-d", strtotime("-" . $offset . " days"));
            $weeklyAttendance[] = array(
                "tanggal" => $date,
                "summary" => isset($weeklyRows[$date]) ? $weeklyRows[$date] : array(
                    "records" => 0,
                    "present" => 0,
                    "late" => 0,
                    "excused" => 0,
                    "sick" => 0,
                    "absent" => 0,
                ),
            );
        }

        include __DIR__ . "/../Views/dashboard/index.php";
    }
}
