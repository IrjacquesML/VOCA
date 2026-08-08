<?php
/**
 * Modèle pour la gestion des articles
 */
class Article {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Récupère tous les articles publiés
     * @param int $limit
     * @return array
     */
    public function getAllPublished($limit = null) {
        $sql = "SELECT 
                    a.*, 
                    u.username as author_name,
                    (
                        SELECT aa.file_path
                        FROM article_attachments aa
                        WHERE aa.article_id = a.id
                          AND aa.file_type = 'image'
                        ORDER BY aa.sort_order ASC, aa.created_at ASC
                        LIMIT 1
                    ) AS attachment_image
                FROM articles a 
                LEFT JOIN users u ON a.author_id = u.id 
                WHERE a.status = 'published' 
                ORDER BY a.published_at DESC, a.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit";
            return $this->db->fetchAll($sql, ['limit' => $limit]);
        }
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Récupère les derniers articles publiés
     * @param int $count
     * @return array
     */
    public function getLatest($count = 3) {
        $sql = "SELECT 
                    a.*, 
                    u.username as author_name,
                    (
                        SELECT aa.file_path
                        FROM article_attachments aa
                        WHERE aa.article_id = a.id
                          AND aa.file_type = 'image'
                        ORDER BY aa.sort_order ASC, aa.created_at ASC
                        LIMIT 1
                    ) AS attachment_image
                FROM articles a 
                LEFT JOIN users u ON a.author_id = u.id 
                WHERE a.status = 'published' 
                ORDER BY a.published_at DESC, a.created_at DESC 
                LIMIT :count";
        
        return $this->db->fetchAll($sql, ['count' => $count]);
    }
    
    /**
     * Récupère un article par son slug
     * @param string $slug
     * @return array|false
     */
    public function getBySlug($slug) {
        $sql = "SELECT a.*, u.username as author_name,
                    (
                        SELECT aa.file_path
                        FROM article_attachments aa
                        WHERE aa.article_id = a.id
                          AND aa.file_type = 'image'
                        ORDER BY aa.sort_order ASC, aa.created_at ASC
                        LIMIT 1
                    ) AS attachment_image
                FROM articles a 
                LEFT JOIN users u ON a.author_id = u.id 
                WHERE a.slug = :slug AND a.status = 'published'";
        
        return $this->db->fetch($sql, ['slug' => $slug]);
    }
    
    /**
     * Récupère un article par son ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT a.*, u.username as author_name 
                FROM articles a 
                LEFT JOIN users u ON a.author_id = u.id 
                WHERE a.id = :id";
        
        return $this->db->fetch($sql, ['id' => $id]);
    }
    
    /**
     * Crée un nouvel article
     * @param array $data
     * @return int
     */
    public function create($data) {
        // Générer un slug unique
        $slug = $this->generateSlug($data['title']);
        
        $articleData = [
            'title' => $data['title'],
            'slug' => $slug,
            'content' => $data['content'],
            'excerpt' => $data['excerpt'] ?? '',
            'featured_image' => $data['featured_image'] ?? '',
            'author_id' => $data['author_id'],
            'status' => $data['status'] ?? 'draft'
        ];
        
        // Si l'article est publié, ajouter la date de publication
        if ($articleData['status'] === 'published') {
            $articleData['published_at'] = date('Y-m-d H:i:s');
        }
        
        return $this->db->insert('articles', $articleData);
    }
    
