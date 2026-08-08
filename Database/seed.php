<?php
/**
 * Interface web pour exécuter le seeder
 * Accessible via: http://localhost/voca_web/Public/index.php?route=seed
 * ou directement: http://localhost/voca_web/Database/seed.php
 */

require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/Seeder.php';

// Activer l'affichage des erreurs pour le debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Vérifier si une clé de sécurité est requise (optionnel)
$requireKey = false; // Mettre à true pour exiger une clé
$seedKey = $_GET['key'] ?? '';

if ($requireKey && $seedKey !== 'voca_seed_2024') {
    die('<h1>Accès refusé</h1><p>Clé de sécurité invalide.</p>');
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seeder - VOCA Database</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f5f5;
            padding: 2rem;
            line-height: 1.6;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #00A652;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .icon {
            font-size: 2rem;
        }
        
        .description {
            color: #666;
            margin-bottom: 2rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 4px;
            border-left: 4px solid #00A652;
        }
        
        .btn {
            display: inline-block;
            background: #00A652;
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #008F45;
        }
        
        .btn-secondary {
            background: #6c757d;
            margin-left: 0.5rem;
        }
        
        .btn-secondary:hover {
            background: #545b62;
        }
        
        .output {
            margin-top: 2rem;
            padding: 1rem;
            background: #1a1a2e;
            color: #eee;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            line-height: 1.5;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .success {
            color: #00ff88;
        }
        
        .error {
            color: #ff4757;
        }
        
        .info {
            color: #74b9ff;
        }
        
        .warning {
            color: #ffa502;
        }
        
        .actions {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e5e5;
        }
        
        .actions h3 {
            margin-bottom: 1rem;
            color: #333;
        }
        
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        
        .credentials {
            background: #e8f5e9;
            border: 1px solid #00A652;
            padding: 1rem;
            border-radius: 4px;
            margin-top: 1rem;
        }
        
        .credentials h4 {
            color: #00A652;
            margin-bottom: 0.5rem;
        }
        
        .credentials code {
            background: #fff;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>
            <span class="icon">🌱</span>
            Database Seeder - VOCA
        </h1>
        
        <div class="description">
            <strong>Que fait cet outil ?</strong><br>
            Cet outil permet de peupler la base de données avec des données de test réalistes :
            utilisateurs, articles, contacts et paramètres du site.
            <br><br>
            <strong>Sécurité :</strong> Le seeder vérifie automatiquement si des données existent déjà 
            pour éviter les doublons.
        </div>
        
        <div class="warning-box">
            <strong>⚠️ Attention :</strong> Cet outil est destiné au développement uniquement. 
            Ne l'utilisez pas en production avec des données réelles.
        </div>
        
        <?php if (!isset($_POST['run'])): ?>
            <form method="POST">
                <button type="submit" name="run" class="btn">
                    🚀 Exécuter le Seeder
                </button>
                <a href="<?= BASE_URL ?>index.php" class="btn btn-secondary">
                    ← Retour au site
                </a>
            </form>
            
            <div class="credentials">
                <h4>📋 Identifiants de test après seeding</h4>
                <p><strong>Administrateur :</strong></p>
                <ul>
                    <li>Login : <code>admin</code> / <code>admin123</code></li>
                    <li>Login : <code>admin2</code> / <code>admin123</code></li>
                </ul>
                <p><strong>Rédacteurs :</strong></p>
                <ul>
                    <li>Login : <code>redacteur1</code> / <code>redacteur123</code></li>
                    <li>Login : <code>redacteur2</code> / <code>redacteur123</code></li>
                </ul>
            </div>
        <?php else: ?>
            <div class="output">
                <div class="info">🌱 Démarrage du seeding...</div>
                <?php
                ob_start();
                $seeder = new Seeder();
                $success = $seeder->run();
                $output = ob_get_clean();
                
                // Formater la sortie
                $output = htmlspecialchars($output);
                $output = str_replace('✅', '<span class="success">✅</span>', $output);
                $output = str_replace('✓', '<span class="success">✓</span>', $output);
                $output = str_replace('❌', '<span class="error">❌</span>', $output);
                $output = str_replace('ℹ️', '<span class="warning">ℹ️</span>', $output);
                echo nl2br($output);
                ?>
            </div>
            
            <div class="actions">
                <h3>Prochaines étapes</h3>
                <a href="<?= BASE_URL ?>index.php?route=admin/login" class="btn">
                    🔐 Connexion Admin
                </a>
                <a href="<?= BASE_URL ?>index.php" class="btn btn-secondary">
                    🌐 Voir le site
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
