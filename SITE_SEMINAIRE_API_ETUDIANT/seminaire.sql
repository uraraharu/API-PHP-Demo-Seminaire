-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : sam. 14 mars 2026 à 09:52
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `seminaire`
--

-- --------------------------------------------------------

--
-- Structure de la table `conference`
--

DROP TABLE IF EXISTS `conference`;
CREATE TABLE IF NOT EXISTS `conference` (
  `idConf` int NOT NULL,
  `salle` varchar(50) NOT NULL,
  `nbPlaces` int DEFAULT NULL,
  `participants` varchar(50) DEFAULT NULL,
  `creneau` time DEFAULT NULL,
  `description` varchar(50) NOT NULL,
  `idSeminaire` int DEFAULT NULL,
  `ref_intervenant` int DEFAULT NULL,
  PRIMARY KEY (`idConf`),
  KEY `fk_conf_seminaire` (`idSeminaire`),
  KEY `fk_conf_intervenant` (`ref_intervenant`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `conference`
--

INSERT INTO `conference` (`idConf`, `salle`, `nbPlaces`, `participants`, `creneau`, `description`, `idSeminaire`, `ref_intervenant`) VALUES
(0, 'Salletest', 40, 'Alice Martin', '11:00:00', 'description test', 1, 0),
(1, 'Amphi A', 100, 'Jean Dupont', '09:00:00', 'description test', 1, 1),
(2, 'Salle B', 50, 'Alice Martin', '11:00:00', 'description test', 2, 2),
(3, 'Auditorium', 200, 'Paul Martin', '14:00:00', 'Cyber-Sécurité', 2, 3),
(4, 'Salle C', 30, 'Sophie Bernard', '10:30:00', 'UX Design', 1, 4),
(5, 'Salle Jupiter', 150, 'Tout public', '16:00:00', 'Introduction au Big Data', 1, 2),
(6, 'Salle Turing', 50, 'Développeurs', '09:00:00', 'Architecture Microservices', 1, 1),
(7, 'Amphi B', 120, 'Etudiants', '10:00:00', 'L\'avenir du Cloud Computing', 2, 2),
(8, 'Labo 3', 25, 'Data Scientists', '11:00:00', 'Python pour la Data', 1, 3),
(9, 'Salle Ada', 40, 'Designers', '14:00:00', 'Accessibilité Web', 2, 4),
(10, 'Hall Principal', 200, 'Tout public', '09:30:00', 'Keynote d\'ouverture', 1, 0),
(11, 'Salle B02', 30, 'Juniors', '15:30:00', 'Réussir son entretien tech', 2, 1),
(12, 'Salle Reseau', 45, 'Admins Sys', '16:00:00', 'Sécurité des réseaux', 1, 2),
(13, 'Amphi A', 100, 'Chefs de projet', '13:00:00', 'Méthodes Agiles en 2025', 2, 3),
(14, 'Salle Steve Jobs', 60, 'Entrepreneurs', '17:00:00', 'Pitcher sa start-up', 1, 4),
(15, 'Salle Wozniak', 35, 'Tech Leads', '11:30:00', 'Clean Code et Qualité', 2, 2);

-- --------------------------------------------------------

--
-- Structure de la table `creneau`
--

DROP TABLE IF EXISTS `creneau`;
CREATE TABLE IF NOT EXISTS `creneau` (
  `id` int NOT NULL,
  `heure` time NOT NULL,
  `id_1` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_1` (`id_1`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `creneau`
--

INSERT INTO `creneau` (`id`, `heure`, `id_1`) VALUES
(1, '09:00:00', 1),
(2, '11:00:00', 2);

-- --------------------------------------------------------

--
-- Structure de la table `intervenant`
--

DROP TABLE IF EXISTS `intervenant`;
CREATE TABLE IF NOT EXISTS `intervenant` (
  `id` int NOT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `intervenant`
--

INSERT INTO `intervenant` (`id`, `nom`, `prenom`) VALUES
(0, 'Dalton', 'Agnès'),
(1, 'Durand', 'Claire'),
(2, 'Nguyen', 'Thomas'),
(3, 'Martin', 'Paul'),
(4, 'Bernard', 'Sophie');

-- --------------------------------------------------------

--
-- Structure de la table `participants`
--

DROP TABLE IF EXISTS `participants`;
CREATE TABLE IF NOT EXISTS `participants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `mdp` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `Ville` varchar(50) DEFAULT NULL,
  `profession` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `participants`
--

INSERT INTO `participants` (`id`, `nom`, `prenom`, `email`, `mdp`, `Ville`, `profession`) VALUES
(1, 'Martin', 'Alice', 'alice.martin@email.com', 'azerty123', 'Paris', 'Ingénieure'),
(2, 'Dupont', 'Jean', 'jean.dupont@email.com', 'password456', 'Lyon', 'Chercheur'),
(3, 'Lopez', 'Sara', 'sara.lopez@email.com', 'sara789', 'Marseille', 'Professeure'),
(4, 'Lemot', 'depassest', '123456@email.com', '$2y$10$dxE1aEmcZDa2J7Ei1SL3aOMN9Y.ddilBXK0L0pPVV1ikgrD0U.nOe', 'Paris', 'Ingenieur'),
(5, 'Doucet', 'Yann', 'doucet123456@mdp.com', '$2y$10$I/Go9XfnXbcZlWun9LE7CefuhqxoEdS7EZ4GON/FZoOhpCCx5o85O', 'Limoges', 'Etudiant');

-- --------------------------------------------------------

--
-- Structure de la table `participer`
--

DROP TABLE IF EXISTS `participer`;
CREATE TABLE IF NOT EXISTS `participer` (
  `idConf` int NOT NULL,
  `id` int NOT NULL,
  PRIMARY KEY (`idConf`,`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `participer`
--

INSERT INTO `participer` (`idConf`, `id`) VALUES
(7, 4);

-- --------------------------------------------------------

--
-- Structure de la table `seminaire`
--

DROP TABLE IF EXISTS `seminaire`;
CREATE TABLE IF NOT EXISTS `seminaire` (
  `id` int NOT NULL,
  `intitule` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `seminaire`
--

INSERT INTO `seminaire` (`id`, `intitule`) VALUES
(1, 'Séminaire 1'),
(2, 'Séminaire 2');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `conference`
--
ALTER TABLE `conference`
  ADD CONSTRAINT `fk_conf_intervenant` FOREIGN KEY (`ref_intervenant`) REFERENCES `intervenant` (`id`),
  ADD CONSTRAINT `fk_conf_seminaire` FOREIGN KEY (`idSeminaire`) REFERENCES `seminaire` (`id`);

--
-- Contraintes pour la table `creneau`
--
ALTER TABLE `creneau`
  ADD CONSTRAINT `creneau_ibfk_1` FOREIGN KEY (`id`) REFERENCES `seminaire` (`id`);

--
-- Contraintes pour la table `participer`
--
ALTER TABLE `participer`
  ADD CONSTRAINT `participer_ibfk_1` FOREIGN KEY (`idConf`) REFERENCES `conference` (`idConf`),
  ADD CONSTRAINT `participer_ibfk_2` FOREIGN KEY (`id`) REFERENCES `participants` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
