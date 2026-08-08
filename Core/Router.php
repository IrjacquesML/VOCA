<?php
/**
 * Classe de routage simple
 * Gère les URLs et dirige vers les contrôleurs appropriés
 */
class Router {
    private $routes = [];
    private $defaultRoute = 'home';
    
    /**
     * Ajoute une route
     * @param string $path
     * @param string $controller
     * @param string $method
     */
    public function addRoute($path, $controller, $method = 'index') {
        $this->routes[$path] = [
            'controller' => $controller,
            'method' => $method
        ];
    }
    
    /**
     * Définit la route par défaut
     * @param string $route
     */
    public function setDefaultRoute($route) {
        $this->defaultRoute = $route;
    }
    
    /**
     * Analyse l'URL et retourne le contrôleur et la méthode à exécuter
     * @param string $url
     * @return array
     */
    public function dispatch($url) {
        // Nettoyer l'URL
        $url = trim($url, '/');
        $url = explode('?', $url)[0]; // Supprimer les paramètres GET
        
        // Si l'URL est vide, utiliser la route par défaut
        if (empty($url)) {
            $url = $this->defaultRoute;
        }
        
        // Vérifier si la route existe
        if (isset($this->routes[$url])) {
            return $this->routes[$url];
        }
        
        // Vérifier les routes avec paramètres (ex: /article/{id})
        foreach ($this->routes as $route => $params) {
            if (strpos($route, '{') !== false) {
                $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $route);
                $pattern = '#^' . $pattern . '$#';
                
                if (preg_match($pattern, $url, $matches)) {
                    array_shift($matches); // Supprimer le match complet
                    return [
                        'controller' => $params['controller'],
                        'method' => $params['method'],
                        'params' => $matches
                    ];
                }
            }
        }
        
        // Route non trouvée, retourner une erreur 404
        return [
            'controller' => 'PageController',
            'method' => 'notFound'
        ];
    }
    
    /**
     * Génère une URL à partir d'une route
     * @param string $route
     * @param array $params
     * @return string
     */
    public function generateUrl($route, $params = []) {
        if (isset($this->routes[$route])) {
            $url = $route;
            foreach ($params as $key => $value) {
                $url = str_replace('{' . $key . '}', $value, $url);
            }
            return '/' . $url;
        }
        return '/' . $route;
    }
}
