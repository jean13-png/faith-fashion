<?php
require_once 'includes/db.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO candidatures (nom_complet, email, telephone, ville, niveau_diplome, motivation) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nom'], 
        $_POST['email'], 
        $_POST['telephone'], 
        'Non renseigné', 
        $_POST['diplome'], 
        $_POST['message']
    ]);
    $success = "Candidature soumise avec succès ! Notre équipe vous contactera sous peu.";
}
?>

<section class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">Rejoignez l'Équipe</h1>
        <p class="lead opacity-75">Faith Fashion recrute des talents passionnés par la mode.</p>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 bg-primary text-white h-100">
                    <h3 class="fw-bold mb-4">Profils recherchés</h3>
                    <ul class="list-unstyled mb-5">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-check-circle text-warning me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Diplôme en Stylisme</h6>
                                <p class="small opacity-75">Ou modélisme, couture ou tout métier équivalent.</p>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-check-circle text-warning me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Passion & Créativité</h6>
                                <p class="small opacity-75">Désir d'apprendre davantage et d'innover.</p>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-check-circle text-warning me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Professionnalisme</h6>
                                <p class="small opacity-75">Sérieux, discipliné et ponctuel.</p>
                            </div>
                        </li>
                    </ul>

                    <h3 class="fw-bold mb-4">Ce que nous offrons</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-star text-warning me-3"></i>
                            <span class="small">Encadrement par des experts</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-star text-warning me-3"></i>
                            <span class="small">Participation à des collections réels</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-star text-warning me-3"></i>
                            <span class="small">Attestation de fin de stage</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 p-md-5">
                    <h2 class="fw-bold mb-4 text-dark text-center">Formulaire de Candidature</h2>
                    
                    <?php if (isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?= $success ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nom complet</label>
                            <input type="text" name="nom" class="form-control rounded-pill px-4 py-2" placeholder="Ex: Jean Dupont" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control rounded-pill px-4 py-2" placeholder="votre@email.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Téléphone</label>
                            <input type="text" name="telephone" class="form-control rounded-pill px-4 py-2" placeholder="+229 01 00 00 00" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Dernier diplôme obtenu</label>
                            <input type="text" name="diplome" class="form-control rounded-pill px-4 py-2" placeholder="Ex: CAP en Couture">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Votre message / Motivation</label>
                            <textarea name="message" class="form-control rounded-4 px-4 py-3" rows="5" placeholder="Dites-nous pourquoi vous voulez nous rejoindre..."></textarea>
                        </div>
                        <div class="col-md-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg shadow w-100">
                                <i class="fas fa-paper-plane me-2"></i> Envoyer ma candidature
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
