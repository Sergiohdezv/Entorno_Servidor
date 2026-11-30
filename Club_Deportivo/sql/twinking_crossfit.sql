-- BOX TWINKING CROSSFIT · Script de la base de datos
-- Crea la base, las 5 tablas con sus relaciones, los datos de ejemplo y la cuenta de la aplicación.
-- Importar sobre un servidor donde NO exista ya la base twinking_crossfit
-- (si existe y quieres empezar de cero, bórrala antes desde phpMyAdmin).

CREATE DATABASE twinking_crossfit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE twinking_crossfit;

CREATE TABLE socio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  edad INT NOT NULL,
  usuario VARCHAR(40) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  telefono VARCHAR(15) NOT NULL,
  foto VARCHAR(255) NOT NULL DEFAULT 'img/socios/default.png'
) ENGINE=InnoDB;

CREATE TABLE servicio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  descripcion VARCHAR(120) NOT NULL,
  duracion INT NOT NULL COMMENT 'minutos',
  precio DECIMAL(6,2) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE testimonio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  autor INT NOT NULL,
  contenido TEXT NOT NULL,
  fecha DATE NOT NULL,
  FOREIGN KEY (autor) REFERENCES socio(id)
) ENGINE=InnoDB;

CREATE TABLE noticia (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  contenido TEXT NOT NULL,
  imagen VARCHAR(255) NOT NULL,
  fecha_publicacion DATE NOT NULL
) ENGINE=InnoDB;

-- Un socio no puede tener dos citas el mismo día a la misma hora (clave primaria).
-- No se borra ninguna cita pasada: la aplicación solo permite borrar citas futuras.
CREATE TABLE citas (
  socio INT NOT NULL,
  servicio INT NOT NULL,
  fecha DATE NOT NULL,
  hora TIME NOT NULL,
  PRIMARY KEY (socio, fecha, hora),
  FOREIGN KEY (socio) REFERENCES socio(id),
  FOREIGN KEY (servicio) REFERENCES servicio(id)
) ENGINE=InnoDB;

-- Datos de ejemplo. La contraseña de todos los socios es 1234 (guardada con password_hash).
INSERT INTO socio (nombre,edad,usuario,password,telefono,foto) VALUES
('Carlos Ruiz',28,'carlos','$2y$12$VxKxwrl9gQViQStVLcjRsulepngV3wbNp/1T37zZ.S5cgIsRWXyhS','600111222','img/socios/default.png'),
('Lucía Fernández',34,'lucia','$2y$12$VxKxwrl9gQViQStVLcjRsulepngV3wbNp/1T37zZ.S5cgIsRWXyhS','600333444','img/socios/default.png'),
('Álvaro Gómez',22,'alvaro','$2y$12$VxKxwrl9gQViQStVLcjRsulepngV3wbNp/1T37zZ.S5cgIsRWXyhS','611555666','img/socios/default.png'),
('Marta López',30,'marta','$2y$12$VxKxwrl9gQViQStVLcjRsulepngV3wbNp/1T37zZ.S5cgIsRWXyhS','622777888','img/socios/default.png');

INSERT INTO servicio (descripcion,duracion,precio) VALUES
('WOD grupal',60,8.00),
('Entrenamiento personal',60,30.00),
('Halterofilia',45,15.00),
('Iniciación al CrossFit',90,20.00),
('Movilidad y estiramientos',30,10.00);

INSERT INTO testimonio (autor,contenido,fecha) VALUES
(1,'Llevo seis meses en el box y he mejorado muchísimo mi fuerza. El ambiente es genial.','2026-09-10'),
(2,'Los entrenadores corrigen la técnica con mucha paciencia. Muy recomendable.','2026-10-02'),
(3,'Empecé sin saber hacer una dominada y ahora entreno todos los días.','2026-10-20'),
(4,'Los WOD son duros pero la comunidad te empuja a dar más.','2026-11-15');

-- Hay 7 noticias ya publicadas (dos páginas de 4 en 4) y 2 con fecha futura (no se muestran hasta su día)
INSERT INTO noticia (titulo,contenido,imagen,fecha_publicacion) VALUES
('Inauguramos el box','Hoy abrimos las puertas de Box Twinking CrossFit en Granada. Ven a conocer las instalaciones y a probar tu primera clase gratis.','img/noticias/default.png','2026-06-10'),
('Campus de verano para jóvenes','Durante julio organizamos un campus de iniciación al CrossFit para jóvenes de 14 a 17 años con monitores titulados.','img/noticias/default.png','2026-07-01'),
('Nueva zona de calistenia','Hemos montado una zona de calistenia con barras, anillas y paralelas para trabajar el peso corporal.','img/noticias/default.png','2026-08-15'),
('Abrimos nuevos horarios de mañana','A partir de ahora el box abre a las 7:00 con clases de WOD grupal para los más madrugadores. Reserva tu plaza con antelación porque las plazas son limitadas.','img/noticias/default.png','2026-09-01'),
('Competición interna Twinking Open','Este mes celebramos nuestra competición interna con pruebas por equipos, premios y mucho ambiente. Apúntate en recepción.','img/noticias/default.png','2026-10-05'),
('Nuevo material de halterofilia','Hemos renovado las barras y los discos bumper para que entrenes con la mejor calidad posible.','img/noticias/default.png','2026-10-25'),
('Taller de nutrición deportiva','Un nutricionista nos explicará cómo comer para rendir mejor en los entrenamientos. Entrada gratuita para socios.','img/noticias/default.png','2026-11-10'),
('Reto de Navidad','Prepárate para el reto de diciembre: 12 días, 12 WODs. Más información muy pronto.','img/noticias/default.png','2026-12-10'),
('Horarios de Año Nuevo','Consulta el calendario especial de clases durante las fiestas de fin de año.','img/noticias/default.png','2027-01-02');

-- Citas de ejemplo: una pasada y varias futuras, repartidas en varios meses
INSERT INTO citas (socio,servicio,fecha,hora) VALUES
(1,5,'2026-11-20','12:00:00'),
(1,1,'2026-12-02','18:00:00'),
(2,2,'2026-12-03','10:00:00'),
(3,4,'2026-12-03','19:00:00'),
(4,3,'2026-12-10','17:30:00'),
(2,1,'2027-01-12','09:00:00'),
(3,2,'2027-01-12','11:00:00');

-- Cuenta de la aplicación con los permisos mínimos (la usa php/conexion.php).
-- Si tu servidor no permite crear usuarios, usa root en php/conexion.php y omite este bloque.
CREATE USER IF NOT EXISTS 'club_app'@'localhost' IDENTIFIED BY 'club_app_2026';
GRANT SELECT, INSERT, UPDATE, DELETE ON twinking_crossfit.* TO 'club_app'@'localhost';
FLUSH PRIVILEGES;
