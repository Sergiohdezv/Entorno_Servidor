<?php
// Funciones comunes de la web.

function cabecera($titulo) {
    echo "<!DOCTYPE html>";
    echo "<html lang='es'>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<title>" . h($titulo) . " - TWINKINGBOX</title>";
    echo "<link rel='stylesheet' href='css/estilos.css'>";
    echo "</head>";
    echo "<body>";

    menu();

    echo "<main>";
}

// El menú cambia según quién haya entrado.
function menu() {
    $id = $_SESSION['id'] ?? null;

    if ($id === null) {
        $secciones = ['inicio' => 'Inicio', 'servicios' => 'Servicios',
                      'testimonios' => 'Testimonios', 'acceder' => 'Acceder'];
    } elseif ($id == 0) {
        $secciones = ['inicio' => 'Inicio', 'socios' => 'Socios', 'servicios' => 'Servicios',
                      'citas' => 'Citas', 'noticias' => 'Noticias',
                      'testimonios' => 'Testimonios', 'productos' => 'Productos'];
    } else {
        $secciones = ['inicio' => 'Inicio', 'servicios' => 'Servicios',
                      'testimonios' => 'Testimonios', 'noticias' => 'Noticias',
                      'mis_datos' => 'Mis datos personales', 'mis_citas' => 'Mis citas',
                      'productos' => 'Productos'];
    }

    echo "<header>";
    echo "<h1>TWINKINGBOX</h1>";

    echo "<nav>";
    echo "<ul>";
    foreach ($secciones as $clave => $texto) {
        echo "<li><a href='index.php?seccion=$clave'>$texto</a></li>";
    }
    if ($id !== null) {
        echo "<li><a class='boton' href='index.php?salir=1'>Cerrar sesión de " . h($_SESSION['nombre']) . "</a></li>";
    }
    echo "</ul>";
    echo "</nav>";

    echo "</header>";
}

function pie() {
    echo "</main>";

    echo "<footer>";
    echo "<p>TWINKINGBOX &copy; " . date('Y') . " - Granada</p>";
    echo "</footer>";

    echo "</body>";
    echo "</html>";
}

function h($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function mensaje($texto, $tipo = 'ok') {
    echo "<p class='mensaje " . $tipo . "'>" . h($texto) . "</p>";
}

function resumen($texto, $maximo = 120) {
    if (mb_strlen($texto) > $maximo) {
        return mb_substr($texto, 0, $maximo) . '...';
    }

    return $texto;
}

// Sube una imagen comprobando tamaño, tipo real y que la subida sea válida.
function subir_imagen($campo, $carpeta, $imagen_por_defecto) {

    if (!isset($_FILES[$campo])) {
        return $imagen_por_defecto;
    }

    if ($_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        return $imagen_por_defecto;
    }

    if (!is_uploaded_file($_FILES[$campo]['tmp_name'])) {
        return $imagen_por_defecto;
    }

    // Máximo 2 MB
    if ($_FILES[$campo]['size'] > 2 * 1024 * 1024) {
        mensaje('La imagen es demasiado grande. Máximo 2 MB.', 'error');
        return $imagen_por_defecto;
    }

    // Comprobamos el tipo real del archivo, no solo la extensión.
    $tipo = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $_FILES[$campo]['tmp_name']);

    $tipos_validos = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp'
    ];

    if (!in_array($tipo, $tipos_validos)) {
        mensaje('El archivo no es una imagen válida.', 'error');
        return $imagen_por_defecto;
    }

    $extensiones = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];

    $extension = $extensiones[$tipo];

    $nombre_nuevo = uniqid('imagen_') . '.' . $extension;
    $destino = $carpeta . '/' . $nombre_nuevo;

    if (!move_uploaded_file($_FILES[$campo]['tmp_name'], $destino)) {
        error_log('No se ha podido mover la imagen subida.');
        mensaje('No se ha podido guardar la imagen.', 'error');

        return $imagen_por_defecto;
    }

    return $destino;
}

// Muestra una tabla de citas.
function tabla_citas($citas, $fecha_hoy) {

    if (mysqli_num_rows($citas) == 0) {
        echo "<p>No hay citas.</p>";
        return;
    }

    echo "<table>";
    echo "<tr>";
    echo "<th>Fecha</th>";
    echo "<th>Hora</th>";
    echo "<th>Socio</th>";
    echo "<th>Teléfono</th>";
    echo "<th>Servicio</th>";
    echo "<th>Acción</th>";
    echo "</tr>";

    while ($cita = $citas->fetch_assoc()) {

        echo "<tr>";
        echo "<td>" . date('d/m/Y', strtotime($cita['fecha'])) . "</td>";
        echo "<td>" . substr($cita['hora'], 0, 5) . "</td>";
        echo "<td>" . h($cita['nombre']) . "</td>";
        echo "<td>" . h($cita['telefono']) . "</td>";
        echo "<td>" . h($cita['descripcion']) . "</td>";

        if ($cita['fecha'] > $fecha_hoy) {
            echo "<td>";
            echo "<form method='post' action='index.php?seccion=citas'>";
            echo "<input type='hidden' name='borrar' value='1'>";
            echo "<input type='hidden' name='socio' value='" . (int) $cita['socio'] . "'>";
            echo "<input type='hidden' name='fecha' value='" . h($cita['fecha']) . "'>";
            echo "<input type='hidden' name='hora' value='" . h($cita['hora']) . "'>";
            echo "<button>Cancelar</button>";
            echo "</form>";
            echo "</td>";
        } else {
            echo "<td></td>";
        }

        echo "</tr>";
    }

    echo "</table>";
}