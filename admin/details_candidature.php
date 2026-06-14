<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
redirigerSiNonConnecte();

if (!isset($_GET['id'])) {
    header('Location: candidatures.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM candidatures WHERE id = ?");
$stmt->execute([$_GET['id']]);
$candidature = $stmt->fetch();

if (!$candidature) {
    header('Location: candidatures.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails Candidature - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container py-5">
        <a href="candidatures.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Retour aux candidatures</a>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Candidature de <?= htmlspecialchars($candidature['nom_complet']) ?></h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6"><strong>Email:</strong> <?= htmlspecialchars($candidature['email']) ?></div>
                    <div class="col-md-6"><strong>Téléphone:</strong> <?= htmlspecialchars($candidature['telephone']) ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"><strong>Ville:</strong> <?= htmlspecialchars($candidature['ville']) ?></div>
                    <div class="col-md-6"><strong>Diplôme:</strong> <?= htmlspecialchars($candidature['niveau_diplome']) ?></div>
                </div>
                <div class="mb-3">
                    <strong>Motivation:</strong><br>
                    <p class="bg-light p-3 border rounded"><?= nl2br(htmlspecialchars($candidature['motivation'])) ?></p>
                </div>
                <?php if ($candidature['lien_portfolio']): ?>
                <div class="mb-3"><strong>Portfolio:</strong> <a href="<?= htmlspecialchars($candidature['lien_portfolio']) ?>" target="_blank">Voir le portfolio</a></div>
                <?php endif; ?>
                <div class="mb-3"><strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($candidature['created_at'])) ?></div>
            </div>
        </div>
    </div>
</body>
</html>