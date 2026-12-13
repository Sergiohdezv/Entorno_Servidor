<?php
// Detalle de una noticia ya publicada.

$fecha_hoy = date('Y-m-d');

$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$sql = "SELECT id, titulo, contenido, imagen, fecha_publicacion
        FROM noticia
        WHERE id = ? AND fecha_publicacion <= ?";

$consulta = $db->prepare($sql);
$consulta->bind_param('is', $id, $fecha_hoy);
$consulta->execute();
$noticia = $consulta->get_result()->fetch_assoc();
$consulta->close();

if ($noticia) {
    echo "<h2>" . h($noticia['titulo']) . "</h2>";
    echo "<img src='" . h($noticia['imagen']) . "' alt='' width='300'>";
    echo "<p><small>Publicada: " . date('d/m/Y', strtotime($noticia['fecha_publicacion'])) . "</small></p>";
    echo "<p>" . h($noticia['contenido']) . "</p>";
} else {
    mensaje('La noticia no existe o todavía no está publicada.', 'error');
}