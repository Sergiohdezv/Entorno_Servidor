<?php
// Acciones de CITAS: alta y borrado. Las citas NO se modifican.

// Borrar: solo citas con fecha posterior a hoy (la condición va también en el SQL)
if (isset($_POST['borrar'])) {
    $n = ejecutar($db, "DELETE FROM citas WHERE socio=? AND fecha=? AND hora=? AND fecha > ?",
                  'isss', [(int)post('socio'), post('fecha'), post('hora'), $hoy]);
    if ($n > 0) {
        redirigir('citas', 'Cita cancelada y borrada.');
    }
    redirigir('citas', 'Solo se pueden borrar citas con antelación (hasta el día anterior).', 'error');
}

// Insertar: la fecha y la hora deben ser válidas y no estar en el pasado
if (isset($_POST['insertar'])) {
    $momento = marca_tiempo(post('fecha'), post('hora'));
    if ($momento === false) {
        redirigir('citas', 'La fecha o la hora no son válidas.', 'error');
    }
    if ($momento <= time()) {
        redirigir('citas', 'No se puede crear una cita en una fecha u hora pasada.', 'error');
    }
    try {
        ejecutar($db, "INSERT INTO citas (socio, servicio, fecha, hora) VALUES (?,?,?,?)",
                 'iiss', [(int)post('socio'), (int)post('servicio'), post('fecha'), post('hora')]);
    } catch (mysqli_sql_exception $e) {
        // La clave primaria (socio, fecha, hora) impide dos citas del mismo socio a la misma hora
        if ($e->getCode() === 1062) {
            redirigir('citas', 'Ese socio ya tiene una cita en esa fecha y hora.', 'error');
        }
        throw $e;
    }
    redirigir('citas', 'Cita creada.');
}
