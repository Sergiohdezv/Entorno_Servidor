<?php
// Gestión de citas.

$fecha_hoy = date('Y-m-d');

// Insertar cita.
if (isset($_POST['insertar'])) {

    $socio = (int) $_POST['socio'];
    $servicio = (int) $_POST['servicio'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $momento = strtotime($fecha . ' ' . $hora);

    if ($momento === false || $momento <= time()) {
        mensaje('No se puede crear una cita en una fecha pasada.', 'error');
    } else {

        try {
            // Comprobamos si ya existe esa cita.
            $sql = "SELECT socio FROM citas WHERE socio = ? AND fecha = ? AND hora = ?";

            $consulta = $db->prepare($sql);
            $consulta->bind_param('iss', $socio, $fecha, $hora);
            $consulta->execute();
            $resultado = $consulta->get_result();
            $existe = $resultado->fetch_assoc();
            $consulta->close();

            if ($existe) {
                mensaje('Ese socio ya tiene una cita en esa fecha y hora.', 'error');
            } else {

                $sql = "INSERT INTO citas (socio, servicio, fecha, hora)
                        VALUES (?, ?, ?, ?)";

                $consulta = $db->prepare($sql);
                $consulta->bind_param('iiss', $socio, $servicio, $fecha, $hora);
                $consulta->execute();
                $consulta->close();

                header('Location: index.php?seccion=citas&creada=1');
                exit;
            }

        } catch (mysqli_sql_exception $e) {
            error_log('Error al insertar cita: ' . $e->getMessage());
            mensaje('No se ha podido crear la cita.', 'error');
        }
    }
}

// Borrar cita futura.
if (isset($_POST['borrar'])) {

    $socio = (int) $_POST['socio'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    try {
        $sql = "DELETE FROM citas
                WHERE socio = ? AND fecha = ? AND hora = ? AND fecha > ?";

        $consulta = $db->prepare($sql);
        $consulta->bind_param('isss', $socio, $fecha, $hora, $fecha_hoy);
        $consulta->execute();
        $borradas = $consulta->affected_rows;
        $consulta->close();

        if ($borradas > 0) {
            header('Location: index.php?seccion=citas&borrada=1');
            exit;
        } else {
            mensaje('Solo se pueden borrar citas con antelación.', 'error');
        }

    } catch (mysqli_sql_exception $e) {
        error_log('Error al borrar cita: ' . $e->getMessage());
        mensaje('No se ha podido borrar la cita.', 'error');
    }
}

if (isset($_GET['creada'])) {
    mensaje('Cita creada correctamente.');
}

if (isset($_GET['borrada'])) {
    mensaje('Cita cancelada y borrada.');
}

// Calendario
$mes = date('Y-m');

if (isset($_GET['mes'])) {
    $mes = $_GET['mes'];
}

// Validamos el formato AAAA-MM y que el mes sea correcto.
if (!preg_match('/^[0-9]{4}-[0-9]{2}$/', $mes)) {
    $mes = date('Y-m');
}

$partes = explode('-', $mes);
$anio = (int) $partes[0];
$numero_mes = (int) $partes[1];

if ($numero_mes < 1 || $numero_mes > 12) {
    $mes = date('Y-m');
    $partes = explode('-', $mes);
    $anio = (int) $partes[0];
    $numero_mes = (int) $partes[1];
}

$primer_dia = $anio . '-' . str_pad($numero_mes, 2, '0', STR_PAD_LEFT) . '-01';
$marca_tiempo = strtotime($primer_dia);

$dias_mes = (int) date('t', $marca_tiempo);
$posicion_inicio = (int) date('N', $marca_tiempo) - 1;

$mes_anterior = date('Y-m', strtotime('-1 month', $marca_tiempo));
$mes_siguiente = date('Y-m', strtotime('+1 month', $marca_tiempo));

$nombres_meses = [
    '', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];

// Contamos las citas de cada día del mes.
$sql = "SELECT fecha, COUNT(*) AS total
        FROM citas
        WHERE fecha >= ? AND fecha <= ?
        GROUP BY fecha";

$ultimo_dia = date('Y-m-t', $marca_tiempo);

$consulta = $db->prepare($sql);
$consulta->bind_param('ss', $primer_dia, $ultimo_dia);
$consulta->execute();
$resultado = $consulta->get_result();

$citas_por_dia = [];

while ($fila = $resultado->fetch_assoc()) {
    $dia = (int) substr($fila['fecha'], 8, 2);
    $citas_por_dia[$dia] = (int) $fila['total'];
}

$consulta->close();

echo "<h2>Calendario: " . $nombres_meses[$numero_mes] . " " . $anio . "</h2>";

echo "<p>";
echo "<a class='boton' href='index.php?seccion=citas&mes=" . $mes_anterior . "'>&laquo; Anterior</a> ";
echo "<a class='boton' href='index.php?seccion=citas'>Mes actual</a> ";
echo "<a class='boton' href='index.php?seccion=citas&mes=" . $mes_siguiente . "'>Siguiente &raquo;</a>";
echo "</p>";

echo "<table class='calendario'>";
echo "<tr><th>L</th><th>M</th><th>X</th><th>J</th><th>V</th><th>S</th><th>D</th></tr>";

echo "<tr>";

for ($i = 0; $i < $posicion_inicio; $i++) {
    echo "<td></td>";
}

for ($dia = 1; $dia <= $dias_mes; $dia++) {

    $fecha = $anio . '-' . str_pad($numero_mes, 2, '0', STR_PAD_LEFT) . '-' . str_pad($dia, 2, '0', STR_PAD_LEFT);

    $clase = '';
    if (isset($citas_por_dia[$dia])) {
        $clase = " class='con-cita'";
    }

    echo "<td" . $clase . ">";
    echo "<a href='index.php?seccion=citas&mes=" . $mes . "&dia=" . $fecha . "'>" . $dia . "</a>";

    if (isset($citas_por_dia[$dia])) {
        echo "<br><small>" . $citas_por_dia[$dia] . " cita(s)</small>";
    }

    echo "</td>";

    if (($dia + $posicion_inicio) % 7 == 0 && $dia < $dias_mes) {
        echo "</tr><tr>";
    }
}

echo "</tr>";
echo "</table>";

// Citas del día elegido.
if (isset($_GET['dia'])) {

    $dia = $_GET['dia'];

    // Comprobamos que la fecha tenga un formato válido.
    $fecha_valida = DateTime::createFromFormat('Y-m-d', $dia);

    if ($fecha_valida && $fecha_valida->format('Y-m-d') == $dia) {

        echo "<h2>Citas del " . date('d/m/Y', strtotime($dia)) . "</h2>";

        $sql = "SELECT c.socio, c.fecha, c.hora, s.nombre, s.telefono, sv.descripcion
                FROM citas c
                INNER JOIN socio s ON s.id = c.socio
                INNER JOIN servicio sv ON sv.id = c.servicio
                WHERE c.fecha = ?
                ORDER BY c.hora";

        $consulta = $db->prepare($sql);
        $consulta->bind_param('s', $dia);
        $consulta->execute();
        $citas = $consulta->get_result();

        tabla_citas($citas, $fecha_hoy);

        $consulta->close();
    }
}

// Formulario de nueva cita.
echo "<h2>Nueva cita</h2>";

$socios = $db->query("SELECT id, nombre FROM socio WHERE id > 0 ORDER BY nombre");
$servicios = $db->query("SELECT id, descripcion FROM servicio ORDER BY descripcion");

echo "<form method='post' class='caja'>";

echo "<select name='socio' required>";
echo "<option value=''>-- Elige socio --</option>";

while ($socio = $socios->fetch_assoc()) {
    echo "<option value='" . (int) $socio['id'] . "'>" . h($socio['nombre']) . "</option>";
}

echo "</select>";

echo "<select name='servicio' required>";
echo "<option value=''>-- Elige servicio --</option>";

while ($servicio = $servicios->fetch_assoc()) {
    echo "<option value='" . (int) $servicio['id'] . "'>" . h($servicio['descripcion']) . "</option>";
}

echo "</select>";

echo "<input type='date' name='fecha' min='" . $fecha_hoy . "' required>";
echo "<input type='time' name='hora' required>";
echo "<button name='insertar'>Crear cita</button>";

echo "</form>";

// Búsqueda de citas.
echo "<h2>Buscar cita</h2>";

echo "<form method='get' class='caja'>";
echo "<input type='hidden' name='seccion' value='citas'>";

echo "<select name='campo'>";
echo "<option value='socio'>Nombre del socio</option>";
echo "<option value='fecha'>Fecha</option>";
echo "<option value='servicio'>Servicio</option>";
echo "</select>";

echo "<input type='text' name='valor' placeholder='Valor a buscar' required>";
echo "<button>Buscar</button>";

echo "</form>";

if (isset($_GET['campo']) && isset($_GET['valor'])) {

    $campo = $_GET['campo'];
    $valor = trim($_GET['valor']);
    $sql = '';

    if ($campo == 'socio') {
        $sql = "SELECT c.socio, c.fecha, c.hora, s.nombre, s.telefono, sv.descripcion
                FROM citas c
                INNER JOIN socio s ON s.id = c.socio
                INNER JOIN servicio sv ON sv.id = c.servicio
                WHERE s.nombre LIKE ?
                ORDER BY c.fecha, c.hora";

        $valor = '%' . $valor . '%';
    }

    if ($campo == 'fecha') {
        $sql = "SELECT c.socio, c.fecha, c.hora, s.nombre, s.telefono, sv.descripcion
                FROM citas c
                INNER JOIN socio s ON s.id = c.socio
                INNER JOIN servicio sv ON sv.id = c.servicio
                WHERE c.fecha = ?
                ORDER BY c.hora";
    }

    if ($campo == 'servicio') {
        $sql = "SELECT c.socio, c.fecha, c.hora, s.nombre, s.telefono, sv.descripcion
                FROM citas c
                INNER JOIN socio s ON s.id = c.socio
                INNER JOIN servicio sv ON sv.id = c.servicio
                WHERE sv.descripcion LIKE ?
                ORDER BY c.fecha, c.hora";

        $valor = '%' . $valor . '%';
    }

    if ($sql != '') {
        echo "<h2>Resultados</h2>";

        $consulta = $db->prepare($sql);
        $consulta->bind_param('s', $valor);
        $consulta->execute();
        $citas = $consulta->get_result();

        tabla_citas($citas, $fecha_hoy);

        $consulta->close();
    }
}