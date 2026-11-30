<?php
// Página principal: 3 últimas noticias ya publicadas + testimonio aleatorio + contacto
echo "<h2>Últimas noticias</h2><section class='fila'>";
$noticias = consultar($db, "SELECT id, titulo, contenido, imagen, fecha_publicacion FROM noticia
                            WHERE fecha_publicacion <= ? ORDER BY fecha_publicacion DESC, id DESC LIMIT 3",
                      's', [$hoy]);
foreach ($noticias as $n) {
    echo tarjeta_noticia($n);
}
echo "</section><h2>Testimonio</h2>";

// Testimonio aleatorio distinto al de la visita anterior:
// 1) se piden solo los ids, 2) se elige uno al azar entre los que no se mostraron la última vez,
// 3) se recupera ese testimonio y se recuerda su id en la sesión.
$ids = consultar($db, "SELECT id FROM testimonio");
if ($ids) {
    $ultimo = $_SESSION['ultimo_testimonio'] ?? 0;
    $candidatos = [];
    foreach ($ids as $fila) {
        if ((int)$fila['id'] !== $ultimo) {
            $candidatos[] = (int)$fila['id'];
        }
    }
    if (!$candidatos) { // Solo hay un testimonio: no queda más remedio que repetirlo
        $candidatos[] = (int)$ids[0]['id'];
    }
    $elegido = $candidatos[random_int(0, count($candidatos) - 1)];
    $_SESSION['ultimo_testimonio'] = $elegido;

    $t = consultar($db, "SELECT t.contenido, s.nombre FROM testimonio t
                         JOIN socio s ON s.id = t.autor WHERE t.id = ?", 'i', [$elegido]);
    if ($t) {
        echo "<blockquote>" . h($t[0]['contenido']) . "<br><b>- " . h($t[0]['nombre']) . "</b></blockquote>";
    }
}
?>
<h2>Contacto</h2>
<!-- Zona de contacto: solo maqueta, no se gestiona (según el enunciado) -->
<form class="caja">
    <input type="text" placeholder="Tu nombre"><input type="email" placeholder="Tu email">
    <textarea placeholder="¿En qué podemos ayudarte?"></textarea>
    <button type="button">Enviar</button>
</form>
