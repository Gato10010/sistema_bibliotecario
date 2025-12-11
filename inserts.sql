-- 1. INSERTAR CATEGORÍAS
INSERT INTO categoria (nombre_categoria, descripcion) VALUES 
('Literatura', 'Novelas, cuentos y obras literarias'),
('Ciencia', 'Libros científicos y técnicos'),
('Historia', 'Libros históricos y biografías'),
('Infantil', 'Literatura para niños y jóvenes'),
('Arte', 'Libros sobre artes, música y cultura');

-- 2. INSERTAR AUTORES
INSERT INTO autor (nombre_completo, nacionalidad, fecha_nac) VALUES 
('Gabriel García Márquez', 'Colombiano', '1927-03-06'),
('Mario Vargas Llosa', 'Peruano', '1936-03-28'),
('Isabel Allende', 'Chilena', '1942-08-02'),
('Julio Cortázar', 'Argentino', '1914-08-26'),
('Laura Esquivel', 'Mexicana', '1950-09-30'),
('Stephen King', 'Estadounidense', '1947-09-21'),
('J.K. Rowling', 'Británica', '1965-07-31');

-- 3. INSERTAR LIBROS
INSERT INTO libro (titulo_libro, isbn, editorial, anio_publicacion, id_autor, id_categoria, num_paginas, total_ejemplares, ejemplares_disponibles) VALUES 
('Cien años de soledad', '9788437604947', 'Editorial Sudamericana', 1967, 1, 1, 471, 5, 5),
('La ciudad y los perros', '9788466333721', 'Seix Barral', 1963, 2, 1, 408, 3, 3),
('La casa de los espíritus', '9788401330728', 'Plaza & Janés', 1982, 3, 1, 499, 4, 4),
('Rayuela', '9788432216425', 'Editorial Sudamericana', 1963, 4, 1, 736, 2, 2),
('Como agua para chocolate', '9788420482796', 'Debolsillo', 1989, 5, 1, 256, 3, 3),
('Harry Potter y la piedra filosofal', '9788478884452', 'Salamandra', 1997, 7, 4, 256, 10, 8),
('El resplandor', '9780307743657', 'DeBolsillo', 1977, 6, 1, 688, 4, 4);

-- 4. INSERTAR SOCIOS
INSERT INTO socio (dni, nombre_socio, email, telefono, direccion, fecha_registro, estado) VALUES 
('12345678A', 'Ana García Martínez', 'ana.garcia@email.com', '600111222', 'Calle Principal 123, Ciudad', CURRENT_DATE, true),
('87654321B', 'Luis Hernández Díaz', 'luis.hernandez@email.com', '600333444', 'Avenida Central 456, Ciudad', CURRENT_DATE, true),
('11223344C', 'Marta López Sánchez', 'marta.lopez@email.com', '600555666', 'Plaza Mayor 789, Ciudad', CURRENT_DATE, true),
('55667788D', 'Carlos Rodríguez Pérez', 'carlos.rodriguez@email.com', '600777888', 'Calle Norte 101, Ciudad', CURRENT_DATE, true);

-- 5. INSERTAR EMPLEADOS
INSERT INTO empleado (nombre_empleado, nombre_usuario, password, rol) VALUES 
('Administrador Principal', 'admin', 'admin123', 'admin'),
('María González López', 'maria', 'maria123', 'empleado'),
('Juan Pérez Martínez', 'juan', 'juan123', 'empleado');

-- 6. INSERTAR PRÉSTAMOS DE EJEMPLO
INSERT INTO prestamos (id_libro, id_socio, fecha_prestamo, fecha_dev_esperada, fecha_devolucion_real) VALUES 
(1, 1, CURRENT_DATE - 5, CURRENT_DATE + 10, NULL),
(6, 2, CURRENT_DATE - 2, CURRENT_DATE + 13, NULL),
(3, 3, CURRENT_DATE - 10, CURRENT_DATE - 3, CURRENT_DATE - 1);

-- 7. ACTUALIZAR EJEMPLARES DISPONIBLES (después de los préstamos)
UPDATE libro SET ejemplares_disponibles = ejemplares_disponibles - 1 WHERE id_libro = 1;
UPDATE libro SET ejemplares_disponibles = ejemplares_disponibles - 1 WHERE id_libro = 6;