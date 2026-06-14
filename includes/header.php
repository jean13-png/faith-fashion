<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Faith Fashion | École des Métiers de la Mode</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet CSS for maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<header class="sticky-top shadow-sm bg-white">
    <nav class="navbar navbar-expand-lg navbar-light py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/images/logo.jpg" alt="Faith Fashion" height="50" class="me-2">
                <div class="d-none d-sm-block">
                    <span class="fw-bold text-primary d-block lh-1" style="font-size: 1.2rem;">FAITH</span>
                    <span class="fw-bold text-warning d-block lh-1" style="font-size: 0.9rem; letter-spacing: 1px;">FASHION</span>
                </div>
            </a>

            <div class="d-flex align-items-center order-lg-last">
                <a href="paiement.php" class="nav-link position-relative me-3 text-primary">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <span id="cartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
                </a>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="formations.php">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="boutique.php">Boutique</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="recrutement.php">Recrutement</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="galerie.php">Galerie</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
