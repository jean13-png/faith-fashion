<footer class="bg-dark text-white pt-5 pb-3 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h4 class="fw-bold mb-4">FAITH <span class="text-warning">FASHION</span></h4>
                <p class="text-white-50">L'excellence dans la formation aux métiers de la mode au Bénin. Nous formons les créateurs de demain avec passion et rigueur.</p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-4">Liens rapides</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-white-50 text-decoration-none">Accueil</a></li>
                    <li class="mb-2"><a href="formations.php" class="text-white-50 text-decoration-none">Nos formations</a></li>
                    <li class="mb-2"><a href="boutique.php" class="text-white-50 text-decoration-none">Boutique</a></li>
                    <li class="mb-2"><a href="recrutement.php" class="text-white-50 text-decoration-none">Recrutement</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-4">Contact</h5>
                <p class="text-white-50 mb-2"><i class="fas fa-phone-alt me-2 text-warning"></i> +229 01 99 34 09 61</p>
                <p class="text-white-50 mb-2"><i class="fas fa-envelope me-2 text-warning"></i> contact@faithfashion.bj</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-4">Nos sites</h5>
                <p class="text-white-50 mb-3 small"><i class="fas fa-map-marker-alt me-2 text-warning"></i> <strong>Calavi :</strong> Zogbadjè, Université d'Abomey-Calavi, Immeuble TL</p>
                <p class="text-white-50 mb-0 small"><i class="fas fa-map-marker-alt me-2 text-warning"></i> <strong>Cotonou :</strong> Agla von filao, Immeuble Saint François 1er</p>
            </div>
        </div>
        <hr class="my-4 border-secondary">
        <div class="text-center text-white-50 small">
            &copy; <?= date('Y') ?> Faith Fashion. Tous droits réservés.
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Leaflet JS for maps -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/cart.js"></script>
<script>
// Animated counters
document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.counter');
    const speed = 200; // Animation speed (higher = slower)

    const observerOptions = {
        threshold: 0.5 // Trigger when 50% of element is visible
    };

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / speed;

                const updateCount = () => {
                    if (count < target) {
                        counter.innerText = Math.ceil(count + inc);
                        setTimeout(updateCount, 1);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
                counterObserver.unobserve(counter); // Stop observing once animated
            }
        });
    }, observerOptions);

    counters.forEach(counter => {
        counterObserver.observe(counter);
    });
});
</script>
</body>
</html>
