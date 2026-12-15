CREATE DATABASE IF NOT EXISTS muebles CHARACTER SET utf8mb4;
USE muebles;

DROP TABLE IF EXISTS mobiliario;

CREATE TABLE mobiliario (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  company VARCHAR(60) NOT NULL,
  image VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;

INSERT INTO mobiliario (title, company, image, price) VALUES
('Mesa de comedor', 'caressa', 'img/mesa.jpg', 79.99),
('Silla nórdica', 'caressa', 'img/silla.jpg', 25.99),
('Sofá Oslo', 'ikea', 'img/sofa.jpg', 399.90),
('Estantería Loft', 'liddy', 'img/estanteria.jpg', 129.50),
('Mesa de centro', 'ikea', 'img/mesa_centro.jpg', 59.90),
('Silla de oficina', 'liddy', 'img/silla_oficina.jpg', 89.00),
('Cama doble', 'caressa', 'img/cama.jpg', 249.00),
('Armario ropero', 'ikea', 'img/armario.jpg', 189.95),
('Escritorio Nordic', 'kave', 'img/escritorio.jpg', 119.00),
('Mesita de noche', 'caressa', 'img/mesita.jpg', 34.50),
('Sofá Bergen', 'kave', 'img/sofa_bergen.jpg', 549.00),
('Lámpara de pie', 'liddy', 'img/lampara.jpg', 45.99);