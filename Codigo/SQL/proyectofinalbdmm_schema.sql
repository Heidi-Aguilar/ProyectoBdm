-- Esquema base para XAMPP/MySQL
CREATE DATABASE IF NOT EXISTS proyectofinalbdmm
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE proyectofinalbdmm;

CREATE TABLE IF NOT EXISTS administrador (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  correo VARCHAR(100) UNIQUE NOT NULL,
  contrasena VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre_completo VARCHAR(100) NOT NULL,
  fecha_nacimiento DATE NOT NULL,
  foto MEDIUMBLOB,
  genero ENUM('Masculino','Femenino','Otro') NOT NULL,
  pais_nacimiento VARCHAR(50) NOT NULL,
  nacionalidad VARCHAR(50) NOT NULL,
  correo_electronico VARCHAR(100) UNIQUE NOT NULL,
  contrasena VARCHAR(255) NOT NULL,
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Opcional: administrador inicial alineado con auth.php
INSERT INTO administrador (correo, contrasena)
VALUES
  ('admin@goleando.com.mx', '$2y$12$Inox15P3xCSpOfFquOj2QuwZxxsMMSWtLPrfpAYSL4jJa9sgNdZvu')
ON DUPLICATE KEY UPDATE correo = VALUES(correo);