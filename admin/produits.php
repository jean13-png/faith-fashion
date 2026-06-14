<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
redirigerSiNonConnecte();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'toggle_active' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE produits SET est_actif = NOT est_actif WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        header('Location: produits.php');
        exit;
    }
}

// Récupérer tous les produits
$produits = $pdo->query("SELECT * FROM produits ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Produits - Faith Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include 'header.php'; ?>
    
    <main class="flex-grow-1 py-5 bg-light">
        <div class="container">
            <h1 class="fw-bold text-primary mb-5">Gérer les Produits</h1>
            
            <div class="row g-4">
                <?php foreach ($produits as $p): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4 text-center d-flex flex-column">
                                <h5 class="fw-bold mb-3"><?= htmlspecialchars($p['nom']) ?></h5>
                                <p class="text-muted mb-3 flex-grow-1"><?= mb_strimwidth($p['description'], 0, 80, '...') ?></p>
                                <div class="mb-3">
                                    <?php if ($p['prix_promo']): ?>
                                        <span class="text-muted text-decoration-line-through me-2 small"><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</span>
                                        <span class="h4 fw-bold text-primary mb-0"><?= number_format($p['prix_promo'], 0, ',', ' ') ?> FCFA</span>
                                    <?php else: ?>
                                        <span class="h4 fw-bold text-primary mb-0"><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</span>
                                    <?php endif; ?>
                                </div>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="toggle_active">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm w-100 <?= $p['est_actif'] ? 'btn-outline-success' : 'btn-outline-danger' ?>">
                                        <i class="fas fa-<?= $p['est_actif'] ? 'eye' : 'eye-slash' ?>"></i> <?= $p['est_actif'] ? 'Actif' : 'Inactif' ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($produits)): ?>
                    <div class="col-12 text-center text-muted py-5">
                        <i class="fas fa-box fa-3x mb-3"></i>
                        <p>Aucun produit pour le moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0 text-white-50 small">&copy; 2025 Faith Fashion. Tous droits réservés.</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>