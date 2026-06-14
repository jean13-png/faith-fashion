<?php
require_once 'includes/db.php';

echo "<h1>Mise à jour de la base de données...</h1>";

$sql = file_get_contents(__DIR__ . '/database.sql');

// Split the SQL into separate statements (simplified)
$statements = explode(';', $sql);

foreach ($statements as $stmt) {
    $stmt = trim($stmt);
    if (empty($stmt)) continue;
    
    try {
        $pdo->exec($stmt);
        echo "<p style='color: green;'>✅ Requête exécutée avec succès.</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
    }
}

// Mettre à jour le mot de passe admin avec un vrai hash (password: faithfashion2025)
$adminEmail = 'admin@faithfashion.com';
$adminPass = password_hash('faithfashion2025', PASSWORD_DEFAULT);

$checkStmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
$checkStmt->execute([$adminEmail]);
if ($checkStmt->fetch()) {
    $updateStmt = $pdo->prepare("UPDATE admins SET mot_de_passe = ? WHERE email = ?");
    $updateStmt->execute([$adminPass, $adminEmail]);
    echo "<p style='color: blue;'>✅ Mot de passe admin mis à jour.</p>";
} else {
    $insertStmt = $pdo->prepare("INSERT INTO admins (email, mot_de_passe) VALUES (?, ?)");
    $insertStmt->execute([$adminEmail, $adminPass]);
    echo "<p style='color: blue;'>✅ Admin créé.</p>";
}

echo "<h2>Terminé !</h2>";
echo "<p><strong>Identifiants admin :</strong></p>";
echo "<ul><li>Email: admin@faithfashion.com</li><li>Mot de passe: faithfashion2025</li></ul>";
echo "<p><a href='admin/login.php'>Aller à la connexion admin →</a></p>";
?>