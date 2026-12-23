-- Exo 4 : création de la base de données
CREATE DATABASE IF NOT EXISTS db_persons;

-- Exo 6 : sélection de la base puis création de la table
USE db_persons;
CREATE TABLE IF NOT EXISTS person (
    id     INT PRIMARY KEY,
    nom    VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);

-- Exo 10 : quelques lignes de test
INSERT INTO person VALUES (1, "nom1", "prenom1", 5);
INSERT INTO person VALUES (2, "nom2", "prenom2", 10);
INSERT INTO person VALUES (3, "nom3", "prenom3", 15);
