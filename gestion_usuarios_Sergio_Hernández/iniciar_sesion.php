<?php
session_start();
require_once "conexion.php";

// Páginas a las que se permite volver tras iniciar sesión
$paginas_permitidas = ["index.php", "nosotros.php", "servicios.php", "contacto.php", "usuarios.php"];

// Solo se acepta el acceso desde el formulario (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location:index.php");
    exit;
}

$login = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";
$origen = $_POST["origen"] ?? "index.php";

// Los tres valores deben ser texto 
if (!is_string($login) || !is_string($password) || !is_string($origen)) {
    header("Location:index.php");
    exit;
}

// El destino solo puede ser una de nuestras páginas
if (!in_array($origen, $paginas_permitidas, true)) {
    $origen = "index.php";
}

$stmt = $db->prepare("SELECT id, login, password, tipo FROM usuarios WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();
$stmt->close();

if ($usuario && password_verify($password, $usuario["password"])) {
    // Nuevo identificador de sesión al autenticar
    session_regenerate_id(true);
    $_SESSION["id"] = $usuario["id"];
    $_SESSION["nombre"] = $usuario["login"];
    $_SESSION["tipo"] = $usuario["tipo"];
} else {
    $_SESSION["error"] = "Usuario o contraseña incorrectos";
}

header("Location:" . $origen);
exit;
?>