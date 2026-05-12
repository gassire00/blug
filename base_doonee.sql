CREATE DATABASE magasin;

USE magasin;



CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    description TEXT,
    prix FLOAT,
    quantite INT,
    categorie_id INT,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50),
    label VARCHAR(100)
);