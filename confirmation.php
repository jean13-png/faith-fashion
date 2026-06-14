<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

$type_commande = $_POST['type_commande'] ?? $_GET['type'] ?? 'produit';
$ref = $_GET['ref'] ?? $_POST['ref'] ?? 'FF' . strtoupper(substr(md5(uniqid()), 0, 8));
$nom = $_POST['nom'] ?? 'Client';
$image_modele = $_POST['image_modele'] ?? '';
?>

<section class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">Commande Confirmée !</h1>
        <p class="lead opacity-75">Merci pour votre confiance, <?= htmlspecialchars($nom) ?>.</p>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mx-auto" style="max-width: 700px;">
            <div class="card-body p-5 text-center">
                <div class="mb-4">
                    <i class="fas fa-check-circle text-success fa-5x"></i>
                </div>
                <h2 class="fw-bold mb-3 text-primary">Votre commande a été enregistrée !</h2>
                
                <div class="bg-primary-subtle rounded-3 p-4 mb-4">
                    <p class="text-muted mb-1">Référence de votre commande</p>
                    <h3 class="fw-bold text-primary mb-0"><?= htmlspecialchars($ref) ?></h3>
                </div>
                
                <?php if ($type_commande === 'modele' && !empty($image_modele)) { ?>
                    <div class="mb-4">
                        <p class="text-muted mb-2">Modèle sélectionné</p>
                        <img src="<?= htmlspecialchars($image_modele) ?>" alt="Modèle commandé" class="img-fluid rounded-3 shadow" style="max-height: 300px;">
                    </div>
                <?php } ?>
                
                <p class="text-muted mb-4">
                    Notre équipe vous contactera sous 24h au numéro que vous avez fourni pour finaliser les détails de votre commande.
                </p>
                
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="index.php" class="btn btn-primary rounded-pill px-5">
                        <i class="fas fa-home me-2"></i> Retour à l'accueil
                    </a>
                    <a href="boutique.php" class="btn btn-outline-primary rounded-pill px-5">
                        <i class="fas fa-shopping-bag me-2"></i> Continuer mes achats
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    localStorage.removeItem('ff_panier');
    if (typeof mettreAJourBadgePanier === 'function') {
        mettreAJourBadgePanier();
    }
</script>

<?php include 'includes/footer.php'; ?>