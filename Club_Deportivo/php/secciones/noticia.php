<?php
// Ver una noticia completa (solo si ya está publicada)
$r = consultar($db, "SELECT titulo, contenido, imagen, fecha_publicacion FROM noticia
                     WHERE id=? AND fecha_publicacion <= ?", 'is', [(int)get('id'), $hoy]);
if (!$r) {
    mensaje('La noticia no existe.', 'error');
} else {
    $n = $r[0];
    echo "<article><h2>" . h($n['titulo']) . "</h2><img src='" . h($n['imagen']) . "' width='300' alt=''>
          <p><small>" . date('d/m/Y', strtotime($n['fecha_publicacion'])) . "</small></p>
          <p>" . nl2br(h($n['contenido'])) . "</p></article>";
}
echo "<a class='boton' href='index.php?seccion=noticias'>Volver</a>";
