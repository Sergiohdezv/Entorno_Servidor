<?php
// Punto de entrada único.
session_start();
ob_start(); // para poder usar header() dentro de las secciones

require 'php/conexion.php';
require 'php/funciones.php';

// Cerrar sesión
if (isset($_GET['salir'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header('Location: index.php');
    exit;
}

// Tipo de usuario: anonimo, socio o admin
$rol = 'anonimo';
if (isset($_SESSION['id'])) {
    if ($_SESSION['id'] == 0) {
        $rol = 'admin';
    } else {
        $rol = 'socio';
    }
}
$es_admin = ($rol == 'admin');

$permitidas = [
    'anonimo' => ['inicio', 'servicios', 'testimonios', 'noticia', 'acceder'],
    'socio'   => ['inicio', 'servicios', 'testimonios', 'noticias', 'noticia', 'mis_datos', 'mis_citas', 'productos'],
    'admin'   => ['inicio', 'socios', 'servicios', 'citas', 'noticias', 'noticia', 'testimonios', 'productos']
];
$todas = ['inicio', 'socios', 'servicios', 'citas', 'noticias', 'noticia', 'testimonios',
          'acceder', 'mis_datos', 'mis_citas', 'productos'];

$seccion = $_GET['seccion'] ?? 'inicio';

// Si no tiene permiso, lo mandamos a otra sección
if (!in_array($seccion, $permitidas[$rol])) {
    if ($rol == 'anonimo' && in_array($seccion, $todas) && $seccion != 'acceder') {
        header('Location: index.php?seccion=acceder');
    } else {
        header('Location: index.php');
    }
    exit;
}

$db = conectar();

// Comprobar el login (antes de mostrar nada)
$error_login = '';
if ($seccion == 'acceder' && isset($_POST['entrar'])) {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    $consulta = $db->prepare("SELECT id, nombre, password FROM socio WHERE usuario = ?");
    $consulta->bind_param('s', $usuario);
    $consulta->execute();
    $fila = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    if ($fila && password_verify($password, $fila['password'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = (int) $fila['id'];
        $_SESSION['nombre'] = $fila['nombre'];
        header('Location: index.php');
        exit;
    } else {
        $error_login = 'Usuario o contraseña incorrectos.';
    }
}

cabecera(ucfirst(str_replace('_', ' ', $seccion)));
require "php/secciones/$seccion.php";
pie();
$db->close();