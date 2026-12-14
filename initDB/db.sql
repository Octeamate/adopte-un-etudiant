CREATE DATABASE ficheetudiant CHARACTER SET utf8mb4;
USE ficheetudiant;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    specialite ENUM('creation','dev','marketing') NOT NULL,
    niveau ENUM('B1','B2','B3') NOT NULL,
    contrat ENUM('stage','alternance','les_deux') NOT NULL,
    photo VARCHAR(255),
    cv VARCHAR(255),
    portfolio VARCHAR(255),
    disponible BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_filtres (contrat, niveau, specialite)
);

CREATE TABLE competences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE student_competence (
    student_id INT NOT NULL,
    competence_id INT NOT NULL,
    PRIMARY KEY (student_id, competence_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (competence_id) REFERENCES competences(id) ON DELETE CASCADE
);

CREATE TABLE logiciels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE student_logiciel (
    student_id INT NOT NULL,
    logiciel_id INT NOT NULL,
    PRIMARY KEY (student_id, logiciel_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (logiciel_id) REFERENCES logiciels(id) ON DELETE CASCADE
);

CREATE TABLE projets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255),
    lien VARCHAR(255),
    date_creation DATE NOT NULL,
    student_id INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

CREATE TABLE experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE,
    student_id INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

CREATE TABLE besoins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(150) NOT NULL,
    specialite ENUM('creation','dev','marketing') NOT NULL,
    niveau_conseille ENUM('B1','B2','B3'),
    contrat_conseille ENUM('stage','alternance')
);

CREATE TABLE besoin_competence (
    besoin_id INT NOT NULL,
    competence_id INT NOT NULL,
    PRIMARY KEY (besoin_id, competence_id),
    FOREIGN KEY (besoin_id) REFERENCES besoins(id) ON DELETE CASCADE,
    FOREIGN KEY (competence_id) REFERENCES competences(id) ON DELETE CASCADE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    entreprise VARCHAR(150) NOT NULL,
    role ENUM('recruteur','admin') NOT NULL DEFAULT 'recruteur',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);