<?php
/**
 * Script de test et réparation de la connexion admin
 * Exécutez ce script pour tester et réparer le login admin
 */

require_once __DIR__ . '/../Core/Database.php';

echo "=== Test de connexion admin ===\n\n";

// Test du hash
$password = 'admin123';
$hashFromDB = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

echo "1. Vérification du hash de 'admin123':\n";
echo "   Hash dans la DB: $hashFromDB\n";

$isValid = password_verify($password, $hashFromDB);
echo "   Résultat password_verify: " . ($isValid ? "✅ VALIDE" : "❌ INVALIDE") . "\n\n";

// Générer un nouveau hash
$newHash = password_hash($password, PASSWORD_DEFAULT);
echo "2. Nouveau hash généré pour 'admin123':\n";
echo "   $newHash\n\n";

// Mettre à jour le mot de passe dans la DB
try {
    $db = Database::getInstance();
    
    // Vérifier si l'utilisateur admin existe
    $admin = $db->fetch("SELECT id, username, password_hash FROM users WHERE username = 'admin'");
    
    if ($admin) {
        echo "3. Utilisateur admin trouvé:\n";
        echo "   ID: {$admin['id']}\n";
        echo "   Username: {$admin['username']}\n";
        echo "   Hash actuel: {$admin['password_hash']}\n\n";
        
        // Tester le hash actuel
        $currentHashValid = password_verify($password, $admin['password_hash']);
        echo "4. Test du hash actuel: " . ($currentHashValid ? "✅ VALIDE" : "❌ INVALIDE") . "\n\n";
        
        if (!$currentHashValid) {
            // Mettre à jour avec le nouveau hash
            $db->prepare(
                "UPDATE users SET password_hash = :hash WHERE username = 'admin'",
                ['hash' => $newHash]
            );
            echo "5. ✅ Mot de passe admin mis à jour avec succès!\n";
            echo "   Vous pouvez maintenant vous connecter avec:\n";
            echo "   - Username: admin\n";
            echo "   - Password: admin123\n";
        } else {
            echo "5. ℹ️ Le hash actuel est déjà valide, aucune mise à jour nécessaire.\n";
        }
    } else {
        echo "❌ Utilisateur admin non trouvé dans la base de données!\n";
        
        // Créer l'utilisateur admin
        echo "\n Création de l'utilisateur admin...\n";
        $db->prepare(
            "INSERT INTO users (username, email, password_hash, role) 
             VALUES (:username, :email, :password_hash, :role)",
            [
                'username' => 'admin',
                'email' => 'admin@voca.org',
                'password_hash' => $newHash,
                'role' => 'admin'
            ]
        );
        echo "✅ Utilisateur admin créé avec succès!\n";
    }
    
    echo "\n=== Test terminé ===\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
