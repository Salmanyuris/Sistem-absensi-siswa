<?php

require_once __DIR__ . "/../koneksi.php";

function app_controller($controllerName)
{
    $controllerFile = __DIR__ . "/Controllers/" . $controllerName . ".php";
    if (!is_file($controllerFile)) {
        throw new RuntimeException("Controller tidak ditemukan: " . $controllerName);
    }

    require_once $controllerFile;
    if (!class_exists($controllerName, false)) {
        throw new RuntimeException("Kelas controller tidak ditemukan: " . $controllerName);
    }

    return new $controllerName();
}
