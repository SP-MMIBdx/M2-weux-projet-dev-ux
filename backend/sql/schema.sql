-- Crée la base locale de développement de Binô.
CREATE DATABASE bino
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

-- Sélectionne la base pour les instructions suivantes.
USE bino;

-- Crée le catalogue des villes universitaires.
CREATE TABLE university_cities (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(40) NOT NULL,
    label VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_university_cities_code UNIQUE (code)
) ENGINE = InnoDB;

-- Ajoute les villes universitaires du premier déploiement.
INSERT INTO university_cities (code, label)
VALUES
    ('poitiers', 'Poitiers'),
    ('bordeaux', 'Bordeaux'),
    ('paris', 'Paris');