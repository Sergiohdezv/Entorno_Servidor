<?php
// Sección SOCIOS: formulario de alta/modificación, buscador por nombre o teléfono y listado.
// Las altas y modificaciones se procesan en php/acciones/socios.php
$editar = null;
if (isset($_GET['editar'])) {
    $r = consultar($db, "SELECT id, nombre, edad, usuario, telefono, foto FROM socio WHERE id=?", 'i', [(int)$_GET['editar']]);
    $editar = $r[0] ?? null;
}
$v = $editar ?? ['id' => '', 'nombre' => '', 'edad' => '', 'usuario' => '', 'telefono' => '', 'foto' => ''];
?>
<h2><?= $editar ? 'Modificar socio' : 'Nuevo socio' ?></h2>
<form method="post" enctype="multipart/form-data" class="caja" action="index.php?seccion=socios">
    <input type="hidden" name="id" value="<?= h($v['id']) ?>">
    <input name="nombre" placeholder="Nombre" value="<?= h($v['nombre']) ?>" required>
    <input type="number" name="edad" placeholder="Edad" value="<?= h($v['edad']) ?>" required>
    <input name="usuario" placeholder="Usuario" value="<?= h($v['usuario']) ?>" required>
    <input type="password" name="password" placeholder="<?= $editar ? 'Nueva contraseña (opcional)' : 'Contraseña' ?>" <?= $editar ? '' : 'required' ?>>
    <input name="telefono" placeholder="Teléfono" value="<?= h($v['telefono']) ?>" required>
    <input type="file" name="foto" accept="image/jpeg,image/png,image/gif,image/webp">
    <button name="<?= $editar ? 'modificar' : 'insertar' ?>"><?= $editar ? 'Guardar cambios' : 'Insertar' ?></button>
</form>

<h2>Buscar socio</h2>
<form method="get" class="caja">
    <input type="hidden" name="seccion" value="socios">
    <input name="buscar" placeholder="Nombre o teléfono" value="<?= h(get('buscar')) ?>">
    <button>Buscar</button> <a href="index.php?seccion=socios">Ver todos</a>
</form>

<h2>Listado de socios</h2>
<?php
$buscar = get('buscar');
if ($buscar !== '') {
    $like = "%$buscar%";
    $socios = consultar($db, "SELECT id, nombre, edad, usuario, telefono, foto FROM socio
                              WHERE nombre LIKE ? OR telefono LIKE ? ORDER BY nombre", 'ss', [$like, $like]);
} else {
    $socios = consultar($db, "SELECT id, nombre, edad, usuario, telefono, foto FROM socio ORDER BY nombre");
}
if (!$socios) {
    mensaje('No hay socios que mostrar.', 'error');
} else {
    echo "<table><tr><th>Foto</th><th>Nombre</th><th>Edad</th><th>Usuario</th><th>Teléfono</th><th></th></tr>";
    foreach ($socios as $s) {
        echo "<tr><td><img src='" . h($s['foto']) . "' width='50' height='50' alt=''></td>
              <td>" . h($s['nombre']) . "</td><td>" . (int)$s['edad'] . "</td><td>" . h($s['usuario']) . "</td>
              <td>" . h($s['telefono']) . "</td>
              <td><a class='boton' href='index.php?seccion=socios&amp;editar=" . (int)$s['id'] . "'>Modificar</a></td></tr>";
    }
    echo "</table>";
}
