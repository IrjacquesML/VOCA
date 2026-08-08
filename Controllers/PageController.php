<?php
/**
 * Contrôleur pour les pages publiques
 */
class PageController extends Controller {
    private $articleModel;
    private $contactModel;
    private $carouselModel;
    
    public function __construct() {
        parent::__construct();
        $this->articleModel = new Article();
        $this->contactModel = new Contact();
        $this->carouselModel = new CarouselImage();
    }
    
    /**
     * Page d'accueil
     */
    public function index() {
        $latestArticles = $this->articleModel->getLatest(3);
        $carouselImages = $this->carouselModel->getActive();
        
        $this->view('home', [
            'pageTitle' => 'Accueil',
            'pageDescription' => 'VOCA - Victimes d\'Oppressions, Catastrophes et Atrocités. Aide humanitaire mondiale.',
            'latestArticles' => $latestArticles,
            'carouselImages' => $carouselImages,
            'carouselModel' => $this->carouselModel
        ]);
    }
    
    /**
     * Page À propos
     */
    public function about() {
        $settings = $this->getSiteSettings();
        
        $this->view('about', [
            'settings' => $settings
        ]);
    }
       /**
     * Page Service
     */
    public function service() {
        $settings = $this->getSiteSettings();
        
        $this->view('service', [
            'settings' => $settings
        ]);
    }

    /**
     * Page de contact
     */
    public function contact() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleContactForm();
        }
        
        $this->view('contact');
    }
    
    /**
     * Page des actualités
     */
    public function news() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 6;
        $offset = ($page - 1) * $limit;
        
        $articles = $this->articleModel->getAllPublished();
        $totalArticles = $this->articleModel->countPublished();
        $totalPages = ceil($totalArticles / $limit);
        
        // Paginer les résultats
        $paginatedArticles = array_slice($articles, $offset, $limit);
        
        $this->view('news', [
            'articles' => $paginatedArticles,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalArticles' => $totalArticles
        ]);
    }
    
    /**
     * Détail d'un article
     */
    public function article($slug) {
        $article = $this->articleModel->getBySlug($slug);
        
        if (!$article) {
            $this->notFound();
            return;
        }
        
        $this->view('article', [
            'article' => $article
        ]);
    }
    
    /**
     * Détail d'un article par ID (route alternative)
     */
    public function show($id) {
        $article = $this->articleModel->getById($id);
        
        if (!$article || $article['status'] !== 'published') {
            $this->notFound();
            return;
        }
        
        $this->view('article', [
            'article' => $article
        ]);
    }
    
    /**
     * Page 404
     */
    public function notFound() {
        http_response_code(404);
        $this->view('404', [
            'pageTitle' => 'Page non trouvée',
            'pageDescription' => 'La page que vous cherchez n\'existe pas.'
        ]);
    }
    
    /**
     * Traitement du formulaire de contact
     */
    private function handleContactForm() {
        $data = [
            'name' => $this->sanitize($_POST['name'] ?? ''),
            'email' => $this->sanitize($_POST['email'] ?? ''),
            'subject' => $this->sanitize($_POST['subject'] ?? ''),
            'message' => $this->sanitize($_POST['message'] ?? '')
        ];
        
        // Validation CSRF
        if (!$this->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->setFlashMessage('error', 'Erreur de sécurité, veuillez réessayer.');
            $this->redirect('/contact');
            return;
        }
        
        // Validation des données
        $errors = $this->contactModel->validate($data);
        
        if (!empty($errors)) {
            $this->setFlashMessage('error', 'Veuillez corriger les erreurs du formulaire.');
            $this->view('contact', [
                'data' => $data,
                'errors' => $errors
            ]);
            return;
        }
        
        // Enregistrement du message
        try {
            $this->contactModel->create($data);
            $this->setFlashMessage('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
            $this->redirect('/contact');
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'Une erreur est survenue lors de l\'envoi de votre message. Veuillez réessayer.');
            $this->view('contact', [
                'data' => $data,
                'errors' => []
            ]);
        }
    }
    
    /**
     * Récupère les paramètres du site
     */
    private function getSiteSettings() {
        $sql = "SELECT setting_key, setting_value FROM settings";
        $results = $this->db->fetchAll($sql);
        
        $settings = [];
        foreach ($results as $result) {
            $settings[$result['setting_key']] = $result['setting_value'];
        }
        
        return $settings;
    }
}
