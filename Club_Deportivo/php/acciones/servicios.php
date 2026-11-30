<?php
// Acciones de SERVICIOS: alta y modificación (los servicios NO se pueden borrar).

if (isset($_POST['insertar']) || isset($_POST['modificar'])) {
    $descripcion = post('descripcion');
    if ($descripcion === '') {
        redirigir('servicios', 'La descripción es obligatoria.', 'error');
    }
    $duracion = (int)post('duracion');
    $precio = (float)post('precio');

    if (isset($_POST['insertar'])) {
        ejecutar($db, "INSERT INTO servicio (descripcion, duracion, precio) VALUES (?,?,?)",
                 'sid', [$descripcion, $duracion, $precio]);
        redirigir('servicios', 'Servicio insertado correctamente.');
    }
    ejecutar($db, "UPDATE servicio SET descripcion=?, duracion=?, precio=? WHERE id=?",
             'sidi', [$descripcion, $duracion, $precio, (int)post('id')]);
    redirigir('servicios', 'Servicio modificado correctamente.');
}
