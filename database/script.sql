-- Sistema de Gestión de Películas
-- Base de datos: gestion_peliculas

CREATE DATABASE IF NOT EXISTS gestion_peliculas
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_peliculas;

DROP TABLE IF EXISTS Pelicula_Actor;
DROP TABLE IF EXISTS Actores;
DROP TABLE IF EXISTS Peliculas;

CREATE TABLE Peliculas (
  pelicula_id INT AUTO_INCREMENT PRIMARY KEY,
  titulo      VARCHAR(150) NOT NULL,
  genero      VARCHAR(60)  NOT NULL,
  anio        SMALLINT     NOT NULL,
  director    VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE Actores (
  actor_id         INT AUTO_INCREMENT PRIMARY KEY,
  nombre           VARCHAR(80) NOT NULL,
  apellido         VARCHAR(80) NOT NULL,
  fecha_nacimiento DATE        NOT NULL,
  nacionalidad     VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

-- Tabla intermedia: una película tiene varios actores y un actor sale en varias películas
CREATE TABLE Pelicula_Actor (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  pelicula_id INT         NOT NULL,
  actor_id    INT         NOT NULL,
  personaje   VARCHAR(100) NOT NULL,
  CONSTRAINT fk_pa_pelicula FOREIGN KEY (pelicula_id)
    REFERENCES Peliculas (pelicula_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_pa_actor FOREIGN KEY (actor_id)
    REFERENCES Actores (actor_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT uq_pelicula_actor UNIQUE (pelicula_id, actor_id)
) ENGINE=InnoDB;

-- Datos de ejemplo (inventados)
INSERT INTO Peliculas (titulo, genero, anio, director) VALUES
('La Ruta del Cóndor', 'Aventura', 2019, 'Mateo Andrade'),
('Sombras en Quito', 'Suspenso', 2021, 'Daniela Paredes'),
('El Último Carnaval', 'Drama', 2017, 'Santiago Mora'),
('Mar de Fuego', 'Acción', 2023, 'Mateo Andrade'),
('Cartas desde Cuenca', 'Romance', 2020, 'Lucía Cevallos');

INSERT INTO Actores (nombre, apellido, fecha_nacimiento, nacionalidad) VALUES
('Carlos', 'Mendoza', '1985-03-14', 'Ecuatoriana'),
('Valeria', 'Torres', '1990-07-22', 'Ecuatoriana'),
('Andrés', 'Salazar', '1978-11-05', 'Colombiana'),
('Camila', 'Ortega', '1995-01-30', 'Peruana'),
('Diego', 'Herrera', '1982-09-18', 'Ecuatoriana'),
('Sofía', 'Núñez', '1988-12-02', 'Chilena');

INSERT INTO Pelicula_Actor (pelicula_id, actor_id, personaje) VALUES
(1, 1, 'Tomás'),
(1, 2, 'Elena'),
(1, 5, 'Don Rafael'),
(2, 2, 'Inspectora Vera'),
(2, 3, 'Julián'),
(2, 4, 'Marta'),
(3, 1, 'Padre Gabriel'),
(3, 6, 'Rosa'),
(4, 5, 'Capitán Ruiz'),
(4, 3, 'Mateo'),
(4, 4, 'Alma'),
(5, 6, 'Isabel'),
(5, 1, 'Esteban');
