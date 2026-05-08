CREATE TABLE IF NOT EXISTS desenvolupador (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    pais VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS videojoc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titol VARCHAR(150) NOT NULL,
    genere VARCHAR(50) NOT NULL,
    preu DECIMAL(5,2) NOT NULL,
    data_llancament DATE NOT NULL,
    desenvolupador_id INT,
    FOREIGN KEY (desenvolupador_id) REFERENCES desenvolupador(id)
);

INSERT INTO desenvolupador (id, nom, pais) VALUES (1, 'Nintendo', 'Japó'), (2, 'CD Projekt Red', 'Polònia');

INSERT INTO videojoc (titol, genere, preu, data_llancament, desenvolupador_id) VALUES 
('The Legend of Zelda', 'Aventura', 59.99, '2017-03-03', 1),
('The Witcher 3', 'RPG', 29.99, '2015-05-19', 2);