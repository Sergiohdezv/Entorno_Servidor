<?php
// Datos personales del socio. Solo puede cambiar teléfono, foto y contraseña.
$id = (int) $_SESSION['id'];

if (isset($_POST['guardar'])) {

    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];

    // Foto que tiene ahora
    $consulta = $db->prepare("SELECT foto FROM socio WHERE id = ?");
    $consulta->bind_param('i', $id);
    $consulta->execute();
    $actual = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    if ($telefono == '') {
        mensaje('El teléfono no puede estar vacío.', 'error');
    } else {
        try {
            $foto = subir_imagen('foto', 'img/socios', $actual['foto']);

            if ($password != '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE socio SET telefono = ?, foto = ?, password = ? WHERE id = ?";
                $consulta = $db->prepare($sql);
                $consulta->bind_param('sssi', $telefono, $foto, $hash, $id);
            } else {
                $sql = "UPDATE socio SET telefono = ?, foto = ? WHERE id = ?";
                $consulta = $db->prepare($sql);
                $consulta->bind_param('ssi', $telefono, $foto, $id);
            }

            $consulta->execute();
            $consulta->close();

            header('Location: index.php?seccion=mis_datos&guardado=1');
            exit;

        } catch (mysqli_sql_exception $e) {
            error_log('Error al modificar datos: ' . $e->getMessage());
            mensaje('No se han podido guardar los cambios.', 'error');
        }
    }
}

if (isset($_GET['guardado'])) {
    mensaje('Datos guardados correctamente.');
}

$sql = "SELECT nombre, dni, edad, usuario, email, telefono, foto FROM socio WHERE id = ?";
$consulta = $db->prepare($sql);
$consulta->bind_param('i', $id);
$consulta->execute();
$socio = $consulta->get_result()->fetch_assoc();
$consulta->close();

echo "<h2>Mis datos personales</h2>";

echo "<article class='tarjeta'>";
echo "<img src='" . h($socio['foto']) . "' alt='Mi foto' width='120'>";
echo "<p><strong>Nombre:</strong> " . h($socio['nombre']) . "</p>";
echo "<p><strong>DNI:</strong> " . h($socio['dni']) . "</p>";
echo "<p><strong>Edad:</strong> " . (int) $socio['edad'] . "</p>";
echo "<p><strong>Usuario:</strong> " . h($socio['usuario']) . "</p>";
echo "<p><strong>Email:</strong> " . h($socio['email']) . "</p>";
echo "<p><strong>Teléfono:</strong> " . h($socio['telefono']) . "</p>";
echo "</article>";

echo "<h2>Modificar mis datos</h2>";
echo "<p>Solo puedes cambiar el teléfono, la foto y la contraseña.</p>";

echo "<form method='post' enctype='multipart/form-data' class='caja'>";
echo "<input type='text' name='telefono' value='" . h($socio['telefono']) . "' required>";
echo "<input type='password' name='password' placeholder='Nueva contraseña (vacío = no cambiarla)'>";
echo "<input type='file' name='foto'>";
echo "<button name='guardar'>Guardar cambios</button>";
echo "</form>";