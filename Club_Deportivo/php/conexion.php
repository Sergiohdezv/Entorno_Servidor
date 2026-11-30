<?php
// Conexión a la base de datos con mysqli (interfaz orientada a objetos).
// Con este modo, cualquier fallo SQL lanza una excepción mysqli_sql_exception.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Devuelve la conexión lista para usar (codificación utf8mb4)
function conectar() {
    // Cuenta propia de la aplicación, creada al final de sql/twinking_crossfit.sql.
    // Si tu servidor no deja crear usuarios, usa: new mysqli('localhost', 'root', '', 'twinking_crossfit')
    $db = new mysqli('localhost', 'club_app', 'club_app_2026', 'twinking_crossfit');
    $db->set_charset('utf8mb4');
    return $db;
}
