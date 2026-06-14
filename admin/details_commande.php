<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
redirigerSiNonConnecte();

if (!isset($_GET['id'])) {
    header('Location: commandes.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM commandes WHERE id = ?");
$stmt->execute([$_GET['id']]);
$commande = $stmt->fetch();

if (!$commande) {
    header('Location: commandes.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails Commande <?= htmlspecialchars($commande['reference']) ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container py-5">
        <a href="commandes.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Retour aux commandes</a>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Commande n°<?= htmlspecialchars($commande['reference']) ?></h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6"><strong>Nom:</strong> <?= htmlspecialchars($commande['nom_client']) ?></div>
                    <div class="col-md-6"><strong>Email:</strong> <?= htmlspecialchars($commande['email_client']) ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"><strong>Téléphone:</strong> <?= htmlspecialchars($commande['telephone_client']) ?></div>
                    <div class="col-md-6"><strong>Total:</strong> <?= number_format($commande['total'], 0, ',', ' ') ?> FCFA</div>
                </div>
                <div class="mb-3"><strong>Adresse:</strong><br> <?= nl2br(htmlspecialchars($commande['adresse_livraison'])) ?></div>
                <div class="mb-3"><strong>Statut:</strong> <?= ucfirst($commande['statut']) ?></div>
                <div class="mb-3"><strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($commande['created_at'])) ?></div>
            </div>
        </div>
    </div>
</body>
</html>