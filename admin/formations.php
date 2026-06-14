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
        $stmt = $pdo->prepare("UPDATE formations SET est_actif = NOT est_actif WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        header('Location: formations.php');
        exit;
    }
}

// Récupérer toutes les formations
$formations = $pdo->query("SELECT * FROM formations ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Formations - Faith Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include 'header.php'; ?>
    
    <main class="flex-grow-1 py-5 bg-light">
        <div class="container">
            <h1 class="fw-bold text-primary mb-5">Gérer les Formations</h1>
            
            <div class="row g-4">
                <?php foreach ($formations as $f): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill"><?= htmlspecialchars($f['niveau']) ?></span>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="action" value="toggle_active">
                                        <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                        <button type="submit" class="btn btn-sm <?= $f['est_actif'] ? 'btn-outline-success' : 'btn-outline-danger' ?>">
                                            <i class="fas fa-<?= $f['est_actif'] ? 'eye' : 'eye-slash' ?>"></i>
                                        </button>
                                    </form>
                                </div>
                                <h4 class="fw-bold mb-3"><?= htmlspecialchars($f['titre']) ?></h4>
                                <p class="text-muted mb-3 flex-grow-1"><?= mb_strimwidth($f['description'], 0, 100, '...') ?></p>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <small class="text-muted"><i class="fas fa-clock me-1"></i> <?= htmlspecialchars($f['duree']) ?></small>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted"><i class="fas fa-users me-1"></i> <?= $f['places_disponibles'] ?> places</small>
                                    </div>
                                </div>
                                <div class="h3 fw-bold text-primary mb-3"><?= number_format($f['prix'], 0, ',', ' ') ?> <small class="fs-6 fw-normal">FCFA</small></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($formations)): ?>
                    <div class="col-12 text-center text-muted py-5">
                        <i class="fas fa-book fa-3x mb-3"></i>
                        <p>Aucune formation pour le moment.</p>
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