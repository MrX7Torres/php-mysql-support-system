

-- Tabla para 'Achito de la Sera'
CREATE TABLE Persona_3era (
    id_persona INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100),
    curp VARCHAR(18),
    edad INT,
    domicilio VARCHAR(255)
);

-- Tabla para 'Tutor'
CREATE TABLE Tutor (
    id_tutor INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100),
    curp VARCHAR(18),
    edad INT,
    parentesco VARCHAR(50)
);

-- Relación entre 'Achito de la Sera' y 'Tutor'
CREATE TABLE Relacion_Persona_Tutor (
    id_persona INT,
    id_tutor INT,
    PRIMARY KEY (id_persona, id_tutor),
    FOREIGN KEY (id_persona) REFERENCES Persona_3era(id_persona),
    FOREIGN KEY (id_tutor) REFERENCES Tutor(id_tutor)
);

-- Tabla para 'Centro de Apoyo'
CREATE TABLE Centro_Apoyo (
    id_centro INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100),
    direccion VARCHAR(255),
    telefono VARCHAR(15),
);

-- Tabla para 'Coordinador'
CREATE TABLE Coordinador (
    id_coordinador INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100),
    clave VARCHAR(50)
);

-- Detalle de apoyo que incluye la relación entre Achito, Coordinador y Centro de Apoyo
CREATE TABLE Detalle_Apoyo (
    id_detalle INT PRIMARY KEY AUTO_INCREMENT,
    id_centro INT,
    id_coordinador INT,
    capacidad VARCHAR(50),
    coste DECIMAL(10, 2),
    FOREIGN KEY (id_centro) REFERENCES Centro_Apoyo(id_centro),
    FOREIGN KEY (id_coordinador) REFERENCES Coordinador(id_coordinador)
);

-- Relación entre 'Centro de Apoyo' y 'Coordinador'
CREATE TABLE Relacion_Centro_Coordinador (
    id_centro INT,
    id_coordinador INT,
    PRIMARY KEY (id_centro, id_coordinador),
    FOREIGN KEY (id_centro) REFERENCES Centro_Apoyo(id_centro),
    FOREIGN KEY (id_coordinador) REFERENCES Coordinador(id_coordinador)
);