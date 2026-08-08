<?php
/**
 * Classe de gestion de la base de données
 * Pattern Singleton pour assurer une seule connexion
 */
class Database {
    private static $instance = null;
    private $pdo;
    private $host = 'localhost';
    private $dbname = 'voca_db';
    private $username = 'root';
    private $password = '';
    
    /**
     * Constructeur privé pour le pattern Singleton
     */
    private function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ];
            
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de données : ' . $e->getMessage());
        }
    }
    
    /**
     * Récupère l'instance unique de la base de données
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Récupère l'objet PDO
     * @return PDO
     */
    public function getConnection() {
        return $this->pdo;
    }
    
    /**
     * Exécute une requête préparée
     * @param string $sql
     * @param array $params
     * @return PDOStatement
     */
    public function prepare($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    
    /**
     * Récupère une seule ligne
     * @param string $sql
     * @param array $params
     * @return array|false
     */
    public function fetch($sql, $params = []) {
        return $this->prepare($sql, $params)->fetch();
    }
    
    /**
     * Récupère plusieurs lignes
     * @param string $sql
     * @param array $params
     * @return array
     */
    public function fetchAll($sql, $params = []) {
        return $this->prepare($sql, $params)->fetchAll();
    }
    
    /**
     * Insère des données et retourne l'ID
     * @param string $table
     * @param array $data - tableau associatif avec clés nommées ['colonne' => 'valeur']
     * @return int
     */
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        
        // Générer les paramètres nommés :colonne
        $namedParams = [];
        foreach ($data as $key => $value) {
            $namedParams[] = ":$key";
        }
        $placeholders = implode(', ', $namedParams);
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        
        $this->prepare($sql, $data);
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Met à jour des données
     * @param string $table
     * @param array $data - tableau associatif avec clés nommées ['colonne' => 'valeur']
     * @param string $where - clause WHERE avec paramètres nommés, ex: "id = :id"
     * @param array $whereParams - tableau associatif avec clés nommées ['id' => 1]
     * @return int
     */
    public function update($table, $data, $where, $whereParams = []) {
        // Générer les clauses SET avec paramètres nommés (:colonne)
        $setClause = [];
        foreach ($data as $key => $value) {
            $setClause[] = "$key = :$key";
        }
        $setClause = implode(', ', $setClause);
        
        $sql = "UPDATE $table SET $setClause WHERE $where";
        
        // Fusionner les paramètres (tous associatifs avec clés nommées)
        $params = array_merge($data, $whereParams);
        
        $stmt = $this->prepare($sql, $params);
        return $stmt->rowCount();
    }
    
    /**
     * Supprime des données
     * @param string $table
     * @param string $where - clause WHERE avec paramètres nommés, ex: "id = :id"
     * @param array $params - tableau associatif avec clés nommées ['id' => 1]
     * @return int
     */
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = $this->prepare($sql, $params);
        return $stmt->rowCount();
    }
    
    /**
     * Démarre une transaction
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }
    
    /**
     * Valide une transaction
     */
    public function commit() {
        return $this->pdo->commit();
    }
    
    /**
     * Annule une transaction
     */
    public function rollback() {
        return $this->pdo->rollBack();
    }
    
    /**
     * Empêche le clonage de l'instance
     */
    private function __clone() {}
    
    /**
     * Empêche la désérialisation de l'instance
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
