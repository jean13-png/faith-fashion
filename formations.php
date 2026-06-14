<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

$formations = $pdo->query("SELECT * FROM formations WHERE est_actif = 1")->fetchAll();
$galerieImages = getImagesFromFolder(__DIR__ . '/assets/images/galeries', 'assets/images/galeries');
shuffle($galerieImages);
?>

<section class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">Nos Formations</h1>
        <p class="lead opacity-75">Apprenez l'art de la mode avec les meilleurs experts du Bénin.</p>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($formations as $index => $f) {
                $formImg = isset($galerieImages[$index]) ? $galerieImages[$index] : (isset($galerieImages[0]) ? $galerieImages[0] : null);
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <?php if ($formImg) { ?>
                            <img src="<?= $formImg ?>" class="card-img-top" alt="<?= $f['titre'] ?>" style="height: 200px; object-fit: cover;">
                        <?php } ?>
                        <div class="card-body p-4">
                            <div class="mb-3 d-flex justify-content-between align-items-start">
                                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill"><?= $f['niveau'] ?></span>
                                <div class="text-warning">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold mb-3 text-dark"><?= $f['titre'] ?></h4>
                            <p class="text-muted mb-4"><?= $f['description'] ?></p>
                            <div class="d-flex align-items-center text-muted mb-3">
                                <i class="fas fa-clock me-2 text-primary"></i> <strong>Durée :</strong> &nbsp;<?= $f['duree'] ?>
                            </div>
                            <div class="h3 fw-bold text-primary mb-4"><?= number_format($f['prix'], 0, ',', ' ') ?> <small class="fs-6 fw-normal text-muted">FCFA</small></div>
                            <button onclick="ajouterAuPanier(<?= $f['id'] ?>, 'formation', '<?= $f['titre'] ?>', <?= $f['prix'] ?>, '')" class="btn btn-primary w-100">
                                <i class="fas fa-user-plus me-2"></i> S'inscrire maintenant
                            </button>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <?php if (!empty($galerieImages)) { ?>
                    <img src="<?= $galerieImages[0] ?>" alt="Formation" class="img-fluid rounded-4 shadow">
                <?php } ?>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="fw-bold mb-4">Une pédagogie centrée sur votre réussite</h2>
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <div class="bg-primary-subtle p-3 rounded-circle">
                            <i class="fas fa-tools text-primary"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold">Matériel Professionnel</h5>
                        <p class="text-muted">Accès à des machines à coudre industrielles et des outils de coupe de haute précision.</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <div class="bg-warning-subtle p-3 rounded-circle">
                            <i class="fas fa-users text-warning"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold">Classes à effectif réduit</h5>
                        <p class="text-muted">Un suivi personnalisé pour chaque étudiant afin de garantir une progression optimale.</p>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="me-3">
                        <div class="bg-success-subtle p-3 rounded-circle">
                            <i class="fas fa-handshake text-success"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold">Stages en entreprise</h5>
                        <p class="text-muted">Des partenariats avec les plus grandes maisons de couture pour vos stages pratiques.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>