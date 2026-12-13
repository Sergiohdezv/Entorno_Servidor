<?php
// Testimonios: los ve todo el mundo y los socios pueden enviarlos.
$es_socio = ($rol == 'socio');

if ($es_socio && isset($_POST['insertar'])) {

    $contenido = trim($_POST['contenido']);
    $autor = (int) $_SESSION['id'];
    $fecha = date('Y-m-d');

    if ($contenido == '') {
        mensaje('Escribe tu testimonio.', 'error');
    } else {
        try {
            $sql = "INSERT INTO testimonio (autor, contenido, fecha) VALUES (?, ?, ?)";
            $consulta = $db->prepare($sql);
            $consulta->bind_param('iss', $autor, $contenido, $fecha);
            $consulta->execute();
            $consulta->close();

            header('Location: index.php?seccion=testimonios&creado=1');
            exit;

        } catch (mysqli_sql_exception $e) {
            error_log('Error al insertar testimonio: ' . $e->getMessage());
            mensaje('No se ha podido enviar el testimonio.', 'error');
        }
    }
}

if (isset($_GET['creado'])) {
    mensaje('Gracias, tu testimonio se ha enviado.');
}

if ($es_socio) {
    echo "<h2>Envía tu testimonio</h2>";
    echo "<form method='post' class='caja'>";
    echo "<textarea name='contenido' placeholder='Cuéntanos tu experiencia' required></textarea>";
    echo "<button name='insertar'>Enviar</button>";
    echo "</form>";
}

echo "<h2>Testimonios</h2>";

$sql = "SELECT t.contenido, t.fecha, s.nombre
        FROM testimonio t
        INNER JOIN socio s ON s.id = t.autor
        ORDER BY t.fecha DESC, t.id DESC";

$consulta = $db->prepare($sql);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    echo "<p>No hay testimonios.</p>";
} else {
    while ($testimonio = $resultado->fetch_assoc()) {
        echo "<article class='tarjeta'>";
        echo "<p>" . h($testimonio['contenido']) . "</p>";
        echo "<footer>" . h($testimonio['nombre']) . " - " . date('d/m/Y', strtotime($testimonio['fecha'])) . "</footer>";
        echo "</article>";
    }
}

$consulta->close();