<?php
// Punto de entrada único de la aplicación.
// Flujo: 1) si llega un formulario (POST) se procesa y se redirige;
//        2) si no, se pinta la cabecera, la sección pedida y el pie.
session_start();                          // Sirve para guardar el aviso entre la redirección y la página siguiente
date_default_timezone_set('Europe/Madrid'); // Una sola zona horaria para toda la aplicación

require 'php/conexion.php';
require 'php/funciones.php';

// Lista blanca: solo se puede cargar una de estas secciones
$permitidas = ['inicio', 'socios', 'servicios', 'citas', 'noticias', 'noticia', 'testimonios'];
// Secciones que tienen un archivo de acciones (altas, modificaciones, borrados)
$con_acciones = ['socios', 'servicios', 'citas', 'noticias', 'testimonios'];

$seccion = $_GET['seccion'] ?? 'inicio';
if (!is_string($seccion) || !in_array($seccion, $permitidas, true)) {
    $seccion = 'inicio';
}
$hoy = date('Y-m-d'); // Fecha de hoy en formato de MySQL; la usan acciones y secciones

// 1) Procesar formularios ANTES de escribir nada de HTML (así se puede redirigir)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($seccion, $con_acciones, true)) {
    try {
        $db = conectar();
        require "php/acciones/$seccion.php"; // termina con redirigir(), que hace exit
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());          // El detalle va al registro, no al visitante
        redirigir($seccion, 'No se pudo completar la operación.', 'error');
    }
}

// 2) Mostrar la página
cabecera(ucfirst($seccion));
mostrar_aviso();
try {
    $db = conectar();
    require "php/secciones/$seccion.php";
    $db->close();
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    mensaje('No se pudo cargar esta sección. Inténtalo más tarde.', 'error');
}
pie();
