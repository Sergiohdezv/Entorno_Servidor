<?php
// Gestión de socios (solo administrador).

// Insertar socio.
if (isset($_POST['insertar'])) {

    $nombre = trim($_POST['nombre']);
    $edad = (int) $_POST['edad'];
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];
    $telefono = trim($_POST['telefono']);
    $dni = trim($_POST['dni']);
    $email = trim($_POST['email']);

    $foto = subir_imagen('foto', 'img/socios', 'img/socios/default.png');

    if ($nombre == '' || $usuario == '' || $password == '' || $telefono == '' || $dni == '' || $email == '') {
        mensaje('Faltan datos obligatorios.', 'error');
    } else {

        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO socio (nombre, edad, usuario, password, telefono, foto, dni, email)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $consulta = $db->prepare($sql);
            $consulta->bind_param('sissssss', $nombre, $edad, $usuario, $hash, $telefono, $foto, $dni, $email);
            $consulta->execute();
            $consulta->close();

            // Redirigimos para no reenviar el formulario.
            header('Location: index.php?seccion=socios&creado=1');
            exit;

        } catch (mysqli_sql_exception $e) {
            error_log('Error al insertar socio: ' . $e->getMessage());
            mensaje('No se ha podido crear el socio. Puede que el usuario ya exista.', 'error');
        }
    }
}

// Modificar socio (el usuario no se cambia).
if (isset($_POST['modificar'])) {

    $id = (int) $_POST['id'];
    $nombre = trim($_POST['nombre']);
    $edad = (int) $_POST['edad'];
    $dni = trim($_POST['dni']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);

    if ($nombre == '' || $dni == '' || $email == '' || $telefono == '') {
        mensaje('Faltan datos obligatorios.', 'error');
    } else {

        try {
            // Foto que tiene ahora, por si no sube otra.
            $consulta = $db->prepare("SELECT foto FROM socio WHERE id = ?");
            $consulta->bind_param('i', $id);
            $consulta->execute();
            $actual = $consulta->get_result()->fetch_assoc();
            $consulta->close();

            $foto = subir_imagen('foto', 'img/socios', $actual['foto'] ?? 'img/socios/default.png');

            $sql = "UPDATE socio
                    SET nombre = ?, edad = ?, dni = ?, email = ?, telefono = ?, foto = ?
                    WHERE id = ? AND id > 0";

            $consulta = $db->prepare($sql);
            $consulta->bind_param('sissssi', $nombre, $edad, $dni, $email, $telefono, $foto, $id);
            $consulta->execute();
            $consulta->close();

            header('Location: index.php?seccion=socios&modificado=1');
            exit;

        } catch (mysqli_sql_exception $e) {
            error_log('Error al modificar socio: ' . $e->getMessage());
            mensaje('No se han podido guardar los cambios.', 'error');
        }
    }
}

if (isset($_GET['creado'])) {
    mensaje('Socio creado correctamente.');
}

if (isset($_GET['modificado'])) {
    mensaje('Socio modificado correctamente.');
}

// Formulario para modificar (se ve al pulsar "Modificar" en la lista).
if (isset($_GET['editar'])) {

    $id = (int) $_GET['editar'];

    $sql = "SELECT id, nombre, edad, dni, email, telefono
            FROM socio
            WHERE id = ? AND id > 0";

    $consulta = $db->prepare($sql);
    $consulta->bind_param('i', $id);
    $consulta->execute();
    $editar = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    if ($editar) {
        echo "<h2>Modificar socio</h2>";

        echo "<form method='post' action='index.php?seccion=socios' enctype='multipart/form-data' class='caja'>";
        echo "<input type='hidden' name='id' value='" . (int) $editar['id'] . "'>";
        echo "<input type='text' name='nombre' value='" . h($editar['nombre']) . "' required>";
        echo "<input type='number' name='edad' value='" . (int) $editar['edad'] . "' min='1' max='120' required>";
        echo "<input type='text' name='dni' value='" . h($editar['dni']) . "' maxlength='9' required>";
        echo "<input type='email' name='email' value='" . h($editar['email']) . "' required>";
        echo "<input type='text' name='telefono' value='" . h($editar['telefono']) . "' required>";
        echo "<input type='file' name='foto'>";
        echo "<button name='modificar'>Guardar cambios</button>";
        echo "</form>";
    }
}

echo "<h2>Nuevo socio</h2>";

echo "<form method='post' action='index.php?seccion=socios' enctype='multipart/form-data' class='caja'>";
echo "<input type='text' name='nombre' placeholder='Nombre' required>";
echo "<input type='number' name='edad' placeholder='Edad' min='1' max='120' required>";
echo "<input type='text' name='dni' placeholder='DNI' maxlength='9' required>";
echo "<input type='email' name='email' placeholder='Email' required>";
echo "<input type='text' name='usuario' placeholder='Usuario' required>";
echo "<input type='password' name='password' placeholder='Contraseña' required>";
echo "<input type='text' name='telefono' placeholder='Teléfono' required>";
echo "<input type='file' name='foto'>";
echo "<button name='insertar'>Crear socio</button>";
echo "</form>";

// Buscar por nombre o teléfono.
$buscar = trim($_GET['buscar'] ?? '');

echo "<h2>Buscar socio</h2>";

echo "<form method='get' class='caja'>";
echo "<input type='hidden' name='seccion' value='socios'>";
echo "<input type='text' name='buscar' value='" . h($buscar) . "' placeholder='Nombre o teléfono'>";
echo "<button>Buscar</button>";
echo "<a class='boton' href='index.php?seccion=socios'>Ver todos</a>";
echo "</form>";

echo "<h2>Listado de socios</h2>";

// Si no se busca nada el patrón es %% y salen todos.
$patron = '%' . $buscar . '%';

$sql = "SELECT id, nombre, edad, dni, email, usuario, telefono, foto
        FROM socio
        WHERE id > 0 AND (nombre LIKE ? OR telefono LIKE ?)
        ORDER BY nombre";

$consulta = $db->prepare($sql);
$consulta->bind_param('ss', $patron, $patron);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    echo "<p>No hay socios.</p>";
} else {
    echo "<table>";
    echo "<tr><th>Foto</th><th>Nombre</th><th>Edad</th><th>DNI</th><th>Email</th><th>Usuario</th><th>Teléfono</th><th></th></tr>";

    while ($socio = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td><img src='" . h($socio['foto']) . "' alt='' width='60'></td>";
        echo "<td>" . h($socio['nombre']) . "</td>";
        echo "<td>" . (int) $socio['edad'] . "</td>";
        echo "<td>" . h($socio['dni']) . "</td>";
        echo "<td>" . h($socio['email']) . "</td>";
        echo "<td>" . h($socio['usuario']) . "</td>";
        echo "<td>" . h($socio['telefono']) . "</td>";
        echo "<td><a class='boton' href='index.php?seccion=socios&editar=" . (int) $socio['id'] . "'>Modificar</a></td>";
        echo "</tr>";
    }

    echo "</table>";
}

$consulta->close();