    /**
     * Met à jour un article
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $updateData = [];
        
        if (isset($data['title'])) {
            $updateData['title'] = $data['title'];
            // Regénérer le slug si le titre change
            $updateData['slug'] = $this->generateSlug($data['title'], $id);
        }
        
        if (isset($data['content'])) {
            $updateData['content'] = $data['content'];
        }
        
        if (isset($data['excerpt'])) {
            $updateData['excerpt'] = $data['excerpt'];
        }
        
        if (isset($data['featured_image'])) {
            $updateData['featured_image'] = $data['featured_image'];
        }
        
        if (isset($data['status'])) {
            $updateData['status'] = $data['status'];
            // Si l'article est publié pour la première fois
            if ($data['status'] === 'published') {
                $current = $this->getById($id);
                if ($current && $current['status'] !== 'published') {
                    $updateData['published_at'] = date('Y-m-d H:i:s');
                }
            }
        }
        
        if (empty($updateData)) {
            return false;
        }
        
        return $this->db->update('articles', $updateData, 'id = :id', ['id' => $id]) > 0;
    }
    
    /**
     * Supprime un article
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        return $this->db->delete('articles', 'id = :id', ['id' => $id]) > 0;
    }
    
    /**
     * Recherche des articles
     * @param string $query
     * @param int $limit
     * @return array
     */
    public function search($query, $limit = 10) {
        $sql = "SELECT a.*, u.username as author_name 
                FROM articles a 
                LEFT JOIN users u ON a.author_id = u.id 
                WHERE a.status = 'published' 
                AND (a.title LIKE :query OR a.content LIKE :query OR a.excerpt LIKE :query)
                ORDER BY a.published_at DESC 
                LIMIT :limit";
        
        $searchTerm = '%' . $query . '%';
        return $this->db->fetchAll($sql, [
            'query' => $searchTerm,
            'limit' => $limit
        ]);
    }
    
    /**
     * Compte le nombre total d'articles publiés
     * @return int
     */
    public function countPublished() {
        $sql = "SELECT COUNT(*) as count FROM articles WHERE status = 'published'";
        $result = $this->db->fetch($sql);
        return $result['count'] ?? 0;
    }
    
    /**
     * Génère un slug unique à partir d'un titre
     * @param string $title
     * @param int $excludeId
     * @return string
     */
    private function generateSlug($title, $excludeId = null) {
        $slug = strtolower($title);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // Vérifier si le slug existe déjà
        $originalSlug = $slug;
        $counter = 1;
        
        while (true) {
            $sql = "SELECT id FROM articles WHERE slug = :slug";
            $params = ['slug' => $slug];
            
            if ($excludeId) {
                $sql .= " AND id != :exclude_id";
                $params['exclude_id'] = $excludeId;
            }
            
            $existing = $this->db->fetch($sql, $params);
            
            if (!$existing) {
                break;
            }
            
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    /**
     * Récupère tous les articles (y compris les brouillons) pour l'admin
     * @return array
     */
    public function getAllForAdmin() {
        $sql = "SELECT a.*, u.username as author_name 
                FROM articles a 
                LEFT JOIN users u ON a.author_id = u.id 
                ORDER BY a.created_at DESC";
        
        return $this->db->fetchAll($sql);
    }

    /**
     * Construit l'URL publique d'une image d'article
     * @param array $article Ligne article (featured_image / attachment_image)
     * @return string|null
     */
    public static function resolveImageUrl(array $article) {
        $candidates = [];

        if (!empty($article['featured_image'])) {
            $candidates[] = $article['featured_image'];
        }
        if (!empty($article['attachment_image'])) {
            $candidates[] = $article['attachment_image'];
        }

        foreach ($candidates as $raw) {
            $raw = trim((string) $raw);
            if ($raw === '') {
                continue;
            }

            if (preg_match('#^https?://#i', $raw) || strpos($raw, '//') === 0) {
                return $raw;
            }

            $raw = ltrim($raw, '/');

            // Chemins déjà relatifs au dossier Public/
            if (strpos($raw, 'uploads/') === 0 || strpos($raw, 'assets/') === 0) {
                return rtrim(BASE_URL, '/') . '/' . $raw;
            }

            // Ancien format : fichier dans assets/images/
            return rtrim(IMAGES_URL, '/') . '/' . $raw;
        }

        return null;
    }
}
