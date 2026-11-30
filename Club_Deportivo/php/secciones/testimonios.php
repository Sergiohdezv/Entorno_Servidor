<?php
// Sección TESTIMONIOS: formulario de alta y listado (del más reciente al más antiguo)
$socios = consultar($db, "SELECT id, nombre FROM socio ORDER BY nombre");
?>
<h2>Nuevo testimonio</h2>
<form method="post" class="caja" action="index.php?seccion=testimonios">
    <?= select_opciones('autor', $socios, 'nombre') ?>
    <textarea name="contenido" placeholder="Tu opinión" required></textarea>
    <button name="insertar">Enviar</button>
</form>

<h2>Testimonios</h2>
<?php
$ts = consultar($db, "SELECT t.id, t.contenido, t.fecha, s.nombre FROM testimonio t
                      JOIN socio s ON s.id = t.autor ORDER BY t.fecha DESC, t.id DESC");
if (!$ts) {
    mensaje('Todavía no hay testimonios.', 'error');
}
foreach ($ts as $t) {
    echo "<blockquote>" . h($t['contenido']) . "<br><b>- " . h($t['nombre']) . "</b>
          <small> (" . date('d/m/Y', strtotime($t['fecha'])) . ")</small></blockquote>";
}
