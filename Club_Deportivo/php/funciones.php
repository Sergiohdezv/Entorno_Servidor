<?php
// Funciones de la aplicación: estructura de la web, utilidades, base de datos,
// fechas, imágenes y elementos repetidos. Se cargan una vez desde index.php.

// ---------- Estructura de la web (cabecera, menú y pie comunes a todas las secciones) ----------
function cabecera($titulo) {
    echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'>
    <title>" . h($titulo) . " - BOX TWINKING CROSSFIT</title>
    <link rel='stylesheet' href='css/estilos.css'></head><body>";
    menu();
    echo "<main>";
}

function menu() {
    $secciones = ['inicio' => 'Inicio', 'socios' => 'Socios', 'servicios' => 'Servicios',
                  'citas' => 'Citas', 'noticias' => 'Noticias', 'testimonios' => 'Testimonios'];
    echo "<header><h1>BOX TWINKING CROSSFIT</h1><nav><ul>";
    foreach ($secciones as $clave => $texto) {
        echo "<li><a href='index.php?seccion=$clave'>$texto</a></li>";
    }
    echo "</ul></nav></header>";
}

function pie() {
    echo "</main><footer><p>BOX TWINKING CROSSFIT &copy; " . date('Y') . " · Granada · Tel. 958 000 000</p></footer></body></html>";
}

