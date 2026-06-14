<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'includes/db.php';

echo "<h1>Réinitialisation complète de la base de données...</h1>";

// DROP TABLES (pour repartir à zéro)
$tables = ['commande_details', 'messages_contact', 'commandes', 'candidatures', 'produits', 'formations', 'admins', 'orders', 'products', 'student_inquiries', 'job_applications', 'orders', 'products'];
foreach ($tables as $table) {
    try {
        $pdo->exec("DROP TABLE IF EXISTS $table");
        echo "<p style='color:orange;'>✅ Table $table supprimée.</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>❌ Erreur suppression $table: " . $e->getMessage() . "</p>";
    }
}

// Créer les tables correctement avec toutes les colonnes
$sqlStatements = [
    "CREATE TABLE admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        mot_de_passe VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE formations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        duree VARCHAR(100) NOT NULL,
        prix DECIMAL(10,2) NOT NULL,
        niveau VARCHAR(100) NOT NULL,
        places_disponibles INT DEFAULT 10,
        est_actif TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE produits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        prix DECIMAL(10,2) NOT NULL,
        prix_promo DECIMAL(10,2) NULL,
        categorie VARCHAR(100) NOT NULL,
        image_url VARCHAR(255),
        est_vedette TINYINT(1) DEFAULT 0,
        est_actif TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE commandes (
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
        total DECIMAL(10,2) NOT NULL,
        statut VARCHAR(50) DEFAULT 'en_attente',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE candidatures (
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
    )",
    
    "CREATE TABLE messages_contact (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        telephone VARCHAR(50),
        sujet VARCHAR(255),
        message TEXT NOT NULL,
        lu TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($sqlStatements as $sql) {
    try {
        $pdo->exec($sql);
        echo "<p style='color:green;'>✅ Table créée avec succès !</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red;'>❌ Erreur : " . $e->getMessage() . "</p>";
    }
}

// Insérer les données de test
$adminPass = password_hash('faithfashion2025', PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO admins (email, mot_de_passe) VALUES (?, ?)")
    ->execute(['admin@faithfashion.com', $adminPass]);
echo "<p style='color:blue;'>✅ Admin créé !</p>";

$formations = [
    ['Stylisme & Modélisme', 'Formation complète pour devenir styliste professionnel.', '12 mois', 450000, 'Débutant', 10],
    ['Couture Haute', 'Perfectionnement en couture haute couture.', '6 mois', 300000, 'Intermédiaire', 8],
    ['Modélisme Patronage', 'Apprentissage du patronage et de la modélisation.', '8 mois', 350000, 'Tous niveaux', 12]
];
$stmtForm = $pdo->prepare("INSERT INTO formations (titre, description, duree, prix, niveau, places_disponibles) VALUES (?, ?, ?, ?, ?, ?)");
foreach ($formations as $f) {
    $stmtForm->execute($f);
}
echo "<p style='color:blue;'>✅ 3 formations ajoutées !</p>";

$produits = [
    ['Robe de Soirée Royale', 'Robe longue sur-mesure, tissu de haute qualité.', 75000, null, 'Femme', 1],
    ['Ensemble Costume Homme Moderne', 'Costume 3 pièces bleu nuit, coupe cintrée.', 95000, null, 'Homme', 1],
    ['Tunique Traditionnelle Revisitée', 'Mélange pagne tissé et lin, frais et élégant.', 45000, null, 'Mixte', 1],
    ['Veste Haute Couture Asymétrique', 'Création unique de notre atelier.', 120000, null, 'Haute Couture', 0]
];
$stmtProd = $pdo->prepare("INSERT INTO produits (nom, description, prix, prix_promo, categorie, est_vedette) VALUES (?, ?, ?, ?, ?, ?)");
foreach ($produits as $p) {
    $stmtProd->execute($p);
}
echo "<p style='color:blue;'>✅ 4 produits ajoutés !</p>";

echo "<h2>🎉 Terminé !</h2>";
echo "<p><strong>Identifiants admin :</strong></p>";
echo "<ul><li>Email: admin@faithfashion.com</li><li>Mot de passe: faithfashion2025</li></ul>";
echo "<p><a href='admin/login.php'>Se connecter à l'admin →</a></p>";
?>