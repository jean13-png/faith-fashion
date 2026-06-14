// Menu hamburger mobile
const hamburger = document.getElementById('hamburger');
const drawer = document.getElementById('drawer');
const overlay = document.getElementById('overlay');
const closeDrawer = document.getElementById('closeDrawer');

if (hamburger) {
    hamburger.addEventListener('click', () => {
        drawer.classList.add('open');
        overlay.classList.add('active');
    });
}

if (closeDrawer) {
    closeDrawer.addEventListener('click', () => {
        drawer.classList.remove('open');
        overlay.classList.remove('active');
    });
}

if (overlay) {
    overlay.addEventListener('click', () => {
        drawer.classList.remove('open');
        overlay.classList.remove('active');
    });
}

// Mise à jour du badge panier
function mettreAJourBadgePanier() {
    const panier = JSON.parse(localStorage.getItem('ff_panier') || '[]');
    const total = panier.reduce((acc, item) => acc + item.quantite, 0);
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = total;
        badge.style.display = total > 0 ? 'flex' : 'none';
    }
}

mettreAJourBadgePanier();

// Animation compteurs stats
const counters = document.querySelectorAll('.stat__number');
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const target = entry.target;
            const end = parseInt(target.getAttribute('data-target'));
            let current = 0;
            const step = Math.ceil(end / 50);
            const timer = setInterval(() => {
                current += step;
                if (current >= end) {
                    current = end;
                    clearInterval(timer);
                }
                target.textContent = current + (target.getAttribute('data-suffix') || '');
            }, 30);
            observer.unobserve(target);
        }
    });
}, { threshold: 0.5 });

counters.forEach(counter => observer.observe(counter));
