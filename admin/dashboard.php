<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
session_start();
redirigerSiNonConnecte();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Faith Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Admin Header -->
    <header class="bg-primary text-white py-3 shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <h3 class="fw-bold mb-0">FAITH <span class="text-warning">FASHION</span></h3>
                <span class="ms-3 text-white-50 d-none d-md-inline">| Espace d'Administration</span>
            </div>
            <div class="d-flex align-items-center">
                <span class="me-3"><i class="fas fa-user-circle me-1"></i> Administrateur</span>
                <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i> Déconnexion</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow-1 py-5 bg-light">
        <div class="container">
            <h1 class="fw-bold mb-5 text-primary">Tableau de bord</h1>
            
            <!-- Stats Cards -->
            <div class="row g-4 mb-5">
                <?php
                // Récupérer les stats
                $stats = [
                    'candidatures' => $pdo->query("SELECT COUNT(*) FROM candidatures WHERE statut = 'nouvelle'")->fetchColumn(),
                    'commandes' => $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut = 'en_attente'")->fetchColumn(),
                    'messages' => $pdo->query("SELECT COUNT(*) FROM messages_contact WHERE lu = 0")->fetchColumn(),
                    'formations' => $pdo->query("SELECT COUNT(*) FROM formations WHERE est_actif = 1")->fetchColumn(),
                ];
                ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="fw-bold mb-1 text-muted">Nouvelles Candidatures</h5>
                                    <h1 class="fw-bold text-primary mb-0"><?= $stats['candidatures'] ?></h1>
                                </div>
                                <div class="bg-primary-subtle p-3 rounded-circle">
                                    <i class="fas fa-user-tie text-primary fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="fw-bold mb-1 text-muted">Commandes en Attente</h5>
                                    <h1 class="fw-bold text-warning mb-0"><?= $stats['commandes'] ?></h1>
                                </div>
                                <div class="bg-warning-subtle p-3 rounded-circle">
                                    <i class="fas fa-shopping-bag text-warning fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="fw-bold mb-1 text-muted">Messages Non Lus</h5>
                                    <h1 class="fw-bold text-danger mb-0"><?= $stats['messages'] ?></h1>
                                </div>
                                <div class="bg-danger-subtle p-3 rounded-circle">
                                    <i class="fas fa-envelope text-danger fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="fw-bold mb-1 text-muted">Formations Actives</h5>
                                    <h1 class="fw-bold text-success mb-0"><?= $stats['formations'] ?></h1>
                                </div>
                                <div class="bg-success-subtle p-3 rounded-circle">
                                    <i class="fas fa-graduation-cap text-success fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Actions Rapides</h4>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-primary w-100 rounded-pill py-3"><i class="fas fa-users me-2"></i> Gérer les Candidatures</a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-primary w-100 rounded-pill py-3"><i class="fas fa-box me-2"></i> Gérer les Commandes</a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-primary w-100 rounded-pill py-3"><i class="fas fa-book me-2"></i> Gérer les Formations</a>
                        </div>
                        <div class="col-md-3">
                            <a href="../index.php" class="btn btn-outline-secondary w-100 rounded-pill py-3"><i class="fas fa-home me-2"></i> Aller au Site</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0 text-white-50 small">&copy; 2025 Faith Fashion. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>