<?php
// Sección NOTICIAS: formulario de alta y listado paginado de 4 en 4 (solo noticias ya publicadas)
?>
<h2>Nueva noticia</h2>
<form method="post" enctype="multipart/form-data" class="caja" action="index.php?seccion=noticias">
    <input name="titulo" placeholder="Título" required>
    <textarea name="contenido" placeholder="Contenido" required></textarea>
    <input type="file" name="imagen" accept="image/jpeg,image/png,image/gif,image/webp">
    <label>Publicar a partir de: <input type="date" name="fecha_publicacion" value="<?= $hoy ?>" required></label>
    <button name="insertar">Insertar</button>
</form>

<h2>Todas las noticias</h2>
<?php
$por_pagina = 4;
$total = (int)consultar($db, "SELECT COUNT(*) AS total FROM noticia WHERE fecha_publicacion <= ?", 's', [$hoy])[0]['total'];
$paginas = (int)(($total + $por_pagina - 1) / $por_pagina); // División redondeada hacia arriba
if ($paginas < 1) { $paginas = 1; }
$pagina = (int)get('pagina');
if ($pagina < 1) { $pagina = 1; }
if ($pagina > $paginas) { $pagina = $paginas; }
$inicio = ($pagina - 1) * $por_pagina;

if ($total === 0) {
    mensaje('Todavía no hay noticias publicadas.', 'error');
}
// LIMIT desde, cuántas
$noticias = consultar($db, "SELECT id, titulo, contenido, imagen, fecha_publicacion FROM noticia
                            WHERE fecha_publicacion <= ?
                            ORDER BY fecha_publicacion DESC, id DESC LIMIT ?, ?", 'sii', [$hoy, $inicio, $por_pagina]);
foreach ($noticias as $n) {
    echo tarjeta_noticia($n, true);
}

echo "<div class='paginas'>";
for ($i = 1; $i <= $paginas; $i++) {
    $clase = ($i === $pagina) ? 'actual' : '';
    echo "<a class='$clase' href='index.php?seccion=noticias&amp;pagina=$i'>$i</a> ";
}
echo "</div>";
