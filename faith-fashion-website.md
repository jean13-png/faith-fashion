# Faith Fashion — Spécifications complètes du site web
## École des Métiers de la Mode | Cotonou, Bénin

---

## Contexte du projet

Faith Fashion est une école des métiers de la mode basée à Cotonou, Bénin. Elle forme des stylistes, modélistes et couturiers. Elle recrute également des diplômés pour des programmes de stage de perfectionnement. Le site web doit asseoir sa crédibilité professionnelle, attirer des apprenants, et permettre des commandes/paiements en ligne pour générer des revenus directs.

---

## Stack technique

- HTML5
- CSS3 (vanilla, mobile-first)
- PHP 8+
- MySQL
- Font Awesome 6 (icônes uniquement, pas d'émojis)
- Google Fonts (Montserrat + Playfair Display)
- Aucun framework CSS (Bootstrap interdit)
- Responsive design, mobile-first

---

## Base de données MySQL

**Identifiants**

```
Host     : localhost
User     : root
Password : 632562
Database : faith_fashion
```

---

## Charte graphique (extraite des visuels officiels)

```
--color-primary   : #1A56DB   /* Bleu roi Faith Fashion */
--color-secondary : #F5A623   /* Jaune/or Faith Fashion */
--color-dark      : #0D1B2A   /* Quasi-noir pour textes */
--color-white     : #FFFFFF
--color-bg-light  : #F4F7FF   /* Fond sections claires */
--color-border    : #E2E8F0

--font-display : 'Playfair Display', serif   /* Titres d'impact */
--font-body    : 'Montserrat', sans-serif    /* Corps, boutons, nav */

--radius       : 8px
--radius-lg    : 16px
--shadow-card  : 0 4px 24px rgba(26, 86, 219, 0.10)
```

---

## Architecture des fichiers

```
faith-fashion/
│
├── index.php                  # Page d'accueil
├── formations.php             # Catalogue des formations
├── boutique.php               # Boutique / commandes en ligne
├── recrutement.php            # Offres de stage & recrutement
├── galerie.php                # Galerie des réalisations
├── contact.php                # Contact & localisation
├── paiement.php               # Récapitulatif commande + paiement
├── confirmation.php           # Confirmation de commande
│
├── admin/
│   ├── login.php              # Connexion admin
│   ├── dashboard.php          # Tableau de bord
│   ├── commandes.php          # Gestion des commandes
│   ├── formations.php         # Gestion des formations
│   ├── candidatures.php       # Candidatures reçues
│   └── logout.php
│
├── includes/
│   ├── db.php                 # Connexion PDO
│   ├── header.php             # En-tête + nav commune
│   ├── footer.php             # Pied de page commun
│   ├── functions.php          # Fonctions utilitaires
│   └── auth.php               # Vérification session admin
│
├── assets/
│   ├── css/
│   │   ├── style.css          # Styles globaux
│   │   ├── components.css     # Composants réutilisables
│   │   └── admin.css          # Styles admin
│   ├── js/
│   │   ├── main.js            # Menu mobile, interactions
│   │   └── cart.js            # Panier (localStorage)
│   ├── images/
│   │   ├── logo.png           # Logo Faith Fashion
│   │   └── ...
│   └── uploads/               # Fichiers uploadés via admin
│
└── sql/
    └── faith_fashion.sql      # Script de création BDD
```

---

## Base de données — Script SQL complet

**Fichier : `sql/faith_fashion.sql`**

```sql
CREATE DATABASE IF NOT EXISTS faith_fashion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE faith_fashion;

-- Table formations
CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    duree VARCHAR(100),
    prix DECIMAL(10,2) DEFAULT 0,
    niveau VARCHAR(100),
    image VARCHAR(255),
    places_disponibles INT DEFAULT 20,
    est_actif TINYINT(1) DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table produits (boutique)
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    prix_promo DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    categorie VARCHAR(100),
    image VARCHAR(255),
    est_vedette TINYINT(1) DEFAULT 0,
    est_actif TINYINT(1) DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table commandes
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(20) UNIQUE NOT NULL,
    client_nom VARCHAR(150) NOT NULL,
    client_email VARCHAR(200) NOT NULL,
    client_telephone VARCHAR(30) NOT NULL,
    client_adresse TEXT,
    total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente','confirmee','livree','annulee') DEFAULT 'en_attente',
    mode_paiement VARCHAR(100),
    notes TEXT,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table détails commandes
CREATE TABLE commande_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    produit_id INT,
    formation_id INT,
    type_article ENUM('produit','formation') NOT NULL,
    quantite INT DEFAULT 1,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE
);

-- Table candidatures (recrutement)
CREATE TABLE candidatures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    email VARCHAR(200) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    diplome VARCHAR(200),
    message TEXT,
    cv_fichier VARCHAR(255),
    statut ENUM('nouvelle','en_cours','acceptee','rejetee') DEFAULT 'nouvelle',
    date_soumission DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table messages contact
CREATE TABLE messages_contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    email VARCHAR(200) NOT NULL,
    sujet VARCHAR(255),
    message TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table admins
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    email VARCHAR(200) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Admin par défaut : admin / faithfashion2025
INSERT INTO admins (nom, email, mot_de_passe)
VALUES ('Administrateur', 'admin@faithfashion.com', '$2y$10$YourHashedPasswordHere');

-- Données de démonstration : formations
INSERT INTO formations (titre, description, duree, prix, niveau, image, places_disponibles) VALUES
('Stylisme & Modélisme', 'Maîtrisez les bases du stylisme, de la prise de mesures à la création de patrons professionnels.', '6 mois', 150000, 'Débutant', 'formations/stylisme.jpg', 15),
('Couture Professionnelle', 'Techniques avancées de couture, finitions et confection de collections complètes.', '4 mois', 120000, 'Intermédiaire', 'formations/couture.jpg', 12),
('Création de Collections', 'Concevez et réalisez votre propre collection de mode, du concept au défilé.', '3 mois', 100000, 'Avancé', 'formations/collection.jpg', 10),
('Broderie & Ornementation', 'Techniques traditionnelles et modernes de broderie appliquées à la mode africaine.', '2 mois', 60000, 'Débutant', 'formations/broderie.jpg', 20);

-- Données de démonstration : produits boutique
INSERT INTO produits (nom, description, prix, prix_promo, stock, categorie, est_vedette) VALUES
('Kit de Couture Professionnel', 'Ensemble complet : ciseaux, dés à coudre, mètre ruban, épingles, fils assortis.', 25000, 20000, 30, 'Matériel', 1),
('Manuel de Modélisme', 'Guide complet des techniques de modélisme pour débutants et confirmés.', 15000, NULL, 50, 'Livres', 1),
('Ruban à Mesurer Professionnel', 'Ruban 150cm double face, indispensable pour tout styliste.', 3500, NULL, 100, 'Matériel', 0),
('Patron de Robe Africaine', 'Patron prêt-à-l emploi pour robe en pagne, tailles S à XL incluses.', 8000, 6500, 25, 'Patrons', 1);
```

---

## Fichier includes/db.php

```php
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '632562');
define('DB_NAME', 'faith_fashion');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(json_encode(['error' => 'Connexion impossible à la base de données.']));
}
```

---

## Fichier includes/functions.php

```php
<?php
function genererReference() {
    return 'FF-' . strtoupper(uniqid());
}

function formaterPrix($prix) {
    return number_format($prix, 0, ',', ' ') . ' FCFA';
}

function securiser($valeur) {
    return htmlspecialchars(trim($valeur), ENT_QUOTES, 'UTF-8');
}

function estConnecteAdmin() {
    return isset($_SESSION['admin_id']);
}

function redirigerSiNonConnecte() {
    if (!estConnecteAdmin()) {
        header('Location: /admin/login.php');
        exit;
    }
}
```

---

## Page d'accueil — index.php

La page d'accueil est le coeur commercial du site. Elle doit convaincre en 10 secondes.

**Structure des sections (dans l'ordre) :**

### Section 1 : Hero (above the fold)
- Fond bleu primaire avec un léger motif de fil/aiguille en opacité faible
- Titre principal en Playfair Display : "Devenez Styliste Professionnel au Bénin"
- Sous-titre en Montserrat : "Faith Fashion forme les créateurs de demain depuis Cotonou"
- Deux boutons CTA :
  - Bouton 1 (fond jaune, texte sombre) : "Voir nos formations" -> formations.php
  - Bouton 2 (contour blanc) : "Commander en ligne" -> boutique.php
- Bandeau de chiffres clés animés au scroll :
  - 200+ Diplômés formés
  - 4 Filières disponibles
  - 2 Sites (Calavi & Cotonou)
  - 95% Taux de satisfaction

### Section 2 : Pourquoi Faith Fashion rapporte (section valeur)
Titre : "Investissez dans une compétence qui se vend"
Trois cartes avec icônes Font Awesome :

Carte 1 : `fa-graduation-cap`
Titre : "Formation certifiée"
Texte : "Obtenez une attestation reconnue à la fin de chaque programme."

Carte 2 : `fa-scissors`
Titre : "Pratique dès le premier jour"
Texte : "80% de pratique, 20% de théorie. Vous créez dès la première semaine."

Carte 3 : `fa-briefcase`
Titre : "Insertion professionnelle"
Texte : "Nos stages de perfectionnement débouchent sur des contrats réels."

### Section 3 : Formations vedettes
Titre : "Nos formations phares"
Afficher dynamiquement depuis la BDD les 3 formations avec `est_actif = 1`, triées par `places_disponibles DESC`.
Chaque carte affiche :
- Image de la formation
- Badge niveau (Débutant / Intermédiaire / Avancé)
- Titre
- Durée avec icône `fa-clock`
- Prix formaté
- Bouton "S'inscrire" qui redirige vers formations.php avec l'ID en paramètre

### Section 4 : Boutique en vedette (section génératrice de revenus)
**C'est la section la plus importante pour la monétisation.**

Titre : "Notre boutique — Livraison à Cotonou"
Sous-titre : "Matériel professionnel, patrons et guides pour couturiers"

Afficher les produits avec `est_vedette = 1`.
Chaque carte produit affiche :
- Image produit
- Nom
- Prix barré si `prix_promo` est non null + prix promo en jaune
- Bouton "Ajouter au panier" avec icône `fa-cart-plus`
- Bouton "Acheter maintenant" qui redirige directement vers paiement.php

Compteur panier dans la nav mis à jour via JavaScript (localStorage).

### Section 5 : Témoignage / citation
Fond bleu roi, carte jaune (comme les affiches officielles)
Citation : "Au milieu de toutes les difficultés se trouve cachée une opportunité"
Attribué à : Jack-Chan
Icône guillemets Font Awesome `fa-quote-left`

### Section 6 : Recrutement (mise en avant de l'offre active)
Reprend le style de l'affiche de recrutement.
Titre : "Faith Fashion recrute 05 Stylistes Diplômé(e)s"
Description : Stage de perfectionnement 12 mois, temps plein
Bouton CTA jaune : "Déposer ma candidature" -> recrutement.php

### Section 7 : Localisation
Deux colonnes :
- Calavi : Petit portail Zogbadjè de l'Université d'Abomey-Calavi, Immeuble TL
- Cotonou : Agla von filao, Immeuble Saint François 1er
Icône `fa-map-marker-alt` pour chaque adresse
Contact : +229 01 99 34 09 61 avec icône `fa-phone`

---

## Page boutique — boutique.php

**Fonctionnalité principale de monétisation.**

Structure :
- Filtre par catégorie (Matériel, Livres, Patrons) via boutons
- Grille de produits (2 colonnes mobile, 3 colonnes tablette, 4 colonnes desktop)
- Chaque produit : image, nom, prix (avec promo si applicable), bouton panier
- Sidebar ou barre flottante "Mon Panier" avec récapitulatif
- Bouton "Passer la commande" -> paiement.php

Panier géré en JavaScript avec localStorage.
Structure JSON du panier :
```json
[
  {
    "id": 1,
    "type": "produit",
    "nom": "Kit de Couture Professionnel",
    "prix": 20000,
    "quantite": 2,
    "image": "..."
  }
]
```

---

## Page paiement — paiement.php

**Tunnel de conversion simplifié (3 étapes visuelles) :**

Étape 1 (affichée) : Récapitulatif du panier
Étape 2 (affichée) : Informations client
- Nom complet (required)
- Email (required)
- Téléphone Mobile Money (required)
- Adresse de livraison
- Notes optionnelles

Étape 3 : Mode de paiement
- Radio : "Paiement Mobile Money (MTN / Moov)" avec icône `fa-mobile`
- Radio : "Paiement à la livraison" avec icône `fa-truck`
- Radio : "Paiement au bureau" avec icône `fa-building`

Bouton de validation : "Confirmer ma commande" avec icône `fa-check-circle`

Au submit, le formulaire envoie en POST vers paiement.php lui-même.
PHP insère en BDD via transaction PDO :
1. Créer la commande avec référence unique (genererReference())
2. Insérer chaque article dans commande_details
3. Décrémenter le stock dans la table produits
4. Rediriger vers confirmation.php?ref=FF-XXXXX

---

## Page confirmation — confirmation.php

Fond bleu, icône grand `fa-check-circle` en jaune.
Message : "Commande confirmée !"
Affiche la référence de commande.
Message : "Notre équipe vous contactera sous 24h au numéro fourni."
Bouton retour boutique.

---

## Page recrutement — recrutement.php

Reprend visuellement l'affiche de recrutement officielle.

Section hero :
- Fond bleu avec photo styliste
- Titre : "Faith Fashion recrute des Stylistes Diplômé(e)s"

Section profil recherché (liste avec icônes `fa-check`) :
- Diplôme en stylisme, modélisme, couture ou métier équivalent
- Passion pour la mode, la création et l'innovation
- Désireux(se) d'apprendre davantage
- Sérieux(se), discipliné(e) et ponctuel(le)
- Capacité à travailler en équipe
- Créatif(ve) et soucieux(se) du détail

Section ce que nous offrons :
- Formation pratique
- Encadrement par des professionnels
- Participation à des projets et collections réels
- Développement de compétences entrepreneuriales
- Attestation avec possibilité de contrat professionnel

Section durée : 12 mois, Temps plein

Formulaire de candidature :
- Nom complet
- Email
- Téléphone
- Diplôme obtenu
- Message de motivation (textarea)
- Upload CV (PDF uniquement, max 2Mo)
- Bouton : "Soumettre ma candidature"

PHP : Insérer dans table `candidatures`, déplacer fichier CV dans `assets/uploads/cv/`.

---

## Navigation (header.php)

Logo Faith Fashion à gauche.
Menu horizontal desktop (liens) :
- Accueil | Formations | Boutique | Recrutement | Galerie | Contact

Icône panier `fa-shopping-cart` avec badge compteur dynamique à droite.

Menu hamburger mobile `fa-bars` avec drawer qui s'ouvre de la droite.
Drawer fond bleu roi, liens en blanc, grande taille.

---

## Pied de page (footer.php)

Trois colonnes (une colonne sur mobile) :

Colonne 1 : Logo + slogan "Ecole des Métiers de la Mode"
Contact : `fa-phone` +229 01 99 34 09 61

Colonne 2 : Liens rapides
- Accueil
- Nos formations
- Boutique
- Recrutement
- Contact

Colonne 3 : Nos sites
`fa-map-marker-alt` Calavi : Zogbadjè, Université d'Abomey-Calavi, Immeuble TL
`fa-map-marker-alt` Cotonou : Agla von filao, Immeuble Saint François 1er

Bas du footer : "© 2025 Faith Fashion. Tous droits réservés."

---

## Administration — admin/

### login.php
Formulaire email + mot de passe.
Vérification via `password_verify()` contre le hash en BDD.
Session : `$_SESSION['admin_id']` et `$_SESSION['admin_nom']`.
Redirection vers dashboard.php si succès.

### dashboard.php
Stats rapides :
- Nombre de commandes en attente (`fa-clock`)
- Revenus du mois en cours (somme des commandes confirmées) (`fa-coins`)
- Nouvelles candidatures (`fa-file-alt`)
- Nouveaux messages contact (`fa-envelope`)

Tableau des 5 dernières commandes avec statuts colorés.

### commandes.php
Tableau complet des commandes avec :
- Référence, client, téléphone, total, statut, date
- Bouton pour changer le statut (select : en_attente / confirmee / livree / annulee)
- Bouton pour voir le détail de la commande

### candidatures.php
Liste des candidatures avec :
- Nom, email, téléphone, diplôme, date
- Lien vers le CV uploadé
- Sélecteur de statut

---

## CSS global — style.css

```css
:root {
    --color-primary   : #1A56DB;
    --color-secondary : #F5A623;
    --color-dark      : #0D1B2A;
    --color-white     : #FFFFFF;
    --color-bg-light  : #F4F7FF;
    --color-border    : #E2E8F0;
    --font-display    : 'Playfair Display', serif;
    --font-body       : 'Montserrat', sans-serif;
    --radius          : 8px;
    --radius-lg       : 16px;
    --shadow-card     : 0 4px 24px rgba(26, 86, 219, 0.10);
    --transition      : 0.25s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    font-size: 16px;
    scroll-behavior: smooth;
}

body {
    font-family: var(--font-body);
    color: var(--color-dark);
    background: var(--color-white);
    line-height: 1.6;
}

/* Typographie */
h1, h2, h3 {
    font-family: var(--font-display);
    line-height: 1.2;
}

h1 { font-size: clamp(2rem, 6vw, 3.5rem); }
h2 { font-size: clamp(1.5rem, 4vw, 2.5rem); }
h3 { font-size: clamp(1.1rem, 3vw, 1.5rem); }

/* Boutons */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    border-radius: var(--radius);
    font-family: var(--font-body);
    font-weight: 700;
    font-size: 0.95rem;
    text-decoration: none;
    border: 2px solid transparent;
    cursor: pointer;
    transition: var(--transition);
}

.btn-primary {
    background: var(--color-secondary);
    color: var(--color-dark);
}

.btn-primary:hover {
    background: #e09410;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(245, 166, 35, 0.4);
}

.btn-outline {
    background: transparent;
    color: var(--color-white);
    border-color: var(--color-white);
}

.btn-outline:hover {
    background: var(--color-white);
    color: var(--color-primary);
}

/* Navigation */
.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: var(--color-white);
    box-shadow: 0 2px 12px rgba(26, 86, 219, 0.08);
    padding: 0 24px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.navbar__logo img {
    height: 48px;
    width: auto;
}

.navbar__menu {
    display: none;
    list-style: none;
    gap: 32px;
}

.navbar__menu a {
    text-decoration: none;
    color: var(--color-dark);
    font-weight: 600;
    font-size: 0.9rem;
    transition: color var(--transition);
}

.navbar__menu a:hover,
.navbar__menu a.active {
    color: var(--color-primary);
}

.navbar__actions {
    display: flex;
    align-items: center;
    gap: 16px;
}

.cart-icon {
    position: relative;
    color: var(--color-primary);
    font-size: 1.3rem;
    text-decoration: none;
}

.cart-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: var(--color-secondary);
    color: var(--color-dark);
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 0.7rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hamburger {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: var(--color-primary);
    cursor: pointer;
}

/* Drawer mobile */
.drawer {
    position: fixed;
    top: 0;
    right: -100%;
    width: 280px;
    height: 100%;
    background: var(--color-primary);
    z-index: 2000;
    padding: 24px;
    transition: right 0.3s ease;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.drawer.open {
    right: 0;
}

.drawer a {
    color: var(--color-white);
    text-decoration: none;
    font-size: 1.2rem;
    font-weight: 600;
    padding: 12px 0;
    border-bottom: 1px solid rgba(255,255,255,0.15);
}

.drawer__close {
    background: none;
    border: none;
    color: var(--color-white);
    font-size: 1.5rem;
    cursor: pointer;
    align-self: flex-end;
    margin-bottom: 16px;
}

.overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 1999;
}

.overlay.active {
    display: block;
}

/* Hero */
.hero {
    background: var(--color-primary);
    color: var(--color-white);
    padding: 80px 24px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.hero__content {
    position: relative;
    max-width: 700px;
    margin: 0 auto;
}

.hero h1 {
    color: var(--color-white);
    margin-bottom: 20px;
}

.hero__subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 36px;
}

.hero__ctas {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    justify-content: center;
}

/* Stats */
.stats {
    background: var(--color-dark);
    padding: 32px 24px;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    text-align: center;
}

.stat__number {
    font-family: var(--font-display);
    font-size: 2rem;
    color: var(--color-secondary);
    font-weight: 700;
}

.stat__label {
    font-size: 0.85rem;
    color: rgba(255,255,255,0.7);
    margin-top: 4px;
}

/* Sections */
.section {
    padding: 64px 24px;
}

.section--light {
    background: var(--color-bg-light);
}

.section__title {
    text-align: center;
    color: var(--color-primary);
    margin-bottom: 8px;
}

.section__subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 48px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

/* Cartes */
.cards-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
    max-width: 1200px;
    margin: 0 auto;
}

.card {
    background: var(--color-white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-card);
    overflow: hidden;
    transition: transform var(--transition), box-shadow var(--transition);
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 32px rgba(26, 86, 219, 0.18);
}

.card__image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.card__body {
    padding: 24px;
}

.card__badge {
    display: inline-block;
    background: var(--color-bg-light);
    color: var(--color-primary);
    font-size: 0.75rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 12px;
}

.card__title {
    margin-bottom: 8px;
}

.card__meta {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #64748b;
    font-size: 0.9rem;
    margin-bottom: 16px;
}

.card__price {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--color-primary);
}

.price--original {
    text-decoration: line-through;
    color: #94a3b8;
    font-size: 0.95rem;
}

.price--promo {
    color: var(--color-secondary);
}

/* Section citation */
.citation-section {
    background: var(--color-primary);
    padding: 64px 24px;
    text-align: center;
    position: relative;
}

.citation-card {
    background: var(--color-secondary);
    border-radius: var(--radius-lg);
    padding: 40px 32px;
    max-width: 600px;
    margin: 0 auto;
    position: relative;
}

.citation-icon {
    width: 56px;
    height: 56px;
    background: var(--color-white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    top: -28px;
    left: 50%;
    transform: translateX(-50%);
    color: var(--color-primary);
    font-size: 1.3rem;
}

.citation-text {
    font-family: var(--font-display);
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--color-dark);
    margin-bottom: 16px;
    margin-top: 16px;
}

.citation-author {
    color: var(--color-white);
    font-size: 0.9rem;
    margin-top: 16px;
}

/* Recrutement banner */
.recruit-banner {
    background: linear-gradient(135deg, var(--color-primary) 60%, #1041a3);
    color: var(--color-white);
    padding: 64px 24px;
    text-align: center;
}

.recruit-banner h2 {
    color: var(--color-secondary);
    margin-bottom: 16px;
}

/* Formulaires */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--color-dark);
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid var(--color-border);
    border-radius: var(--radius);
    font-family: var(--font-body);
    font-size: 0.95rem;
    transition: border-color var(--transition);
    background: var(--color-white);
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--color-primary);
}

/* Footer */
.footer {
    background: var(--color-dark);
    color: rgba(255,255,255,0.8);
    padding: 48px 24px 24px;
}

.footer__grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 32px;
    margin-bottom: 32px;
}

.footer h4 {
    color: var(--color-secondary);
    margin-bottom: 16px;
    font-size: 1rem;
}

.footer a {
    display: block;
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    margin-bottom: 8px;
    transition: color var(--transition);
}

.footer a:hover {
    color: var(--color-secondary);
}

.footer__bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 24px;
    text-align: center;
    font-size: 0.85rem;
    opacity: 0.6;
}

/* Responsive */
@media (min-width: 640px) {
    .stats {
        grid-template-columns: repeat(4, 1fr);
    }

    .cards-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .footer__grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 1024px) {
    .navbar__menu {
        display: flex;
    }

    .hamburger {
        display: none;
    }

    .cards-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .footer__grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .hero {
        padding: 120px 24px;
    }

    .section {
        padding: 80px 48px;
    }
}
```

---

## JavaScript — main.js

```javascript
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

// Animation compteurs stats au scroll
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
```

---

## JavaScript — cart.js

```javascript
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
    afficherNotification(nom + ' ajouté au panier');
}

function supprimerDuPanier(id, type) {
    let panier = getPanier();
    panier = panier.filter(i => !(i.id == id && i.type === type));
    savePanier(panier);
}

function viderPanier() {
    localStorage.removeItem(PANIER_KEY);
    mettreAJourBadgePanier();
}

function afficherNotification(message) {
    const notif = document.createElement('div');
    notif.style.cssText = `
        position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%);
        background: #1A56DB; color: white; padding: 12px 24px;
        border-radius: 8px; font-weight: 600; z-index: 9999;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2); font-family: Montserrat, sans-serif;
    `;
    notif.textContent = message;
    document.body.appendChild(notif);
    setTimeout(() => notif.remove(), 3000);
}

function getTotalPanier() {
    return getPanier().reduce((acc, item) => acc + (item.prix * item.quantite), 0);
}
```

