-- init.sql: crea tablas para Sistema_bibliotecario

CREATE TABLE IF NOT EXISTS autor (
  id_autor SERIAL PRIMARY KEY,
  nombre_completo VARCHAR(255) NOT NULL,
  fecha_nac DATE,
  nacionalidad VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS categoria (
  id_categoria SERIAL PRIMARY KEY,
  nombre_categoria VARCHAR(50) NOT NULL,
  descripcion VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS libro (
  id_libro SERIAL PRIMARY KEY,
  isbn VARCHAR(13),
  anio_publicacion INT,
  titulo_libro VARCHAR(255) NOT NULL,
  editorial VARCHAR(255),
  id_categoria INT REFERENCES categoria(id_categoria),
  id_autor INT REFERENCES autor(id_autor),
  num_paginas INT,
  total_ejemplares INT,
  ejemplares_disponibles INT
);

CREATE TABLE IF NOT EXISTS socio (
  id_socio SERIAL PRIMARY KEY,
  dni VARCHAR(15),
  nombre_socio VARCHAR(255),
  email VARCHAR(100),
  telefono VARCHAR(10) NOT NULL,
  direccion VARCHAR(255) NOT NULL,
  fecha_registro DATE,
  estado BOOLEAN
);

-- TABLE: empleado
CREATE TABLE IF NOT EXISTS empleado (
  id_empleado SERIAL PRIMARY KEY,
  nombre_empleado VARCHAR(255) NOT NULL,
  nombre_usuario VARCHAR(20),
  password VARCHAR(255) NOT NULL,
  rol VARCHAR(20)
);

-- TABLE: prestamos
CREATE TABLE IF NOT EXISTS prestamos (
  id_prestamo SERIAL PRIMARY KEY,
  id_libro INT REFERENCES libro(id_libro),
  id_socio INT REFERENCES socio(id_socio),
  fecha_prestamo DATE,
  fecha_devolucion_real DATE NOT NULL,
  fecha_dev_esperada DATE
);