<?php
function formulario_para_iniciar_sesion($pagina_actual){
    // Se escapa el valor antes de meterlo en el atributo HTML
    $origen_seguro = htmlspecialchars($pagina_actual, ENT_QUOTES, 'UTF-8');
    return "<div class='login-container'>
                <form class='login-form' action='iniciar_sesion.php' method='POST'>
                    <label for='username'>Usuario:</label>
                    <input type='text' id='username' name='username' placeholder='Introduce tu usuario'>
                    <label for='password'>Contraseña:</label>
                    <input type='password' id='password' name='password' placeholder='Introduce tu contraseña'>
                    <input type='hidden' id='origen' name='origen' value='$origen_seguro'>
                    <button type='submit'>Iniciar sesión</button>
                </form>
            </div>";
}

function formulario_sesion_iniciada($nombre_usuario){
    // El login lo escribe el usuario: se escapa para mostrarlo como texto
    $nombre_seguro = htmlspecialchars($nombre_usuario, ENT_QUOTES, 'UTF-8');
    return "<div class='login-container'>
                <form class='login-form' action='cerrar_sesion.php' method='POST'>
                    <label>Usuario logueado: $nombre_seguro</label>
                    <button type='submit'>Cerrar sesión</button>
                </form>
            </div>";
}

function menu_navegacion(){
    return "<nav>
            <ul>
                <li><a href='index.php'>Inicio</a></li>
                <li><a href='nosotros.php'>Nosotros</a></li>
                <li><a href='servicios.php'>Servicios</a></li>
                <li><a href='contacto.php'>Contacto</a></li>
                <li><a href='usuarios.php'>Usuarios</a></li>
            </ul>
        </nav>";
}
?>