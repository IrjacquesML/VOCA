<?php
/**
 * Contrôleur pour l'administration
 * Accès réservé aux utilisateurs avec rôle 'admin'
 */
class AdminController extends Controller {
    private $articleModel;
    private $userModel;
    private $contactModel;
    private $attachmentModel;
    private $carouselModel;
    
    /**
     * Constructeur - Vérification des permissions admin
     */
    public function __construct() {
        parent::__construct();
        
        // Vérification de session pour toutes les méthodes admin (sauf login)
        $currentAction = $_GET['route'] ?? '';
        
        // Si ce n'est pas la page de login, vérifier l'authentification
        if ($currentAction !== 'admin/login' && $currentAction !== 'admin') {
            $this->checkAdminAccess();
        }
        
        $this->articleModel = new Article();
        $this->userModel = new User();
        $this->contactModel = new Contact();
        $this->attachmentModel = new ArticleAttachment();
        $this->carouselModel = new CarouselImage();
    }
    
    /**
     * Vérifie que l'utilisateur est connecté et a le rôle admin
     * Redirige vers la page de connexion sinon
     */
    private function checkAdminAccess() {
        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            $this->setFlashMessage('error', 'Veuillez vous connecter pour accéder à l\'administration.');
            header('Location: ' . BASE_URL . 'index.php?route=admin/login');
            exit;
        }
        
