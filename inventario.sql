CREATE DATABASE IF NOT EXISTS inventario;
USE inventario;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL,
    clave VARCHAR(50) NOT NULL
);

INSERT INTO usuarios (usuario, clave) VALUES ('admin', '1234');

CREATE TABLE equipos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modelo VARCHAR(100),
    marca VARCHAR(100),
    estado VARCHAR(100),
    serial VARCHAR(100),
    usuario_registra VARCHAR(50),
    fecha_registro DATETIME
);