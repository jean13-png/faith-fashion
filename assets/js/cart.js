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