        // Vérifier si l'utilisateur a le rôle admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            $this->setFlashMessage('error', 'Accès refusé. Vous devez être administrateur pour accéder à cette section.');
            header('Location: ' . BASE_URL . 'index.php?route=admin/login');
            exit;
        }
    }
    
    /**
     * Page de login
     */
    public function login() {
        // Si déjà connecté ET admin, rediriger vers le dashboard
        if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            header('Location: ' . BASE_URL . 'index.php?route=admin/dashboard');
            exit;
        }
        
        // Si connecté mais pas admin, déconnecter et afficher erreur
        if (isset($_SESSION['user_id']) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
            session_destroy();
            $this->setFlashMessage('error', 'Votre compte n\'a pas les droits d\'administration.');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLogin();
        }
        
        $this->view('admin/login');
    }
    
    /**
     * Dashboard
     */
    public function dashboard() {
        $stats = $this->getDashboardStats();
        
        $this->adminView('dashboard', [
            'stats' => $stats
        ]);
    }
    
    /**
     * Liste des articles
     */
    public function articles() {
        $articles = $this->articleModel->getAllForAdmin();
        
        $this->adminView('articles', [
            'articles' => $articles
        ]);
    }
    
    /**
     * Formulaire de création/modification d'article
     */
    public function articleForm($id = null) {
        $article = null;
        $attachments = [];
        
        if ($id) {
            $article = $this->articleModel->getById($id);
            if (!$article) {
                $this->setFlashMessage('error', 'Article non trouvé.');
                $this->redirect('/admin/articles');
                return;
            }
            // Récupérer les pièces jointes existantes
            $attachments = $this->attachmentModel->getByArticleId($id);
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleArticleForm($id);
        }
        
        $this->adminView('article_form', [
            'article' => $article,
            'isEdit' => $id !== null,
            'attachments' => $attachments
        ]);
    }
    
    /**
     * Suppression d'un article
     */
    public function deleteArticle($id) {
        $article = $this->articleModel->getById($id);
        if (!$article) {
            $this->setFlashMessage('error', 'Article non trouvé.');
            $this->redirect('/admin/articles');
            return;
        }
        
        // Vérifier les permissions (seul l'auteur ou un admin peut supprimer)
        $currentUser = $this->userModel->getById($_SESSION['user_id']);
        if ($article['author_id'] != $_SESSION['user_id'] && $currentUser['role'] !== 'admin') {
            $this->setFlashMessage('error', 'Vous n\'avez pas la permission de supprimer cet article.');
            $this->redirect('/admin/articles');
            return;
        }
        
        if ($this->articleModel->delete($id)) {
            $this->setFlashMessage('success', 'Article supprimé avec succès.');
        } else {
            $this->setFlashMessage('error', 'Erreur lors de la suppression de l\'article.');
        }
        
        $this->redirect('/admin/articles');
    }
    
    /**
     * Liste des images du carrousel
     */
    public function carousel() {
        $images = $this->carouselModel->getAll();

        $this->adminView('carousel', [
            'images' => $images,
            'carouselModel' => $this->carouselModel
        ]);
    }

    /**
     * Formulaire création / édition d'une image carrousel
     */
    public function carouselForm($id = null) {
        $image = null;

        if ($id) {
            $image = $this->carouselModel->getById($id);
            if (!$image) {
                $this->setFlashMessage('error', 'Image introuvable.');
                $this->redirect(BASE_URL . 'index.php?route=admin/carousel');
                return;
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleCarouselForm($id);
            return;
        }

        $this->adminView('carousel_form', [
            'image' => $image,
            'isEdit' => $id !== null,
            'carouselModel' => $this->carouselModel
        ]);
    }

    /**
     * Suppression d'une image du carrousel
     */
    public function deleteCarousel($id) {
        $image = $this->carouselModel->getById($id);
        if (!$image) {
            $this->setFlashMessage('error', 'Image introuvable.');
            $this->redirect(BASE_URL . 'index.php?route=admin/carousel');
            return;
        }

        if ($this->carouselModel->delete($id)) {
            $this->setFlashMessage('success', 'Image du carrousel supprimée.');
        } else {
            $this->setFlashMessage('error', 'Erreur lors de la suppression.');
        }

        $this->redirect(BASE_URL . 'index.php?route=admin/carousel');
    }

    /**
     * Traitement du formulaire carrousel
     */
    private function handleCarouselForm($id = null) {
        $data = [
            'title' => $this->sanitizeInput($_POST['title'] ?? ''),
            'alt_text' => $this->sanitizeInput($_POST['alt_text'] ?? ''),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        $errors = [];
        if ($data['alt_text'] === '') {
            $errors['alt_text'] = 'Le texte alternatif est requis.';
        }

        $hasNewFile = isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if (!$id && !$hasNewFile) {
            $errors['image'] = 'Veuillez sélectionner une image.';
        }

        $uploadMeta = null;
        if ($hasNewFile) {
            $uploadMeta = $this->carouselModel->processUpload($_FILES['image']);
            if (isset($uploadMeta['error'])) {
                $errors['image'] = $uploadMeta['error'];
            }
        }

        if (!empty($errors)) {
            $this->adminView('carousel_form', [
                'image' => $id ? $this->carouselModel->getById($id) : $data,
                'isEdit' => $id !== null,
                'errors' => $errors,
                'data' => $data,
                'carouselModel' => $this->carouselModel
            ]);
            return;
        }

        try {
            if ($id) {
                $payload = $data;
                if ($uploadMeta && isset($uploadMeta['success'])) {
                    $existing = $this->carouselModel->getById($id);
                    $payload = array_merge($payload, [
                        'file_name' => $uploadMeta['file_name'],
                        'original_name' => $uploadMeta['original_name'],
                        'file_path' => $uploadMeta['file_path'],
                        'mime_type' => $uploadMeta['mime_type'],
                        'file_size' => $uploadMeta['file_size'],
                    ]);
                    $this->carouselModel->update($id, $payload);
                    // Supprimer l'ancien fichier après succès
                    if ($existing && !empty($existing['file_path']) && $existing['file_path'] !== $uploadMeta['file_path']) {
                        $old = __DIR__ . '/../Public/' . ltrim($existing['file_path'], '/');
                        if (is_file($old)) {
                            @unlink($old);
                        }
                    }
                } else {
                    $this->carouselModel->update($id, $payload);
                }
                $this->setFlashMessage('success', 'Image du carrousel mise à jour.');
            } else {
                $this->carouselModel->create(array_merge($data, [
                    'file_name' => $uploadMeta['file_name'],
                    'original_name' => $uploadMeta['original_name'],
                    'file_path' => $uploadMeta['file_path'],
                    'mime_type' => $uploadMeta['mime_type'],
                    'file_size' => $uploadMeta['file_size'],
                ]));
                $this->setFlashMessage('success', 'Image ajoutée au carrousel.');
            }

            $this->redirect(BASE_URL . 'index.php?route=admin/carousel');
        } catch (Exception $e) {
            error_log('Erreur carrousel: ' . $e->getMessage());
            $this->adminView('carousel_form', [
                'image' => $id ? $this->carouselModel->getById($id) : $data,
                'isEdit' => $id !== null,
                'errors' => ['general' => 'Une erreur est survenue. Veuillez réessayer.'],
                'data' => $data,
                'carouselModel' => $this->carouselModel
            ]);
        }
    }

    /**
     * Messages de contact
     */
    public function contacts() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        
        $contacts = $this->contactModel->getAll($limit, $offset);
        $totalContacts = $this->contactModel->count();
        $totalPages = ceil($totalContacts / $limit);
        
        $this->adminView('contacts', [
            'contacts' => $contacts,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalContacts' => $totalContacts
        ]);
    }
    
    /**
     * Suppression d'un message de contact
     */
    public function deleteContact($id) {
        if ($this->contactModel->delete($id)) {
            $this->setFlashMessage('success', 'Message supprimé avec succès.');
        } else {
            $this->setFlashMessage('error', 'Erreur lors de la suppression du message.');
        }
        
        $this->redirect('/admin/contacts');
    }
    
    /**
     * Gestion des utilisateurs (admin seulement)
     */
    public function users() {
        // Vérifier si l'utilisateur est admin
        $currentUser = $this->userModel->getById($_SESSION['user_id']);
        if ($currentUser['role'] !== 'admin') {
            $this->setFlashMessage('error', 'Accès non autorisé.');
            $this->redirect('/admin/dashboard');
            return;
        }
        
        $users = $this->userModel->getAll();
        
        $this->adminView('users', [
            'users' => $users
        ]);
    }
    
    /**
     * Déconnexion
     */
    public function logout() {
        session_destroy();
        $this->redirect('/admin/login');
    }
    
    /**
     * Traitement du formulaire de login
     */
    private function handleLogin() {
        $username = $this->sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        error_log("Tentative de connexion - Username: $username");
        
        if (empty($username) || empty($password)) {
            $this->setFlashMessage('error', 'Veuillez remplir tous les champs.');
            $this->view('admin/login');
            return;
        }
        
        $user = $this->userModel->authenticate($username, $password);
        
        error_log("Résultat authenticate: " . ($user ? "SUCCÈS" : "ÉCHEC"));
        
        if ($user) {
            error_log("Utilisateur trouvé - ID: {$user['id']}, Role: {$user['role']}");
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            $this->setFlashMessage('success', 'Connexion réussie.');
            header('Location: ' . BASE_URL . 'index.php?route=admin/dashboard');
            exit;
        } else {
            error_log("Échec de connexion pour: $username");
            $this->setFlashMessage('error', 'Identifiants incorrects. (Debug: username=' . $username . ')');
            $this->view('admin/login');
        }
    }
    
    /**
     * Nettoie les entrées utilisateur sans encoder HTML (pour éviter le double encodage)
     * @param string $input
     * @return string
     */
    protected function sanitizeInput($input) {
        return trim($input);
    }
    
    /**
     * Traitement du formulaire d'article
     */
    private function handleArticleForm($id = null) {
        $data = [
            'title' => $this->sanitizeInput($_POST['title'] ?? ''),
            'content' => $_POST['content'] ?? '',
            'excerpt' => $this->sanitizeInput($_POST['excerpt'] ?? ''),
            'featured_image' => $this->sanitizeInput($_POST['featured_image'] ?? ''),
            'status' => $_POST['status'] ?? 'draft'
        ];
        
        // Validation
        $errors = [];
        if (empty($data['title'])) {
            $errors['title'] = 'Le titre est requis.';
        }
        if (empty($data['content'])) {
            $errors['content'] = 'Le contenu est requis.';
        }
        
        if (!empty($errors)) {
            $article = $id ? $this->articleModel->getById($id) : null;
            $attachments = $id ? $this->attachmentModel->getByArticleId($id) : [];
            $this->adminView('article_form', [
                'article' => $article ?? $data,
                'isEdit' => $id !== null,
                'errors' => $errors,
                'attachments' => $attachments
            ]);
            return;
        }
        
        $data['author_id'] = $_SESSION['user_id'];
        
        try {
            if ($id) {
                // Vérifier les permissions
                $article = $this->articleModel->getById($id);
                $currentUser = $this->userModel->getById($_SESSION['user_id']);
                
                if ($article['author_id'] != $_SESSION['user_id'] && $currentUser['role'] !== 'admin') {
                    $this->setFlashMessage('error', 'Vous n\'avez pas la permission de modifier cet article.');
                    $this->redirect('/admin/articles');
                    return;
                }
                
                $this->articleModel->update($id, $data);
                
                // Gérer les pièces jointes
                $this->handleAttachments($id);
                
                $this->setFlashMessage('success', 'Article mis à jour avec succès.');
            } else {
                $articleId = $this->articleModel->create($data);
                
                // Gérer les pièces jointes
                $this->handleAttachments($articleId);
                
                $this->setFlashMessage('success', 'Article créé avec succès.');
            }
            
            $this->redirect('/admin/articles');
        } catch (Exception $e) {
            error_log("Erreur lors de la sauvegarde de l'article: " . $e->getMessage());
            $article = $id ? $this->articleModel->getById($id) : null;
            $attachments = $id ? $this->attachmentModel->getByArticleId($id) : [];
            $this->adminView('article_form', [
                'article' => $article ?? $data,
                'isEdit' => $id !== null,
                'errors' => ['general' => 'Une erreur est survenue. Veuillez réessayer.'],
                'attachments' => $attachments
            ]);
        }
    }
    
    /**
     * Gère l'upload des pièces jointes
     * @param int $articleId
     */
    private function handleAttachments($articleId) {
        if (!isset($_FILES['attachments']) || empty($_FILES['attachments']['name'][0])) {
            return;
        }
        
        $attachmentModel = new ArticleAttachment();
        $result = $attachmentModel->uploadMultiple($articleId, $_FILES['attachments']);
        
        // Log des erreurs éventuelles
        if (!empty($result['errors'])) {
            foreach ($result['errors'] as $error) {
                error_log("Erreur upload pièce jointe {$error['file']}: {$error['error']}");
            }
        }
    }
    
    /**
     * Suppression d'une pièce jointe (AJAX)
     */
    public function deleteAttachment($id) {
        // Vérifier si c'est une requête AJAX
        $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        
        $attachmentModel = new ArticleAttachment();
        $attachment = $attachmentModel->getById($id);
        
        if (!$attachment) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Pièce jointe non trouvée']);
                exit;
            }
            $this->setFlashMessage('error', 'Pièce jointe non trouvée.');
            $this->redirect('/admin/articles');
            return;
        }
        
        // Vérifier les permissions (seul l'auteur de l'article ou un admin peut supprimer)
        $article = $this->articleModel->getById($attachment['article_id']);
        $currentUser = $this->userModel->getById($_SESSION['user_id']);
        
        if ($article['author_id'] != $_SESSION['user_id'] && $currentUser['role'] !== 'admin') {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Permission refusée']);
                exit;
            }
            $this->setFlashMessage('error', 'Vous n\'avez pas la permission de supprimer cette pièce jointe.');
            $this->redirect('/admin/articles');
            return;
        }
        
        if ($attachmentModel->delete($id)) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true]);
                exit;
            }
            $this->setFlashMessage('success', 'Pièce jointe supprimée avec succès.');
        } else {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
                exit;
            }
            $this->setFlashMessage('error', 'Erreur lors de la suppression de la pièce jointe.');
        }
        
        if (!$isAjax) {
            $this->redirect('/admin/articles/edit/' . $attachment['article_id']);
        }
    }
    
    /**
     * Statistiques pour le dashboard
     */
    private function getDashboardStats() {
        return [
            'total_articles' => $this->articleModel->countPublished(),
            'total_contacts' => $this->contactModel->count(),
            'recent_contacts' => count($this->contactModel->getRecent(7)),
            'user_stats' => $this->userModel->countByRole()
        ];
    }
}
