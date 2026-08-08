<?php
/**
 * Modèle pour la gestion des pièces jointes des articles
 */
class ArticleAttachment {
    private $db;
    private $uploadPath;
    private $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private $allowedVideoTypes = ['video/mp4', 'video/webm', 'video/ogg'];
    private $maxImageSize = 10 * 1024 * 1024; // 10 MB
    private $maxVideoSize = 100 * 1024 * 1024; // 100 MB
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->uploadPath = __DIR__ . '/../Public/uploads/articles/';
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }
    
    /**
     * Récupère toutes les pièces jointes d'un article
     * @param int $articleId
     * @return array
     */
    public function getByArticleId($articleId) {
        $sql = "SELECT * FROM article_attachments 
                WHERE article_id = :article_id 
                ORDER BY sort_order ASC, created_at ASC";
        return $this->db->fetchAll($sql, ['article_id' => $articleId]);
    }
    
    /**
     * Récupère une pièce jointe par son ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT * FROM article_attachments WHERE id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }
    
    /**
     * Upload et sauvegarde une pièce jointe
     * @param int $articleId
     * @param array $file Données du fichier $_FILES
     * @return array|false
     */
    public function upload($articleId, $file) {
        // Vérifier les erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            error_log("Erreur upload fichier: " . $file['error']);
            return ['error' => 'Erreur lors du téléchargement du fichier.'];
        }
        
        // Déterminer le type de fichier
        $fileType = $this->getFileType($file['type']);
        if (!$fileType) {
            return ['error' => 'Type de fichier non supporté. Types acceptés: JPG, PNG, GIF, WebP, MP4, WebM, OGG.'];
        }
        
        // Vérifier la taille
        $maxSize = $fileType === 'image' ? $this->maxImageSize : $this->maxVideoSize;
        if ($file['size'] > $maxSize) {
            $maxSizeMB = $maxSize / (1024 * 1024);
            return ['error' => "Le fichier est trop volumineux. Taille maximale: {$maxSizeMB} MB."];
        }
        
        // Générer un nom de fichier unique
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFileName = uniqid() . '_' . time() . '.' . strtolower($extension);
        $filePath = $this->uploadPath . $newFileName;
        
        // Déplacer le fichier
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            error_log("Échec du déplacement du fichier vers: " . $filePath);
            return ['error' => 'Erreur lors de la sauvegarde du fichier.'];
        }
        
        // Créer une miniature pour les images
        $thumbnailPath = null;
        if ($fileType === 'image') {
            $thumbnailPath = $this->createThumbnail($filePath);
        }
        
        // Sauvegarder en base de données
        $data = [
            'article_id' => $articleId,
            'file_name' => $newFileName,
            'original_name' => $file['name'],
            'file_path' => 'uploads/articles/' . $newFileName,
            'file_type' => $fileType,
            'mime_type' => $file['type'],
            'file_size' => $file['size'],
            'sort_order' => $this->getNextSortOrder($articleId)
        ];
        
        $attachmentId = $this->db->insert('article_attachments', $data);
        
        if ($attachmentId) {
            return [
                'success' => true,
                'id' => $attachmentId,
                'file_name' => $newFileName,
                'original_name' => $file['name'],
                'file_type' => $fileType,
                'file_path' => $data['file_path'],
                'thumbnail_path' => $thumbnailPath
            ];
        }
        
        return ['error' => 'Erreur lors de la sauvegarde en base de données.'];
    }
    
    /**
     * Upload multiple files
     * @param int $articleId
     * @param array $files Array de $_FILES
     * @return array
     */
    public function uploadMultiple($articleId, $files) {
        $results = [
            'success' => [],
            'errors' => []
        ];
        
        // Réorganiser le tableau de fichiers si nécessaire
        $fileArray = $this->reArrayFiles($files);
        
        foreach ($fileArray as $file) {
            $result = $this->upload($articleId, $file);
            if (isset($result['success'])) {
                $results['success'][] = $result;
            } else {
                $results['errors'][] = [
                    'file' => $file['name'],
                    'error' => $result['error']
                ];
            }
        }
        
        return $results;
    }
    
    /**
     * Supprime une pièce jointe
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $attachment = $this->getById($id);
        if (!$attachment) {
            return false;
        }
        
        // Supprimer le fichier physique
        $filePath = $this->uploadPath . $attachment['file_name'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        // Supprimer la miniature si elle existe
        $thumbnailPath = $this->uploadPath . 'thumb_' . $attachment['file_name'];
        if (file_exists($thumbnailPath)) {
            unlink($thumbnailPath);
        }
        
        // Supprimer de la base de données
        $this->db->prepare(
            "DELETE FROM article_attachments WHERE id = :id",
            ['id' => $id]
        );
        
        return true;
    }
    
    /**
     * Supprime toutes les pièces jointes d'un article
     * @param int $articleId
     * @return bool
     */
    public function deleteByArticleId($articleId) {
        $attachments = $this->getByArticleId($articleId);
        
        foreach ($attachments as $attachment) {
            $this->delete($attachment['id']);
        }
        
        return true;
    }
    
    /**
     * Met à jour l'ordre de tri des pièces jointes
     * @param int $id
     * @param int $sortOrder
     * @return bool
     */
    public function updateSortOrder($id, $sortOrder) {
        $this->db->prepare(
            "UPDATE article_attachments SET sort_order = :sort_order WHERE id = :id",
            ['sort_order' => $sortOrder, 'id' => $id]
        );
        return true;
    }
    
    /**
     * Détermine le type de fichier
     * @param string $mimeType
     * @return string|false
     */
    private function getFileType($mimeType) {
        if (in_array($mimeType, $this->allowedImageTypes)) {
            return 'image';
        }
        if (in_array($mimeType, $this->allowedVideoTypes)) {
            return 'video';
        }
        return false;
    }
    
    /**
     * Crée une miniature pour les images (si GD est disponible)
     * @param string $filePath
     * @return string|null
     */
    private function createThumbnail($filePath) {
        try {
            // Vérifier si l'extension GD est disponible
            if (!extension_loaded('gd') || !function_exists('imagecreatetruecolor')) {
                error_log("GD extension non disponible - miniature non créée");
                return null;
            }
            
            $info = getimagesize($filePath);
            if (!$info) {
                return null;
            }
            
            $width = $info[0];
            $height = $info[1];
            $mime = $info['mime'];
            
            // Vérifier si la fonction de création existe pour ce format
            $createFunc = null;
            $saveFunc = null;
            
            switch ($mime) {
                case 'image/jpeg':
                    if (!function_exists('imagecreatefromjpeg')) return null;
                    $createFunc = 'imagecreatefromjpeg';
                    $saveFunc = 'imagejpeg';
                    break;
                case 'image/png':
                    if (!function_exists('imagecreatefrompng')) return null;
                    $createFunc = 'imagecreatefrompng';
                    $saveFunc = 'imagepng';
                    break;
                case 'image/gif':
                    if (!function_exists('imagecreatefromgif')) return null;
                    $createFunc = 'imagecreatefromgif';
                    $saveFunc = 'imagegif';
                    break;
                case 'image/webp':
                    if (!function_exists('imagecreatefromwebp')) return null;
                    $createFunc = 'imagecreatefromwebp';
                    $saveFunc = 'imagewebp';
                    break;
                default:
                    return null;
            }
            
            // Taille maximale de la miniature
            $maxWidth = 300;
            $maxHeight = 300;
            
            // Calculer les nouvelles dimensions
            $ratio = min($maxWidth / $width, $maxHeight / $height);
            $newWidth = round($width * $ratio);
            $newHeight = round($height * $ratio);
            
            // Créer l'image source
            $source = $createFunc($filePath);
            
            if (!$source) {
                return null;
            }
            
            // Créer l'image de destination
            $thumbnail = imagecreatetruecolor($newWidth, $newHeight);
            
            if (!$thumbnail) {
                imagedestroy($source);
                return null;
            }
            
            // Conserver la transparence pour PNG
            if ($mime === 'image/png') {
                imagealphablending($thumbnail, false);
                imagesavealpha($thumbnail, true);
            }
            
            // Redimensionner
            imagecopyresampled($thumbnail, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            
            // Sauvegarder la miniature
            $pathInfo = pathinfo($filePath);
            $thumbnailPath = $pathInfo['dirname'] . '/thumb_' . $pathInfo['basename'];
            
            switch ($mime) {
                case 'image/jpeg':
                    imagejpeg($thumbnail, $thumbnailPath, 85);
                    break;
                case 'image/png':
                    imagepng($thumbnail, $thumbnailPath, 8);
                    break;
                case 'image/gif':
                    imagegif($thumbnail, $thumbnailPath);
                    break;
                case 'image/webp':
                    imagewebp($thumbnail, $thumbnailPath, 85);
                    break;
            }
            
            imagedestroy($source);
            imagedestroy($thumbnail);
            
            return 'uploads/articles/thumb_' . $pathInfo['basename'];
            
        } catch (Exception $e) {
            error_log("Erreur création miniature: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Récupère le prochain ordre de tri
     * @param int $articleId
     * @return int
     */
    private function getNextSortOrder($articleId) {
        $sql = "SELECT MAX(sort_order) as max_order FROM article_attachments WHERE article_id = :article_id";
        $result = $this->db->fetch($sql, ['article_id' => $articleId]);
        return ($result['max_order'] ?? 0) + 1;
    }
    
    /**
     * Réorganise le tableau de fichiers $_FILES
     * @param array $files
     * @return array
     */
    private function reArrayFiles($files) {
        $fileArray = [];
        $fileCount = count($files['name']);
        $fileKeys = array_keys($files);
        
        for ($i = 0; $i < $fileCount; $i++) {
            foreach ($fileKeys as $key) {
                $fileArray[$i][$key] = $files[$key][$i];
            }
        }
        
        return $fileArray;
    }
    
    /**
     * Vérifie si un fichier est une image
     * @param string $mimeType
     * @return bool
     */
    public function isImage($mimeType) {
        return in_array($mimeType, $this->allowedImageTypes);
    }
    
    /**
     * Vérifie si un fichier est une vidéo
     * @param string $mimeType
     * @return bool
     */
    public function isVideo($mimeType) {
        return in_array($mimeType, $this->allowedVideoTypes);
    }
    
    /**
     * Retourne les types de fichiers autorisés
     * @return array
     */
    public function getAllowedTypes() {
        return [
            'images' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            'videos' => ['video/mp4', 'video/webm', 'video/ogg']
        ];
    }
    
    /**
     * Retourne les extensions autorisées
     * @return array
     */
    public function getAllowedExtensions() {
        return ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'webm', 'ogg'];
    }
}
