<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
redirigerSiNonConnecte();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'toggle_lu' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE messages_contact SET lu = NOT lu WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        header('Location: messages.php');
        exit;
    }
    if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("DELETE FROM messages_contact WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        header('Location: messages.php');
        exit;
    }
}

// Récupérer tous les messages
$messages = $pdo->query("SELECT * FROM messages_contact ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Messages - Faith Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include 'header.php'; ?>
    
    <main class="flex-grow-1 py-5 bg-light">
        <div class="container">
            <h1 class="fw-bold text-primary mb-5">Gérer les Messages</h1>
            
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Sujet</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $msg): ?>
                                    <tr class="<?= $msg['lu'] ? '' : 'table-warning' ?>">
                                        <td><?= $msg['id'] ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($msg['nom']) ?></td>
                                        <td><?= htmlspecialchars($msg['email']) ?></td>
                                        <td><?= htmlspecialchars($msg['sujet'] ?: 'Pas de sujet') ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="toggle_lu">
                                                <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                                <button type="submit" class="btn btn-sm <?= $msg['lu'] ? 'btn-outline-secondary' : 'btn-outline-primary' ?>">
                                                    <i class="fas fa-<?= $msg['lu'] ? 'check-double' : 'envelope' ?>"></i> <?= $msg['lu'] ? 'Lu' : 'Non lu' ?>
                                                </button>
                                            </form>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($msg['created_at'])) ?></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-<?= $msg['id'] ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Modal détails message -->
                                    <div class="modal fade" id="modal-<?= $msg['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Message #<?= $msg['id'] ?> - <?= htmlspecialchars($msg['nom']) ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6"><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($msg['email']) ?>"><?= htmlspecialchars($msg['email']) ?></a></div>
                                                        <div class="col-md-6"><strong>Téléphone:</strong> <?= htmlspecialchars($msg['telephone'] ?: 'Non renseigné') ?></div>
                                                    </div>
                                                    <div class="mb-3"><strong>Sujet:</strong> <?= htmlspecialchars($msg['sujet'] ?: 'Pas de sujet') ?></div>
                                                    <div class="mb-3">
                                                        <strong>Message:</strong>
                                                        <p class="mt-1"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (empty($messages)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-5">
                                            <i class="fas fa-envelope fa-3x mb-3"></i>
                                            <p>Aucun message pour le moment.</p>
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