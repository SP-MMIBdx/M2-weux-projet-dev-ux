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
    ('zh', 'Chinois');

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

-- Crée les comptes et les champs de profil associés.
CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(24) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(7) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    email_verified_at DATETIME DEFAULT NULL,
    email_verification_token_hash BINARY(32) DEFAULT NULL,
    email_verification_token_expires_at DATETIME DEFAULT NULL,
    mentor_approved_at DATETIME DEFAULT NULL,
    mentor_profile_hidden BOOLEAN NOT NULL DEFAULT FALSE,
    display_name VARCHAR(60) DEFAULT NULL,
    university_city_id INT UNSIGNED DEFAULT NULL,
    studies VARCHAR(150) DEFAULT NULL,
    country_of_origin VARCHAR(100) DEFAULT NULL,
    description VARCHAR(500) DEFAULT NULL,
    contact_email VARCHAR(254) DEFAULT NULL,
    contact_phone VARCHAR(32) DEFAULT NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_users_username UNIQUE (username),
    CONSTRAINT uq_users_email UNIQUE (email),
    CONSTRAINT uq_users_email_verification_token_hash
        UNIQUE (email_verification_token_hash),
    CONSTRAINT chk_users_email_verification_token_pair
        CHECK (
            (email_verification_token_hash IS NULL AND email_verification_token_expires_at IS NULL)
            OR
            (email_verification_token_hash IS NOT NULL AND email_verification_token_expires_at IS NOT NULL)
        ),
    CONSTRAINT chk_users_role CHECK (role IN ('student', 'mentor')),
    CONSTRAINT chk_users_one_contact
        CHECK (contact_email IS NULL OR contact_phone IS NULL),
    CONSTRAINT fk_users_university_city
        FOREIGN KEY (university_city_id) REFERENCES university_cities (id)
        ON DELETE RESTRICT
) ENGINE = InnoDB;

-- Relie chaque utilisateur aux langues qu’il a sélectionnées.
CREATE TABLE user_languages (
    user_id INT UNSIGNED NOT NULL,
    language_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (user_id, language_id),
    CONSTRAINT fk_user_languages_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_user_languages_language
        FOREIGN KEY (language_id) REFERENCES languages (id)
        ON DELETE RESTRICT
) ENGINE = InnoDB;

-- Relie chaque utilisateur aux centres d’intérêt qu’il a sélectionnés.
CREATE TABLE user_interests (
    user_id INT UNSIGNED NOT NULL,
    interest_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (user_id, interest_id),
    CONSTRAINT fk_user_interests_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_user_interests_interest
        FOREIGN KEY (interest_id) REFERENCES interests (id)
        ON DELETE RESTRICT
) ENGINE = InnoDB;

-- Relie chaque utilisateur aux catégories d’accompagnement sélectionnées.
CREATE TABLE user_support_categories (
    user_id INT UNSIGNED NOT NULL,
    support_category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (user_id, support_category_id),
    CONSTRAINT fk_user_support_categories_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_user_support_categories_category
        FOREIGN KEY (support_category_id) REFERENCES support_categories (id)
        ON DELETE RESTRICT
) ENGINE = InnoDB;
