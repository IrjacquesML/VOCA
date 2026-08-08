<?php
/**
 * Modèle pour la gestion des contacts
 */
class Contact {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Enregistre un nouveau message de contact
     * @param array $data
     * @return int
     */
    public function create($data) {
        $contactData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
        ];
        
        return $this->db->insert('contacts', $contactData);
    }
    
    /**
     * Récupère tous les messages de contact
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT * FROM contacts ORDER BY created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
            return $this->db->fetchAll($sql, ['limit' => $limit, 'offset' => $offset]);
        }
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Récupère un message de contact par son ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT * FROM contacts WHERE id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }
    
    /**
     * Supprime un message de contact
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        return $this->db->delete('contacts', 'id = :id', ['id' => $id]) > 0;
    }
    
    /**
     * Compte le nombre total de messages
     * @return int
     */
    public function count() {
        $sql = "SELECT COUNT(*) as count FROM contacts";
        $result = $this->db->fetch($sql);
        return $result['count'] ?? 0;
    }
    
    /**
     * Recherche des messages de contact
     * @param string $query
     * @param int $limit
     * @return array
     */
    public function search($query, $limit = 10) {
        $sql = "SELECT * FROM contacts 
                WHERE name LIKE :query OR email LIKE :query OR subject LIKE :query OR message LIKE :query
                ORDER BY created_at DESC 
                LIMIT :limit";
        
        $searchTerm = '%' . $query . '%';
        return $this->db->fetchAll($sql, [
            'query' => $searchTerm,
            'limit' => $limit
        ]);
    }
    
    /**
     * Récupère les messages récents
     * @param int $days
     * @return array
     */
    public function getRecent($days = 7) {
        $sql = "SELECT * FROM contacts 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL :day DAY)
                ORDER BY created_at DESC";
        
        return $this->db->fetchAll($sql, ['day' => $days]);
    }
    
    /**
     * Valide les données du formulaire de contact
     * @param array $data
     * @return array
     */
    public function validate($data) {
        $errors = [];
        
        // Validation du nom
        if (empty($data['name'])) {
            $errors['name'] = 'Le nom est requis';
        } elseif (strlen($data['name']) < 2) {
            $errors['name'] = 'Le nom doit contenir au moins 2 caractères';
        } elseif (strlen($data['name']) > 100) {
            $errors['name'] = 'Le nom ne peut pas dépasser 100 caractères';
        }
        
        // Validation de l'email
        if (empty($data['email'])) {
            $errors['email'] = 'L\'email est requis';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide';
        }
        
        // Validation du sujet
        if (empty($data['subject'])) {
            $errors['subject'] = 'Le sujet est requis';
        } elseif (strlen($data['subject']) < 3) {
            $errors['subject'] = 'Le sujet doit contenir au moins 3 caractères';
        } elseif (strlen($data['subject']) > 255) {
            $errors['subject'] = 'Le sujet ne peut pas dépasser 255 caractères';
        }
        
        // Validation du message
        if (empty($data['message'])) {
            $errors['message'] = 'Le message est requis';
        } elseif (strlen($data['message']) < 10) {
            $errors['message'] = 'Le message doit contenir au moins 10 caractères';
        } elseif (strlen($data['message']) > 5000) {
            $errors['message'] = 'Le message ne peut pas dépasser 5000 caractères';
        }
        
        return $errors;
    }
}
