-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 23 août 2026 à 20:50
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `lacasbl_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `beneficiaires`
--

DROP TABLE IF EXISTS `beneficiaires`;
CREATE TABLE IF NOT EXISTS `beneficiaires` (
  `id_beneficiaire` int NOT NULL AUTO_INCREMENT,
  `identifiant_unique` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ex: LAC-2026-000123',
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sexe` enum('M','F') COLLATE utf8mb4_unicode_ci NOT NULL,
  `age` int DEFAULT NULL,
  `communaute` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ex: Twa, Bantou',
  `village` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_organisation` int DEFAULT NULL,
  `id_centre` int NOT NULL,
  `date_enregistrement` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_beneficiaire`),
  UNIQUE KEY `identifiant_unique` (`identifiant_unique`),
  KEY `fk_beneficiaire_organisation` (`id_organisation`),
  KEY `fk_beneficiaire_centre` (`id_centre`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `beneficiaires`
--

INSERT INTO `beneficiaires` (`id_beneficiaire`, `identifiant_unique`, `nom`, `sexe`, `age`, `communaute`, `village`, `id_organisation`, `id_centre`, `date_enregistrement`) VALUES
(1, 'LAC-2026-000001', 'Rolando', 'M', 20, 'Bantou', 'iknown', 1, 2, '2026-08-10 22:04:49');

-- --------------------------------------------------------

--
-- Structure de la table `centres`
--

DROP TABLE IF EXISTS `centres`;
CREATE TABLE IF NOT EXISTS `centres` (
  `id_centre` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('Alphabetisation','CIC') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Alphabetisation',
  `axe` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ex: Nyunzu centre, Kabeya May, Lwizi',
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_centre`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `centres`
--

INSERT INTO `centres` (`id_centre`, `nom`, `type`, `axe`, `latitude`, `longitude`, `date_creation`) VALUES
(1, 'Centre Nyunzu Centre', 'Alphabetisation', 'Nyunzu centre', '-5.9167000', '27.9667000', '2026-08-10 18:56:08'),
(2, 'Centre Kabeya May', 'CIC', 'Kabeya May', '-5.9500000', '27.9200000', '2026-08-10 18:56:08'),
(3, 'Centre Lwizi', 'Alphabetisation', 'Lwizi', '-6.0100000', '27.8800000', '2026-08-10 18:56:08');

-- --------------------------------------------------------

--
-- Structure de la table `distributions`
--

DROP TABLE IF EXISTS `distributions`;
CREATE TABLE IF NOT EXISTS `distributions` (
  `id_distribution` int NOT NULL AUTO_INCREMENT,
  `id_beneficiaire` int NOT NULL,
  `id_centre` int NOT NULL,
  `id_agent` int NOT NULL COMMENT 'Utilisateur ayant enregistré la distribution',
  `date_distribution` date NOT NULL,
  `statut` enum('planifiee','validee','annulee') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planifiee',
  `observation` text COLLATE utf8mb4_unicode_ci,
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_distribution`),
  KEY `fk_distribution_beneficiaire` (`id_beneficiaire`),
  KEY `fk_distribution_centre` (`id_centre`),
  KEY `fk_distribution_agent` (`id_agent`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `distributions`
--

INSERT INTO `distributions` (`id_distribution`, `id_beneficiaire`, `id_centre`, `id_agent`, `date_distribution`, `statut`, `observation`, `date_creation`) VALUES
(1, 1, 3, 2, '2026-08-28', 'validee', 'RECU', '2026-08-10 22:06:17');

-- --------------------------------------------------------

--
-- Structure de la table `distribution_kits`
--

DROP TABLE IF EXISTS `distribution_kits`;
CREATE TABLE IF NOT EXISTS `distribution_kits` (
  `id_distribution_kit` int NOT NULL AUTO_INCREMENT,
  `id_distribution` int NOT NULL,
  `id_kit` int NOT NULL,
  `quantite` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_distribution_kit`),
  UNIQUE KEY `uniq_distribution_kit` (`id_distribution`,`id_kit`),
  KEY `fk_dk_kit` (`id_kit`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `distribution_kits`
--

INSERT INTO `distribution_kits` (`id_distribution_kit`, `id_distribution`, `id_kit`, `quantite`) VALUES
(1, 1, 2, 2);

-- --------------------------------------------------------

--
-- Structure de la table `kits`
--

DROP TABLE IF EXISTS `kits`;
CREATE TABLE IF NOT EXISTS `kits` (
  `id_kit` int NOT NULL AUTO_INCREMENT,
  `type` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `unite` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'pièce',
  `stock_disponible` int NOT NULL DEFAULT '0',
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kit`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `kits`
--

INSERT INTO `kits` (`id_kit`, `type`, `description`, `unite`, `stock_disponible`, `date_creation`) VALUES
(1, 'Kit Alphabétisation', 'Ardoise, craies, cahier, stylo', 'kit', 200, '2026-08-10 18:56:09'),
(2, 'Kit AGR', 'Intrants pour activités génératrices de revenus', 'kit', 148, '2026-08-10 18:56:09'),
(3, 'Kit Encadreur', 'Matériel pédagogique pour les encadreurs', 'kit', 40, '2026-08-10 18:56:09');

-- --------------------------------------------------------

--
-- Structure de la table `organisations_paysannes`
--

DROP TABLE IF EXISTS `organisations_paysannes`;
CREATE TABLE IF NOT EXISTS `organisations_paysannes` (
  `id_organisation` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `groupement` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secteur` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_organisation`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `organisations_paysannes`
--

INSERT INTO `organisations_paysannes` (`id_organisation`, `nom`, `groupement`, `secteur`, `date_creation`) VALUES
(1, 'OP Bayoro Solidarité', 'Bayoro', 'Sud Lukuga', '2026-08-10 18:56:09'),
(2, 'OP Femmes Unies de Lwizi', 'Bayoro', 'Sud Lukuga', '2026-08-10 18:56:09');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('administrateur','superviseur','agent_terrain','gestionnaire') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'agent_terrain',
  `telephone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_centre` int DEFAULT NULL COMMENT 'Centre de rattachement',
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_utilisateur_centre` (`id_centre`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `email`, `mot_de_passe`, `role`, `telephone`, `id_centre`, `actif`, `date_creation`) VALUES
(2, 'Roland', 'roland@gmail.com', '12345678', 'superviseur', NULL, NULL, 1, '2026-08-10 21:21:54'),
(3, 'christian', 'chris@gmail.com', '12345678', 'gestionnaire', NULL, 2, 1, '2026-08-10 21:54:35'),
(4, 'consolatrice', 'conso@gmail.com', '12345678', 'agent_terrain', NULL, 3, 1, '2026-08-10 21:55:58'),
(5, 'PAM', 'pam@gmail.com', '12345678', 'gestionnaire', NULL, 3, 1, '2026-08-10 21:57:27'),
(6, 'Admin', 'admin@gmail.com', '12345678', 'administrateur', NULL, NULL, 1, '2026-08-11 00:34:48');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `beneficiaires`
--
ALTER TABLE `beneficiaires`
  ADD CONSTRAINT `fk_beneficiaire_centre` FOREIGN KEY (`id_centre`) REFERENCES `centres` (`id_centre`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_beneficiaire_organisation` FOREIGN KEY (`id_organisation`) REFERENCES `organisations_paysannes` (`id_organisation`) ON DELETE SET NULL;

--
-- Contraintes pour la table `distributions`
--
ALTER TABLE `distributions`
  ADD CONSTRAINT `fk_distribution_agent` FOREIGN KEY (`id_agent`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_distribution_beneficiaire` FOREIGN KEY (`id_beneficiaire`) REFERENCES `beneficiaires` (`id_beneficiaire`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_distribution_centre` FOREIGN KEY (`id_centre`) REFERENCES `centres` (`id_centre`) ON DELETE RESTRICT;

--
-- Contraintes pour la table `distribution_kits`
--
ALTER TABLE `distribution_kits`
  ADD CONSTRAINT `fk_dk_distribution` FOREIGN KEY (`id_distribution`) REFERENCES `distributions` (`id_distribution`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_dk_kit` FOREIGN KEY (`id_kit`) REFERENCES `kits` (`id_kit`) ON DELETE RESTRICT;

--
-- Contraintes pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD CONSTRAINT `fk_utilisateur_centre` FOREIGN KEY (`id_centre`) REFERENCES `centres` (`id_centre`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
