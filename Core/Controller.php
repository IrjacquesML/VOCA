<?php
/**
 * Classe de base pour les contrôleurs
 * Fournit des méthodes communes pour tous les contrôleurs
 */
abstract class Controller {
    protected $db;
    
    /**
     * Constructeur
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Charge une vue avec Tailwind CSS
     * @param string $view
     * @param array $data
     * @return void
     */
    protected function viewTailwind($view, $data = []) {
        // Extraire les données pour les rendre accessibles dans la vue
        extract($data);
        
        // Inclure le header Tailwind
        require_once __DIR__ . '/../Views/layouts/header-tailwind.php';
        
        // Inclure la vue demandée
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Vue non trouvée : $view");
        }
        
        // Inclure le footer Tailwind
        require_once __DIR__ . '/../Views/layouts/footer-tailwind.php';
    }
    
    /**
     * Charge une vue
     * @param string $view
     * @param array $data
     * @return void
     */
    protected function view($view, $data = []) {
        // Ajouter le baseUrl aux données
        $data['baseUrl'] = defined('BASE_URL') ? BASE_URL : '/voca_web/Public/';
        
        // Extraire les données pour les rendre accessibles dans la vue
        extract($data);
        
        // Inclure le header
        require_once __DIR__ . '/../Views/layouts/header.php';
        
        // Inclure la vue demandée
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Vue non trouvée : $view");
        }
        
        // Inclure le footer
        require_once __DIR__ . '/../Views/layouts/footer.php';
    }
    
    /**
     * Charge une vue pour l'administration
     * @param string $view
     * @param array $data
     * @return void
     */
    protected function adminView($view, $data = []) {
        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            header('Location: /admin/login');
            exit;
        }
        
        extract($data);
        
        // Inclure le header admin
        require_once __DIR__ . '/../Views/admin/layouts/header.php';
        
        // Inclure la vue demandée
        $viewFile = __DIR__ . '/../Views/admin/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Vue admin non trouvée : $view");
        }
        
        // Inclure le footer admin
        require_once __DIR__ . '/../Views/admin/layouts/footer.php';
    }
    
    /**
     * Redirige vers une URL
     * @param string $url
     * @return void
     */
    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
    
    /**
     * Retourne une réponse JSON
     * @param mixed $data
     * @param int $statusCode
     * @return void
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Génère un token CSRF
     * @return string
     */
    protected function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Vérifie le token CSRF
     * @param string $token
     * @return bool
     */
    protected function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Nettoie les entrées utilisateur
     * @param string $input
     * @return string
     */
    protected function sanitize($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Valide un email
     * @param string $email
     * @return bool
     */
    protected function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Affiche un message flash
     * @param string $type
     * @param string $message
     * @return void
     */
    protected function setFlashMessage($type, $message) {
        $_SESSION['flash'][$type] = $message;
    }
    
    /**
     * Récupère et supprime les messages flash
     * @return array
     */
    protected function getFlashMessages() {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }
}
