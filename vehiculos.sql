CREATE TABLE IF NOT EXISTS vehiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(100) NOT NULL,
    modelo VARCHAR(100) NOT NULL,
    placa VARCHAR(20) NOT NULL,
    anio_fabricacion INT NOT NULL
);

-- Datos de ejemplo
INSERT INTO vehiculos (marca, modelo, placa, anio_fabricacion) VALUES
('Toyota', 'Corolla', 'ABC-123', 2020),
('Honda', 'Civic', 'XYZ-456', 2019),
('Ford', 'Focus', 'DEF-789', 2021);
