<?php
session_start();
require_once "conexion.php";

// Si el usuario de la sesión ya no existe (lo ha borrado el admin), se cierra su sesión
if (isset($_SESSION["id"])) {
    $stmt = $db->prepare("SELECT id FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $_SESSION["id"]);
    $stmt->execute();
    $stmt->store_result();
    $sigue_existiendo = $stmt->num_rows > 0;
    $stmt->close();

    if (!$sigue_existiendo) {
        header("Location:cerrar_sesion.php");
        exit;
    }
}

$mensaje = "";

// REGISTRO (solo si no hay sesión)
if (isset($_POST["registrar"]) && !isset($_SESSION["nombre"])) {
    $login = trim($_POST["login"]);
    $nombre = trim($_POST["nombre"]);
    $password = $_POST["password"];
    $tipo = $_POST["tipo"];

    if ($login == "" || $nombre == "" || $password == "") {
        $mensaje = "Rellena todos los campos";
    } else if (mb_strlen($login, "UTF-8") > 50) {
        $mensaje = "El login no puede superar los 50 caracteres";
    } else if (mb_strlen($nombre, "UTF-8") > 100) {
        $mensaje = "El nombre no puede superar los 100 caracteres";
    } else if ($tipo != "socio" && $tipo != "normal") {
        $mensaje = "Tipo de usuario no válido";
    } else {
        try {
            // comprobar que el login no existe
            $stmt = $db->prepare("SELECT id FROM usuarios WHERE login = ?");
            $stmt->bind_param("s", $login);
            $stmt->execute();
            $stmt->store_result();
            $existe = $stmt->num_rows > 0;
            $stmt->close();

            if ($existe) {
                $mensaje = "Ese login ya está en uso";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("INSERT INTO usuarios (login, nombre, password, tipo) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $login, $nombre, $hash, $tipo);
                $stmt->execute();
                $stmt->close();
                $mensaje = "Usuario registrado, ya puedes iniciar sesión";
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                // clave duplicada: otro usuario se registró con ese login a la vez
                $mensaje = "Ese login ya está en uso";
            } else {
                error_log($e->getMessage());
                $mensaje = "No se pudo completar la operación";
            }
        }
    }
}

// MODIFICAR DATOS (socio o normal)
if (isset($_POST["modificar"]) && isset($_SESSION["id"]) && $_SESSION["tipo"] != "admin") {
    $login = trim($_POST["login"]);
    $nombre = trim($_POST["nombre"]);
    $password = $_POST["password"];
    $id = $_SESSION["id"];

    if ($login == "" || $nombre == "") {
        $mensaje = "El login y el nombre no pueden estar vacíos";
    } else if (mb_strlen($login, "UTF-8") > 50) {
        $mensaje = "El login no puede superar los 50 caracteres";
    } else if (mb_strlen($nombre, "UTF-8") > 100) {
        $mensaje = "El nombre no puede superar los 100 caracteres";
    } else {
        try {
            // el login no puede ser de otro usuario
            $stmt = $db->prepare("SELECT id FROM usuarios WHERE login = ? AND id != ?");
            $stmt->bind_param("si", $login, $id);
            $stmt->execute();
            $stmt->store_result();
            $existe = $stmt->num_rows > 0;
            $stmt->close();

            if ($existe) {
                $mensaje = "Ese login ya está en uso";
            } else {
                if ($password != "") {
                    // si escribe password nueva, se cambia
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("UPDATE usuarios SET login = ?, nombre = ?, password = ? WHERE id = ?");
                    $stmt->bind_param("sssi", $login, $nombre, $hash, $id);
                } else {
                    $stmt = $db->prepare("UPDATE usuarios SET login = ?, nombre = ? WHERE id = ?");
                    $stmt->bind_param("ssi", $login, $nombre, $id);
                }
                $stmt->execute();
                $stmt->close();
                $_SESSION["nombre"] = $login;
                $mensaje = "Datos modificados correctamente";
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $mensaje = "Ese login ya está en uso";
            } else {
                error_log($e->getMessage());
                $mensaje = "No se pudo completar la operación";
            }
        }
    }
}

// BORRAR (solo admin)
if (isset($_POST["borrar"]) && isset($_SESSION["tipo"]) && $_SESSION["tipo"] == "admin") {
    $id_borrar = $_POST["id_borrar"];
    if ($id_borrar != $_SESSION["id"]) {
        try {
            $stmt = $db->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $id_borrar);
            $stmt->execute();
            $stmt->close();
            $mensaje = "Usuario borrado";
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $mensaje = "No se pudo completar la operación";
        }
    }
}

// Post/Redirect/Get: tras procesar un formulario se redirige para que al recargar no se reenvíe el POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["mensaje_usuarios"] = $mensaje;
    header("Location: usuarios.php");
    exit;
}
if (isset($_SESSION["mensaje_usuarios"])) {
    $mensaje = $_SESSION["mensaje_usuarios"];
    unset($_SESSION["mensaje_usuarios"]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php
        require_once "header.php";
    ?>
    <main>
        <h2>Usuarios</h2>
        <?php
        if ($mensaje != "") {
            echo "<p><strong>$mensaje</strong></p>";
        }

        if (!isset($_SESSION["nombre"])) {
            // formulario de registro
        ?>
            <h3>Registro de usuario</h3>
            <form method="POST" action="usuarios.php">
                <label for="login">Login:</label>
                <input type="text" id="login" name="login" required><br><br>

                <label for="nombre">Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" required><br><br>

                <label for="reg_password">Password:</label>
                <input type="password" id="reg_password" name="password" required><br><br>

                <label for="tipo">Tipo de usuario:</label>
                <select id="tipo" name="tipo">
                    <option value="normal">Normal</option>
                    <option value="socio">Socio</option>
                </select><br><br>

                <button type="submit" name="registrar">Registrarse</button>
            </form>
        <?php
        } else if ($_SESSION["tipo"] == "admin") {
            // lista de usuarios
            $resultado = $db->query("SELECT id, login, nombre, tipo FROM usuarios");
            echo "<h3>Lista de usuarios</h3>";
            echo "<table border='1' cellpadding='5'>
                    <tr><th>ID</th><th>Login</th><th>Nombre</th><th>Tipo</th><th>Borrar</th></tr>";
            while ($fila = $resultado->fetch_assoc()) {
                echo "<tr>
                        <td>" . $fila["id"] . "</td>
                        <td>" . htmlspecialchars($fila["login"]) . "</td>
                        <td>" . htmlspecialchars($fila["nombre"]) . "</td>
                        <td>" . $fila["tipo"] . "</td>
                        <td>";
                if ($fila["tipo"] != "admin") {
                    echo "<form method='POST' action='usuarios.php'>
                            <input type='hidden' name='id_borrar' value='" . $fila["id"] . "'>
                            <button type='submit' name='borrar'>Borrar</button>
                          </form>";
                }
                echo "</td></tr>";
            }
            echo "</table>";
        } else {
            // formulario con los datos del usuario
            $stmt = $db->prepare("SELECT login, nombre, tipo FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $_SESSION["id"]);
            $stmt->execute();
            $datos = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        ?>
            <h3>Mis datos</h3>
            <form method="POST" action="usuarios.php">
                <label for="login">Login:</label>
                <input type="text" id="login" name="login" value="<?php echo htmlspecialchars($datos["login"]); ?>" required><br><br>

                <label for="nombre">Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($datos["nombre"]); ?>" required><br><br>

                <label for="password">Nueva password (déjala vacía para no cambiarla):</label>
                <input type="password" id="password" name="password"><br><br>

                <p>Tipo de usuario: <?php echo $datos["tipo"]; ?></p>

                <button type="submit" name="modificar">Guardar cambios</button>
            </form>
        <?php
        }
        ?>
    </main>
    <footer>
        <?php
        require_once "footer.php";
        ?>
    </footer>
</body>
</html>