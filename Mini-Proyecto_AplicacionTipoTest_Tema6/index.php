<?php
include 'preguntas.php';
include 'funciones.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>¿Cuánto sabes de cine?</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header class="cabecera">
        <h1>¿Cuánto sabes de cine?</h1>
        <p>Películas míticas, directores, actores, bandas sonoras y finales que nadie vio venir.</p>
    </header>
    <main>
        <?php
        if (isset($_POST['enviar'])) {
            $resultado = corregir($preguntas, $_POST);
            pintarResultado($preguntas, $resultado);
        } else {
            pintarFormulario($preguntas);
        }
        ?>
    </main>
</body>
</html>