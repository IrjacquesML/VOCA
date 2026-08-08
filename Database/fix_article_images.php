<?php
/**
 * Corrige l'affichage des images d'articles :
 * - crée la table article_attachments si besoin
 * - lie les images orphelines aux articles
 * - remplace le placeholder cassé
 *
 * Usage: php Database/fix_article_images.php
 */
define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/Core/Database.php';

$pdo = Database::getInstance()->getConnection();

$migration = ROOT_PATH . '/Database/migrations/add_article_attachments.sql';
$pdo->exec(file_get_contents($migration));
echo "Table article_attachments OK\n";

$articles = $pdo->query("SELECT id, title FROM articles ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$existing = (int) $pdo->query("SELECT COUNT(*) FROM article_attachments")->fetchColumn();
echo "Articles: " . count($articles) . " | Attachments: {$existing}\n";

$uploadDir = ROOT_PATH . '/Public/uploads/articles';
$files = glob($uploadDir . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) ?: [];
$files = array_values(array_filter($files, function ($f) {
    return strpos(basename($f), 'thumb_') !== 0;
}));

echo "Fichiers upload: " . count($files) . "\n";

if ($existing === 0 && !empty($articles) && !empty($files)) {
    $stmt = $pdo->prepare(
        "INSERT INTO article_attachments
        (article_id, file_name, original_name, file_path, file_type, mime_type, file_size, sort_order)
        VALUES (:article_id, :file_name, :original_name, :file_path, 'image', :mime_type, :file_size, 0)"
    );

    foreach ($articles as $i => $article) {
        if (!isset($files[$i])) {
            break;
        }
        $path = $files[$i];
        $name = basename($path);
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($path) ?: 'image/jpeg';

        $stmt->execute([
            'article_id' => $article['id'],
            'file_name' => $name,
            'original_name' => $name,
            'file_path' => 'uploads/articles/' . $name,
            'mime_type' => $mime,
            'file_size' => filesize($path),
        ]);

        // Définir aussi featured_image pour compatibilité
        $pdo->prepare("UPDATE articles SET featured_image = :img WHERE id = :id AND (featured_image IS NULL OR featured_image = '')")
            ->execute(['img' => 'uploads/articles/' . $name, 'id' => $article['id']]);

        echo "Lié {$name} -> article #{$article['id']} ({$article['title']})\n";
    }
} else {
    echo "Seed attachments ignoré (déjà peuplé ou fichiers manquants).\n";
}

// Placeholder
$placeholder = ROOT_PATH . '/Public/assets/images/article-placeholder.jpg';
$sourceCandidates = array_merge(
    $files,
    glob(ROOT_PATH . '/Public/uploads/carousel/*.{jpg,jpeg,png}', GLOB_BRACE) ?: []
);

if (!empty($sourceCandidates)) {
    $src = $sourceCandidates[0];
    if (!copy($src, $placeholder)) {
        echo "Échec copie placeholder\n";
    } else {
        echo "Placeholder remplacé (" . filesize($placeholder) . " octets)\n";
    }
}

echo "Terminé.\n";
