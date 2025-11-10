CREATE DATABASE IF NOT EXISTS empresa_db;
USE empresa_db;

CREATE TABLE IF NOT EXISTS empleado (
    documento INT PRIMARY KEY,
    nombre VARCHAR(100),
    sexo CHAR(1),
    domicilio VARCHAR(200),
    fechaingreso DATE,
    fechanacimiento DATE,
    sueldobasico DECIMAL(10,2)
);

INSERT IGNORE INTO empleado (documento, nombre, sexo, domicilio, fechaingreso, fechanacimiento, sueldobasico) VALUES
(22333111, 'Juan Perez', 'm', 'Colon 123', '1990-02-01', '1970-05-10', 650.00),
(25444444, 'Susana Morales', 'f', 'Avellaneda 345', '1995-04-01', '1975-11-06', 650.00),
(20111222, 'Hector Pereyra', 'm', 'Caseros 987', '1995-04-01', '1965-03-26', 610.00),
(30000222, 'Luis Luque', 'm', 'Urquiza 456', '1980-09-01', '1980-03-29', 700.00),
(20554444, 'Maria Laura Torres', 'f', 'San Martin 1122', '2007-05-15', '1996-12-22', 700.00),
(30000234, 'Alberto Soto', 'm', 'Peru 232', '2003-08-15', '1989-10-10', 420.00),
(20125478, 'Ana Gomez', 'f', 'Sarmiento 975', '2004-06-14', '1976-09-21', 350.00),
(24154269, 'Ofelia Garcia', 'f', 'Triunvirato 628', '2004-09-23', '1974-05-12', 390.00),
(30154269, 'Oscar Mendez', 'm', 'Colon 1245', '2004-06-23', '1984-05-14', 300.00);
