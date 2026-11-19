<?php
// Pinta una pregunta con todas sus opciones
function pintarPregunta($numero, $pregunta) {
    echo "<fieldset class='pregunta'>";
    echo "<legend>Pregunta " . ($numero + 1) . "</legend>";
    echo "<p class='enunciado'>" . $pregunta['enunciado'] . "</p>";
    foreach ($pregunta['opciones'] as $posicion => $opcion) {
        echo "<label class='opcion'>";
        echo "<input type='radio' name='p$numero' value='$posicion'> $opcion";
        echo "</label>";
    }
    echo "</fieldset>";
}

// Pinta el formulario completo recorriendo el array
function pintarFormulario($preguntas) {
    echo "<form action='index.php' method='post'>";
    foreach ($preguntas as $numero => $pregunta) {
        pintarPregunta($numero, $pregunta);
    }
    echo "<button type='submit' name='enviar'>Ver mi nota</button>";
    echo "</form>";
}

// Corrige el test: devuelve la nota y la lista de preguntas falladas
function corregir($preguntas, $respuestas) {
    $aciertos = 0;
    $fallos = [];
    foreach ($preguntas as $numero => $pregunta) {
        $elegida = null;
        if (isset($respuestas["p$numero"])) {
            $elegida = $respuestas["p$numero"];
        }
        if ($elegida !== null && (int)$elegida == $pregunta['correcta']) {
            $aciertos++;
        } else {
            $fallos[] = ['numero' => $numero, 'elegida' => $elegida];
        }
    }
    $nota = round($aciertos * 10 / count($preguntas), 2);
    return ['aciertos' => $aciertos, 'nota' => $nota, 'fallos' => $fallos];
}

// Pinta un fallo: pregunta, lo que marcó el usuario y la correcta
function pintarFallo($preguntas, $fallo) {
    $pregunta = $preguntas[$fallo['numero']];
    echo "<div class='fallo'>";
    echo "<p class='enunciado'>" . ($fallo['numero'] + 1) . ". " . $pregunta['enunciado'] . "</p>";
    if ($fallo['elegida'] === null) {
        echo "<p class='tu-respuesta'>No contestaste esta pregunta.</p>";
    } else {
        echo "<p class='tu-respuesta'>Tu respuesta: " . $pregunta['opciones'][$fallo['elegida']] . "</p>";
    }
    echo "<p class='correcta'>Respuesta correcta: " . $pregunta['opciones'][$pregunta['correcta']] . "</p>";
    echo "</div>";
}

// Pinta el resultado completo
function pintarResultado($preguntas, $resultado) {
    echo "<section class='resultado'>";
    echo "<p class='nota'>" . $resultado['nota'] . " / 10</p>";
    echo "<p>Has acertado " . $resultado['aciertos'] . " de " . count($preguntas) . " preguntas.</p>";
    if (count($resultado['fallos']) == 0) {
        echo "<p class='perfecto'>¡Pleno! Eres un auténtico cinéfilo.</p>";
    } else {
        echo "<h2>Preguntas falladas</h2>";
        foreach ($resultado['fallos'] as $fallo) {
            pintarFallo($preguntas, $fallo);
        }
    }
    echo "<a class='repetir' href='index.php'>Repetir el test</a>";
    echo "</section>";
}
?>