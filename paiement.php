<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Traitement du formulaire de commande
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        // Générer une référence de commande
        $reference = 'FF' . strtoupper(substr(md5(uniqid()), 0, 8));
        
        // Insérer la commande
        $stmt = $pdo->prepare("INSERT INTO commandes (reference, client_nom, client_email, client_telephone, client_adresse, total, mode_paiement) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        // Récupérer le total depuis le panier (JS stocké dans localStorage, on pourrait améliorer ça, mais pour l'instant...)
        // Note: Dans un vrai projet, il faudrait récupérer le total côté serveur pour plus de sécurité
        $total = 0;
        if (isset($_POST['panier_total'])) {
            $total = (float)$_POST['panier_total'];
        }
        
        $stmt->execute([
            $reference,
            $_POST['nom'],
            $_POST['email'],
            $_POST['telephone'],
            $_POST['adresse'],
            $total,
            $_POST['paiement']
        ]);
        
        $commande_id = $pdo->lastInsertId();
        
        // Rediriger vers la page de confirmation
        header('Location: confirmation.php?ref=' . $reference);
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Erreur lors de la validation de la commande : " . $e->getMessage();
    }
}
?>

<section class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">Passer la Commande</h1>
        <p class="lead opacity-75">Finalisez votre commande en quelques étapes simples</p>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5">
            <!-- Récapitulatif du panier -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 pb-3 border-bottom">Récapitulatif du Panier</h4>
                        <div id="recap-panier">
                            <!-- Injecté par JS -->
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire de paiement -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 p-md-5">
                    <h3 class="fw-bold mb-5 text-primary">Informations Client</h3>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form id="form-paiement" action="paiement.php" method="POST">
                        <div class="row g-3 mb-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Nom complet</label>
                                <input type="text" name="nom" class="form-control rounded-pill px-4" placeholder="Ex: Jean Dupont" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Adresse Email</label>
                                <input type="email" name="email" class="form-control rounded-pill px-4" placeholder="jean@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Téléphone (Mobile Money)</label>
                                <input type="text" name="telephone" class="form-control rounded-pill px-4" placeholder="+229 97 00 00 00" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Adresse de livraison</label>
                                <textarea name="adresse" class="form-control rounded-4 px-4 py-3" rows="4" placeholder="Votre adresse complète" required></textarea>
                            </div>
                        </div>
                        
                        <h4 class="fw-bold mb-4 pt-4 border-top">Mode de Paiement</h4>
                        <div class="mb-4">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="paiement" id="mobile" value="mobile" checked>
                                <label class="form-check-label fw-bold" for="mobile">
                                    <i class="fas fa-mobile-alt text-warning me-2 fa-lg"></i>Paiement Mobile Money
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paiement" id="livraison" value="livraison">
                                <label class="form-check-label fw-bold" for="livraison">
                                    <i class="fas fa-hand-holding-usd text-primary me-2 fa-lg"></i>Paiement à la livraison
                                </label>
                            </div>
                        </div>
                        
                        <input type="hidden" name="panier_total" id="panier_total_input">
                        
                        <button type="submit" class="btn btn-warning btn-lg w-100 rounded-pill shadow-lg">
                            <i class="fas fa-check-circle me-2"></i>Confirmer ma Commande
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function afficherRecap() {
        const panier = JSON.parse(localStorage.getItem('ff_panier') || '[]');
        const container = document.getElementById('recap-panier');
        const totalInput = document.getElementById('panier_total_input');
        
        if (panier.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-shopping-basket fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Votre panier est vide.</p>
                    <a href="boutique.php" class="btn btn-outline-primary rounded-pill">Aller à la boutique</a>
                </div>
            `;
            totalInput.value = 0;
            return;
        }
        
        let html = '<div class="list-group mb-4">';
        let total = 0;
        
        panier.forEach(item => {
            const sousTotal = item.prix * item.quantite;
            total += sousTotal;
            html += `
                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                    <div>
                        <h6 class="mb-0 fw-bold">${item.nom}</h6>
                        <small class="text-muted">Quantité: ${item.quantite}</small>
                    </div>
                    <span class="fw-bold text-primary">${sousTotal.toLocaleString()} FCFA</span>
                </div>
            `;
        });
        
        html += '</div>';
        html += `
            <div class="d-flex justify-content-between align-items-center border-top pt-3">
                <span class="h4 fw-bold">Total</span>
                <span class="h3 fw-bold text-warning">${total.toLocaleString()} FCFA</span>
            </div>
        `;
        
        container.innerHTML = html;
        totalInput.value = total;
    }
    
    afficherRecap();
</script>

<?php include 'includes/footer.php'; ?>