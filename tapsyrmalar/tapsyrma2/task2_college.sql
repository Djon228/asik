-- 2-TAPSYRMA. Kolledzh zhuyesi (MySQL)

DROP DATABASE IF EXISTS college_system;
CREATE DATABASE college_system;
USE college_system;

CREATE TABLE studentter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aty VARCHAR(100) NOT NULL,
    top_atauy VARCHAR(50) NOT NULL
);

CREATE TABLE pander (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pan_atauy VARCHAR(100) NOT NULL
);

CREATE TABLE bagalar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    baga INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES studentter(id),
    FOREIGN KEY (subject_id) REFERENCES pander(id)
);

INSERT INTO studentter (aty, top_atauy) VALUES
('Aidos', 'IS-21'),
('Dana', 'IS-21'),
('Miras', 'IS-22'),
('Aruzhan', 'IS-22');

INSERT INTO pander (pan_atauy) VALUES
('Python'),
('MySQL'),
('PHP');

INSERT INTO bagalar (student_id, subject_id, baga) VALUES
(1, 1, 90),
(1, 2, 85),
(2, 1, 75),
(2, 3, 80),
(3, 2, 95);

-- Studenttin barlyq bagasyn pan atymen shygaru
SELECT s.aty, s.top_atauy, p.pan_atauy, b.baga
FROM bagalar b
INNER JOIN studentter s ON b.student_id = s.id
INNER JOIN pander p ON b.subject_id = p.id;

-- Ortasha bagasy 80-nen zhogary studentterdi shygaru
SELECT s.aty, AVG(b.baga) AS ortasha_baga
FROM studentter s
INNER JOIN bagalar b ON s.id = b.student_id
GROUP BY s.id, s.aty
HAVING AVG(b.baga) > 80;

-- Ar pan boiynsha ortasha bagany esepteu
SELECT p.pan_atauy, AVG(b.baga) AS ortasha_baga
FROM pander p
INNER JOIN bagalar b ON p.id = b.subject_id
GROUP BY p.id, p.pan_atauy;

-- En zhogary baga algan studentti shygaru
SELECT s.aty, p.pan_atauy, b.baga
FROM bagalar b
INNER JOIN studentter s ON b.student_id = s.id
INNER JOIN pander p ON b.subject_id = p.id
WHERE b.baga = (SELECT MAX(baga) FROM bagalar);

-- Bagasy zhoq studentterdi LEFT JOIN arqyly korsetu
SELECT s.aty, s.top_atauy
FROM studentter s
LEFT JOIN bagalar b ON s.id = b.student_id
WHERE b.id IS NULL;
