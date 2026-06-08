-- 1-TAPSYRMA. Internet duken zhuyesi (MySQL)

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db;
USE shop_db;

CREATE TABLE clientter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aty VARCHAR(100) NOT NULL,
    telefon VARCHAR(30) NOT NULL
);

CREATE TABLE onimder (
    id INT AUTO_INCREMENT PRIMARY KEY,
    atauy VARCHAR(100) NOT NULL,
    bagasy DECIMAL(10,2) NOT NULL,
    sany INT NOT NULL
);

CREATE TABLE tapsyrystar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    tapsyrys_sany INT NOT NULL,
    tapsyrys_kuni DATE NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES clientter(id),
    FOREIGN KEY (product_id) REFERENCES onimder(id)
);

DELIMITER //

CREATE TRIGGER azaitu_onim_sany
AFTER INSERT ON tapsyrystar
FOR EACH ROW
BEGIN
    UPDATE onimder
    SET sany = sany - NEW.tapsyrys_sany
    WHERE id = NEW.product_id;
END//

DELIMITER ;

INSERT INTO clientter (aty, telefon) VALUES
('Aidos', '87011112233'),
('Dana', '87022223344');

INSERT INTO onimder (atauy, bagasy, sany) VALUES
('Noutbuk', 350000, 10),
('Tyskan', 5000, 30),
('Qulaqqap', 12000, 20);

INSERT INTO tapsyrystar (customer_id, product_id, tapsyrys_sany, tapsyrys_kuni) VALUES
(1, 1, 1, '2026-06-01'),
(1, 2, 2, '2026-06-02'),
(2, 3, 3, '2026-06-03');

-- Klienttin barlyq tapsyrysyn shygaru
SELECT c.aty, c.telefon, o.atauy, t.tapsyrys_sany, t.tapsyrys_kuni
FROM tapsyrystar t
INNER JOIN clientter c ON t.customer_id = c.id
INNER JOIN onimder o ON t.product_id = o.id
WHERE c.id = 1;

-- Zhalpy satylgan somany esepteu
SELECT SUM(o.bagasy * t.tapsyrys_sany) AS zhalpy_satylgan_soma
FROM tapsyrystar t
INNER JOIN onimder o ON t.product_id = o.id;

-- En kop satylgan onimdi shygaru
SELECT o.atauy, SUM(t.tapsyrys_sany) AS satylgan_sany
FROM tapsyrystar t
INNER JOIN onimder o ON t.product_id = o.id
GROUP BY o.id, o.atauy
ORDER BY satylgan_sany DESC
LIMIT 1;
