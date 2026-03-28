-- ============================================================
-- 🌸 Boutique Fleurs & Plantes — Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS fleurs_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fleurs_shop;

-- ------------------------------------------------------------
-- Table: utilisateurs
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateurs (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100)  NOT NULL,
    prenom       VARCHAR(100)  NOT NULL,
    email        VARCHAR(150)  UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255)  NOT NULL,
    telephone    VARCHAR(20)   DEFAULT NULL,
    adresse      TEXT          DEFAULT NULL,
    role         ENUM('client','admin') DEFAULT 'client',
    actif        TINYINT(1)    DEFAULT 1,
    created_at   DATETIME      DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Table: produits  (Entity 1)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS produits (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(150)  NOT NULL,
    description TEXT,
    prix        DECIMAL(10,2) NOT NULL,
    type        ENUM('bouquet','fleur','plante','bouquet_personnalise') NOT NULL,
    image       VARCHAR(255)  DEFAULT 'default.jpg',
    stock       INT           DEFAULT 0,
    actif       TINYINT(1)    DEFAULT 1,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Table: commandes  (Entity 2)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS commandes (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id    INT           NOT NULL,
    date_commande     DATETIME      DEFAULT CURRENT_TIMESTAMP,
    total             DECIMAL(10,2) NOT NULL,
    statut            ENUM('en_attente','confirmée','expédiée','livrée','annulée') DEFAULT 'en_attente',
    adresse_livraison TEXT          NOT NULL,
    note              TEXT          DEFAULT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Table: details_commande  (Entity 3)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS details_commande (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    commande_id   INT           NOT NULL,
    produit_id    INT           NOT NULL,
    quantite      INT           NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id)  REFERENCES produits(id)  ON DELETE RESTRICT
);

-- ------------------------------------------------------------
-- Default admin account  (password: Admin@1234)
-- ------------------------------------------------------------
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role)
VALUES (
    'Admin',
    'Boutique',
    'admin@fleurs.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin'
);

-- ------------------------------------------------------------
-- Sample products
-- ------------------------------------------------------------
INSERT INTO produits (nom, description, prix, type, stock) VALUES
('Bouquet Romantique',      'Un magnifique bouquet de roses rouges pour exprimer votre amour.',  29.99, 'bouquet',               15),
('Rose Rouge',              'Rose fraîchement coupée, idéale pour offrir.',                       3.50,  'fleur',                 80),
('Plante Monstera',         'Plante tropicale décorative, facile d entretien.',                   24.00, 'plante',                10),
('Bouquet Printanier',      'Mélange coloré de tulipes, jonquilles et marguerites.',              22.00, 'bouquet',               20),
('Orchidée Blanche',        'Orchidée élégante en pot, floraison longue durée.',                 35.00, 'plante',                 8),
('Bouquet Anniversaire',    'Arrangement festif avec ballons et fleurs assorties.',              45.00, 'bouquet',               12),
('Lavande Séchée',          'Bouquet de lavande provençale séchée, parfum délicat.',             12.50, 'bouquet',               30),
('Succulent Trio',          'Trio de succulentes en pot décoratif, zéro entretien.',             18.00, 'plante',                25),
('Bouquet Personnalisé',    'Créez votre bouquet selon vos préférences de fleurs et couleurs.', 39.99, 'bouquet_personnalise',   0),
('Tulipe Rose',             'Tulipe fraîche de saison, symbole de printemps.',                    2.80, 'fleur',                100);
