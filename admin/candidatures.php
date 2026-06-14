<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
redirigerSiNonConnecte();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status' && isset($_POST['id'], $_POST['statut'])) {
        $stmt = $pdo->prepare("UPDATE candidatures SET statut = ? WHERE id = ?");
        $stmt->execute([$_POST['statut'], $_POST['id']]);
        header('Location: candidatures.php');
        exit;
    }
}

// Récupérer toutes les candidatures
$candidatures = $pdo->query("SELECT * FROM candidatures ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Candidatures - Faith Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include 'header.php'; ?>
    
    <main class="flex-grow-1 py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <h1 class="fw-bold text-primary">Gérer les Candidatures</h1>
            </div>
            
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Ville</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($candidatures as $c): ?>
                                    <tr>
                                        <td><?= $c['id'] ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($c['nom_complet']) ?></td>
                                        <td><?= htmlspecialchars($c['email']) ?></td>
                                        <td><?= htmlspecialchars($c['telephone']) ?></td>
                                        <td><?= htmlspecialchars($c['ville']) ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                                <select name="statut" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="nouvelle" <?= $c['statut'] === 'nouvelle' ? 'selected' : '' ?>>Nouvelle</option>
                                                    <option value="en_cours" <?= $c['statut'] === 'en_cours' ? 'selected' : '' ?>>En cours</option>
                                                    <option value="acceptee" <?= $c['statut'] === 'acceptee' ? 'selected' : '' ?>>Acceptée</option>
                                                    <option value="refusee" <?= $c['statut'] === 'refusee' ? 'selected' : '' ?>>Refusée</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                                        <td>
                                            <a href="details_candidature.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> Voir
                                            </a>
                                        </td>
                                    </tr>
                                    
                                <?php endforeach; ?>
                                <?php if (empty($candidatures)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-5">
                                            <i class="fas fa-inbox fa-3x mb-3"></i>
                                            <p>Aucune candidature pour le moment.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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