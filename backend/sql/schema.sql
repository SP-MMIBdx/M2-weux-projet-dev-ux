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

-- Crée le catalogue des langues proposées dans les profils.
CREATE TABLE languages (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(40) NOT NULL,
    label VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_languages_code UNIQUE (code)
) ENGINE = InnoDB;

-- Ajoute les langues proposées dans la première version.
INSERT INTO languages (code, label)
VALUES
    ('fr', 'Français'),
    ('en', 'Anglais'),
    ('es', 'Espagnol'),
    ('ar', 'Arabe'),
    ('de', 'Allemand'),
    ('it', 'Italien'),
    ('pt', 'Portugais'),
    ('cmn', 'Mandarin');

-- Crée le catalogue des centres d’intérêt.
CREATE TABLE interests (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(40) NOT NULL,
    label VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_interests_code UNIQUE (code)
) ENGINE = InnoDB;

-- Ajoute les centres d’intérêt proposés dans le formulaire de profil.
INSERT INTO interests (code, label)
VALUES
    ('sport', 'Sport'),
    ('jeux-video', 'Jeux vidéo'),
    ('sorties', 'Sorties'),
    ('culture', 'Culture'),
    ('musique', 'Musique'),
    ('etudes', 'Études');

-- Crée le catalogue commun des catégories d’accompagnement.
CREATE TABLE support_categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(40) NOT NULL,
    label VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_support_categories_code UNIQUE (code)
) ENGINE = InnoDB;

-- Ajoute les catégories communes aux besoins et à l’aide proposée.
INSERT INTO support_categories (code, label)
VALUES
    ('vie-sociale', 'Vie sociale et rencontres'),
    ('etudes', 'Études et fonctionnement de l’université'),
    ('demarches', 'Démarches administratives'),
    ('transports', 'Transports'),
    ('sorties-culturelles', 'Sorties et activités culturelles'),
    ('bons-plans', 'Bons plans étudiants'),
    ('aides', 'Aides disponibles pour les étudiants');

