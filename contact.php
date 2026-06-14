<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<section class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">Contactez-nous</h1>
        <p class="lead opacity-75">Nous sommes à votre écoute pour répondre à toutes vos questions.</p>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h3 class="fw-bold mb-4">Nos Coordonnées</h3>
                    
                    <div class="d-flex mb-4">
                        <div class="bg-primary-subtle p-3 rounded-circle me-3">
                            <i class="fas fa-phone-alt text-primary"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Téléphone</h6>
                            <p class="text-muted">+229 01 99 34 09 61</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="bg-warning-subtle p-3 rounded-circle me-3">
                            <i class="fas fa-envelope text-warning"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email</h6>
                            <p class="text-muted">contact@faithfashion.bj</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="bg-success-subtle p-3 rounded-circle me-3">
                            <i class="fas fa-map-marker-alt text-success"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Nos Adresses</h6>
                            <p class="text-muted small mb-1"><strong>Calavi :</strong> Zogbadjè, Université d'Abomey-Calavi, Immeuble TL</p>
                            <p class="text-muted small"><strong>Cotonou :</strong> Agla von filao, Immeuble Saint François 1er</p>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3">Suivez-nous</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-outline-primary rounded-circle"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-primary rounded-circle"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-outline-primary rounded-circle"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 p-md-5">
                    <h3 class="fw-bold mb-4">Envoyez un message</h3>
                    <form action="#" method="POST" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Votre Nom</label>
                            <input type="text" class="form-control rounded-pill px-4" placeholder="Nom complet" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Votre Email</label>
                            <input type="email" class="form-control rounded-pill px-4" placeholder="Email" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Sujet</label>
                            <input type="text" class="form-control rounded-pill px-4" placeholder="Sujet du message" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Message</label>
                            <textarea class="form-control rounded-4 px-4 py-3" rows="5" placeholder="Votre message..." required></textarea>
                        </div>
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-primary btn-lg shadow px-5">
                                Envoyer <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Map Section -->
<section class="bg-white py-0">
    <div class="ratio ratio-21x9">
        <div id="map" class="w-100 h-100"></div>
    </div>
</section>

<script>
// Initialize Leaflet Map
document.addEventListener('DOMContentLoaded', () => {
    // Center map around Calavi and Cotonou, Benin
    // Coordinates for Calavi (UAC area): ~6.4000, 2.3333
    // Coordinates for Cotonou: ~6.3667, 2.4167
    const mapCenter = [6.38, 2.36];
    const map = L.map('map').setView(mapCenter, 13);

    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Marker for Calavi campus (next to UAC)
    const calaviMarker = L.marker([6.401, 2.331]).addTo(map);
    calaviMarker.bindPopup(`
        <div class="p-2">
            <h5 class="fw-bold text-primary">Faith Fashion - Calavi</h5>
            <p class="mb-0"><i class="fas fa-map-marker-alt me-1 text-warning"></i> Zogbadjè, Université d'Abomey-Calavi, Immeuble TL</p>
        </div>
    `);

    // Marker for Cotonou campus
    const cotonouMarker = L.marker([6.365, 2.418]).addTo(map);
    cotonouMarker.bindPopup(`
        <div class="p-2">
            <h5 class="fw-bold text-primary">Faith Fashion - Cotonou</h5>
            <p class="mb-0"><i class="fas fa-map-marker-alt me-1 text-warning"></i> Agla von filao, Immeuble Saint François 1er</p>
        </div>
    `);
});
</script>

<?php include 'includes/footer.php'; ?>