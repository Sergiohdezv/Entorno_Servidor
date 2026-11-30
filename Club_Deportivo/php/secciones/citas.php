<?php
// Sección CITAS (solo muestra): primero el calendario del mes, luego las citas del día,
// el formulario de alta y el buscador. Las altas y borrados se procesan en php/acciones/citas.php

// Consulta base con los datos que interesan de cada cita: día, hora, socio, teléfono y servicio
$sql_base = "SELECT c.socio, c.fecha, c.hora, s.nombre, s.telefono, sv.descripcion
             FROM citas c JOIN socio s ON s.id = c.socio JOIN servicio sv ON sv.id = c.servicio";

// ----- Datos del mes que se muestra (por defecto, el actual) -----
$primero = marca_tiempo(get('mes') . '-01', '00:00');   // false si el mes pedido no es válido
if ($primero === false) {
    $primero = marca_tiempo(date('Y-m') . '-01', '00:00');
}
$mes = date('Y-m', $primero);
$anio = (int)date('Y', $primero);
$num_mes = (int)date('n', $primero);
$dias_mes = (int)date('t', $primero);                   // Número de días del mes
$offset = (int)date('N', $primero) - 1;                 // Huecos antes del día 1 (lunes = 0)
// mktime corrige solo los desbordes: el mes 0 es diciembre del año anterior y el 13, enero del siguiente
$anterior = date('Y-m', mktime(0, 0, 0, $num_mes - 1, 1, $anio));
$siguiente = date('Y-m', mktime(0, 0, 0, $num_mes + 1, 1, $anio));
$meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

// Una sola consulta: número de citas de cada día del mes
$cuenta = [];
$filas = consultar($db, "SELECT fecha, COUNT(*) AS total FROM citas
                         WHERE fecha BETWEEN ? AND ? GROUP BY fecha", 'ss', ["$mes-01", date('Y-m-t', $primero)]);
foreach ($filas as $f) {
    $cuenta[(int)substr($f['fecha'], 8, 2)] = $f['total']; // Posiciones 8 y 9 de AAAA-MM-DD = día
}
?>
<h2>Calendario: <?= $meses[$num_mes] . ' ' . $anio ?></h2>
<p><a class="boton" href="index.php?seccion=citas&amp;mes=<?= $anterior ?>">&laquo; Anterior</a>
   <a class="boton" href="index.php?seccion=citas">Mes actual</a>
   <a class="boton" href="index.php?seccion=citas&amp;mes=<?= $siguiente ?>">Siguiente &raquo;</a></p>
<table class="calendario">
<tr><th>L</th><th>M</th><th>X</th><th>J</th><th>V</th><th>S</th><th>D</th></tr>
<?php
$celda = 0;
echo "<tr>";
for ($i = 0; $i < $offset; $i++) {
    echo "<td></td>";
    $celda++;
}
for ($d = 1; $d <= $dias_mes; $d++) {
    $fecha = date('Y-m-d', mktime(0, 0, 0, $num_mes, $d, $anio));
    $clase = isset($cuenta[$d]) ? 'con-cita' : '';
    $extra = isset($cuenta[$d]) ? "<br><small>" . (int)$cuenta[$d] . " cita(s)</small>" : '';
    echo "<td class='$clase'><a href='index.php?seccion=citas&amp;mes=$mes&amp;dia=$fecha'>$d</a>$extra</td>";
    $celda++;
    if ($celda % 7 === 0 && $d < $dias_mes) {
        echo "</tr><tr>";
    }
}
while ($celda % 7 !== 0) { // Se completa la última semana con celdas vacías
    echo "<td></td>";
    $celda++;
}
echo "</tr></table>";

// ----- Citas del día elegido -----
$dia = get('dia');
if ($dia !== '' && fecha_valida($dia)) {
    echo "<h3>Citas del " . date('d/m/Y', marca_tiempo($dia, '00:00')) . "</h3>";
    $dia = date('Y-m-d', marca_tiempo($dia, '00:00'));
    tabla_citas(consultar($db, "$sql_base WHERE c.fecha = ? ORDER BY c.hora", 's', [$dia]), $hoy);
}

// ----- Formulario de alta -----
$socios = consultar($db, "SELECT id, nombre FROM socio ORDER BY nombre");
$servicios = consultar($db, "SELECT id, descripcion FROM servicio ORDER BY descripcion");
?>
<h2>Nueva cita</h2>
<form method="post" class="caja" action="index.php?seccion=citas">
    <?= select_opciones('socio', $socios, 'nombre') ?>
    <?= select_opciones('servicio', $servicios, 'descripcion') ?>
    <input type="date" name="fecha" min="<?= $hoy ?>" required>
    <input type="time" name="hora" required>
    <button name="insertar">Crear cita</button>
</form>

<h2>Buscar cita</h2>
<form method="get" class="caja">
    <input type="hidden" name="seccion" value="citas">
    <select name="campo">
        <option value="socio">Nombre del socio</option>
        <option value="fecha">Fecha</option>
        <option value="servicio">Servicio</option>
    </select>
    <input name="valor" placeholder="Valor (fecha: AAAA-MM-DD)" required>
    <button>Buscar</button>
</form>
<?php
// ----- Resultados de la búsqueda -----
$campo = get('campo');
$valor = get('valor');
if ($campo !== '' && $valor !== '') {
    echo "<h3>Resultados</h3>";
    if ($campo === 'fecha') {
        if (fecha_valida($valor)) {
            $normal = date('Y-m-d', marca_tiempo($valor, '00:00'));
            tabla_citas(consultar($db, "$sql_base WHERE c.fecha = ? ORDER BY c.fecha, c.hora", 's', [$normal]), $hoy);
        } else {
            mensaje('Fecha no válida. Usa el formato AAAA-MM-DD.', 'error');
        }
    } elseif ($campo === 'servicio') {
        tabla_citas(consultar($db, "$sql_base WHERE sv.descripcion LIKE ? ORDER BY c.fecha, c.hora", 's', ["%$valor%"]), $hoy);
    } else {
        tabla_citas(consultar($db, "$sql_base WHERE s.nombre LIKE ? ORDER BY c.fecha, c.hora", 's', ["%$valor%"]), $hoy);
    }
}
