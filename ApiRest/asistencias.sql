CREATE TABLE IF NOT EXISTS alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    dni VARCHAR(20) NOT NULL UNIQUE,
    curso VARCHAR(50) NOT NULL,
    asistencia DECIMAL(5,2) DEFAULT 100.00
);

INSERT INTO alumnos
(nombre, apellido, dni, curso, asistencia)
VALUES
('Gonzalo', 'Sanabria', '48123456', '7mo4ta', 95.50),
('Lautaro', 'Schivdntt', '48234567', '7mo4ta', 87.25),
('Agustin', 'Tomizzi', '48345678', '7mo4ta', 92.00);
