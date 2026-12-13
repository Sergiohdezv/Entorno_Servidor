# TWINKINGBOX

Proyecto de Desarrollo Web en Entorno Servidor.

## Requisitos

- PHP con mysqli
- MySQL o MariaDB
- Apache

## Instalación

1. Importa `sql/twinking_crossfit.sql` en phpMyAdmin. Ya incluye el administrador, los socios, los servicios, las noticias, los testimonios y las citas de ejemplo.
2. Crea las carpetas `img/socios` y `img/noticias`.
3. Añade una imagen llamada `default.png` en cada una de esas carpetas.
4. Abre `http://localhost/TWINKINGBOX/index.php`.

## Usuarios de prueba

- Administrador: usuario `admin`, contraseña `admin`
- Socios: `carlos`, `lucia`, `alvaro` y `marta`, todos con contraseña `1234`

## Estructura

- `index.php`: punto de entrada.
- `php/conexion.php`: conexión a la base de datos.
- `php/funciones.php`: funciones comunes.
- `php/secciones/`: páginas de la aplicación.
- `css/estilos.css`: estilos.
- `sql/`: script de la base de datos.
- `img/`: imágenes de socios y noticias.

## Permisos según el usuario

- Anónimo: inicio, servicios, testimonios y acceder.
- Socio: lo anterior más noticias, mis datos personales, mis citas y productos.
- Administrador: socios, servicios, citas, noticias, testimonios y productos.

## Productos

- Administrador: puede insertar, modificar y borrar productos.
- Socio: solo puede ver el listado de productos.