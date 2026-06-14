<?php 
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Get model images
$modelsFemme = getImagesFromFolder(__DIR__ . '/assets/images/modeles_femme', 'assets/images/modeles_femme');
$modelsHomme = getImagesFromFolder(__DIR__ . '/assets/images/modeles_hommes', 'assets/images/modeles_hommes');
$modelsEnfant = getImagesFromFolder(__DIR__ . '/assets/images/modele_enfant', 'assets/images/modele_enfant');
$allModels = array_merge($modelsFemme, $modelsHomme, $modelsEnfant);
shuffle($allModels);

// Fetch formations vedettes
$stmt = $pdo->query("SELECT * FROM formations WHERE est_actif = 1 ORDER BY places_disponibles DESC LIMIT 3");
$formations = $stmt->fetchAll();

// Fetch produits vedettes
$stmt = $pdo->query("SELECT * FROM produits WHERE est_vedette = 1 AND est_actif = 1 LIMIT 4");
$produits = $stmt->fetchAll();

// Get a random model for the modal
$randomModel = !empty($allModels) ? $allModels[array_rand($allModels)] : null;
?>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-warning text-white mb-3 px-3 py-2 rounded-pill fw-bold">L'ÉCOLE DE RÉFÉRENCE AU BÉNIN</span>
                <h1 class="display-4 fw-bold mb-3">Devenez un Styliste Professionnel <span class="text-warning">Diplômé</span></h1>
                <p class="lead mb-5 opacity-90">Faith Fashion forme les créateurs de demain. Transformez votre passion en métier avec nos formations certifiantes à Cotonou et Calavi.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="formations.php" class="btn btn-warning btn-lg shadow">Découvrir nos formations</a>
                    <a href="recrutement.php" class="btn btn-outline-light btn-lg">Nous rejoindre</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="position-relative">
                    <img src="assets/images/affiche.jpg" alt="Faith Fashion" class="img-fluid rounded-4 shadow-lg border border-4 border-white">
                    <div class="position-absolute bottom-0 start-0 bg-white p-3 m-3 rounded-3 shadow text-dark">
                        <p class="fw-bold mb-0 text-primary">+200 Diplômés</p>
                        <small class="text-muted">Formés avec succès</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Section (Animated Counters) -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="mb-2"><i class="fas fa-user-graduate fa-2x text-primary"></i></div>
                <h3 class="fw-bold mb-0">
                    <span class="counter" data-target="250">0</span>+
                </h3>
                <p class="text-muted small">Apprenants formés</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="mb-2"><i class="fas fa-trophy fa-2x text-primary"></i></div>
                <h3 class="fw-bold mb-0">
                    <span class="counter" data-target="50">0</span>+
                </h3>
                <p class="text-muted small">Récompenses & mentions</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="mb-2"><i class="fas fa-map-marker-alt fa-2x text-primary"></i></div>
                <h3 class="fw-bold mb-0">
                    <span class="counter" data-target="2">0</span>
                </h3>
                <p class="text-muted small">Campus (Cotonou & Calavi)</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="mb-2"><i class="fas fa-smile fa-2x text-primary"></i></div>
                <h3 class="fw-bold mb-0">
                    <span class="counter" data-target="95">0</span>%
                </h3>
                <p class="text-muted small">Satisfaction</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title text-center">Pourquoi choisir Faith Fashion ?</h2>
                <p class="text-muted">Une école moderne pour des résultats concrets.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 border-0 shadow-sm text-center">
                    <div class="mb-4">
                        <i class="fas fa-graduation-cap fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Formation Pratique</h4>
                    <p class="text-muted">Apprenez par la pratique avec des projets réels et un encadrement personnalisé par des experts.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 border-0 shadow-sm text-center">
                    <div class="mb-4">
                        <i class="fas fa-certificate fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Diplôme Reconnu</h4>
                    <p class="text-muted">Obtenez un diplôme qui ouvre les portes du marché de l'emploi et de l'entrepreneuriat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 border-0 shadow-sm text-center">
                    <div class="mb-4">
                        <i class="fas fa-briefcase fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Insertion Garantie</h4>
                    <p class="text-muted">Nous accompagnons nos diplômés vers l'emploi ou la création de leur propre marque.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEW Section: Models with left text and right carousel -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <h2 class="section-title">Nos Créations & Modèles</h2>
                <p class="text-muted mb-4">Découvrez nos dernières collections et créations uniques, faîtes main avec passion par nos étudiants et formateurs.</p>
                <ul class="list-unstyled mb-4">
                    <li class="mb-3 d-flex align-items-center">
                        <div class="bg-primary-subtle p-2 rounded-circle me-3">
                            <i class="fas fa-check text-primary"></i>
                        </div>
                        <span>Modèles Femme & Homme</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <div class="bg-warning-subtle p-2 rounded-circle me-3">
                            <i class="fas fa-check text-warning"></i>
                        </div>
                        <span>Style Africain & Moderne</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <div class="bg-success-subtle p-2 rounded-circle me-3">
                            <i class="fas fa-check text-success"></i>
                        </div>
                        <span>Sur Mesure & Prêt-à-porter</span>
                    </li>
                </ul>
                <a href="boutique.php" class="btn btn-primary">Voir toute la collection</a>
            </div>
            <div class="col-lg-7">
                <div id="modelsCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-4 shadow-lg overflow-hidden">
                        <?php foreach ($allModels as $index => $model) { ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <img src="<?= $model ?>" class="d-block w-100" alt="Modèle Faith Fashion" style="height: 500px; object-fit: cover;">
                            </div>
                        <?php } ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#modelsCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#modelsCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Formations Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="section-title mb-0">Nos Formations Phares</h2>
                <p class="text-muted mt-2">Inscrivez-vous dès maintenant pour la prochaine rentrée.</p>
            </div>
            <a href="formations.php" class="btn btn-outline-primary d-none d-md-inline-block">
                <i class="fas fa-eye me-2"></i> Voir tout
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($formations as $f) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <img src="<?= getRandomImage(__DIR__ . '/assets/images/galeries', 'assets/images/galeries') ?>" class="card-img-top" alt="<?= $f['titre'] ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-3">
                                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill"><?= $f['niveau'] ?></span>
                            </div>
                            <h4 class="card-title fw-bold mb-3"><?= $f['titre'] ?></h4>
                            <p class="text-muted mb-3 flex-grow-1"><?= mb_strimwidth($f['description'], 0, 80, '...') ?></p>
                            <div class="d-flex align-items-center text-muted mb-3">
                                <i class="fas fa-clock me-2"></i> <?= $f['duree'] ?>
                            </div>
                            <div class="h3 fw-bold text-primary mb-4"><?= number_format($f['prix'], 0, ',', ' ') ?> <small class="fs-6 fw-normal">FCFA</small></div>
                            <a href="formations.php" class="btn btn-primary w-100 mt-auto">
                                <i class="fas fa-calendar-check me-2"></i> Détails & Inscription
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <?php if (!empty($allModels)) {
            $randomModelAd = $allModels[array_rand($allModels)];
        ?>
        <!-- Random Ad Banner -->
        <div class="mt-5 rounded-4 overflow-hidden shadow bg-primary text-white">
            <div class="row g-0">
                <div class="col-lg-6">
                    <?php if (!empty($allModels)) { ?>
                        <img src="<?= $randomModelAd ?>" alt="Modèle Faith Fashion" class="w-100" style="height: 250px; object-fit: cover;">
                    <?php } ?>
                </div>
                <div class="col-lg-6 d-flex align-items-center justify-content-center">
                    <div class="p-4 text-center">
                        <h4 class="fw-bold mb-3">Commandez votre modèle personnalisé</h4>
                        <p class="mb-4 opacity-90">Créations artisanales par nos stylistes et étudiants.</p>
                        <a href="boutique.php?categorie=tous" class="btn btn-warning">
                            Voir les modèles
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
        <div class="text-center mt-5 d-md-none">
            <a href="formations.php" class="btn btn-outline-primary">Voir toutes les formations</a>
        </div>
    </div>
</section>

<!-- Recruitment Banner -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h2 class="fw-bold mb-3">Vous êtes diplômé(e) en mode ?</h2>
                <p class="mb-3 opacity-90">Faith Fashion recrute 05 stylistes motivé(e)s pour intégrer notre programme de stage de perfectionnement et d'insertion professionnelle.</p>
                <div class="row g-2 mb-4">
                    <div class="col-md-6 d-flex align-items-center">
                        <i class="fas fa-check-circle text-warning me-2"></i> Stage de 12 mois
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <i class="fas fa-check-circle text-warning me-2"></i> Temps plein
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <i class="fas fa-check-circle text-warning me-2"></i> Projets et collections réels
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <i class="fas fa-check-circle text-warning me-2"></i> Possibilité de contrat pro
                    </div>
                </div>
                <a href="recrutement.php" class="btn btn-warning">Déposer ma candidature</a>
            </div>
            <div class="col-lg-5">
                <?php if (!empty($allModels)) {
                    $randomRecruitImage = $allModels[array_rand($allModels)];
                ?>
                    <img src="<?= $randomRecruitImage ?>" alt="Recrutement Faith Fashion" class="img-fluid rounded-4 shadow" style="max-height: 300px; object-fit: cover; width: 100%;">
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- Boutique Preview -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="section-title mb-0">La Boutique</h2>
                <p class="text-muted mt-2">Découvrez les créations de nos étudiants et formateurs.</p>
            </div>
            <a href="boutique.php" class="btn btn-outline-primary d-none d-md-inline-block">Voir la boutique</a>
        </div>
        <div class="row g-4">
            <?php foreach ($produits as $index => $p) {
                $productImages = getImagesFromFolder(__DIR__ . '/assets/images/galeries', 'assets/images/galeries');
                $productImg = isset($productImages[$index]) ? $productImages[$index] : null;
            ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <?php if ($productImg) { ?>
                            <img src="<?= $productImg ?>" class="card-img-top" alt="<?= $p['nom'] ?>" style="height: 220px; object-fit: cover;">
                        <?php } ?>
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <h5 class="card-title fw-bold mb-3"><?= $p['nom'] ?></h5>
                            <div class="mb-4 mt-auto">
                                <?php if ($p['prix_promo']) { ?>
                                    <span class="text-muted text-decoration-line-through me-2 small"><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</span>
                                    <span class="h4 fw-bold text-primary mb-0"><?= number_format($p['prix_promo'], 0, ',', ' ') ?> FCFA</span>
                                <?php } else { ?>
                                    <span class="h4 fw-bold text-primary mb-0"><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</span>
                                <?php } ?>
                            </div>
                            <button onclick="ajouterAuPanier(<?= $p['id'] ?>, 'produit', '<?= $p['nom'] ?>', <?= $p['prix_promo'] ?: $p['prix'] ?>, '')" class="btn btn-outline-primary w-100 rounded-pill">
                                <i class="fas fa-cart-plus me-2"></i> Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="section-padding bg-white border-top">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-4">Ne manquez aucune actualité</h3>
                <p class="text-muted mb-4">Inscrivez-vous pour recevoir nos prochaines dates de rentrée et nos nouvelles collections.</p>
                <form class="d-flex gap-2 flex-wrap justify-content-center">
                    <input type="email" class="form-control rounded-pill px-4" style="min-width: 250px;" placeholder="Votre email...">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">S'abonner</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- AUTO-OPEN MODAL -->
<?php if ($randomModel) { ?>
<div class="modal fade" id="modelProposalModal" tabindex="-1" aria-labelledby="modelProposalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="row g-0">
                <div class="col-md-6 d-none d-md-block">
                    <img src="<?= $randomModel ?>" class="h-100 w-100" alt="Modèle Faith Fashion" style="object-fit: cover;">
                </div>
                <div class="col-md-6 d-flex flex-column justify-content-center p-5 bg-primary text-white">
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                    <h3 class="fw-bold mb-3 mt-3">Découvrez Nos Créations !</h3>
                    <p class="opacity-80 mb-4">Parcourez nos collections de modèles Femme et Homme, faîtes avec passion et style.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="boutique.php?categorie=femme" class="btn btn-warning">Voir Modèles Femme</a>
                        <a href="boutique.php?categorie=homme" class="btn btn-outline-light">Voir Modèles Homme</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Only show modal once per user every 7 days
    const lastModalShow = localStorage.getItem('lastModelModalShow');
    const now = Date.now();
    const sevenDays = 7 * 24 * 60 * 60 * 1000; // 7 days in milliseconds
    
    if (!lastModalShow || (now - parseInt(lastModalShow)) > sevenDays) {
        // Show modal after 3 seconds
        setTimeout(() => {
            const modalEl = document.getElementById('modelProposalModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
                localStorage.setItem('lastModelModalShow', now.toString());
            }
        }, 3000);
    }
});
</script>
<?php } ?>

<?php include 'includes/footer.php'; ?>