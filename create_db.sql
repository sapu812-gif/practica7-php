
CREATE DATABASE IF NOT EXISTS futbol;
USE futbol;

CREATE TABLE IF NOT EXISTS equips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    ciutat VARCHAR(100) NOT NULL,
    num_socis INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS jugadors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    any_naixement YEAR NOT NULL,
    equip_id INT,
    FOREIGN KEY (equip_id) REFERENCES equips(id) ON DELETE CASCADE
);

INSERT INTO equips (nom, ciutat, num_socis) VALUES
('FC Barcelona', 'Barcelona', 150000),
('Real Madrid', 'Madrid', 95000),
('Atlético Madrid', 'Madrid', 45000);

INSERT INTO jugadors (nom, any_naixement, equip_id) VALUES
('Lamine Yamal', 2007, 1),
('Kylian Mbappé', 1998, 2),
('Antoine Griezmann', 1991, 3);
