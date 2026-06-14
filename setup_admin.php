<?php
require_once 'includes/db.php';

// Vérifier si l'admin existe déjà
$check = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
$check->execute(['admin@faithfashion.com']);
$exists = $check->fetch();

$hash = password_hash('faithfashion2025', PASSWORD_DEFAULT);

if ($exists) {
    // Mettre à jour le mot de passe
    $stmt = $pdo->prepare("UPDATE admins SET mot_de_passe = ? WHERE email = ?");
    $stmt->execute([$hash, 'admin@faithfashion.com']);
    echo 'Mot de passe admin mis à jour avec succès.<br>';
} else {
    // Insérer un nouvel admin
    $stmt = $pdo->prepare("INSERT INTO admins (nom, email, mot_de_passe) VALUES (?, ?, ?)");
    $stmt->execute(['Administrateur', 'admin@faithfashion.com', $hash]);
    echo 'Compte admin créé avec succès.<br>';
}

echo 'Identifiants de connexion :<br>';
echo 'Email : admin@faithfashion.com<br>';
echo 'Mot de passe : faithfashion2025<br>';
?>