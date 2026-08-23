-- =====================================================================
-- LACasbl - Application web de gestion et de traçabilité des
-- distributions humanitaires
-- Base de données : lacasbl_db
-- Modélisation dérivée du MCD présenté au chapitre 2 (section 2.5)
-- Entités : Bénéficiaire, Organisation paysanne, Centre, Kit,
--           Distribution, Agent/Utilisateur
-- =====================================================================

CREATE DATABASE IF NOT EXISTS lacasbl_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE lacasbl_db;

-- ---------------------------------------------------------------------
-- Table : organisations_paysannes
-- Groupement paysan auquel appartient un bénéficiaire
-- ---------------------------------------------------------------------
CREATE TABLE organisations_paysannes (
    id_organisation      INT AUTO_INCREMENT PRIMARY KEY,
    nom                  VARCHAR(150) NOT NULL,
    groupement            VARCHAR(150) DEFAULT NULL,
    secteur               VARCHAR(150) DEFAULT NULL,
    date_creation         TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table : centres
-- Centre communautaire d'alphabétisation ou Centre d'Intérêt Commun (CIC)
-- Comprend les coordonnées géographiques (aspect géospatial du projet)
-- ---------------------------------------------------------------------
CREATE TABLE centres (
    id_centre             INT AUTO_INCREMENT PRIMARY KEY,
    nom                   VARCHAR(150) NOT NULL,
    type                  ENUM('Alphabetisation','CIC') NOT NULL DEFAULT 'Alphabetisation',
    axe                   VARCHAR(150) DEFAULT NULL COMMENT 'Ex: Nyunzu centre, Kabeya May, Lwizi',
    latitude              DECIMAL(10,7) DEFAULT NULL,
    longitude             DECIMAL(10,7) DEFAULT NULL,
    date_creation         TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table : utilisateurs
-- Personnel de LACasbl utilisant l'application (agent de terrain,
-- superviseur, administrateur, gestionnaire/bailleur)
-- ---------------------------------------------------------------------
CREATE TABLE utilisateurs (
    id_utilisateur        INT AUTO_INCREMENT PRIMARY KEY,
    nom                   VARCHAR(150) NOT NULL,
    email                 VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe          VARCHAR(255) NOT NULL,
    role                  ENUM('administrateur','superviseur','agent_terrain','gestionnaire') NOT NULL DEFAULT 'agent_terrain',
    telephone             VARCHAR(30) DEFAULT NULL,
    id_centre             INT DEFAULT NULL COMMENT 'Centre de rattachement',
    actif                 TINYINT(1) NOT NULL DEFAULT 1,
    date_creation         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_utilisateur_centre FOREIGN KEY (id_centre)
        REFERENCES centres(id_centre) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table : beneficiaires
-- Personne inscrite dans un programme de LACasbl
-- Un identifiant unique centralisé pour éviter les doublons
-- ---------------------------------------------------------------------
CREATE TABLE beneficiaires (
    id_beneficiaire        INT AUTO_INCREMENT PRIMARY KEY,
    identifiant_unique     VARCHAR(30) NOT NULL UNIQUE COMMENT 'Ex: LAC-2026-000123',
    nom                    VARCHAR(150) NOT NULL,
    sexe                   ENUM('M','F') NOT NULL,
    age                    INT DEFAULT NULL,
    communaute             VARCHAR(50) DEFAULT NULL COMMENT 'Ex: Twa, Bantou',
    village                VARCHAR(150) DEFAULT NULL,
    id_organisation        INT DEFAULT NULL,
    id_centre              INT NOT NULL,
    date_enregistrement    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_beneficiaire_organisation FOREIGN KEY (id_organisation)
        REFERENCES organisations_paysannes(id_organisation) ON DELETE SET NULL,
    CONSTRAINT fk_beneficiaire_centre FOREIGN KEY (id_centre)
        REFERENCES centres(id_centre) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table : kits
-- Article distribué (kit alphabétisation, kit AGR, kit encadreur, etc.)
-- ---------------------------------------------------------------------
CREATE TABLE kits (
    id_kit                 INT AUTO_INCREMENT PRIMARY KEY,
    type                   VARCHAR(150) NOT NULL,
    description            TEXT DEFAULT NULL,
    unite                  VARCHAR(50) DEFAULT 'pièce',
    stock_disponible       INT NOT NULL DEFAULT 0,
    date_creation          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table : distributions
-- Opération d'attribution d'un ou plusieurs kits à un bénéficiaire,
-- réalisée dans un centre et enregistrée par un agent
-- ---------------------------------------------------------------------
CREATE TABLE distributions (
    id_distribution        INT AUTO_INCREMENT PRIMARY KEY,
    id_beneficiaire        INT NOT NULL,
    id_centre               INT NOT NULL,
    id_agent                INT NOT NULL COMMENT 'Utilisateur ayant enregistré la distribution',
    date_distribution       DATE NOT NULL,
    statut                  ENUM('planifiee','validee','annulee') NOT NULL DEFAULT 'planifiee',
    observation              TEXT DEFAULT NULL,
    date_creation            TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_distribution_beneficiaire FOREIGN KEY (id_beneficiaire)
        REFERENCES beneficiaires(id_beneficiaire) ON DELETE CASCADE,
    CONSTRAINT fk_distribution_centre FOREIGN KEY (id_centre)
        REFERENCES centres(id_centre) ON DELETE RESTRICT,
    CONSTRAINT fk_distribution_agent FOREIGN KEY (id_agent)
        REFERENCES utilisateurs(id_utilisateur) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table : distribution_kits (table associative N-N)
-- Une distribution porte sur un ou plusieurs kits, en quantité donnée
-- ---------------------------------------------------------------------
CREATE TABLE distribution_kits (
    id_distribution_kit     INT AUTO_INCREMENT PRIMARY KEY,
    id_distribution          INT NOT NULL,
    id_kit                    INT NOT NULL,
    quantite                  INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_dk_distribution FOREIGN KEY (id_distribution)
        REFERENCES distributions(id_distribution) ON DELETE CASCADE,
    CONSTRAINT fk_dk_kit FOREIGN KEY (id_kit)
        REFERENCES kits(id_kit) ON DELETE RESTRICT,
    UNIQUE KEY uniq_distribution_kit (id_distribution, id_kit)
) ENGINE=InnoDB;

-- =====================================================================
-- Données de démonstration
-- =====================================================================

-- Centres (avec coordonnées approximatives autour de Nyunzu, Tanganyika)
INSERT INTO centres (nom, type, axe, latitude, longitude) VALUES
('Centre Nyunzu Centre', 'Alphabetisation', 'Nyunzu centre', -5.9167, 27.9667),
('Centre Kabeya May', 'CIC', 'Kabeya May', -5.9500, 27.9200),
('Centre Lwizi', 'Alphabetisation', 'Lwizi', -6.0100, 27.8800);

-- Organisations paysannes
INSERT INTO organisations_paysannes (nom, groupement, secteur) VALUES
('OP Bayoro Solidarité', 'Bayoro', 'Sud Lukuga'),
('OP Femmes Unies de Lwizi', 'Bayoro', 'Sud Lukuga');

-- Utilisateur administrateur par défaut
-- Mot de passe par défaut : Admin@2026 (à changer après la première connexion)
INSERT INTO utilisateurs (nom, email, mot_de_passe, role, id_centre) VALUES
('Administrateur LACasbl', 'admin@lacasbl.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrateur', NULL);

-- Kits
INSERT INTO kits (type, description, unite, stock_disponible) VALUES
('Kit Alphabétisation', 'Ardoise, craies, cahier, stylo', 'kit', 200),
('Kit AGR', 'Intrants pour activités génératrices de revenus', 'kit', 150),
('Kit Encadreur', 'Matériel pédagogique pour les encadreurs', 'kit', 40);
