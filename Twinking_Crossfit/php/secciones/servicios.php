<?php
// Servicios: todos ven el listado, solo el administrador los gestiona.

if ($es_admin && isset($_POST['insertar'])) {

    $descripcion = trim($_POST['descripcion']);
    $duracion = (int) $_POST['duracion'];
    $precio = (float) $_POST['precio'];

    if ($descripcion == '') {
        mensaje('Falta la descripción.', 'error');
    } else {

        try {
            $sql = "INSERT INTO servicio (descripcion, duracion, precio)
                    VALUES (?, ?, ?)";

            $consulta = $db->prepare($sql);
            $consulta->bind_param('sid', $descripcion, $duracion, $precio);
            $consulta->execute();
            $consulta->close();

            header('Location: index.php?seccion=servicios&creado=1');
            exit;

        } catch (mysqli_sql_exception $e) {
            error_log('Error al insertar servicio: ' . $e->getMessage());
            mensaje('No se ha podido crear el servicio.', 'error');
        }
    }
}

if ($es_admin && isset($_POST['borrar'])) {

    try {
        $id = (int) $_POST['id'];

        $sql = "DELETE FROM servicio WHERE id = ?";
        $consulta = $db->prepare($sql);
        $consulta->bind_param('i', $id);
        $consulta->execute();
        $consulta->close();

        header('Location: index.php?seccion=servicios&borrado=1');
        exit;

    } catch (mysqli_sql_exception $e) {
        error_log('Error al borrar servicio: ' . $e->getMessage());
        mensaje('No se ha podido borrar el servicio.', 'error');
    }
}

if (isset($_GET['creado'])) {
    mensaje('Servicio creado correctamente.');
}

if (isset($_GET['borrado'])) {
    mensaje('Servicio borrado correctamente.');
}

if ($es_admin) {
    echo "<h2>Nuevo servicio</h2>";

    echo "<form method='post' class='caja'>";
    echo "<input type='text' name='descripcion' placeholder='Descripción' required>";
    echo "<input type='number' name='duracion' placeholder='Duración en minutos' min='1' required>";
    echo "<input type='number' name='precio' placeholder='Precio' step='0.01' min='0' required>";
    echo "<button name='insertar'>Crear servicio</button>";
    echo "</form>";
}

echo "<h2>Listado de servicios</h2>";

$pagina = 1;
if (isset($_GET['pagina'])) {
    $pagina = (int) $_GET['pagina'];
}

if ($pagina < 1) {
    $pagina = 1;
}

$por_pagina = 4;
$inicio = ($pagina - 1) * $por_pagina;

$sql = "SELECT id, descripcion, duracion, precio
        FROM servicio
        ORDER BY descripcion
        LIMIT ?, ?";

$consulta = $db->prepare($sql);
$consulta->bind_param('ii', $inicio, $por_pagina);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    echo "<p>No hay servicios.</p>";
} else {
    echo "<table>";
    echo "<tr><th>Descripción</th><th>Duración</th><th>Precio</th>";
    if ($es_admin) {
        echo "<th></th>";
    }
    echo "</tr>";

    while ($servicio = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . h($servicio['descripcion']) . "</td>";
        echo "<td>" . (int) $servicio['duracion'] . " minutos</td>";
        echo "<td>" . number_format($servicio['precio'], 2) . " €</td>";

        if ($es_admin) {
            echo "<td>";
            echo "<form method='post'>";
            echo "<input type='hidden' name='id' value='" . (int) $servicio['id'] . "'>";
            echo "<button name='borrar'>Borrar</button>";
            echo "</form>";
            echo "</td>";
        }

        echo "</tr>";
    }

    echo "</table>";
}

$consulta->close();

$consulta = $db->prepare("SELECT COUNT(*) AS total FROM servicio");
$consulta->execute();
$fila = $consulta->get_result()->fetch_assoc();
$total = (int) $fila['total'];
$consulta->close();

$paginas = ceil($total / $por_pagina);

if ($paginas > 1) {
    echo "<div class='paginacion'>";

    for ($i = 1; $i <= $paginas; $i++) {
        echo "<a href='index.php?seccion=servicios&pagina=" . $i . "'>" . $i . "</a> ";
    }

    echo "</div>";
}