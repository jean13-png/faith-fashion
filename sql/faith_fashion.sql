CREATE DATABASE IF NOT EXISTS faith_fashion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE faith_fashion;

-- Table formations
CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    duree VARCHAR(100),
    prix DECIMAL(10,2) DEFAULT 0,
    niveau VARCHAR(100),
    image VARCHAR(255),
    places_disponibles INT DEFAULT 20,
    est_actif TINYINT(1) DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table produits (boutique)
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    prix_promo DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    categorie VARCHAR(100),
    image VARCHAR(255),
    est_vedette TINYINT(1) DEFAULT 0,
    est_actif TINYINT(1) DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table commandes
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(20) UNIQUE NOT NULL,
    client_nom VARCHAR(150) NOT NULL,
    client_email VARCHAR(200) NOT NULL,
    client_telephone VARCHAR(30) NOT NULL,
    client_adresse TEXT,
    total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente','confirmee','livree','annulee') DEFAULT 'en_attente',
    mode_paiement VARCHAR(100),
    notes TEXT,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table détails commandes
CREATE TABLE commande_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    produit_id INT,
    formation_id INT,
    type_article ENUM('produit','formation') NOT NULL,
    quantite INT DEFAULT 1,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE
);

-- Table candidatures (recrutement)
CREATE TABLE candidatures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    email VARCHAR(200) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    diplome VARCHAR(200),
    message TEXT,
    cv_fichier VARCHAR(255),
    statut ENUM('nouvelle','en_cours','acceptee','rejetee') DEFAULT 'nouvelle',
    date_soumission DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table messages contact
CREATE TABLE messages_contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    email VARCHAR(200) NOT NULL,
    sujet VARCHAR(255),
    message TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table admins
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    email VARCHAR(200) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Admin par défaut : admin / faithfashion2025
INSERT INTO admins (nom, email, mot_de_passe)
VALUES ('Administrateur', 'admin@faithfashion.com', '$2y$10$YourHashedPasswordHere');

-- Données de démonstration : formations
INSERT INTO formations (titre, description, duree, prix, niveau, image, places_disponibles) VALUES
('Stylisme & Modélisme', 'Maîtrisez les bases du stylisme, de la prise de mesures à la création de patrons professionnels.', '6 mois', 150000, 'Débutant', 'formations/stylisme.jpg', 15),
('Couture Professionnelle', 'Techniques avancées de couture, finitions et confection de collections complètes.', '4 mois', 120000, 'Intermédiaire', 'formations/couture.jpg', 12),
('Création de Collections', 'Concevez et réalisez votre propre collection de mode, du concept au défilé.', '3 mois', 100000, 'Avancé', 'formations/collection.jpg', 10),
('Broderie & Ornementation', 'Techniques traditionnelles et modernes de broderie appliquées à la mode africaine.', '2 mois', 60000, 'Débutant', 'formations/broderie.jpg', 20);

-- Données de démonstration : produits boutique
INSERT INTO produits (nom, description, prix, prix_promo, stock, categorie, est_vedette) VALUES
('Kit de Couture Professionnel', 'Ensemble complet : ciseaux, dés à coudre, mètre ruban, épingles, fils assortis.', 25000, 20000, 30, 'Matériel', 1),
('Manuel de Modélisme', 'Guide complet des techniques de modélisme pour débutants et confirmés.', 15000, NULL, 50, 'Livres', 1),
('Ruban à Mesurer Professionnel', 'Ruban 150cm double face, indispensable pour tout styliste.', 3500, NULL, 100, 'Matériel', 0),
('Patron de Robe Africaine', 'Patron prêt-à-l emploi pour robe en pagne, tailles S à XL incluses.', 8000, 6500, 25, 'Patrons', 1);
