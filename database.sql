CREATE DATABASE IF NOT EXISTS app_gestion_parking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE app_gestion_parking;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'utilisateur') DEFAULT 'utilisateur',
    actif TINYINT(1) DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE places (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(10) NOT NULL UNIQUE,
    type ENUM('normale', 'handicapee', 'reservee') DEFAULT 'normale',
    statut ENUM('libre', 'occupee') DEFAULT 'libre',
    tarif_heure DECIMAL(10,2) DEFAULT 2.00,
    tarif_nuit DECIMAL(10,2) DEFAULT 1.00,
    tarif_weekend DECIMAL(10,2) DEFAULT 3.00,
    description TEXT
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    place_id INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    statut ENUM('en_attente', 'confirmee', 'annulee', 'terminee') DEFAULT 'en_attente',
    montant DECIMAL(10,2) DEFAULT 0.00,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (place_id) REFERENCES places(id) ON DELETE CASCADE
);

CREATE TABLE paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    methode ENUM('carte', 'paypal') NOT NULL,
    statut ENUM('en_attente', 'paye', 'rembourse') DEFAULT 'en_attente',
    reference VARCHAR(100),
    date_paiement DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    message TEXT NOT NULL,
    type ENUM('reservation', 'paiement', 'disponibilite', 'rappel') DEFAULT 'reservation',
    lu TINYINT(1) DEFAULT 0,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT,
    action VARCHAR(200) NOT NULL,
    details TEXT,
    ip VARCHAR(45),
    date_action DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe, role) VALUES
('Administrateur', 'admin@parking.fr', '0600000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Jean Dupont', 'jean@example.fr', '0601020304', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur');

INSERT INTO places (numero, type, statut, tarif_heure, tarif_nuit, tarif_weekend) VALUES
('A01', 'normale', 'libre', 2.00, 1.00, 3.00),
('A02', 'normale', 'libre', 2.00, 1.00, 3.00),
('A03', 'normale', 'libre', 2.00, 1.00, 3.00),
('A04', 'normale', 'libre', 2.00, 1.00, 3.00),
('A05', 'normale', 'libre', 2.00, 1.00, 3.00),
('B01', 'handicapee', 'libre', 1.50, 0.80, 2.00),
('B02', 'handicapee', 'libre', 1.50, 0.80, 2.00),
('C01', 'reservee', 'libre', 3.00, 2.00, 4.00),
('C02', 'reservee', 'libre', 3.00, 2.00, 4.00),
('A06', 'normale', 'libre', 2.00, 1.00, 3.00),
('A07', 'normale', 'libre', 2.00, 1.00, 3.00),
('A08', 'normale', 'libre', 2.00, 1.00, 3.00);
