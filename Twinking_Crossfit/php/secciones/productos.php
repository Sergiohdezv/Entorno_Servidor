<?php
// Productos: todos ven el listado, solo el administrador los gestiona.

// Insertar producto.
if ($es_admin && isset($_POST['insertar'])) {

    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = (float) $_POST['precio'];
    $stock = (int) $_POST['stock'];

    if ($nombre == '') {
        mensaje('Falta el nombre del producto.', 'error');
    } else {

        try {
            $sql = "INSERT INTO producto (nombre, descripcion, precio, stock)
                    VALUES (?, ?, ?, ?)";

            $consulta = $db->prepare($sql);
            $consulta->bind_param('ssdi', $nombre, $descripcion, $precio, $stock);
            $consulta->execute();
            $consulta->close();

            header('Location: index.php?seccion=productos&creado=1');
            exit;

        } catch (mysqli_sql_exception $e) {
            error_log('Error al insertar producto: ' . $e->getMessage());
            mensaje('No se ha podido crear el producto.', 'error');
        }
    }
}

// Modificar producto.
if ($es_admin && isset($_POST['modificar'])) {

    $id = (int) $_POST['id'];
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = (float) $_POST['precio'];
    $stock = (int) $_POST['stock'];

    if ($nombre == '') {
        mensaje('Falta el nombre del producto.', 'error');
    } else {

        try {
            $sql = "UPDATE producto
                    SET nombre = ?, descripcion = ?, precio = ?, stock = ?
                    WHERE id = ?";

            $consulta = $db->prepare($sql);
            $consulta->bind_param('ssdii', $nombre, $descripcion, $precio, $stock, $id);
            $consulta->execute();
            $consulta->close();

            header('Location: index.php?seccion=productos&modificado=1');
            exit;

        } catch (mysqli_sql_exception $e) {
            error_log('Error al modificar producto: ' . $e->getMessage());
            mensaje('No se ha podido modificar el producto.', 'error');
        }
    }
}

// Borrar producto.
if ($es_admin && isset($_POST['borrar'])) {

    try {
        $id = (int) $_POST['id'];

        $consulta = $db->prepare("DELETE FROM producto WHERE id = ?");
        $consulta->bind_param('i', $id);
        $consulta->execute();
        $consulta->close();

        header('Location: index.php?seccion=productos&borrado=1');
        exit;

    } catch (mysqli_sql_exception $e) {
        error_log('Error al borrar producto: ' . $e->getMessage());
        mensaje('No se ha podido borrar el producto.', 'error');
    }
}

if (isset($_GET['creado'])) {
    mensaje('Producto creado correctamente.');
}

if (isset($_GET['modificado'])) {
    mensaje('Producto modificado correctamente.');
}

if (isset($_GET['borrado'])) {
    mensaje('Producto borrado correctamente.');
}

if ($es_admin) {

    // Formulario para modificar (se ve al pulsar "Modificar" en la lista).
    if (isset($_GET['editar'])) {

        $id = (int) $_GET['editar'];

        $sql = "SELECT id, nombre, descripcion, precio, stock FROM producto WHERE id = ?";
        $consulta = $db->prepare($sql);
        $consulta->bind_param('i', $id);
        $consulta->execute();
        $editar = $consulta->get_result()->fetch_assoc();
        $consulta->close();

        if ($editar) {
            echo "<h2>Modificar producto</h2>";

            echo "<form method='post' action='index.php?seccion=productos' class='caja'>";
            echo "<input type='hidden' name='id' value='" . (int) $editar['id'] . "'>";
            echo "<input type='text' name='nombre' value='" . h($editar['nombre']) . "' required>";
            echo "<input type='text' name='descripcion' value='" . h($editar['descripcion']) . "'>";
            echo "<input type='number' name='precio' value='" . h($editar['precio']) . "' step='0.01' min='0' required>";
            echo "<input type='number' name='stock' value='" . (int) $editar['stock'] . "' min='0' required>";
            echo "<button name='modificar'>Guardar cambios</button>";
            echo "</form>";
        }
    }

    echo "<h2>Nuevo producto</h2>";

    echo "<form method='post' action='index.php?seccion=productos' class='caja'>";
    echo "<input type='text' name='nombre' placeholder='Nombre' required>";
    echo "<input type='text' name='descripcion' placeholder='Descripción'>";
    echo "<input type='number' name='precio' placeholder='Precio' step='0.01' min='0' required>";
    echo "<input type='number' name='stock' placeholder='Stock' min='0' required>";
    echo "<button name='insertar'>Crear producto</button>";
    echo "</form>";
}

echo "<h2>Productos</h2>";

$resultado = $db->query("SELECT id, nombre, descripcion, precio, stock FROM producto ORDER BY nombre");

if ($resultado->num_rows == 0) {
    echo "<p>No hay productos.</p>";
} else {
    echo "<table>";
    echo "<tr><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Stock</th>";
    if ($es_admin) {
        echo "<th></th>";
    }
    echo "</tr>";

    while ($producto = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . h($producto['nombre']) . "</td>";
        echo "<td>" . h($producto['descripcion']) . "</td>";
        echo "<td>" . number_format($producto['precio'], 2) . " €</td>";
        echo "<td>" . (int) $producto['stock'] . "</td>";

        if ($es_admin) {
            echo "<td>";
            echo "<a class='boton' href='index.php?seccion=productos&editar=" . (int) $producto['id'] . "'>Modificar</a> ";
            echo "<form method='post' action='index.php?seccion=productos' style='display:inline'>";
            echo "<input type='hidden' name='id' value='" . (int) $producto['id'] . "'>";
            echo "<button name='borrar'>Borrar</button>";
            echo "</form>";
            echo "</td>";
        }

        echo "</tr>";
    }

    echo "</table>";
}