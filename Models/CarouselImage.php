<?php
/**
 * Modèle pour les images du carrousel d'accueil
 */
class CarouselImage {
    private $db;
    private $uploadPath;
    private $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private $maxSize = 10 * 1024 * 1024; // 10 MB

    public function __construct() {
        $this->db = Database::getInstance();
        $this->uploadPath = __DIR__ . '/../Public/uploads/carousel/';

        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    /**
     * Images actives pour le front (ordre d'affichage)
     */
    public function getActive() {
        $sql = "SELECT * FROM carousel_images
                WHERE is_active = 1
                ORDER BY sort_order ASC, id ASC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Toutes les images (admin)
     */
    public function getAll() {
        $sql = "SELECT * FROM carousel_images
                ORDER BY sort_order ASC, id ASC";
        return $this->db->fetchAll($sql);
    }

    public function getById($id) {
        return $this->db->fetch(
            "SELECT * FROM carousel_images WHERE id = :id",
            ['id' => $id]
        );
    }

    public function count() {
        return (int) $this->db->fetch(
            "SELECT COUNT(*) AS total FROM carousel_images"
        )['total'];
    }

    /**
     * Crée une image (avec upload optionnel déjà traité)
     */
    public function create(array $data) {
        return $this->db->insert('carousel_images', [
            'title' => $data['title'] ?? null,
            'alt_text' => $data['alt_text'],
            'file_name' => $data['file_name'],
            'original_name' => $data['original_name'],
            'file_path' => $data['file_path'],
            'mime_type' => $data['mime_type'],
            'file_size' => $data['file_size'],
            'sort_order' => $data['sort_order'] ?? $this->getNextSortOrder(),
            'is_active' => isset($data['is_active']) ? (int) (bool) $data['is_active'] : 1,
        ]);
    }

    public function update($id, array $data) {
        $payload = [];

        foreach (['title', 'alt_text', 'sort_order', 'is_active'] as $field) {
            if (array_key_exists($field, $data)) {
                $payload[$field] = $data[$field];
            }
        }

        foreach (['file_name', 'original_name', 'file_path', 'mime_type', 'file_size'] as $field) {
            if (array_key_exists($field, $data)) {
                $payload[$field] = $data[$field];
            }
        }

        if (empty($payload)) {
            return 0;
        }

        return $this->db->update(
            'carousel_images',
            $payload,
            'id = :id',
            ['id' => $id]
        );
    }

    public function delete($id) {
        $image = $this->getById($id);
        if (!$image) {
            return false;
        }

        $this->deleteFile($image['file_path']);
        return $this->db->delete('carousel_images', 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Upload un fichier image et retourne les métadonnées ou une erreur
     * @return array{success?:bool,error?:string,file_name?:string,...}
     */
    public function processUpload(array $file) {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Erreur lors du téléchargement du fichier.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']) ?: ($file['type'] ?? '');

        if (!in_array($mimeType, $this->allowedTypes, true)) {
            return ['error' => 'Type de fichier non supporté. Formats acceptés : JPG, PNG, GIF, WebP.'];
        }

        if ($file['size'] > $this->maxSize) {
            return ['error' => 'Le fichier est trop volumineux (max. 10 Mo).'];
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($extension, $allowedExt, true)) {
            $map = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
            ];
            $extension = $map[$mimeType] ?? 'jpg';
        }

        $newFileName = uniqid('carousel_', true) . '.' . $extension;
        $destination = $this->uploadPath . $newFileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['error' => 'Impossible de sauvegarder le fichier.'];
        }

        return [
            'success' => true,
            'file_name' => $newFileName,
            'original_name' => $file['name'],
            'file_path' => 'uploads/carousel/' . $newFileName,
            'mime_type' => $mimeType,
            'file_size' => (int) $file['size'],
        ];
    }

    /**
     * Importe un fichier déjà présent sur le disque (seed)
     */
    public function importExistingFile($absolutePath, $altText, $title = null, $sortOrder = 0) {
        if (!is_file($absolutePath)) {
            return ['error' => 'Fichier introuvable.'];
        }

        $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));
        $newFileName = uniqid('carousel_', true) . '.' . $extension;
        $destination = $this->uploadPath . $newFileName;

        if (!copy($absolutePath, $destination)) {
            return ['error' => 'Copie impossible.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($destination) ?: 'image/jpeg';

        $id = $this->create([
            'title' => $title,
            'alt_text' => $altText,
            'file_name' => $newFileName,
            'original_name' => basename($absolutePath),
            'file_path' => 'uploads/carousel/' . $newFileName,
            'mime_type' => $mimeType,
            'file_size' => filesize($destination),
            'sort_order' => $sortOrder,
            'is_active' => 1,
        ]);

        return ['success' => true, 'id' => $id];
    }

    public function getPublicUrl(array $image) {
        $path = ltrim($image['file_path'] ?? '', '/');
        if ($path === '') {
            return '';
        }

        // Ancien format assets/images/...
        if (strpos($path, 'assets/') === 0) {
            return rtrim(BASE_URL, '/') . '/' . $path;
        }

        return rtrim(BASE_URL, '/') . '/' . $path;
    }

    private function getNextSortOrder() {
        $row = $this->db->fetch("SELECT COALESCE(MAX(sort_order), -1) AS max_order FROM carousel_images");
        return ((int) ($row['max_order'] ?? -1)) + 1;
    }

    private function deleteFile($relativePath) {
        if (empty($relativePath)) {
            return;
        }

        $absolute = __DIR__ . '/../Public/' . ltrim($relativePath, '/');
        if (is_file($absolute)) {
            @unlink($absolute);
        }
    }
}
