# VOCA - Site Web de l'ONG

**Victimes d'Oppressions, Catastrophes et Atrocités**

Architecture PHP MVC native pour le site de l'ONG VOCA, inspiré du design de solidarites.org.

## 🏗️ Architecture Technique

### Structure des Dossiers

```
voca_web/
├── Core/                   # Classes principales
│   ├── Database.php       # Connexion PDO (Singleton)
│   ├── Router.php         # Système de routage
│   └── Controller.php     # Contrôleur de base
├── Models/                # Modèles de données
│   ├── Article.php        # Gestion des articles
│   ├── User.php          # Gestion des utilisateurs
│   └── Contact.php       # Gestion des contacts
├── Controllers/           # Contrôleurs
│   ├── PageController.php # Pages publiques
│   └── AdminController.php # Administration
├── Views/                 # Vues
│   ├── layouts/          # Templates principaux
│   ├── admin/            # Vues administration
│   ├── home.php          # Page d'accueil
│   ├── about.php         # Page à propos
│   ├── contact.php       # Page contact
│   └── ...
├── Public/                # Point d'entrée web
│   ├── index.php          # Routeur unique
│   └── assets/           # CSS, JS, images
│       ├── css/
│       ├── js/
│       └── images/
└── voca_db.sql           # Script SQL
```

## 🚀 Installation

### Prérequis

- PHP 8.0+
- MySQL 5.7+
- Serveur web (Apache/Nginx)

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone <repository-url>
   cd voca_web
   ```

2. **Créer la base de données**
   ```sql
   mysql -u root -p < voca_db.sql
   ```

3. **Configurer le serveur web**

   **Apache (.htaccess)**
   ```apache
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ Public/index.php [QSA,L]
   ```

   **Nginx**
   ```nginx
   location / {
       try_files $uri $uri/ /Public/index.php?$query_string;
   }
   ```

4. **Accéder au site**
   - URL: `http://localhost/voca_web/`
   - Administration: `http://localhost/voca_web/admin/login`
   - Identifiants par défaut: `ikovocardc@gmail.com` / `voca@ong.org`

## 🎯 Fonctionnalités

### Pages Publiques

- **Accueil**: Hero section avec appel aux dons, dernières actualités
- **À Propos**: Historique, mission, valeurs de l'ONG
- **Actualités**: Liste et détail des articles
- **Contact**: Formulaire sécurisé avec enregistrement en BDD

### Administration

- **Dashboard**: Statistiques et aperçu
- **Gestion des Articles**: CRUD complet
- **Gestion des Contacts**: Lecture et suppression
- **Gestion des Utilisateurs** (Admin): Rôles et permissions
- **Système de Login**: Authentification sécurisée

### Sécurité

- Requêtes préparées PDO
- Hachage des mots de passe (password_hash)
- Protection XSS (htmlspecialchars)
- Protection CSRF (tokens)
- Validation des entrées utilisateur

## 🎨 Design & UX

- Design inspiré de solidarites.org
- Responsive et mobile-first
- Animations et interactions modernes
- Accessibilité WCAG 2.1

## 📊 Base de Données

### Tables Principales

- `users`: Utilisateurs (admin/rédacteur)
- `articles`: Articles/actualités
- `contacts`: Messages de contact
- `settings`: Paramètres du site

### Caractéristiques

- Moteur InnoDB
- Charset UTF8MB4
- Index optimisés
- Contraintes de clé étrangère

## 🔧 Configuration

### Variables d'environnement (optionnel)

```php
// Core/Database.php
private $host = 'localhost';
private $dbname = 'voca_db';
private $username = 'root';
private $password = '';
```

### Personnalisation

- Modifier les couleurs dans `/Public/assets/css/style.css`
- Adapter les paramètres du site dans la table `settings`
- Personnaliser les templates dans `/Views/`

## 📝 Routes

### Routes Publiques

| Route | Contrôleur | Méthode |
|-------|------------|---------|
| `/` | PageController | index |
| `/about` | PageController | about |
| `/contact` | PageController | contact |
| `/news` | PageController | news |
| `/article/{slug}` | PageController | article |

### Routes Administration

| Route | Contrôleur | Méthode |
|-------|------------|---------|
| `/admin/login` | AdminController | login |
| `/admin/dashboard` | AdminController | dashboard |
| `/admin/articles` | AdminController | articles |
| `/admin/articles/new` | AdminController | articleForm |
| `/admin/articles/edit/{id}` | AdminController | articleForm |
| `/admin/contacts` | AdminController | contacts |

## 🛠️ Développement

### Bonnes Pratiques

- POO native PHP 8+
- MVC strict
- Séparation des responsabilités
- Code commenté et documenté

### Extensions Possibles

- Système de dons en ligne
- Newsletter
- Multilingue
- API REST
- Tests unitaires

## 📞 Support

- Documentation complète dans le code
- Commentaires détaillés
- Architecture modulaire et extensible

---

**Développé avec ❤️ pour VOCA**
