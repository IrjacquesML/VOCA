<?php
/**
 * Point d'entrée unique de l'application
 * Routeur principal
 */

// Démarrage de la session
session_start();

// Configuration des erreurs (en développement)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Définition des constantes
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);
define('ASSETS_PATH', PUBLIC_PATH . '/assets');
define('DEBUG', true); // Activer le mode debug pour voir les erreurs

// Inclusion de la configuration globale
require_once ROOT_PATH . '/Config/App.php';

// Inclusion des classes principales
require_once ROOT_PATH . '/Core/Database.php';
require_once ROOT_PATH . '/Core/Router.php';
require_once ROOT_PATH . '/Core/Controller.php';

// Inclusion des modèles
require_once ROOT_PATH . '/Models/Article.php';
require_once ROOT_PATH . '/Models/User.php';
require_once ROOT_PATH . '/Models/Contact.php';
require_once ROOT_PATH . '/Models/ArticleAttachment.php';
require_once ROOT_PATH . '/Models/CarouselImage.php';

// Inclusion des contrôleurs
require_once ROOT_PATH . '/Controllers/PageController.php';
require_once ROOT_PATH . '/Controllers/AdminController.php';

// Initialisation du routeur
$router = new Router();

// Configuration des routes publiques
$router->addRoute('', 'PageController', 'index');
$router->addRoute('home', 'PageController', 'index');
$router->addRoute('service', 'PageController', 'service');
$router->addRoute('about', 'PageController', 'about');
$router->addRoute('contact', 'PageController', 'contact');
$router->addRoute('news', 'PageController', 'news');
$router->addRoute('article/{slug}', 'PageController', 'article');
$router->addRoute('article/show/{id}', 'PageController', 'show');

// Configuration des routes d'administration
$router->addRoute('admin', 'AdminController', 'dashboard');
$router->addRoute('admin/login', 'AdminController', 'login');
$router->addRoute('admin/dashboard', 'AdminController', 'dashboard');
$router->addRoute('admin/articles', 'AdminController', 'articles');
$router->addRoute('admin/articles/new', 'AdminController', 'articleForm');
$router->addRoute('admin/articles/edit/{id}', 'AdminController', 'articleForm');
$router->addRoute('admin/articles/delete/{id}', 'AdminController', 'deleteArticle');
$router->addRoute('admin/attachments/delete/{id}', 'AdminController', 'deleteAttachment');
$router->addRoute('admin/carousel', 'AdminController', 'carousel');
$router->addRoute('admin/carousel/new', 'AdminController', 'carouselForm');
$router->addRoute('admin/carousel/edit/{id}', 'AdminController', 'carouselForm');
$router->addRoute('admin/carousel/delete/{id}', 'AdminController', 'deleteCarousel');
$router->addRoute('admin/contacts', 'AdminController', 'contacts');
$router->addRoute('admin/contacts/delete/{id}', 'AdminController', 'deleteContact');
$router->addRoute('admin/users', 'AdminController', 'users');
$router->addRoute('admin/logout', 'AdminController', 'logout');

// Route par défaut
$router->setDefaultRoute('home');

// Récupération de l'URL demandée
$requestUri = $_SERVER['REQUEST_URI'];

// Gestion des paramètres GET pour la navigation
if (isset($_GET['route'])) {
    $requestUri = $_GET['route'];
} else {
    // Gestion des différents environnements
    if (strpos($requestUri, '/Public/') !== false) {
        // Accès direct via Public/index.php
        $requestUri = str_replace('/Public/index.php', '', $requestUri);
        $requestUri = str_replace('/voca_web/Public/', '/', $requestUri);
        
        // Gérer les paramètres après index.php
        if (strpos($requestUri, '/index.php/') !== false) {
            $requestUri = str_replace('/index.php/', '/', $requestUri);
        }
    } else {
        // Accès via .htaccess
        $requestUri = str_replace('/index.php', '', $requestUri);
        $requestUri = str_replace('/voca_web/', '/', $requestUri);
    }
}

$requestUri = ltrim($requestUri, '/'); // Enlever le premier slash

// Dispatch de la route
$route = $router->dispatch($requestUri);

// Instanciation et exécution du contrôleur
try {
    $controllerName = $route['controller'];
    $methodName = $route['method'];
    $params = $route['params'] ?? [];
    
    // Vérification de l'existence du contrôleur
    if (!class_exists($controllerName)) {
        throw new Exception("Contrôleur non trouvé: $controllerName");
    }
    
    // Instanciation du contrôleur
    $controller = new $controllerName();
    
    // Vérification de l'existence de la méthode
    if (!method_exists($controller, $methodName)) {
        throw new Exception("Méthode non trouvée: $methodName dans $controllerName");
    }
    
    // Exécution de la méthode avec les paramètres
    call_user_func_array([$controller, $methodName], $params);
    
} catch (Exception $e) {
    // En cas d'erreur, afficher une page d'erreur
    http_response_code(500);
    
    if (defined('DEBUG') && DEBUG) {
        echo '<h1>Erreur 500</h1>';
        echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        // En production, afficher une page d'erreur générique
        echo '<!DOCTYPE html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur 500 - VOCA</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        h1 { color: #e74c3c; }
    </style>
</head>
<body>
    <h1>Erreur 500</h1>
    <p>Une erreur interne est survenue. Veuillez réessayer plus tard.</p>
    <a href="/">Retour à l\'accueil</a>
</body>
</html>';
    }
}
