CREATE DATABASE IF NOT EXISTS helphub;
USE helphub;

CREATE TABLE responsable_association (
    id_reponsable INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(20) NOT NULL,
    prenom VARCHAR(20) NOT NULL,
    CIN VARCHAR(10) NOT NULL UNIQUE,
    email VARCHAR(20) NOT NULL UNIQUE,
    nom_association VARCHAR(30) NOT NULL,
    adresse_association VARCHAR(50) NOT NULL,
    matricule_fiscal VARCHAR(20) NOT NULL UNIQUE,
    logo LONGBLOB,
    pseudo VARCHAR(20) NOT NULL UNIQUE,
    pwrd VARCHAR(20) NOT NULL
);

CREATE TABLE donateur (
    id_donateur INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(20) NOT NULL,
    prenom VARCHAR(20) NOT NULL,
    email VARCHAR(20) NOT NULL UNIQUE,
    CIN VARCHAR(10) NOT NULL UNIQUE,
    pseudo VARCHAR(20) NOT NULL UNIQUE,
    pwrd VARCHAR(20) NOT NULL
);

CREATE TABLE projet (
    id_projet INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(30) NOT NULL,
    description VARCHAR(200) NOT NULL,
    date_limite DATE NOT NULL,
    montant_total_a_collecter DOUBLE NOT NULL,
    montant_total_collecte DOUBLE DEFAULT 0,
    id_responsable_association INT NOT NULL,
    FOREIGN KEY (id_responsable_association) REFERENCES responsable_association(id_reponsable)
);

CREATE TABLE donateur_projet (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_projet INT NOT NULL,
    id_donateur INT NOT NULL,
    montant_participation FLOAT NOT NULL,
    date_participation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_projet) REFERENCES projet(id_projet),
    FOREIGN KEY (id_donateur) REFERENCES donateur(id_donateur)
);