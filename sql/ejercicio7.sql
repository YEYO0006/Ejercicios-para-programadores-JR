--usar JOIN para relacionar empleados y proyectos (de la tabla propuesta anteriormente)
CREATE Table empleados (
id int AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(50),
apellido VARCHAR (50),
email VARCHAR(100) UNIQUE,
telefono VARCHAR(25),
fecha_ingreso DATE,
fecha_egreso DATE,
puesto VARCHAR(50)

);

INSERT INTO empleados(
nombre,
apellido,
email,
telefono,
fecha_ingreso,
puesto)
VALUES
('Juan', 'Perez', 'juan.perez@email.com', '5512232356', '2023-01-15', 'Gerente'),
('Ana', 'Gomez', 'ana.gomez@email.com', '5509458909', '2022-06-10', 'Analista'),
('Luis', 'Rodriguez', 'luis.rodriguez@email.com', '5609342564', '2021-09-01', 'Programador'),
('Maria', 'Lopez', 'maria.lopez@email.com', '5589763244', '2023-03-20', 'Diseñadora'),
('Carlos', 'Ramirez', 'carlos.ramirez@email.com', '5609734734', '2022-11-05', 'Administrador');

CREATE TABLE proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(100),
    fecha_inicio date NOT NULL, 
    fecha_termino DATE,
    empleado_id INT, 
    Foreign Key (empleado_id) REFERENCES empleados(id)
);

INSERT INTO proyectos (nombre,descripcion,fecha_inicio,fecha_termino,empleado_id)
VALUES
('Proyecto 1', 'Desarrollo de nueva plataforma web MIDAS', '2025-02-01', '2025-08-01', 3),
('Proyecto 2', 'Actualización de CRASA', '2025-05-10', NULL, 2),
('Proyecto 3', 'Testing de CRASA', '2025-07-15', '2025-12-15', 4);

SELECT * 
FROM proyectos
LEFT JOIN empleados ON proyectos.id = empleados.id;