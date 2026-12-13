CREATE DATABASE IF NOT EXISTS twinking_crossfit
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE twinking_crossfit;

-- Para poder insertar el admin con id 0
SET sql_mode = CONCAT(@@sql_mode, ',NO_AUTO_VALUE_ON_ZERO');

CREATE TABLE IF NOT EXISTS socio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  edad INT NOT NULL DEFAULT 0,
  usuario VARCHAR(40) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  telefono VARCHAR(15) NOT NULL DEFAULT '',
  foto VARCHAR(255) NOT NULL DEFAULT 'img/socios/default.png',
  dni VARCHAR(9) NOT NULL DEFAULT '',
  email VARCHAR(100) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS servicio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  descripcion VARCHAR(120) NOT NULL,
  duracion INT NOT NULL,
  precio DECIMAL(6,2) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS testimonio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  autor INT NOT NULL,
  contenido TEXT NOT NULL,
  fecha DATE NOT NULL,
  FOREIGN KEY (autor) REFERENCES socio(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS noticia (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  contenido TEXT NOT NULL,
  imagen VARCHAR(255) NOT NULL,
  fecha_publicacion DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS citas (
  socio INT NOT NULL,
  servicio INT NOT NULL,
  fecha DATE NOT NULL,
  hora TIME NOT NULL,
  PRIMARY KEY (socio, fecha, hora),
  FOREIGN KEY (socio) REFERENCES socio(id),
  FOREIGN KEY (servicio) REFERENCES servicio(id)
) ENGINE=InnoDB;

-- Administrador (contraseña: admin)
INSERT INTO socio (id, nombre, edad, usuario, password, telefono, foto, dni, email) VALUES
(0, 'Administrador', 0, 'admin', '$2y$12$O2xRIxd8dV55yMhPsU3PyumK3xCUXG3b87jCdCvTYT//SMaBXl9Mq', '', '', '', '');

-- Socios de ejemplo (contraseña de todos: 1234)
INSERT INTO socio (nombre, edad, usuario, password, telefono, foto, dni, email) VALUES
('Carlos Ruiz', 28, 'carlos', '$2y$12$kEzFzHr8ha/eAnT/ZNJ0XOJKOxo93c8qaolNVrH/MMipkSS12pjBK', '600111222', 'img/socios/default.png', '11111111A', 'carlos@correo.com'),
('Lucía Fernández', 34, 'lucia', '$2y$12$kEzFzHr8ha/eAnT/ZNJ0XOJKOxo93c8qaolNVrH/MMipkSS12pjBK', '600333444', 'img/socios/default.png', '22222222B', 'lucia@correo.com'),
('Álvaro Gómez', 22, 'alvaro', '$2y$12$kEzFzHr8ha/eAnT/ZNJ0XOJKOxo93c8qaolNVrH/MMipkSS12pjBK', '611555666', 'img/socios/default.png', '33333333C', 'alvaro@correo.com'),
('Marta López', 30, 'marta', '$2y$12$kEzFzHr8ha/eAnT/ZNJ0XOJKOxo93c8qaolNVrH/MMipkSS12pjBK', '622777888', 'img/socios/default.png', '44444444D', 'marta@correo.com');

INSERT INTO servicio (descripcion, duracion, precio) VALUES
('WOD grupal', 60, 8.00),
('Entrenamiento personal', 60, 30.00),
('Halterofilia', 45, 15.00),
('Iniciación al CrossFit', 90, 20.00),
('Movilidad y estiramientos', 30, 10.00);

INSERT INTO testimonio (autor, contenido, fecha) VALUES
(1, 'Llevo seis meses en el box y he mejorado mucho mi fuerza.', '2026-09-10'),
(2, 'Los entrenadores corrigen la técnica con mucha paciencia.', '2026-10-02'),
(3, 'Empecé sin saber hacer una dominada y ahora entreno todos los días.', '2026-10-20'),
(4, 'Los WOD son duros pero la comunidad te empuja a dar más.', '2026-11-15');

INSERT INTO noticia (titulo, contenido, imagen, fecha_publicacion) VALUES
('Abrimos nuevos horarios de mañana', 'El box abre a las 7:00 con clases de WOD grupal.', 'img/noticias/default.png', '2026-09-01'),
('Competición interna Twinking Open', 'Este mes celebramos nuestra competición interna.', 'img/noticias/default.png', '2026-10-05'),
('Nuevo material de halterofilia', 'Hemos renovado las barras y los discos bumper.', 'img/noticias/default.png', '2026-10-25'),
('Taller de nutrición deportiva', 'Un nutricionista explicará cómo comer para rendir mejor.', 'img/noticias/default.png', '2026-11-10'),
('Reto de Navidad', 'Prepárate para el reto de diciembre.', 'img/noticias/default.png', '2026-12-10');

INSERT INTO citas (socio, servicio, fecha, hora) VALUES
(1, 1, '2026-12-02', '18:00:00'),
(2, 2, '2026-12-03', '10:00:00'),
(3, 4, '2026-12-03', '19:00:00'),
(4, 3, '2026-12-10', '17:30:00'),
(1, 5, '2026-11-20', '12:00:00');

-- Productos que vende el club
CREATE TABLE IF NOT EXISTS producto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  descripcion VARCHAR(255) NOT NULL DEFAULT '',
  precio DECIMAL(6,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO producto (nombre, descripcion, precio, stock) VALUES
('Camiseta Twinkingbox', 'Camiseta técnica del club', 18.00, 25),
('Muñequeras', 'Muñequeras para levantamientos', 12.50, 40),
('Cuerda de saltos', 'Cuerda de velocidad para dobles', 9.90, 30),
('Barrita de proteínas', 'Barrita sabor chocolate', 2.50, 100),
('Botella 1L', 'Botella con el logo del box', 7.00, 50);