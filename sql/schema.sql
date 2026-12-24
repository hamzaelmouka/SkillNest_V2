DROP DATABASE IF EXISTS skillnest;
CREATE DATABASE skillnest;
USE skillnest;
CREATE TABLE IF NOT EXISTS categories(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT ,
    date_creation DATE NOT NULL DEFAULT (CURRENT_DATE)
);

CREATE TABLE IF NOT EXISTS courses(
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre varchar(100) NOT NULL ,
    description_courte varchar(100) NOT NULL,
    formateur varchar(100) NOT NULL,
    niveau varchar(100) default "debutant" CHECK (niveau IN ("debutant","intermediaire" , "avance")),
    langue varchar(100) default "fr" CHECK (langue IN ("fr" ,"ar" , "en")),
    heures int default 0 CHECK ( heures >= 0),
    categories_id int NOT null,
    FOREIGN KEY (categories_id)
    REFERENCES categories(id)
);
