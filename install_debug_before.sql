-- Schéma de base de données pour la plateforme de gestion de bibliothèque
-- Tables en français, relations avec clés étrangères

-- Création de la base de données (si nécessaire, mais install.php la gérera)
-- CREATE DATABASE IF NOT EXISTS bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Table des catégories de livres
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

-- Table des auteurs
CREATE TABLE auteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100)
);

-- Table des livres
CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    auteur_id INT NOT NULL,
    categorie_id INT NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    nombre_exemplaires INT DEFAULT 1,
    image_couverture VARCHAR(255), -- Chemin vers l'image
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (auteur_id) REFERENCES auteurs(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Table des membres
CREATE TABLE membres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    telephone VARCHAR(20),
    username VARCHAR(50) UNIQUE,
    mot_de_passe VARCHAR(255), -- Hashé, peut être NULL si pas défini
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table du personnel (bibliothécaires, assistants)
CREATE TABLE personnel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    role ENUM('bibliothecaire', 'assistant') NOT NULL,
    email VARCHAR(150) UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL, -- Hashé
    date_embauche DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des administrateurs (comptes admin séparés)
CREATE TABLE administrateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_utilisateur VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL, -- Hashé
    email VARCHAR(150) UNIQUE,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des prêts
CREATE TABLE prets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    livre_id INT NOT NULL,
    membre_id INT NOT NULL,
    personnel_id INT NOT NULL, -- Qui a effectué l'emprunt
    date_emprunt DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_retour_prevue DATETIME NOT NULL,
    date_retour_reelle DATETIME NULL,
    penalites DECIMAL(5,2) DEFAULT 0.00, -- En euros
    FOREIGN KEY (livre_id) REFERENCES livres(id) ON DELETE CASCADE,
    FOREIGN KEY (membre_id) REFERENCES membres(id) ON DELETE CASCADE,
    FOREIGN KEY (personnel_id) REFERENCES personnel(id) ON DELETE CASCADE
);

-- Insertion de données par défaut

-- Catégories par défaut
INSERT INTO categories (nom) VALUES
('Fiction'),
('Non-fiction'),
('Science-fiction'),
('Biographie'),
('Histoire');

-- Auteurs par défaut
INSERT INTO auteurs (nom, prenom) VALUES
('Hugo', 'Victor'),
('Orwell', 'George'),
('Tolkien', 'J.R.R.');

-- Livres par défaut
INSERT INTO livres (titre, auteur_id, categorie_id, isbn, nombre_exemplaires) VALUES
('Les Misérables', 1, 1, '978-2-07-040482-3', 5),
('1984', 2, 3, '978-2-07-036822-4', 3),
('Le Seigneur des Anneaux', 3, 3, '978-2-266-03492-8', 2);

-- Personnel par défaut (un bibliothécaire)
INSERT INTO personnel (nom, prenom, role, email, mot_de_passe) VALUES
('Dupont', 'Jean', 'bibliothecaire', 'jean.dupont@bibliotheque.fr', '$2y$10$examplehashedpassword'); -- À remplacer par hash réel dans install.php

-- Administrateur par défaut (mot de passe : admin123, hashé)
INSERT INTO administrateurs (nom_utilisateur, mot_de_passe, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@bibliotheque.fr'); -- Hash de 'admin123'
