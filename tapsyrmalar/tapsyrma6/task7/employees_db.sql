DROP DATABASE IF EXISTS employees_db;
CREATE DATABASE employees_db;
USE employees_db;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aty VARCHAR(100) NOT NULL,
    mamandygy VARCHAR(100) NOT NULL,
    zhalaky INT NOT NULL
);

INSERT INTO employees (aty, mamandygy, zhalaky) VALUES
('Aidos', 'Programmist', 350000),
('Dana', 'Dizainer', 280000),
('Miras', 'Administrator', 400000);
