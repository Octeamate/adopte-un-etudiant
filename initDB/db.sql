-- Active: 1776758235529@@127.0.0.1@3306@ficheetudiant
DROP DATABASE IF EXISTS ficheetudiant;
CREATE DATABASE ficheetudiant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ficheetudiant;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    photo VARCHAR(255),
    specialite ENUM('creation','dev','marketing') NOT NULL,
    contrat ENUM('stage','alternance','stage et alternance') NOT NULL,
    portfolio VARCHAR(255),
    cv VARCHAR(255),
    niveau ENUM('B1','B2'),
    ville VARCHAR(100),
    description VARCHAR(255),
    competences VARCHAR(255),
    outils VARCHAR(255),
    visible BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE projets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    titre VARCHAR(150) NOT NULL,
    image VARCHAR(255) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
