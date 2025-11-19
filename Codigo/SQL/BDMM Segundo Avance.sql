CREATE DATABASE ProyectoFinalBDMM;
USE ProyectoFinalBDMM;

CREATE TABLE administrador (
id_admin INT AUTO_INCREMENT PRIMARY KEY,
correo VARCHAR(100) UNIQUE NOT NULL,
contrasena VARCHAR(255) NOT NULL
);

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    foto MEDIUMBLOB,
    genero ENUM('Masculino', 'Femenino', 'Otro') NOT NULL,
    pais_nacimiento VARCHAR(50) NOT NULL,
    nacionalidad VARCHAR(50) NOT NULL,
    correo_electronico VARCHAR(100) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
id_categoria INT AUTO_INCREMENT PRIMARY KEY,
tipo_categoria VARCHAR(20)
);

CREATE TABLE mundiales (
  id_mundial INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  sedes VARCHAR(100) NOT NULL,
  ciudades VARCHAR(255) NOT NULL,
  estadios VARCHAR(255) NOT NULL,
  equipos INT NOT NULL,
  descripcion LONGTEXT NOT NULL,
  anio YEAR NOT NULL,
  logo MEDIUMBLOB,
  imagen MEDIUMBLOB,
  mascota MEDIUMBLOB,
  balon MEDIUMBLOB,
  copa MEDIUMBLOB,
  campeon VARCHAR(50),
  subcampeon VARCHAR(50),
  cantante VARCHAR(50),
  tiemposextra BOOLEAN,
  penalties BOOLEAN,
  muertesubita BOOLEAN,
  lidergoleo VARCHAR(50),
  fk_admin INT,
  FOREIGN KEY (fk_admin) REFERENCES administrador(id_admin)
);


CREATE TABLE publicaciones (
  id_publicacion INT AUTO_INCREMENT PRIMARY KEY,
  fk_usuario INT NOT NULL,
  fk_categoria INT NOT NULL,
  fk_mundial INT NOT NULL,
  titulo VARCHAR(100) NOT NULL,
  descripcion TEXT,
  imagen MEDIUMBLOB,
  video MEDIUMBLOB,
  fecha_elaboracion DATETIME DEFAULT CURRENT_TIMESTAMP,
  fecha_aprobacion DATETIME,
  aprobado BOOLEAN DEFAULT FALSE,
  FOREIGN KEY (fk_usuario) REFERENCES usuarios(id_usuario),
  FOREIGN KEY (fk_categoria) REFERENCES categorias(id_categoria),
  FOREIGN KEY (fk_mundial) REFERENCES mundiales(id_mundial)
);


CREATE TABLE comentarios (
  id_comentario INT AUTO_INCREMENT PRIMARY KEY,
  fk_publicacion INT NOT NULL,
  fk_usuario INT NOT NULL,
  contenido TEXT NOT NULL,
  fecha_comentario DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (fk_publicacion) REFERENCES publicaciones(id_publicacion),
  FOREIGN KEY (fk_usuario) REFERENCES usuarios(id_usuario)
);

CREATE TABLE likes (
  id_like INT AUTO_INCREMENT PRIMARY KEY,
  fk_publicacion INT NOT NULL,
  fk_usuario INT NOT NULL,
  fecha_like DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (fk_publicacion, fk_usuario),
  FOREIGN KEY (fk_publicacion) REFERENCES publicaciones(id_publicacion),
  FOREIGN KEY (fk_usuario) REFERENCES usuarios(id_usuario)
);

DESCRIBE publicaciones;

DROP TABLES administrador, usuarios, categorias, mundiales, publicaciones, comentarios, likes;