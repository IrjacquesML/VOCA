<?php
/**
 * Script pour générer un favicon.ico à partir du logo VOCA
 */

$sourceImage = __DIR__ . '/voca_logo.png';
$faviconOutput = __DIR__ . '/favicon.ico';

if (!file_exists($sourceImage)) {
    die("Source image not found: $sourceImage\n");
}

// Créer l'image source
$source = imagecreatefromjpeg($sourceImage);
if (!$source) {
    die("Failed to load source image\n");
}

// Dimensions du favicon
$sizes = [16, 32, 48];
$images = [];

foreach ($sizes as $size) {
    // Créer une version redimensionnée
    $resized = imagecreatetruecolor($size, $size);
    
    // Conserver la transparence
    imagealphablending($resized, false);
    imagesavealpha($resized, true);
    $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
    imagefill($resized, 0, 0, $transparent);
    
    // Redimensionner
    imagecopyresampled($resized, $source, 0, 0, 0, 0, $size, $size, imagesx($source), imagesy($source));
    
    $images[] = [
        'size' => $size,
        'image' => $resized
    ];
}

// Fonction pour créer un fichier ICO
function createIco($images, $outputFile) {
    $icoData = '';
    $offset = 6 + (16 * count($images)); // Header + ICONDIRENTRY
    
    // ICONDIR structure
    $icoData .= pack('v', 0);           // Reserved
    $icoData .= pack('v', 1);           // Type (1 = ICO)
    $icoData .= pack('v', count($images)); // Count
    
    $imageDataArray = [];
    
    foreach ($images as $img) {
        $size = $img['size'];
        $image = $img['image'];
        
        // Obtenir les données PNG
        ob_start();
        imagepng($image);
        $pngData = ob_get_clean();
        
        $imageDataArray[] = $pngData;
        
        // ICONDIRENTRY structure
        $icoData .= pack('C', $size > 255 ? 0 : $size);     // Width
        $icoData .= pack('C', $size > 255 ? 0 : $size);     // Height
        $icoData .= pack('C', 0);                           // Color palette
        $icoData .= pack('C', 0);                           // Reserved
        $icoData .= pack('v', 1);                           // Color planes
        $icoData .= pack('v', 32);                          // Bits per pixel
        $icoData .= pack('V', strlen($pngData));            // Size of image data
        $icoData .= pack('V', $offset);                     // Offset to image data
        
        $offset += strlen($pngData);
    }
    
    // Ajouter les données des images
    foreach ($imageDataArray as $data) {
        $icoData .= $data;
    }
    
    // Écrire le fichier
    file_put_contents($outputFile, $icoData);
}

// Créer le favicon
createIco($images, $faviconOutput);

// Libérer la mémoire
imagedestroy($source);
foreach ($images as $img) {
    imagedestroy($img['image']);
}

echo "Favicon créé avec succès: $faviconOutput\n";
