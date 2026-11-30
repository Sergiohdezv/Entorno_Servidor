BOX TWINKING CROSSFIT

INSTALACIÓN
1. Copiar esta carpeta en htdocs (XAMPP) y arrancar Apache y MySQL.
2. Importar sql/twinking_crossfit.sql desde phpMyAdmin.
   El script crea la base, las tablas, los datos de ejemplo y la cuenta club_app que usa la aplicación.
3. Abrir http://localhost/Club_Deportivo/index.php

Si tu servidor no deja crear usuarios, cambia en php/conexion.php 'club_app' / 'club_app_2026' por 'root' / ''.

ESTRUCTURA
index.php                Punto de entrada: procesa formularios, redirige y muestra la sección pedida
css/estilos.css          Estilos
img/socios, img/noticias Imágenes (con default.png) y subidas de la aplicación
php/conexion.php         Conexión mysqli
php/funciones.php        Cabecera, menú, pie, consultas preparadas, fechas, subida de imágenes...
php/acciones/            Procesan los formularios (alta, modificar, borrar) y redirigen
php/secciones/           Muestran cada sección
sql/twinking_crossfit.sql  Base de datos, estructura y datos de ejemplo

DATOS DE EJEMPLO
Contraseña de los socios de ejemplo: 1234 (se guarda con password_hash).
Hay 7 noticias publicadas (2 páginas) y 2 con fecha futura que no se muestran hasta su día.