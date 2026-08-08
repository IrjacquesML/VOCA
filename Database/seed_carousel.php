<?php
/**
 * Crée la table carousel_images et importe les images existantes.
 * Usage: php Database/seed_carousel.php
 */
define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/Core/Database.php';
require_once ROOT_PATH . '/Models/CarouselImage.php';

$sqlFile = ROOT_PATH . '/Database/migrations/add_carousel_images.sql';
$sql = file_get_contents($sqlFile);

$pdo = Database::getInstance()->getConnection();
$pdo->exec($sql);
echo "Table carousel_images OK\n";

$model = new CarouselImage();

if ($model->count() > 0) {
    echo "Des images existent déjà ({$model->count()}). Seed ignoré.\n";
    exit(0);
}

$imagesDir = ROOT_PATH . '/Public/assets/images';
$seed = [
    ['file' => 'carousel-oppression.jpg', 'title' => 'Oppressions', 'alt' => 'Solidarité face aux oppressions et violations des droits humains', 'order' => 0],
    ['file' => 'carousel-catastrophe.jpg', 'title' => 'Catastrophes', 'alt' => 'Populations touchées par une catastrophe naturelle', 'order' => 1],
    ['file' => 'carousel-atrocites.jpg', 'title' => 'Atrocités', 'alt' => 'Commémoration digne des victimes d\'atrocités', 'order' => 2],
    ['file' => 'carousel-aide.jpg', 'title' => 'Aide humanitaire', 'alt' => 'Aide humanitaire VOCA sur le terrain', 'order' => 3],
];

foreach ($seed as $item) {
    $path = $imagesDir . '/' . $item['file'];
    if (!is_file($path)) {
        echo "SKIP (manquant): {$item['file']}\n";
        continue;
    }
    $result = $model->importExistingFile($path, $item['alt'], $item['title'], $item['order']);
    if (isset($result['success'])) {
        echo "OK {$item['file']} -> id {$result['id']}\n";
    } else {
        echo "FAIL {$item['file']}: {$result['error']}\n";
    }
}

echo "Terminé. Total: " . $model->count() . "\n";
