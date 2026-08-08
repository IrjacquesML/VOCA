<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Administration VOCA</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <span class="login-logo__text">VOCA</span>
                    <span class="login-logo__badge">Admin</span>
                </div>
                <h1 class="login-title">Connexion</h1>
                <p class="login-subtitle">Accès à l'administration</p>
            </div>

            <!-- Messages flash -->
            <?php $flashMessages = $this->getFlashMessages(); ?>
            <?php if (!empty($flashMessages)): ?>
                <div class="login-flash-messages">
                    <?php foreach ($flashMessages as $type => $message): ?>
                        <div class="login-flash-message login-flash-message--<?= $type ?>">
                            <?= htmlspecialchars($message) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>index.php?route=admin/login" class="login-form">
                <div class="form-group">
                    <label for="username" class="form-label">Nom d'utilisateur ou Email</label>
                    <div class="input-group">
                        <span class="input-group__icon">👤</span>
                        <input type="text" id="username" name="username" class="form-control" 
                               placeholder="Entrez votre nom d'utilisateur ou email" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <div class="input-group">
                        <span class="input-group__icon">🔒</span>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Entrez votre mot de passe" required>
                        <button type="button" class="input-group__toggle" id="passwordToggle">
                            <span class="eye-icon">👁️</span>
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" class="checkbox">
                        <span class="checkbox-text">Se souvenir de moi</span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn--primary btn--large btn--block">
                    Se connecter
                </button>
            </form>
            
            <div class="login-footer">
                <div class="login-help">
                    <a href="/forgot-password" class="login-link">Mot de passe oublié ?</a>
                </div>
                <div class="login-back">
                    <a href="/" class="login-link">← Retour au site</a>
                </div>
            </div>
        </div>
        
        <div class="login-info">
            <div class="login-info__content">
                <h3>Bienvenue dans l'administration VOCA</h3>
                <p>Gérez les articles, les contacts et les utilisateurs de l'ONG VOCA.</p>
                
                <div class="login-features">
                    <div class="login-feature">
                        <span class="login-feature__icon">📝</span>
                        <h4>Gestion des articles</h4>
                        <p>Créez, modifiez et publiez les actualités de l'ONG.</p>
                    </div>
                    <div class="login-feature">
                        <span class="login-feature__icon">✉️</span>
                        <h4>Messages de contact</h4>
                        <p>Consultez et gérez les messages des visiteurs.</p>
                    </div>
                    <div class="login-feature">
                        <span class="login-feature__icon">📊</span>
                        <h4>Statistiques</h4>
                        <p>Suivez l'activité et les performances du site.</p>
                    </div>
                </div>
                
             
            </div>
        </div>
    </div>
    <!-- Footer -->
    <footer class="login-page-footer">
        <div class="login-page-footer__content">
            <p>&copy; <?= date('Y') ?> VOCA - Administration. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Toggle password visibility
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');
        
        if (passwordToggle && passwordInput) {
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;
                this.querySelector('.eye-icon').textContent = type === 'password' ? '👁️' : '👁️‍🗨️';
            });
        }
        
        // Auto-focus on username field
        document.addEventListener('DOMContentLoaded', function() {
            const usernameInput = document.getElementById('username');
            if (usernameInput) {
                usernameInput.focus();
            }
        });
    </script>
</body>
</html>
