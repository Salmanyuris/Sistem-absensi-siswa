<?php
require_once __DIR__ . "/app/Controllers/ReportController.php";
(new ReportController())->exportCsv();
