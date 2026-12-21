<?php

require_once __DIR__ . "/../../app-helpers.php";

abstract class BaseController
{
    protected function requirePost($message, $submitField = "simpan", $backUrl = "index.php?page=dashboard")
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST[$submitField])) {
            show_page_error(405, "Permintaan tidak valid", $message, $backUrl);
        }

        require_csrf_token($_POST);
    }
}
