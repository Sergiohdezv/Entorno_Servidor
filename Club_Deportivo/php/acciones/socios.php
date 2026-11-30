<?php
// Acciones de SOCIOS: alta y modificación. Se ejecuta desde index.php cuando llega un POST.
// Siempre termina con redirigir() (Post/Redirect/Get).

if (isset($_POST['insertar'])) {
    $usuario = post('usuario');
    $clave = post('password', false); // La contraseña no se recorta: los espacios podrían formar parte de ella
    if ($usuario === '' || $clave === '') {
        redirigir('socios', 'Usuario y contraseña son obligatorios.', 'error');
    }
    $foto = subir_imagen('foto', 'img/socios', 'img/socios/default.png');
    if ($foto === false) {
        redirigir('socios', 'Imagen no válida (JPEG, PNG, GIF o WEBP de máximo 2 MiB).', 'error');
    }
    try {
        ejecutar($db, "INSERT INTO socio (nombre, edad, usuario, password, telefono, foto) VALUES (?,?,?,?,?,?)",
                 'sissss', [post('nombre'), (int)post('edad'), $usuario,
                            password_hash($clave, PASSWORD_DEFAULT), post('telefono'), $foto]);
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) { // Clave duplicada: el usuario es UNIQUE
            redirigir('socios', 'Ya existe un socio con ese usuario.', 'error');
        }
        throw $e;                     // Cualquier otro error lo trata index.php
    }
    redirigir('socios', 'Socio insertado correctamente.');
}

if (isset($_POST['modificar'])) {
    $id = (int)post('id');
    // La foto actual se lee de la base de datos (no se fía de un campo oculto del formulario)
    $actual = consultar($db, "SELECT foto FROM socio WHERE id=?", 'i', [$id]);
    if (!$actual) {
        redirigir('socios', 'El socio no existe.', 'error');
    }
    $foto = subir_imagen('foto', 'img/socios', $actual[0]['foto']);
    if ($foto === false) {
        redirigir('socios', 'Imagen no válida (JPEG, PNG, GIF o WEBP de máximo 2 MiB).', 'error');
    }
    $clave = post('password', false);
    try {
        if ($clave === '') {
            // Sin contraseña nueva: se conserva la que ya tenía
            ejecutar($db, "UPDATE socio SET nombre=?, edad=?, usuario=?, telefono=?, foto=? WHERE id=?",
                     'sisssi', [post('nombre'), (int)post('edad'), post('usuario'), post('telefono'), $foto, $id]);
        } else {
            ejecutar($db, "UPDATE socio SET nombre=?, edad=?, usuario=?, telefono=?, foto=?, password=? WHERE id=?",
                     'sissssi', [post('nombre'), (int)post('edad'), post('usuario'), post('telefono'), $foto,
                                 password_hash($clave, PASSWORD_DEFAULT), $id]);
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) {
            redirigir('socios', 'Ya existe otro socio con ese usuario.', 'error');
        }
        throw $e;
    }
    redirigir('socios', 'Socio modificado correctamente.');
}
