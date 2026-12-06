-- Boutique en ligne — ENIS GI2 / TLI2
-- Importer dans phpMyAdmin ou : mysql -u root < database/schema.sql
CREATE DATABASE IF NOT EXISTS boutique CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE boutique;

DROP TABLE IF EXISTS order_items; DROP TABLE IF EXISTS orders; DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;  DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('client','admin') NOT NULL DEFAULT 'client',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,
  nom VARCHAR(100) NOT NULL,
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(40) NOT NULL UNIQUE,
  designation VARCHAR(150) NOT NULL,
  description TEXT,
  stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
  prix DECIMAL(10,3) NOT NULL,
  prix_promo DECIMAL(10,3) NULL,
  photo VARCHAR(100) NULL,
  disponible TINYINT(1) NOT NULL DEFAULT 1,
  promo TINYINT(1) NOT NULL DEFAULT 0,
  category_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
  INDEX idx_cat (category_id), INDEX idx_promo (promo)
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  date_commande DATETIME NOT NULL,
  statut ENUM('en_attente','validee','annulee') NOT NULL DEFAULT 'en_attente',
  total DECIMAL(10,3) NOT NULL,
  date_livraison DATE NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  designation VARCHAR(150) NOT NULL,
  quantite INT NOT NULL CHECK (quantite > 0),
  prix_unitaire DECIMAL(10,3) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Comptes de démonstration : admin@shoptn.tn / Admin@1234   —   client@shoptn.tn / Client@1234
INSERT INTO users (nom, email, password, role) VALUES
 ('Administrateur', 'admin@shoptn.tn',  '$2y$10$ktThvFIzIb/Bke3.9ey3D.kPD9Sm4bwzHAwjo37G7kEkpufn1PUK6', 'admin'),
 ('Client Démo',    'client@shoptn.tn', '$2y$10$qWUKHWfhfjtPgb7UsrzrWur2sQQG6Z0e0I7oJtqTj4ruMSQuBJrfe', 'client');

INSERT INTO categories (code, nom, description) VALUES
 ('INFO', 'Informatique', 'Ordinateurs portables, accessoires et périphériques'),
 ('TEL',  'Téléphonie',   'Smartphones, chargeurs et écouteurs'),
 ('MAIS', 'Maison',       'Électroménager et décoration'),
 ('MODE', 'Mode',         'Vêtements et accessoires');

INSERT INTO products (reference, designation, description, stock, prix, prix_promo, disponible, promo, category_id) VALUES
 ('PC-001', 'Laptop 15" Core i5 8 Go / 512 Go SSD', 'Ordinateur portable polyvalent pour les études et le travail.', 12, 1899.000, 1699.000, 1, 1, 1),
 ('PC-002', 'Souris sans fil ergonomique', 'Souris silencieuse, autonomie 12 mois.', 40, 39.900, NULL, 1, 0, 1),
 ('PC-003', 'Clavier mécanique AZERTY', 'Switchs rouges, rétroéclairage RGB.', 25, 129.000, 99.000, 1, 1, 1),
 ('PC-004', 'Disque SSD externe 1 To', 'USB-C, jusqu’à 1000 Mo/s.', 18, 219.000, NULL, 1, 0, 1),
 ('TEL-001', 'Smartphone 6,6" 128 Go', 'Double SIM, triple capteur photo 50 MP.', 30, 899.000, 799.000, 1, 1, 2),
 ('TEL-002', 'Écouteurs Bluetooth', 'Réduction de bruit, 24 h d’autonomie avec boîtier.', 60, 89.000, NULL, 1, 0, 2),
 ('TEL-003', 'Chargeur rapide 65 W USB-C', 'Compatible smartphones et ordinateurs portables.', 4, 49.000, NULL, 1, 0, 2),
 ('MAIS-001', 'Bouilloire électrique 1,7 L', 'Arrêt automatique, inox.', 22, 59.000, 45.000, 1, 1, 3),
 ('MAIS-002', 'Aspirateur robot', 'Cartographie laser, programmation via application.', 8, 799.000, NULL, 1, 0, 3),
 ('MAIS-003', 'Lampe de bureau LED', 'Trois températures de couleur, port USB.', 35, 69.000, NULL, 0, 0, 3),
 ('MODE-001', 'Sac à dos 25 L', 'Imperméable, compartiment ordinateur 15,6".', 50, 79.000, 59.000, 1, 1, 4),
 ('MODE-002', 'Montre connectée', 'Suivi sportif, GPS, étanche 5 ATM.', 15, 249.000, NULL, 1, 0, 4);
