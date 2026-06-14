-- Base de données pour InfinityFree
-- Note: Sur InfinityFree, la base de données est souvent créée via leur panneau de contrôle 
-- et le nom est imposé (ex: if0_xxxxxx_faith_fashion). 
-- Ce script crée uniquement les tables.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Table des admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin par défaut (Mot de passe: faithfashion2025)
INSERT INTO `admins` (`email`, `mot_de_passe`) VALUES
('admin@faithfashion.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Table des formations
CREATE TABLE IF NOT EXISTS `formations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `duree` varchar(100) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `niveau` varchar(100) NOT NULL,
  `places_disponibles` int(11) DEFAULT 10,
  `est_actif` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `formations` (`titre`, `description`, `duree`, `prix`, `niveau`, `places_disponibles`) VALUES
('Stylisme & Modélisme', 'Formation complète pour devenir styliste professionnel.', '12 mois', 450000, 'Débutant', 10),
('Couture Haute', 'Perfectionnement en couture haute couture.', '6 mois', 300000, 'Intermédiaire', 8);

-- Table des produits
CREATE TABLE IF NOT EXISTS `produits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `prix_promo` decimal(10,2) DEFAULT NULL,
  `categorie` varchar(100) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `est_vedette` tinyint(1) DEFAULT 0,
  `est_actif` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `produits` (`nom`, `description`, `prix`, `categorie`, `est_vedette`) VALUES
('Robe de Soirée Royale', 'Robe longue sur-mesure.', 75000, 'Femme', 1),
('Costume Homme Moderne', 'Costume 3 pièces bleu nuit.', 95000, 'Homme', 1);

-- Table des commandes
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reference` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'produit',
  `id_item` int(11) NOT NULL DEFAULT 0,
  `nom_client` varchar(100) NOT NULL,
  `email_client` varchar(100) NOT NULL,
  `telephone_client` varchar(50) NOT NULL,
  `adresse_livraison` text,
  `taille` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `statut` varchar(50) DEFAULT 'en_attente',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reference` (`reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des candidatures
CREATE TABLE IF NOT EXISTS `candidatures` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom_complet` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telephone` varchar(50) NOT NULL,
  `ville` varchar(50) NOT NULL,
  `niveau_diplome` varchar(100) NOT NULL,
  `motivation` text NOT NULL,
  `lien_portfolio` varchar(255) DEFAULT NULL,
  `statut` varchar(50) DEFAULT 'nouvelle',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des messages
CREATE TABLE IF NOT EXISTS `messages_contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `sujet` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `lu` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
