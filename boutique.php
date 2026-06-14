<?php 
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Get model images
$modelsFemme = getImagesFromFolder(__DIR__ . '/assets/images/modeles_femme', 'assets/images/modeles_femme');
$modelsHomme = getImagesFromFolder(__DIR__ . '/assets/images/modeles_hommes', 'assets/images/modeles_hommes');
$modelsEnfant = getImagesFromFolder(__DIR__ . '/assets/images/modele_enfant', 'assets/images/modele_enfant');

// Get category parameter
$activeCategorie = isset($_GET['categorie']) ? $_GET['categorie'] : 'tous';

// Prepare display images
$displayImages = [];
if ($activeCategorie === 'femme') {
    $displayImages = $modelsFemme;
} elseif ($activeCategorie === 'homme') {
    $displayImages = $modelsHomme;
} elseif ($activeCategorie === 'enfant') {
    $displayImages = $modelsEnfant;
} else {
    $displayImages = array_merge($modelsFemme, $modelsHomme, $modelsEnfant);
    shuffle($displayImages);
}
?>

<section class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">Boutique Faith Fashion</h1>
        <p class="lead opacity-75">Découvrez nos modèles exclusifs.</p>
    </div>
</section>

<!-- Categories -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="boutique.php?categorie=tous" class="btn <?= $activeCategorie === 'tous' ? 'btn-primary' : 'btn-outline-primary' ?> rounded-pill">
                <i class="fas fa-th-large me-1"></i> Tous
            </a>
            <a href="boutique.php?categorie=femme" class="btn <?= $activeCategorie === 'femme' ? 'btn-warning text-white' : 'btn-outline-primary' ?> rounded-pill">
                <i class="fas fa-female me-1"></i> Modèles Femme
            </a>
            <a href="boutique.php?categorie=homme" class="btn <?= $activeCategorie === 'homme' ? 'btn-warning text-white' : 'btn-outline-primary' ?> rounded-pill">
                <i class="fas fa-male me-1"></i> Modèles Homme
            </a>
            <a href="boutique.php?categorie=enfant" class="btn <?= $activeCategorie === 'enfant' ? 'btn-warning text-white' : 'btn-outline-primary' ?> rounded-pill">
                <i class="fas fa-child me-1"></i> Modèles Enfants
            </a>
        </div>
    </div>
</section>

<!-- Models Gallery -->
<section class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title mb-5">Nos Modèles</h2>
        <div class="row g-4">
            <?php 
            $modelCounter = 1;
            foreach ($displayImages as $img): 
                if (empty($img)) continue;
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden model-card">
                        <img src="<?= htmlspecialchars($img) ?>" alt="Modèle Faith Fashion" class="card-img-top" style="height: 300px; object-fit: cover; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#orderModal" data-bs-img="<?= htmlspecialchars($img) ?>" data-bs-index="<?= $modelCounter ?>">
                        <div class="card-body p-3 text-center">
                            <h6 class="fw-bold mb-2 text-primary">Modèle #<?= $modelCounter ?></h6>
                            <button class="btn btn-outline-primary w-100 rounded-pill btn-sm" data-bs-toggle="modal" data-bs-target="#orderModal" data-bs-img="<?= htmlspecialchars($img) ?>" data-bs-index="<?= $modelCounter ?>">
                                <i class="fas fa-plus-circle me-1"></i> Commander
                            </button>
                        </div>
                    </div>
                </div>
            <?php 
                $modelCounter++;
            endforeach; 
            ?>
        </div>
    </div>
</section>

<!-- Order Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="orderModalLabel"><i class="fas fa-shopping-bag me-2"></i> Commander Ce Modèle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="orderForm" action="confirmation.php" method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5 mb-3 mb-md-0">
                            <img id="orderModalImg" src="" class="img-fluid rounded-3 shadow" alt="Modèle à commander">
                        </div>
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label for="nom" class="form-label fw-bold">Nom complet <span class="text-danger">*</span></label>
                                <input type="text" name="nom" id="nom" class="form-control rounded-pill" required placeholder="Votre nom complet">
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control rounded-pill" required placeholder="votre@email.com">
                                </div>
                                <div class="col-md-6">
                                    <label for="telephone" class="form-label fw-bold">Téléphone <span class="text-danger">*</span></label>
                                    <input type="tel" name="telephone" id="telephone" class="form-control rounded-pill" required placeholder="+229 90 00 00 00">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="taille" class="form-label fw-bold">Taille souhaitée <span class="text-danger">*</span></label>
                                <select class="form-select rounded-pill" name="taille" id="taille" required>
                                    <option value="">Sélectionnez une taille</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                    <option value="XXL">XXL</option>
                                    <option value="Personnalisée">Personnalisée (préciser dans les notes)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="notes" class="form-label fw-bold">Notes & Instructions supplémentaires</label>
                                <textarea class="form-control rounded-3" name="notes" id="notes" rows="4" placeholder="Couleur préférée, modifications souhaitées, etc."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <input type="hidden" name="type_commande" value="modele">
                    <input type="hidden" name="image_modele" id="imageModeleInput">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5">
                        <i class="fas fa-paper-plane me-2"></i> Confirmer la Commande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const orderModal = document.getElementById('orderModal');
    if (orderModal) {
        orderModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            const imgSrc = button.getAttribute('data-bs-img');
            document.getElementById('orderModalImg').src = imgSrc;
            document.getElementById('imageModeleInput').value = imgSrc;
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
