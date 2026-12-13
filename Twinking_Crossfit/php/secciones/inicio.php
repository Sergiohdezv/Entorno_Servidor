<?php
// Página de inicio.

$fecha_hoy = date('Y-m-d');

// Noticias ya publicadas.
$sql = "SELECT id, titulo, contenido, imagen, fecha_publicacion
        FROM noticia
        WHERE fecha_publicacion <= ?
        ORDER BY fecha_publicacion DESC
        LIMIT 3";

$consulta = $db->prepare($sql);
$consulta->bind_param('s', $fecha_hoy);
$consulta->execute();
$noticias = $consulta->get_result();

echo "<h2>Últimas noticias</h2>";

if ($noticias->num_rows == 0) {
    echo "<p>No hay noticias publicadas.</p>";
} else {
    while ($noticia = $noticias->fetch_assoc()) {
        echo "<article class='tarjeta'>";
        echo "<img src='" . h($noticia['imagen']) . "' alt='' width='120'>";
        echo "<h3>" . h($noticia['titulo']) . "</h3>";
        echo "<p>" . h(resumen($noticia['contenido'])) . "</p>";
        echo "<a class='boton' href='index.php?seccion=noticia&id=" . (int) $noticia['id'] . "'>Ver completa</a>";
        echo "</article>";
    }
}

$consulta->close();

// Testimonio aleatorio
$consulta = $db->prepare("SELECT COUNT(*) AS total FROM testimonio");
$consulta->execute();
$fila = $consulta->get_result()->fetch_assoc();
$total = (int) $fila['total'];
$consulta->close();

if ($total > 0) {

    $posicion = random_int(0, $total - 1);

    $sql = "SELECT t.contenido, t.fecha, s.nombre
            FROM testimonio t
            INNER JOIN socio s ON s.id = t.autor
            LIMIT ?, 1";

    $consulta = $db->prepare($sql);
    $consulta->bind_param('i', $posicion);
    $consulta->execute();
    $testimonio = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    echo "<h2>Testimonio</h2>";
    echo "<blockquote>";
    echo "<p>" . h($testimonio['contenido']) . "</p>";
    echo "<footer>" . h($testimonio['nombre']) . "</footer>";
    echo "</blockquote>";
}