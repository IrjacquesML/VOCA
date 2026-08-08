<?php
// Page de test pour le logo
echo "<h1>Test du logo VOCA</h1>";

// Informations de debug
echo "<h2>Informations serveur</h2>";
echo "SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "HTTP_HOST: " . $_SERVER['HTTP_HOST'] . "<br>";

// Tester différents chemins
$paths = [
    'assets/images/voca_logo.jpg',
    '/voca_web/Public/assets/images/voca_logo.jpg',
    './assets/images/voca_logo.jpg',
    '../assets/images/voca_logo.jpg',
    'Public/assets/images/voca_logo.jpg',
];

echo "<h2>Tests de chemins</h2>";
foreach ($paths as $path) {
    $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $path;
    $exists = file_exists($fullPath);
    echo "<p>Chemin: <code>$path</code><br>";
    echo "Full path: <code>$fullPath</code><br>";
    echo "Existe: " . ($exists ? 'OUI' : 'NON') . "</p>";
}

// Afficher l'image avec différents chemins
echo "<h2>Affichage des images</h2>";

foreach ($paths as $path) {
    echo "<h3>Test: $path</h3>";
    echo "<img src='$path' alt='Test' style='max-width: 200px; border: 2px solid red;'><br>";
}

// Test avec chemin absolu complet
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$baseUrl = $protocol . '://' . $host . '/voca_web/Public/';

echo "<h2>Test avec URL complète</h2>";
echo "<p>URL: {$baseUrl}assets/images/voca_logo.jpg</p>";
echo "<img src='{$baseUrl}assets/images/voca_logo.jpg' alt='Test URL complete' style='max-width: 200px; border: 2px solid blue;'><br>";
