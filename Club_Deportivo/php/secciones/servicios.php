<?php
// Sección SERVICIOS: formulario de alta/modificación, buscador por nombre y listado.
// Las altas y modificaciones se procesan en php/acciones/servicios.php
$editar = null;
if (isset($_GET['editar'])) {
    $r = consultar($db, "SELECT id, descripcion, duracion, precio FROM servicio WHERE id=?", 'i', [(int)$_GET['editar']]);
    $editar = $r[0] ?? null;
}
$v = $editar ?? ['id' => '', 'descripcion' => '', 'duracion' => '', 'precio' => ''];
?>
<h2><?= $editar ? 'Modificar servicio' : 'Nuevo servicio' ?></h2>
<form method="post" class="caja" action="index.php?seccion=servicios">
    <input type="hidden" name="id" value="<?= h($v['id']) ?>">
    <input name="descripcion" placeholder="Descripción" value="<?= h($v['descripcion']) ?>" required>
    <input type="number" name="duracion" placeholder="Duración (min)" value="<?= h($v['duracion']) ?>" required>
    <input type="number" step="0.01" name="precio" placeholder="Precio (€)" value="<?= h($v['precio']) ?>" required>
    <button name="<?= $editar ? 'modificar' : 'insertar' ?>"><?= $editar ? 'Guardar cambios' : 'Insertar' ?></button>
</form>

<h2>Buscar servicio</h2>
<form method="get" class="caja">
    <input type="hidden" name="seccion" value="servicios">
    <input name="buscar" placeholder="Nombre del servicio" value="<?= h(get('buscar')) ?>">
    <button>Buscar</button> <a href="index.php?seccion=servicios">Ver todos</a>
</form>

<h2>Servicios</h2>
<?php
// Ordenados alfabéticamente para localizarlos fácilmente
$buscar = get('buscar');
if ($buscar !== '') {
    $servicios = consultar($db, "SELECT id, descripcion, duracion, precio FROM servicio
                                 WHERE descripcion LIKE ? ORDER BY descripcion", 's', ["%$buscar%"]);
} else {
    $servicios = consultar($db, "SELECT id, descripcion, duracion, precio FROM servicio ORDER BY descripcion");
}
if (!$servicios) {
    mensaje('No hay servicios que mostrar.', 'error');
} else {
    echo "<table><tr><th>Servicio</th><th>Duración</th><th>Precio</th><th></th></tr>";
    foreach ($servicios as $s) {
        echo "<tr><td>" . h($s['descripcion']) . "</td><td>" . (int)$s['duracion'] . " min</td>
              <td>" . h(str_replace('.', ',', $s['precio'])) . " €</td>
              <td><a class='boton' href='index.php?seccion=servicios&amp;editar=" . (int)$s['id'] . "'>Modificar</a></td></tr>";
    }
    echo "</table>";
}
