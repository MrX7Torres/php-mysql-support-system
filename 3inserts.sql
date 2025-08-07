
-- Insertar tres Adultos de la 3ra
INSERT INTO Persona_3era (nombre, curp, edad, domicilio)
VALUES 
    ('Juan Pérez', 'PEJU850624HDFRRN08', 70, 'Calle Falsa 123, Ciudad Futura'),
    ('Ana García', 'GAAN710822MDFLZN05', 73, 'Av. Revolución 500, Ciudad Real'),
    ('Pedro Sánchez', 'SAPE620102HDFRLP09', 78, 'Calle Las Flores 9, Ciudad Vieja'),
    ('Maria Hernandez', 'MAGHHE042250HJBR', 78, 'Calle Las Flores 16, Ciudad Vieja'),
    ('Luis Martínez', 'MALU750416HDFMRT08', 76, 'Calle Independencia 123, Ciudad Libre'),
    ('Carmen López', 'LOCMA640203MDFLZS02', 80, 'Calle Juárez 45, Ciudad Antigua'),
    ('José Torres', 'TOJO680715HDFRRS01', 75, 'Calle Hidalgo 78, Ciudad Futura'),
    ('Lucía Gómez', 'GOLU900530MDFRXA03', 65, 'Calle Zaragoza 23, Ciudad Nueva'),
    ('Francisco Ruiz', 'RUFR580211HDFRNS05', 83, 'Calle Morelos 12, Ciudad Moderna'),
    ('Sofía Morales', 'MOSO910815MDFLXE04', 62, 'Av. Principal 345, Ciudad Central'),
    ('Miguel Fernández', 'FEMI720420HDFRXL02', 74, 'Calle Central 67, Ciudad Grande'),
    ('Elena Vargas', 'VAEL630921MDFRXO06', 81, 'Calle Olmos 90, Ciudad Tranquila'),
    ('Roberto Delgado', 'DERO851207HDFMXR09', 69, 'Calle Palmeras 32, Ciudad Alegre'),
    ('Patricia Ramírez', 'RAPA760303MDFRXM07', 77, 'Calle Real 10, Ciudad Histórica'),
    ('Enrique Gutiérrez', 'GUEN670915HDFRZY08', 79, 'Calle del Sol 56, Ciudad Espléndida');

-- Insertar tres Centros de Apoyo
INSERT INTO Centro_Apoyo (nombre, direccion, telefono)
VALUES 
    ('Centro de Apoyo Los Ángeles', 'Av. Reforma 456, Ciudad Esperanza', '555-1234567'),
    ('Centro de Apoyo La Paz', 'Calle Principal 789, Ciudad Nueva', '555-7654321'),
    ('Centro de Apoyo San Juan', 'Carretera Nacional km 15, Pueblo Viejo', '555-9876543'),
    ('Centro de Apoyo El Sol', 'Calle Luna 321, Ciudad Brillante', '555-4567890'),
    ('Centro de Apoyo Armonía', 'Av. Primavera 123, Ciudad Verde', '555-6781234'),
    ('Centro de Apoyo Esperanza', 'Calle Libertad 45, Ciudad Futuro', '555-3219876');

--Insertar Coordinadores
INSERT INTO Coordinador (nombre, clave)
VALUES 
    ('Carlos González', 'COORD001'),
    ('Lucía Martínez', 'COORD002'),
    ('Fernando Reyes', 'COORD003'),
    ('Gabriela Castillo', 'COORD004'),
    ('Ricardo Navarro', 'COORD005'),
    ('Monserrat Aguilar', 'COORD006');


INSERT INTO Apoyo (nombre, id_centro, id_coordinador, capacidad, coste)
VALUES 
    ('Asistencia Médica Integral', 1, 1, 'Capacidad Completa', 2000.00),
    ('Apoyo Nutricional para Adultos Mayores', 2, 2, 'Capacidad Alta', 1500.00),
    ('Rehabilitación y Movimiento Activo', 3, 3, 'Capacidad Media', 1200.00),
    ('Red de Bienestar Emocional', 4, 4, 'Capacidad Media', 1000.00),
    ('Talleres de Autonomía y Cuidado Personal', 1, 1, 'Capacidad Baja', 800.00),
    ('Vivienda Segura para Mayores', 6, 6, 'Capacidad Completa', 2500.00),
    ('Círculo de Socialización y Recreación', 3, 3, 'Capacidad Media', 900.00),
    ('Soporte Legal y Administrativo', 5, 5, 'Capacidad Alta', 1200.00),
    ('Conexión Digital Senior', 6, 6, 'Capacidad Media', 1100.00),
    ('Acompañamiento en Salud Terminal', 2, 2, 'Capacidad Baja', 3000.00);

