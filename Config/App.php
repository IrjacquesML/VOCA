<?php
/**
 * Configuration globale de l'application VOCA
 * Définit les constantes de base pour les chemins et URLs
 */

// Empêcher l'accès direct au fichier
if (!defined('ROOT_PATH')) {
    die('Accès direct interdit');
}

// Détection automatique du protocole (http/https)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';

// Détection automatique du host
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';

// Détection automatique du chemin de base
// Si on est dans Public/, on remonte d'un niveau pour avoir le chemin racine
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$basePath = ($scriptDir === '/' || $scriptDir === '\\') ? '' : $scriptDir;

// URL de base complète (ex: http://localhost/voca_web/Public/)
define('BASE_URL', $protocol . '://' . $host . $basePath . '/');

// Chemin physique racine du projet
define('APP_ROOT', ROOT_PATH);

// Chemin physique vers le dossier Public
define('PUBLIC_ROOT', PUBLIC_PATH);

// Chemin physique vers les assets
define('ASSETS_ROOT', PUBLIC_PATH . '/assets');

// URL vers les assets (ex: http://localhost/voca_web/Public/assets/)
define('ASSETS_URL', BASE_URL . 'assets/');

// URL vers les images (ex: http://localhost/voca_web/Public/assets/images/)
define('IMAGES_URL', ASSETS_URL . 'images/');
