<?php
// Listado de noticias ya publicadas. Solo el administrador puede añadir.

$fecha_hoy = date('Y-m-d');

if ($es_admin && isset($_POST['insertar'])) {

    $titulo = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);
    $fecha_publicacion = $_POST['fecha_publicacion'];

    $imagen = subir_imagen('imagen', 'img/noticias', 'img/noticias/default.png');

    if ($titulo == '' || $contenido == '' || $fecha_publicacion == '') {
        mensaje('Faltan datos obligatorios.', 'error');
    } else {

        try {
            $sql = "INSERT INTO noticia (titulo, contenido, imagen, fecha_publicacion)
                    VALUES (?, ?, ?, ?)";

            $consulta = $db->prepare($sql);
            $consulta->bind_param('ssss', $titulo, $contenido, $imagen, $fecha_publicacion);
            $consulta->execute();
            $consulta->close();

            header('Location: index.php?seccion=noticias&creada=1');
            exit;

        } catch (mysqli_sql_exception $e) {
            error_log('Error al insertar noticia: ' . $e->getMessage());
            mensaje('No se ha podido crear la noticia.', 'error');
        }
    }
}

if (isset($_GET['creada'])) {
    mensaje('Noticia creada correctamente.');
}

if ($es_admin) {
    echo "<h2>Nueva noticia</h2>";

    echo "<form method='post' enctype='multipart/form-data' class='caja'>";
    echo "<input type='text' name='titulo' placeholder='Título' required>";
    echo "<textarea name='contenido' placeholder='Contenido' required></textarea>";
    echo "<input type='date' name='fecha_publicacion' required>";
    echo "<input type='file' name='imagen'>";
    echo "<button name='insertar'>Crear noticia</button>";
    echo "</form>";
}

echo "<h2>Noticias publicadas</h2>";

$pagina = 1;
if (isset($_GET['pagina'])) {
    $pagina = (int) $_GET['pagina'];
}

if ($pagina < 1) {
    $pagina = 1;
}

$por_pagina = 4;
$inicio = ($pagina - 1) * $por_pagina;

$sql = "SELECT id, titulo, contenido, imagen, fecha_publicacion
        FROM noticia
        WHERE fecha_publicacion <= ?
        ORDER BY fecha_publicacion DESC
        LIMIT ?, ?";

$consulta = $db->prepare($sql);
$consulta->bind_param('sii', $fecha_hoy, $inicio, $por_pagina);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    echo "<p>No hay noticias publicadas.</p>";
} else {
    while ($noticia = $resultado->fetch_assoc()) {
        echo "<article class='tarjeta'>";
        echo "<img src='" . h($noticia['imagen']) . "' alt='' width='120'>";
        echo "<h3>" . h($noticia['titulo']) . "</h3>";
        echo "<small>Publicada: " . date('d/m/Y', strtotime($noticia['fecha_publicacion'])) . "</small>";
        echo "<p>" . h(resumen($noticia['contenido'])) . "</p>";
        echo "<a class='boton' href='index.php?seccion=noticia&id=" . (int) $noticia['id'] . "'>Ver completa</a>";

        echo "</article>";
    }
}

$consulta->close();

$consulta = $db->prepare("SELECT COUNT(*) AS total FROM noticia WHERE fecha_publicacion <= ?");
$consulta->bind_param('s', $fecha_hoy);
$consulta->execute();
$fila = $consulta->get_result()->fetch_assoc();
$total = (int) $fila['total'];
$consulta->close();

$paginas = ceil($total / $por_pagina);

if ($paginas > 1) {
    echo "<div class='paginacion'>";

    for ($i = 1; $i <= $paginas; $i++) {
        echo "<a href='index.php?seccion=noticias&pagina=" . $i . "'>" . $i . "</a> ";
    }

    echo "</div>";
}