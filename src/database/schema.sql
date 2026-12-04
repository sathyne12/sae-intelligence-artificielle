-- Création de la base de données
CREATE DATABASE IF NOT EXISTS esprit_artificiel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE esprit_artificiel;

-- Table des inscriptions
CREATE TABLE IF NOT EXISTS inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    entreprise VARCHAR(255),
    fonction VARCHAR(255),
    sujet VARCHAR(10) NOT NULL,
    autre_sujet TEXT,
    accord_contact TINYINT(1) DEFAULT 0,
    rgpd TINYINT(1) DEFAULT 0,
    date_inscription DATETIME NOT NULL,
    INDEX idx_email (email),
    INDEX idx_date (date_inscription)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des messages de contact
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    sujet VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    date_envoi DATETIME NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    INDEX idx_email (email),
    INDEX idx_date (date_envoi),
    INDEX idx_lu (lu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des utilisateurs admin
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    date_creation DATETIME NOT NULL,
    derniere_connexion DATETIME,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Création du premier utilisateur admin (mot de passe: admin123 - À CHANGER!)
INSERT INTO admin_users (username, password_hash, email, date_creation) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@espritartificiel.fr', NOW());
