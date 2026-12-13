<?php
// Conexión a la base de datos.

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function conectar() {
    $db = new mysqli('localhost', 'root', '', 'twinking_crossfit');
    $db->set_charset('utf8mb4');

    return $db;
}