<?php
// Acciones de NOTICIAS: solo alta (no se pueden borrar, modificar ni buscar).

if (isset($_POST['insertar'])) {
    $titulo = post('titulo');
    $contenido = post('contenido');
    $fecha = post('fecha_publicacion');
    if ($titulo === '' || $contenido === '' || !fecha_valida($fecha)) {
        redirigir('noticias', 'Revisa el título, el contenido y la fecha de publicación.', 'error');
    }
    $fecha = date('Y-m-d', marca_tiempo($fecha, '00:00')); // Formato normalizado para comparar y guardar
    $imagen = subir_imagen('imagen', 'img/noticias', 'img/noticias/default.png');
    if ($imagen === false) {
        redirigir('noticias', 'Imagen no válida (JPEG, PNG, GIF o WEBP de máximo 2 MiB).', 'error');
    }
    ejecutar($db, "INSERT INTO noticia (titulo, contenido, imagen, fecha_publicacion) VALUES (?,?,?,?)",
             'ssss', [$titulo, $contenido, $imagen, $fecha]);
    $aviso = 'Noticia insertada.';
    if ($fecha > $hoy) { // Aún no es visible para los usuarios: se avisa al dueño del club
        $aviso .= ' Será visible a partir del ' . date('d/m/Y', marca_tiempo($fecha, '00:00')) . '.';
    }
    redirigir('noticias', $aviso);
}
