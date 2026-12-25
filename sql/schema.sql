
DROP DATABASE IF EXISTS skillnest;
CREATE DATABASE skillnest;
USE skillnest;

CREATE TABLE IF NOT EXISTS categories(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    date_creation DATE NOT NULL DEFAULT (CURRENT_DATE)
);

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    description_courte VARCHAR(100) NOT NULL,
    formateur VARCHAR(100) NOT NULL,
    niveau VARCHAR(100) DEFAULT 'debutant' CHECK (niveau IN ('debutant','intermediaire','avance')),
    langue VARCHAR(100) DEFAULT 'fr' CHECK (langue IN ('fr','ar','en')),
    heures INT DEFAULT 0 CHECK (heures >= 0),
    categories_id INT NOT NULL,
    inscrits int not null default 0 check (inscrits>=0),
    prix DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (prix >= 0),
    note DECIMAL(2,1) NULL CHECK (note BETWEEN 0 AND 5),
    etat VARCHAR(20) NOT NULL DEFAULT 'brouillon' CHECK (etat IN ('brouillon','publie')),
    date_publication DATE NULL,
    FOREIGN KEY (categories_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'apprenant' CHECK (role IN ('apprenant', 'admin')),
    date_creation DATE NOT NULL DEFAULT (CURRENT_DATE)
);

CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    progression INT NOT NULL DEFAULT 0 CHECK (progression BETWEEN 0 AND 100),
    status VARCHAR(30) DEFAULT 'en_cours',
    date_inscription DATE DEFAULT (CURRENT_DATE),

    FOREIGN KEY (user_id)
        REFERENCES users(id),

    FOREIGN KEY (course_id)
        REFERENCES courses(id)
        ON DELETE RESTRICT,

    UNIQUE (user_id, course_id)
);

CREATE TABLE IF NOT EXISTS lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    titre VARCHAR(150) NOT NULL,
    position INT NOT NULL CHECK (position > 0),
    duration_minutes INT NOT NULL CHECK (duration_minutes > 0),

    FOREIGN KEY (course_id)
        REFERENCES courses(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    UNIQUE (course_id, position)
);
