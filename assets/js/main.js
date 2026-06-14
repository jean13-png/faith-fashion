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

// Gestion du panier
const PANIER_KEY = 'ff_panier';

function getPanier() {
    return JSON.parse(localStorage.getItem(PANIER_KEY) || '[]');
}

function savePanier(panier) {
    localStorage.setItem(PANIER_KEY, JSON.stringify(panier));
    mettreAJourBadgePanier();
}

function ajouterAuPanier(id, type, nom, prix, image) {
    const panier = getPanier();
    const index = panier.findIndex(i => i.id == id && i.type === type);

    if (index > -1) {
        panier[index].quantite += 1;
    } else {
        panier.push({ id, type, nom, prix, image, quantite: 1 });
    }

    savePanier(panier);
    alert(nom + ' ajouté au panier');
}

// Mise à jour du badge panier
function mettreAJourBadgePanier() {
    const panier = getPanier();
    const total = panier.reduce((acc, item) => acc + item.quantite, 0);
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = total;
        badge.style.display = total > 0 ? 'flex' : 'none';
    }
}

mettreAJourBadgePanier();

// Animation compteurs stats - se lance seulement quand visible
function animateCounter(element, target) {
    let current = 0;
    const duration = 2000; // 2 secondes pour l'animation
    const startTime = performance.now();
    
    function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        current = Math.floor(progress * target);
        element.textContent = current;
        
        if (progress < 1) {
            requestAnimationFrame(update);
        } else {
            element.textContent = target;
        }
    }
    
    requestAnimationFrame(update);
}

// Observer pour lancer l'animation quand les stats deviennent visibles
const observerOptions = {
    threshold: 0.5 // Lance l'animation quand 50% de l'élément est visible
};

const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const counter = entry.target;
            const target = parseInt(counter.getAttribute('data-target'));
            animateCounter(counter, target);
            counterObserver.unobserve(counter); // Ne pas observer plus une fois animé
        }
    });
}, observerOptions);

// Attendre que le DOM soit prêt pour observer les compteurs
document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        counterObserver.observe(counter);
    });
});
