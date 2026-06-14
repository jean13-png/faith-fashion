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
        $stmt = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
        $stmt->execute([$_POST['statut'], $_POST['id']]);
        header('Location: commandes.php');
        exit;
    }
}

// Récupérer toutes les commandes
$commandes = $pdo->query("SELECT * FROM commandes ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Commandes - Faith Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include 'header.php'; ?>
    
    <main class="flex-grow-1 py-5 bg-light">
        <div class="container">
            <h1 class="fw-bold text-primary mb-5">Gérer les Commandes</h1>
            
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Référence</th>
                                    <th>Client</th>
                                    <th>Type</th>
                                    <th>Total</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($commandes as $cmd): ?>
                                    <tr>
                                        <td class="fw-bold text-primary"><?= htmlspecialchars($cmd['reference']) ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($cmd['nom_client']) ?></strong><br>
                                            <small class="text-muted"><?= htmlspecialchars($cmd['email_client']) ?></small>
                                        </td>
                                        <td><?= ucfirst($cmd['type']) ?></td>
                                        <td class="fw-bold"><?= number_format($cmd['total'], 0, ',', ' ') ?> FCFA</td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="id" value="<?= $cmd['id'] ?>">
                                                <select name="statut" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="en_attente" <?= $cmd['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                                    <option value="en_cours" <?= $cmd['statut'] === 'en_cours' ? 'selected' : '' ?>>En cours</option>
                                                    <option value="livree" <?= $cmd['statut'] === 'livree' ? 'selected' : '' ?>>Livrée</option>
                                                    <option value="annulee" <?= $cmd['statut'] === 'annulee' ? 'selected' : '' ?>>Annulée</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($cmd['created_at'])) ?></td>
                                        <td>
                                            <a href="details_commande.php?id=<?= $cmd['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> Détails
                                            </a>
                                        </td>
                                    </tr>
                                    
                                    <!-- Modal détails commande (SUPPRIMÉ) -->
                                <?php endforeach; ?>
                                <?php if (empty($commandes)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-5">
                                            <i class="fas fa-shopping-bag fa-3x mb-3"></i>
                                            <p>Aucune commande pour le moment.</p>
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