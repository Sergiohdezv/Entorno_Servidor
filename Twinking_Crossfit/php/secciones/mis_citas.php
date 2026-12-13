<?php
// Citas del socio que ha entrado. Solo se pueden consultar.
$id_socio = (int) $_SESSION['id'];

function tabla_mis_citas($citas) {
    if ($citas->num_rows == 0) {
        echo "<p>No hay citas.</p>";
        return;
    }
    echo "<table>";
    echo "<tr><th>Servicio</th><th>Fecha</th><th>Hora</th></tr>";
    while ($cita = $citas->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . h($cita['descripcion']) . "</td>";
        echo "<td>" . date('d/m/Y', strtotime($cita['fecha'])) . "</td>";
        echo "<td>" . substr($cita['hora'], 0, 5) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Calendario
$mes = $_GET['mes'] ?? date('Y-m');

if (!preg_match('/^[0-9]{4}-(0[1-9]|1[0-2])$/', $mes)) {
    $mes = date('Y-m');
}

$anio = (int) substr($mes, 0, 4);
$numero_mes = (int) substr($mes, 5, 2);

$primer_dia = $mes . '-01';
$marca_tiempo = strtotime($primer_dia);
$ultimo_dia = date('Y-m-t', $marca_tiempo);
$dias_mes = (int) date('t', $marca_tiempo);
$posicion_inicio = (int) date('N', $marca_tiempo) - 1;

$mes_anterior = date('Y-m', strtotime('-1 month', $marca_tiempo));
$mes_siguiente = date('Y-m', strtotime('+1 month', $marca_tiempo));

$nombres_meses = [
    '', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];

// Citas de este socio en cada día del mes
$sql = "SELECT fecha, COUNT(*) AS total
        FROM citas
        WHERE socio = ? AND fecha >= ? AND fecha <= ?
        GROUP BY fecha";

$consulta = $db->prepare($sql);
$consulta->bind_param('iss', $id_socio, $primer_dia, $ultimo_dia);
$consulta->execute();
$resultado = $consulta->get_result();

$citas_por_dia = [];
while ($fila = $resultado->fetch_assoc()) {
    $dia = (int) substr($fila['fecha'], 8, 2);
    $citas_por_dia[$dia] = (int) $fila['total'];
}
$consulta->close();

echo "<h2>Mis citas: " . $nombres_meses[$numero_mes] . " " . $anio . "</h2>";

echo "<p>";
echo "<a class='boton' href='index.php?seccion=mis_citas&mes=" . $mes_anterior . "'>&laquo; Anterior</a> ";
echo "<a class='boton' href='index.php?seccion=mis_citas'>Mes actual</a> ";
echo "<a class='boton' href='index.php?seccion=mis_citas&mes=" . $mes_siguiente . "'>Siguiente &raquo;</a>";
echo "</p>";

echo "<table class='calendario'>";
echo "<tr><th>L</th><th>M</th><th>X</th><th>J</th><th>V</th><th>S</th><th>D</th></tr>";
echo "<tr>";

for ($i = 0; $i < $posicion_inicio; $i++) {
    echo "<td></td>";
}

for ($dia = 1; $dia <= $dias_mes; $dia++) {

    $fecha = $mes . '-' . str_pad($dia, 2, '0', STR_PAD_LEFT);

    $clase = '';
    if (isset($citas_por_dia[$dia])) {
        $clase = " class='con-cita'";
    }

    echo "<td" . $clase . ">";
    echo "<a href='index.php?seccion=mis_citas&mes=" . $mes . "&dia=" . $fecha . "'>" . $dia . "</a>";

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

// Citas del día elegido
if (isset($_GET['dia'])) {

    $dia = $_GET['dia'];
    $fecha_valida = DateTime::createFromFormat('Y-m-d', $dia);

    if ($fecha_valida && $fecha_valida->format('Y-m-d') == $dia) {

        echo "<h2>Mis citas del " . date('d/m/Y', strtotime($dia)) . "</h2>";

        $sql = "SELECT c.fecha, c.hora, sv.descripcion
                FROM citas c
                INNER JOIN servicio sv ON sv.id = c.servicio
                WHERE c.socio = ? AND c.fecha = ?
                ORDER BY c.hora";

        $consulta = $db->prepare($sql);
        $consulta->bind_param('is', $id_socio, $dia);
        $consulta->execute();
        tabla_mis_citas($consulta->get_result());
        $consulta->close();
    }
}

// Todas mis citas (pasadas y futuras)
echo "<h2>Todas mis citas</h2>";

$sql = "SELECT c.fecha, c.hora, sv.descripcion
        FROM citas c
        INNER JOIN servicio sv ON sv.id = c.servicio
        WHERE c.socio = ?
        ORDER BY c.fecha DESC, c.hora DESC";

$consulta = $db->prepare($sql);
$consulta->bind_param('i', $id_socio);
$consulta->execute();
tabla_mis_citas($consulta->get_result());
$consulta->close();