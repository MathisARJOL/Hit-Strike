CREATE DATABASE IF NOT EXISTS hit_strike CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE hit_strike;

CREATE TABLE utilisateurs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(50)  NOT NULL,
    prenom          VARCHAR(50)  NOT NULL,
    email           VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe    VARCHAR(255) NOT NULL,        
    date_naissance  DATE NOT NULL,
    date_creation   DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE terrains (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nom    VARCHAR(50) NOT NULL,
    taille ENUM('petit','moyen','grand') NOT NULL,
    prix   DECIMAL(6,2) NOT NULL
);

CREATE TABLE formules (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nom  VARCHAR(50) NOT NULL,
    prix DECIMAL(6,2) NOT NULL
);

CREATE TABLE reservations (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    terrain_id     INT NULL,   
    formule_id     INT NULL,  
    date_resa      DATE NOT NULL,
    creneau        ENUM('matin','apres-midi','journee') NOT NULL,
    date_creation  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (terrain_id)     REFERENCES terrains(id),
    FOREIGN KEY (formule_id)     REFERENCES formules(id)
);

INSERT INTO terrains (nom, taille, prix) VALUES
('Petit terrain 1','petit',50),('Petit terrain 2','petit',50),
('Petit terrain 3','petit',50),('Petit terrain 4','petit',50),
('Moyen terrain 1','moyen',75),('Moyen terrain 2','moyen',75),
('Moyen terrain 3','moyen',75),('Moyen terrain 4','moyen',75),
('Grand terrain','grand',150);

INSERT INTO formules (nom, prix) VALUES ('Formule Découverte',25),('Formule Commando',40);
