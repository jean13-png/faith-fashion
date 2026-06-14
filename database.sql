CREATE DATABASE IF NOT EXISTS faith_fashion_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE faith_fashion_db;

-- Table des admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insérer un admin par défaut (mot de passe: faithfashion2025)
INSERT INTO admins (email, mot_de_passe) VALUES
('admin@faithfashion.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE email=email;

-- Table des formations
CREATE TABLE IF NOT EXISTS formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    duree VARCHAR(100) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    niveau VARCHAR(100) NOT NULL,
    places_disponibles INT DEFAULT 10,
    est_actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insérer des formations de test
INSERT INTO formations (titre, description, duree, prix, niveau, places_disponibles) VALUES
('Stylisme & Modélisme', 'Formation complète pour devenir styliste professionnel, de la conception à la réalisation.', '12 mois', 450000, 'Débutant', 10),
('Couture Haute', 'Perfectionnement en couture haute couture, finitions professionnelles.', '6 mois', 300000, 'Intermédiaire', 8),
('Modélisme Patronage', 'Apprentissage du patronage et de la modélisation de vêtements.', '8 mois', 350000, 'Tous niveaux', 12)
ON DUPLICATE KEY UPDATE titre=titre;

-- Table des produits / créations E-commerce
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    prix_promo DECIMAL(10, 2) NULL,
    categorie VARCHAR(100) NOT NULL,
    image_url VARCHAR(255),
    est_vedette TINYINT(1) DEFAULT 0,
    est_actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des commandes clients
CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(50) NOT NULL UNIQUE,
    type VARCHAR(50) NOT NULL DEFAULT 'produit',
    id_item INT NOT NULL,
    nom_client VARCHAR(100) NOT NULL,
    email_client VARCHAR(100) NOT NULL,
    telephone_client VARCHAR(50) NOT NULL,
    adresse_livraison TEXT,
    taille VARCHAR(50),
    notes TEXT,
    total DECIMAL(10, 2) NOT NULL,
    statut VARCHAR(50) DEFAULT 'en_attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des candidatures de recrutement
CREATE TABLE IF NOT EXISTS candidatures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(50) NOT NULL,
    ville VARCHAR(50) NOT NULL,
    niveau_diplome VARCHAR(100) NOT NULL,
    motivation TEXT NOT NULL,
    lien_portfolio VARCHAR(255),
    statut VARCHAR(50) DEFAULT 'nouvelle',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des messages de contact
CREATE TABLE IF NOT EXISTS messages_contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(50),
    sujet VARCHAR(255),
    message TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Données de test produits
INSERT INTO produits (nom, description, prix, categorie, est_vedette) VALUES
('Robe de Soirée Royale', 'Robe longue sur-mesure, tissu de haute qualité.', 75000, 'Femme', 1),
('Ensemble Costume Homme Moderne', 'Costume 3 pièces bleu nuit, coupe cintrée.', 95000, 'Homme', 1),
('Tunique Traditionnelle Revisitée', 'Mélange pagne tissé et lin, frais et élégant.', 45000, 'Mixte', 1),
('Veste Haute Couture Asymétrique', 'Création unique de notre atelier.', 120000, 'Haute Couture', 0)
ON DUPLICATE KEY UPDATE nom=nom;
