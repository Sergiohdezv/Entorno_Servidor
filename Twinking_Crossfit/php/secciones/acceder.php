<?php
// Formulario para entrar en la aplicación.
echo "<h2>Acceder</h2>";

if ($error_login != '') {
    mensaje($error_login, 'error');
}

echo "<form method='post' action='index.php?seccion=acceder' class='caja'>";
echo "<input type='text' name='usuario' placeholder='Nombre de usuario' required>";
echo "<input type='password' name='password' placeholder='Contraseña' required>";
echo "<button name='entrar'>Entrar</button>";
echo "</form>";