<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Get images
$modelsFemme = getImagesFromFolder(__DIR__ . '/assets/images/modeles_femme', 'assets/images/modeles_femme');
$modelsHomme = getImagesFromFolder(__DIR__ . '/assets/images/modeles_hommes', 'assets/images/modeles_hommes');
$galerieImages = getImagesFromFolder(__DIR__ . '/assets/images/galeries', 'assets/images/galeries');

// Get category
$activeCategorie = isset($_GET['categorie']) ? $_GET['categorie'] : 'tous';
$displayImages = [];

switch ($activeCategorie) {
    case 'femme':
        $displayImages = $modelsFemme;
        break;
    case 'homme':
        $displayImages = $modelsHomme;
        break;
    case 'atelier':
        $displayImages = $galerieImages;
        break;
    default:
        $displayImages = array_merge($modelsFemme, $modelsHomme, $galerieImages);
        shuffle($displayImages);
}
?>

<section class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">Notre Galerie</h1>
        <p class="lead opacity-75">Découvrez nos créations, moments forts et ateliers.</p>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <!-- Filters -->
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
            <a href="galerie.php?categorie=tous" class="btn <?= $activeCategorie === 'tous' ? 'btn-primary' : 'btn-outline-primary' ?> rounded-pill">
                <i class="fas fa-th-large me-1"></i> Tous
            </a>
            <a href="galerie.php?categorie=femme" class="btn <?= $activeCategorie === 'femme' ? 'btn-warning text-white' : 'btn-outline-primary' ?> rounded-pill">
                <i class="fas fa-female me-1"></i> Modèles Femme
            </a>
            <a href="galerie.php?categorie=homme" class="btn <?= $activeCategorie === 'homme' ? 'btn-warning text-white' : 'btn-outline-primary' ?> rounded-pill">
                <i class="fas fa-male me-1"></i> Modèles Homme
            </a>
            <a href="galerie.php?categorie=atelier" class="btn <?= $activeCategorie === 'atelier' ? 'btn-warning text-white' : 'btn-outline-primary' ?> rounded-pill">
                <i class="fas fa-palette me-1"></i> Ateliers & Événements
            </a>
        </div>
        
        <!-- Gallery Grid -->
        <div class="row g-4">
            <?php foreach ($displayImages as $img) { ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <img src="<?= $img ?>" alt="Galerie Faith Fashion" class="card-img-top" style="height: 280px; object-fit: cover; cursor: pointer;">
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-padding bg-white">
    <div class="container">
        <h2 class="section-title text-center mb-5">Ce que disent nos étudiants</h2>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="text-warning mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-muted mb-4">"Faith Fashion a transformé ma passion pour la couture en une vraie profession. Les formateurs sont incroyables !"</p>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-subtle p-3 rounded-circle me-3" style="width: 50px; height:50px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-user text-primary fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-primary">Aïcha B.</h6>
                                <small class="text-muted">Promotion 2023</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="text-warning mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="text-muted mb-4">"Une formation complète et pratique. Je recommande à tous ceux qui veulent réussir dans la mode !"</p>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-subtle p-3 rounded-circle me-3" style="width: 50px; height:50px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-user text-primary fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-primary">Kofi A.</h6>
                                <small class="text-muted">Promotion 2022</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="text-warning mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-muted mb-4">"Un environnement d'apprentissage exceptionnel. Je suis fière d'être diplômée de Faith Fashion !"</p>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-subtle p-3 rounded-circle me-3" style="width: 50px; height:50px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-user text-primary fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-primary">Fatou D.</h6>
                                <small class="text-muted">Promotion 2024</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>