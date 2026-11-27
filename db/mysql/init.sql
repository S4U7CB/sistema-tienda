-- Base de datos: tienda de videojuegos (4 tablas) - versión MySQL
SET NAMES utf8mb4;

CREATE TABLE usuarios (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(100) NOT NULL,
    email          VARCHAR(120) NOT NULL UNIQUE,
    pais           VARCHAR(60),
    fecha_registro DATE NOT NULL DEFAULT (CURRENT_DATE)
);

CREATE TABLE categorias (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE juegos (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    titulo            VARCHAR(120) NOT NULL,
    categoria_id      INT NOT NULL,
    precio            DECIMAL(8,2) NOT NULL CHECK (precio >= 0),
    fecha_lanzamiento DATE,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

CREATE TABLE compras (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    juego_id   INT NOT NULL,
    fecha      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    monto      DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (juego_id)   REFERENCES juegos(id)
);
INSERT INTO usuarios (nombre, email, pais, fecha_registro) VALUES
 ('Ana Rojas',    'ana@correo.com',    'Bolivia',   '2025-02-10'),
 ('Luis Pérez',   'luis@correo.com',   'Perú',      '2025-04-22'),
 ('Carla Gómez',  'carla@correo.com',  'Chile',     '2025-06-05'),
 ('Diego Mamani', 'diego@correo.com',  'Bolivia',   '2025-08-18'),
 ('Sofía Vargas', 'sofia@correo.com',  'Argentina', '2025-10-01');

INSERT INTO categorias (nombre) VALUES
 ('Acción'), ('Estrategia'), ('Deportes'), ('Aventura');

INSERT INTO juegos (titulo, categoria_id, precio, fecha_lanzamiento) VALUES
 ('Counter-Strike 2',     1,  0.00, '2023-09-27'),
 ('Age of Empires IV',    2, 39.99, '2021-10-28'),
 ('EA Sports FC 25',      3, 69.99, '2024-09-27'),
 ('Hollow Knight',        4, 14.99, '2017-02-24'),
 ('Civilization VI',      2, 59.99, '2016-10-21'),
 ('Portal 2',             4,  9.99, '2011-04-19');

INSERT INTO compras (usuario_id, juego_id, fecha, monto) VALUES
 (1, 2, '2026-01-15 10:30', 39.99),
 (1, 4, '2026-02-03 18:05', 14.99),
 (2, 3, '2026-03-12 21:40', 69.99),
 (3, 6, '2026-04-01 09:15',  9.99),
 (4, 5, '2026-05-20 16:50', 59.99),
 (5, 4, '2026-06-08 20:10', 14.99);
