CREATE DATABASE IF NOT EXISTS faith_fashion_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE faith_fashion_db;

-- Table des produits / créations E-commerce (Générateur de Cash Direct)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    is_featured TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des commandes clients (Suivi des revenus E-commerce)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_reference VARCHAR(50) NOT NULL,
    product_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(50) NOT NULL,
    delivery_address TEXT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status VARCHAR(50) DEFAULT 'En attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Table des candidatures de recrutement (Programme spécial 05 Stylistes)
CREATE TABLE IF NOT EXISTS job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    city VARCHAR(50) NOT NULL,
    diploma_level VARCHAR(100) NOT NULL,
    motivation TEXT NOT NULL,
    portfolio_link VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Nouveau',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des demandes d'informations / inscriptions à l'école de mode (Générateur de Leads)
CREATE TABLE IF NOT EXISTS student_inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    program_of_interest VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Données de test E-commerce
INSERT INTO products (title, description, price, category, image_url) VALUES
('Robe de Soirée en Soie Royal', 'Robe longue sur-mesure confectionnée par notre atelier. Tissu de haute qualité avec finitions à la main.', 75000.00, 'Femme / Soirée', 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=600&q=80'),
('Ensemble Costume Homme Moderne', 'Costume 3 pièces bleu nuit en coupe cintrée. Idéal pour les cérémonies et le milieu professionnel.', 95000.00, 'Homme / Cérémonie', 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=600&q=80'),
('Tunique Traditionnelle Revisitée', 'Mélange de pagne tissé local et de lin. Élégant, frais et parfaitement coupé pour le quotidien.', 45000.00, 'Mixte / Prêt-à-porter', 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=600&q=80'),
('Veste Haute Couture Asymétrique', 'Création unique issue de la collection de nos diplômés. Un style audacieux pour les passionnés de mode.', 120000.00, 'Haute Couture', 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=600&q=80'),
('Ensemble Tailleur Femme Exécutif', 'Veste structurée et pantalon taille haute en laine froide. Pour affirmer son leadership avec distinction.', 85000.00, 'Femme / Business', 'https://images.unsplash.com/photo-1548624149-f9b1859aa7d0?auto=format&fit=crop&w=600&q=80'),
('Boubou VIP Brodé Main', 'Boubou de prestige en basin riche avec broderies dorées au col et sur les manches.', 110000.00, 'Homme / Traditionnel', 'https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?auto=format&fit=crop&w=600&q=80');
