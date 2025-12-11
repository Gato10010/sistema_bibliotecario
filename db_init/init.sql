CREATE TABLE IF NOT EXISTS public."Libro"
(
    "Id_libro" serial,
    "Id_categoria" integer,
    "Id_autor" integer,
    "ISBN" character varying(13),
    "Anio_publicacion" integer,
    "Titulo" character varying(255),
    "Editorial" character varying(255),
    "Num_paginas" integer,
    "Total_ejemplares" integer,
    "Ejemplares_disponiblers" integer,
    PRIMARY KEY ("Id_libro"),
    UNIQUE ("Id_categoria")
);

CREATE TABLE IF NOT EXISTS public."Autor"
(
    "Id_autor" serial,
    "Nombre_completo" character varying(255),
    "Fecha_nac" date,
    "Nacionalidad" character varying(100),
    PRIMARY KEY ("Id_autor")
);

CREATE TABLE IF NOT EXISTS public."Categoria"
(
    "Id_categoria" integer,
    "Nombre_categoria" character varying,
    "Descripcion" character varying(255),
    PRIMARY KEY ("Id_categoria")
);

CREATE TABLE IF NOT EXISTS public."Socio"
(
    "Id_socio" serial,
    "DNI" character varying(15),
    "Nombre_socio" character varying(255),
    "Email" character varying(100) NOT NULL,
    "Telefono" character varying(10) NOT NULL,
    "Direccion" character varying(255),
    "Fecha_registro" date,
    "Estado" boolean,
    PRIMARY KEY ("Id_socio")
);

CREATE TABLE IF NOT EXISTS public."Prestamos"
(
    "Id_prestamo" integer,
    "Fecha_prestamo" date,
    "Fecha_devolucion_real" date NOT NULL,
    "Fecha_devolucion_esperada" date,
    "Id_libro" integer,
    "Id_socio" integer,
    PRIMARY KEY ("Id_prestamo")
);

CREATE TABLE IF NOT EXISTS public."Personal"
(
    "Id_personal" serial,
    "Nombre_personal" character varying(255) NOT NULL,
    "Nombre_usuario" character varying(20),
    "Password" character varying(255) NOT NULL,
    "Rol" character varying(20),
    PRIMARY KEY ("Id_personal")
);

ALTER TABLE IF EXISTS public."Libro"
    ADD FOREIGN KEY ("Id_autor")
    REFERENCES public."Autor" ("Id_autor") MATCH SIMPLE
    ON UPDATE NO ACTION
    ON DELETE NO ACTION
    NOT VALID;


ALTER TABLE IF EXISTS public."Libro"
    ADD FOREIGN KEY ("Id_categoria")
    REFERENCES public."Categoria" ("Id_categoria") MATCH SIMPLE
    ON UPDATE NO ACTION
    ON DELETE NO ACTION
    NOT VALID;


ALTER TABLE IF EXISTS public."Prestamos"
    ADD FOREIGN KEY ("Id_libro")
    REFERENCES public."Libro" ("Id_libro") MATCH SIMPLE
    ON UPDATE NO ACTION
    ON DELETE NO ACTION
    NOT VALID;


ALTER TABLE IF EXISTS public."Prestamos"
    ADD FOREIGN KEY ("Id_socio")
    REFERENCES public."Socio" ("Id_socio") MATCH SIMPLE
    ON UPDATE NO ACTION
    ON DELETE NO ACTION
    NOT VALID;

END;