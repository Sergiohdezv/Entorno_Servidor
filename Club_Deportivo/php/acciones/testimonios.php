<?php
// Acciones de TESTIMONIOS: solo alta (no se buscan, editan ni borran).

if (isset($_POST['insertar'])) {
    $contenido = post('contenido');
    if ($contenido === '') {
        redirigir('testimonios', 'El testimonio no puede estar vacío.', 'error');
    }
    // La fecha la pone el servidor (la misma zona horaria que el resto de la aplicación)
    ejecutar($db, "INSERT INTO testimonio (autor, contenido, fecha) VALUES (?,?,?)",
             'iss', [(int)post('autor'), $contenido, $hoy]);
    redirigir('testimonios', 'Testimonio añadido.');
}
