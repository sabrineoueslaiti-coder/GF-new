-- ============================================================
-- GestionFormations — Script de création de la base de données
-- Importer dans phpMyAdmin ou via : mysql -u root gestion_formations < database.sql
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Créer la base si elle n'existe pas
CREATE DATABASE IF NOT EXISTS `gestion_formations`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `gestion_formations`;

-- --------------------------------------------------------
-- Table : formations
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `formations` (
  `id`          int(11)        NOT NULL AUTO_INCREMENT,
  `titre`       varchar(150)   NOT NULL,
  `description` text           NOT NULL,
  `prix`        decimal(8,2)   NOT NULL DEFAULT 0.00,
  `duree`       varchar(30)    DEFAULT '20h',
  `niveau`      varchar(50)    DEFAULT 'Tous niveaux',
  `rythme`      varchar(50)    DEFAULT '4h / semaine',
  `mode`        varchar(50)    DEFAULT 'Présentiel ou en ligne',
  `competences`    text        DEFAULT NULL COMMENT 'JSON array',
  `apprentissages` text        DEFAULT NULL COMMENT 'JSON array',
  `created_at`  timestamp      NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Données initiales
INSERT INTO `formations` (`titre`, `description`, `prix`, `duree`, `niveau`, `rythme`, `mode`) VALUES
('Intelligence Artificielle',       'Maîtrisez le machine learning, les réseaux de neurones et le traitement du langage naturel.',  299.00, '40h', 'Intermédiaire', '4h / semaine', 'Présentiel ou en ligne'),
('Data Science avec Python',        'Analysez des données avec Python, Pandas, Matplotlib et Scikit-learn.',                        249.00, '35h', 'Débutant',       '4h / semaine', 'Présentiel ou en ligne'),
('Développement Web Full Stack',    'Créez des applications web complètes avec HTML, CSS, JavaScript, PHP et MySQL.',               199.00, '50h', 'Débutant',       '4h / semaine', 'Présentiel ou en ligne'),
('Cybersécurité & Ethical Hacking', 'Apprenez à sécuriser des systèmes, tester leur résistance et réaliser des audits.',            349.00, '45h', 'Avancé',         '4h / semaine', 'Présentiel ou en ligne');

-- --------------------------------------------------------
-- Table : inscriptions
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `inscriptions` (
  `id`               int(11)      NOT NULL AUTO_INCREMENT,
  `formation_id`     int(11)      NOT NULL,
  `nom`              varchar(80)  NOT NULL,
  `prenom`           varchar(80)  NOT NULL,
  `email`            varchar(150) NOT NULL,
  `telephone`        varchar(20)  DEFAULT NULL,
  `pays`             varchar(50)  DEFAULT NULL,
  `ville`            varchar(100) DEFAULT NULL,
  `mot_de_passe`     varchar(255) DEFAULT NULL,
  `statut_paiement`  enum('en_attente','payé','echec') DEFAULT 'en_attente',
  `methode_paiement` varchar(20)  DEFAULT NULL,
  `date_paiement`    datetime     DEFAULT NULL,
  `date_inscription` datetime     NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `formation_id` (`formation_id`),
  CONSTRAINT `inscriptions_ibfk_1`
    FOREIGN KEY (`formation_id`) REFERENCES `formations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
