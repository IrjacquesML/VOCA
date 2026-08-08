<?php
/**
 * Modèle pour la gestion des utilisateurs
 */
class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Authentifie un utilisateur
     * @param string $username
     * @param string $password
     * @return array|false
     */
    public function authenticate($username, $password) {
        $sql = "SELECT * FROM users WHERE username = :username OR email = :email";
        $user = $this->db->fetch($sql, ['username' => $username, 'email' => $username]);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Mettre à jour la date de dernière connexion
            $this->updateLastLogin($user['id']);
            return $user;
        }
        
        return false;
    }
    
    /**
     * Récupère un utilisateur par son ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }
    
    /**
     * Récupère un utilisateur par son username
     * @param string $username
     * @return array|false
     */
    public function getByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = :username";
        return $this->db->fetch($sql, ['username' => $username]);
    }
    
    /**
     * Récupère un utilisateur par son email
     * @param string $email
     * @return array|false
     */
    public function getByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        return $this->db->fetch($sql, ['email' => $email]);
    }
    
    /**
     * Crée un nouvel utilisateur
     * @param array $data
     * @return int
     */
    public function create($data) {
        $userData = [
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'] ?? 'redactor'
        ];
        
        return $this->db->insert('users', $userData);
    }
    
    /**
     * Met à jour un utilisateur
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $updateData = [];
        
        if (isset($data['username'])) {
            $updateData['username'] = $data['username'];
        }
        
        if (isset($data['email'])) {
            $updateData['email'] = $data['email'];
        }
        
        if (isset($data['password'])) {
            $updateData['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        if (isset($data['role'])) {
            $updateData['role'] = $data['role'];
        }
        
        if (empty($updateData)) {
            return false;
        }
        
        return $this->db->update('users', $updateData, 'id = :id', ['id' => $id]) > 0;
    }
    
    /**
     * Supprime un utilisateur
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        return $this->db->delete('users', 'id = :id', ['id' => $id]) > 0;
    }
    
    /**
     * Vérifie si un username existe déjà
     * @param string $username
     * @param int $excludeId
     * @return bool
     */
    public function usernameExists($username, $excludeId = null) {
        $sql = "SELECT id FROM users WHERE username = :username";
        $params = ['username' => $username];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        return $this->db->fetch($sql, $params) !== false;
    }
    
    /**
     * Vérifie si un email existe déjà
     * @param string $email
     * @param int $excludeId
     * @return bool
     */
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT id FROM users WHERE email = :email";
        $params = ['email' => $email];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        return $this->db->fetch($sql, $params) !== false;
    }
    
    /**
     * Met à jour la date de dernière connexion
     * @param int $id
     * @return bool
     */
    private function updateLastLogin($id) {
        return $this->db->update('users', ['updated_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]) > 0;
    }
    
    /**
     * Récupère tous les utilisateurs
     * @return array
     */
    public function getAll() {
        $sql = "SELECT * FROM users ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Compte le nombre d'utilisateurs par rôle
     * @return array
     */
    public function countByRole() {
        $sql = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Vérifie si l'utilisateur a le rôle d'administrateur
     * @param int $id
     * @return bool
     */
    public function isAdmin($id) {
        $sql = "SELECT role FROM users WHERE id = :id";
        $result = $this->db->fetch($sql, ['id' => $id]);
        return $result && $result['role'] === 'admin';
    }
    
    /**
     * Vérifie si l'utilisateur a le rôle de rédacteur ou d'administrateur
     * @param int $id
     * @return bool
     */
    public function canEdit($id) {
        $sql = "SELECT role FROM users WHERE id = :id";
        $result = $this->db->fetch($sql, ['id' => $id]);
        return $result && in_array($result['role'], ['admin', 'redactor']);
    }
}