---

## Sécurité

1. Toutes les requêtes BDD utilisent des requêtes préparées PDO (jamais de concaténation SQL directe).
2. Les mots de passe admin sont stockés avec `password_hash($pass, PASSWORD_DEFAULT)`.
3. Les sessions admin vérifient `$_SESSION['admin_id']` sur chaque page protégée via `auth.php`.
4. Les uploads de fichiers (CV) vérifient l'extension et le type MIME avant de les déplacer.
5. Les entrées utilisateur sont filtrées avec `htmlspecialchars()` avant tout affichage.
6. Les tokens CSRF sont générés et vérifiés sur les formulaires sensibles.

---

## Installation et démarrage

1. Copier le dossier `faith-fashion/` dans le répertoire racine du serveur (ex : `htdocs/` pour XAMPP ou `www/` pour Laragon).
2. Importer le fichier `sql/faith_fashion.sql` dans phpMyAdmin ou via le terminal :
   ```
   mysql -u root -p632562 < sql/faith_fashion.sql
   ```
3. Vérifier que les chemins dans `includes/db.php` correspondent à votre environnement.
4. Créer le premier compte admin en exécutant ce script une seule fois :
   ```php
   // setup_admin.php (à supprimer après usage)
   require 'includes/db.php';
   $hash = password_hash('faithfashion2025', PASSWORD_DEFAULT);
   $stmt = $pdo->prepare("UPDATE admins SET mot_de_passe = ? WHERE email = 'admin@faithfashion.com'");
   $stmt->execute([$hash]);
   echo 'Admin configuré avec succès.';
   ```
5. Accéder à `http://localhost/faith-fashion/` pour voir le site.
6. Accéder à `http://localhost/faith-fashion/admin/login.php` pour l'administration.

---

## Récapitulatif des pages et leur rôle commercial

| Page | Rôle | Source de revenu |
|------|------|-----------------|
| index.php | Accueil / conviction | Redirige vers boutique + formations |
| formations.php | Catalogue pédagogique | Inscription payante aux formations |
| boutique.php | Vente de matériel | Ventes directes produits |
| paiement.php | Tunnel de conversion | Encaissement commandes |
| recrutement.php | Recrutement stagiaires | Indirectement : image + revenus stage |
| galerie.php | Preuve sociale | Renforce la confiance = ventes |
| contact.php | Relation client | Leads entrants |
| admin/ | Back-office | Gestion opérationnelle |
