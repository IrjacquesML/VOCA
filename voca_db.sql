-- Base de données pour l'ONG VOCA (Victimes d'Oppressions, Catastrophes et Atrocités)
-- Création de la base de données
CREATE DATABASE IF NOT EXISTS voca_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE voca_db;

-- Table des utilisateurs (Admin et Rédacteurs)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'redactor') NOT NULL DEFAULT 'redactor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
);

-- Table des articles/actualités
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    author_id INT NOT NULL,
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    INDEX idx_published_at (published_at),
    FULLTEXT idx_search (title, content, excerpt)
);

-- Table des contacts
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_created_at (created_at)
);

-- Table des paramètres du site
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key)
);

-- Insertion des données initiales
-- Utilisateur administrateur par défaut (email: ikovocardc@gmail.com / mot de passe: voca@ong.org)
INSERT INTO users (username, email, password_hash, role) VALUES 
('ikovocardc', 'ikovocardc@gmail.com', '$2y$10$s5QNzl3nkB8rnQ16.btw0ehh2EdecL.6X1CTZYuWYcFc84bU/x51m', 'admin');

-- Paramètres du site
INSERT INTO settings (setting_key, setting_value, description) VALUES
('site_name', 'VOCA', 'Nom du site'),
('site_description', 'Victimes d''Oppressions, Catastrophes et Atrocités', 'Description du site'),
('site_email', 'contact@voca.org', 'Email de contact'),
('donation_url', '#', 'URL pour les dons'),
('hero_title', 'Ensemble, aidons les victimes d''oppressions et de catastrophes', 'Titre de la section hero'),
('hero_subtitle', 'VOCA œuvre depuis 2004 pour soulager les souffrances humaines et reconstruire des vies', 'Sous-titre de la section hero'),
('about_mission', 'Notre mission est d''apporter une aide humanitaire d''urgence aux victimes de conflits, de catastrophes naturelles et d''atrocités, tout en œuvrant pour la reconstruction à long terme des communautés affectées.', 'Mission de l''association'),
('about_history', 'Fondée en 2004 par un groupe de médecins et de bénévoles, VOCA est née de la conviction que l''aide humanitaire doit être apolitique, neutre et impartiale. Depuis nos premières interventions en Afrique, nous avons étendu nos actions à plus de 40 pays.', 'Historique de l''association'),
('about_values', 'Humanité • Impartialité • Neutralité • Indépendance • Volontariat • Professionalisme', 'Valeurs de l''association');

-- Articles d'exemple
INSERT INTO articles (title, slug, content, excerpt, author_id, status, published_at) VALUES 
('Nouvelle mission d''aide en Afrique de l''Est', 'nouvelle-mission-aide-afrique-est', 
'<p>Face à la crise humanitaire qui frappe l''Afrique de l''Est, VOCA déploie une mission d''urgence pour venir en aide aux populations affectées par la sécheresse et les conflits.</p>
<p>Nos équipes sur le terrain distribuent de l''eau potable, des vivres et des kits d''hygiène aux familles les plus vulnérables. Plus de 10 000 personnes ont déjà bénéficié de notre assistance.</p>',
'Face à la crise humanitaire en Afrique de l''Est, VOCA déploie une mission d''urgence pour aider les populations affectées.', 1, 'published', NOW() - INTERVAL 2 DAY),

('Rapport annuel 2024 : nos actions en chiffres', 'rapport-annuel-2024-nos-actions-chiffres',
'<p>L''année 2024 a marqué une intensification de nos interventions sur tous les continents. Découvrez nos réalisations et l''impact de vos dons.</p>
<p>• 2,5 millions de personnes aidées<br>
• 45 pays d''intervention<br>
• 120 projets menés<br>
• 87% de nos ressources directement allouées aux actions terrain</p>',
'L''année 2024 a marqué une intensification de nos interventions : 2,5 millions de personnes aidées dans 45 pays.', 1, 'published', NOW() - INTERVAL 5 DAY),

('Appel aux dons : urgence Syrie', 'appel-dons-urgence-syrie',
'<p>La situation humanitaire en Syrie atteint un niveau critique. Des milliers de familles ont tout perdu et ont besoin de votre aide.</p>
<p>Votre don permettra de fournir : abris, nourriture, soins médicaux et soutien psychologique aux victimes.</p>',
'La situation humanitaire en Syrie est critique. Des milliers de familles ont besoin de votre aide urgente.', 1, 'published', NOW() - INTERVAL 7 DAY);
