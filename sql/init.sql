USE coches;

CREATE TABLE marcas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

CREATE TABLE modelos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    anio INT,
    marca_id INT,
    FOREIGN KEY (marca_id) REFERENCES marcas(id)
);

INSERT INTO marcas (nombre) VALUES
('Toyota'),
('BMW'),
('Audi');

INSERT INTO modelos (nombre, anio, marca_id) VALUES
('Corolla', 2022, 1),
('Supra', 2023, 1),
('M3', 2021, 2),
('A4', 2020, 3);