// ---------- Utilidades ----------
// Escapa un texto para mostrarlo en HTML
function h($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Muestra un mensaje; $tipo es 'ok' o 'error' (clases del CSS)
function mensaje($texto, $tipo = 'ok') {
    echo "<p class='msg $tipo'>" . h($texto) . "</p>";
}

// Guarda un aviso en la sesión y redirige a una sección (patrón Post/Redirect/Get)
function redirigir($seccion, $texto, $tipo = 'ok') {
    $_SESSION['aviso'] = ['texto' => $texto, 'tipo' => $tipo];
    header('Location: index.php?seccion=' . $seccion, true, 303);
    exit;
}

// Muestra (una sola vez) el aviso guardado por redirigir()
function mostrar_aviso() {
    if (isset($_SESSION['aviso'])) {
        mensaje($_SESSION['aviso']['texto'], $_SESSION['aviso']['tipo']);
        unset($_SESSION['aviso']);
    }
}

// Recupera un campo de $_POST como texto ('' si no existe o no es texto)
function post($clave, $recortar = true) {
    $valor = $_POST[$clave] ?? '';
    if (!is_string($valor)) {
        return '';
    }
    return $recortar ? trim($valor) : $valor;
}

// Recupera un parámetro de $_GET como texto ('' si no existe o no es texto)
function get($clave) {
    $valor = $_GET[$clave] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

// Primeros caracteres de un texto (UTF-8)
function resumen($texto, $max = 120) {
    return mb_strlen($texto) > $max ? mb_substr($texto, 0, $max) . '...' : $texto;
}

// ---------- Base de datos (siempre consultas preparadas) ----------
// Ejecuta un SELECT preparado y devuelve un array con todas las filas.
// $tipos son las letras de bind_param ('i', 's', 'd'...) y $params los valores, en el mismo orden.
function consultar($db, $sql, $tipos = '', $params = []) {
    $stmt = $db->prepare($sql);
    if ($tipos !== '') {
        $stmt->bind_param($tipos, ...$params); // "..." reparte el array como argumentos sueltos
    }
    $stmt->execute();
    $resultado = $stmt->get_result();
    $filas = [];
    while ($fila = $resultado->fetch_assoc()) {
        $filas[] = $fila;
    }
    $resultado->free();
    $stmt->close();
    return $filas;
}

// Ejecuta un INSERT/UPDATE/DELETE preparado y devuelve las filas afectadas
function ejecutar($db, $sql, $tipos, $params) {
    $stmt = $db->prepare($sql);
    $stmt->bind_param($tipos, ...$params);
    $stmt->execute();
    $afectadas = $stmt->affected_rows;
    $stmt->close();
    return $afectadas;
}

// ---------- Fechas ----------
// Devuelve la marca de tiempo de una fecha 'AAAA-MM-DD' y una hora 'HH:MM', o false si no son válidas
function marca_tiempo($fecha, $hora) {
    $f = explode('-', $fecha);
    $h = explode(':', $hora);
    if (count($f) !== 3 || count($h) < 2) {
        return false;
    }
    foreach ([$f[0], $f[1], $f[2], $h[0], $h[1]] as $parte) {
        if (!is_numeric($parte)) {
            return false;
        }
    }
    $anio = (int)$f[0];
    $mes  = (int)$f[1];
    $dia  = (int)$f[2];
    $hh   = (int)$h[0];
    $mm   = (int)$h[1];
    if (!checkdate($mes, $dia, $anio) || $hh < 0 || $hh > 23 || $mm < 0 || $mm > 59) {
        return false;
    }
    $marca = mktime($hh, $mm, 0, $mes, $dia, $anio);
    // Se exige el formato exacto: rechaza cosas como 2026-1-5 o 2026-1e1-05
    if (date('Y-m-d H:i', $marca) !== $fecha . ' ' . substr($hora, 0, 5)) {
        return false;
    }
    return $marca;
}

// true si el texto es una fecha 'AAAA-MM-DD' real
function fecha_valida($fecha) {
    return marca_tiempo($fecha, '00:00') !== false;
}

// ---------- Imágenes ----------
// Sube una imagen a la carpeta indicada (ruta relativa).
// Devuelve: la ruta guardada, $por_defecto si no se eligió archivo, o false si el archivo no es válido.
function subir_imagen($campo, $carpeta, $por_defecto) {
    $f = $_FILES[$campo] ?? null;
    if (!is_array($f) || !is_int($f['error'] ?? null)) {
        return $por_defecto;
    }
    if ($f['error'] === UPLOAD_ERR_NO_FILE) {
        return $por_defecto;                       // No eligió archivo
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return false;                              // Error de subida
    }
    $tmp = $f['tmp_name'] ?? null;
    $tamano = $f['size'] ?? null;
    if (!is_string($tmp) || !is_uploaded_file($tmp)) {
        return false;
    }
    if (!is_int($tamano) || $tamano <= 0 || $tamano > 2 * 1024 * 1024) {
        return false;                              // Máximo 2 MiB
    }
    // Tipo REAL del archivo (se mira el contenido, no el nombre)
    $fi = finfo_open(FILEINFO_MIME_TYPE);
    if ($fi === false) {
        return false;
    }
    $mime = finfo_file($fi, $tmp);
    finfo_close($fi);
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if ($mime === false || !isset($tipos[$mime])) {
        return false;
    }
    if (!is_dir($carpeta) && !mkdir($carpeta, 0755, true)) {
        return false;
    }
    // Nombre generado por el servidor, nunca el del cliente
    $destino = $carpeta . '/' . bin2hex(random_bytes(16)) . '.' . $tipos[$mime];
    if (!move_uploaded_file($tmp, $destino)) {
        return false;
    }
    return $destino;
}

// ---------- Elementos repetidos en varias secciones ----------
// Lista desplegable con id y un campo de texto (socios o servicios)
function select_opciones($nombre, $filas, $campo_texto) {
    $html = "<select name='$nombre' required><option value=''>-- Elige --</option>";
    foreach ($filas as $f) {
        $html .= "<option value='" . (int)$f['id'] . "'>" . h($f[$campo_texto]) . "</option>";
    }
    return $html . "</select>";
}

// Tarjeta de una noticia (foto, título, resumen y botón para verla completa)
function tarjeta_noticia($n, $con_fecha = false) {
    $html = "<article class='tarjeta'><img src='" . h($n['imagen']) . "' alt='' width='120'>
             <h3>" . h($n['titulo']) . "</h3>";
    if ($con_fecha) {
        $html .= "<small>Publicada: " . date('d/m/Y', strtotime($n['fecha_publicacion'])) . "</small>";
    }
    $html .= "<p>" . h(resumen($n['contenido'])) . "</p>
             <a class='boton' href='index.php?seccion=noticia&amp;id=" . (int)$n['id'] . "'>Ver completa</a></article>";
    return $html;
}

// Tabla de citas; el botón de cancelar solo aparece si la cita es futura
function tabla_citas($citas, $hoy) {
    if (!$citas) {
        mensaje('No hay citas.', 'error');
        return;
    }
    echo "<table><tr><th>Día</th><th>Hora</th><th>Socio</th><th>Teléfono</th><th>Servicio</th><th></th></tr>";
    foreach ($citas as $c) {
        echo "<tr><td>" . date('d/m/Y', strtotime($c['fecha'])) . "</td><td>" . substr($c['hora'], 0, 5) . "</td>
              <td>" . h($c['nombre']) . "</td><td>" . h($c['telefono']) . "</td><td>" . h($c['descripcion']) . "</td><td>";
        if ($c['fecha'] > $hoy) {
            echo "<form method='post' action='index.php?seccion=citas'>
                  <input type='hidden' name='socio' value='" . (int)$c['socio'] . "'>
                  <input type='hidden' name='fecha' value='" . h($c['fecha']) . "'>
                  <input type='hidden' name='hora' value='" . h($c['hora']) . "'>
                  <button name='borrar'>Cancelar</button></form>";
        }
        echo "</td></tr>";
    }
    echo "</table>";
}
