<?php
/**
 * Classe Seeder pour peupler la base de données
 * Usage: php database/Seeder.php (CLI) ou accéder via web
 */

require_once __DIR__ . '/../Core/Database.php';

class Seeder {
    private $db;
    private $verbose = true;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Exécute tous les seeders
     */
    public function run() {
        $this->log("🌱 Démarrage du seeding...\n");
        
        try {
            $this->seedUsers();
            $this->seedArticles();
            $this->seedContacts();
            $this->seedSettings();
            
            $this->log("\n✅ Seeding terminé avec succès !");
            return true;
        } catch (Exception $e) {
            $this->log("\n❌ Erreur: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Seed la table users
     */
    private function seedUsers() {
        $this->log("👤 Seeding users...");
        
        // Vérifier si des utilisateurs existent déjà
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM users")['count'];
        if ($count > 1) {
            $this->log("   ℹ️  Table users déjà peuplée ($count utilisateurs)");
            return;
        }
        
        $users = [
            [
                'username' => 'redacteur1',
                'email' => 'redacteur1@voca.org',
                'password_hash' => password_hash('redacteur123', PASSWORD_DEFAULT),
                'role' => 'redactor'
            ],
            [
                'username' => 'redacteur2',
                'email' => 'redacteur2@voca.org',
                'password_hash' => password_hash('redacteur123', PASSWORD_DEFAULT),
                'role' => 'redactor'
            ],
            [
                'username' => 'admin2',
                'email' => 'admin2@voca.org',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin'
            ]
        ];
        
        foreach ($users as $user) {
            $sql = "INSERT INTO users (username, email, password_hash, role) 
                    VALUES (:username, :email, :password_hash, :role)";
            $this->db->prepare($sql, $user);
        }
        
        $this->log("   ✓ " . count($users) . " utilisateurs créés");
    }
    
    /**
     * Seed la table articles
     */
    private function seedArticles() {
        $this->log("📝 Seeding articles...");
        
        // Vérifier si des articles existent déjà
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM articles")['count'];
        if ($count > 3) {
            $this->log("   ℹ️  Table articles déjà peuplée ($count articles)");
            return;
        }
        
        $articles = [
            [
                'title' => 'Mission d\'urgence au Soudan du Sud',
                'slug' => 'mission-urgence-soudan-sud',
                'content' => '<p>Face à l\'escalade des violences au Soudan du Sud, VOCA a déployé une équipe d\'urgence pour apporter une aide vitale aux populations déplacées.</p>
                <p>Nos actions sur le terrain incluent :</p>
                <ul>
                    <li>Distribution de kits alimentaires à 5,000 familles</li>
                    <li>Mise en place de points d\'eau potable</li>
                    <li>Construction d\'abris temporaires</li>
                    <li>Soins médicaux d\'urgence</li>
                </ul>
                <p>Cette mission est rendue possible grâce à vos dons. Merci pour votre soutien.</p>',
                'excerpt' => 'VOCA déploie une mission d\'urgence au Soudan du Sud pour venir en aide aux populations déplacées.',
                'status' => 'published',
                'days_ago' => 1
            ],
            [
                'title' => 'Projet eau potable au Mali : bilan après 6 mois',
                'slug' => 'projet-eau-potable-mali-bilan',
                'content' => '<p>Six mois après le lancement de notre projet d\'accès à l\'eau potable dans la région de Kayes au Mali, nous pouvons déjà mesurer des impacts concrets.</p>
                <p><strong>Résultats clés :</strong></p>
                <ul>
                    <li>12 puits forés dans 12 villages</li>
                    <li>15,000 personnes ont désormais accès à l\'eau potable</li>
                    <li>Les maladies d\'origine hydrique ont diminué de 60%</li>
                    <li>Formation de 24 gestionnaires locaux</li>
                </ul>
                <p>Ce succès nous encourage à étendre le programme à d\'autres régions.</p>',
                'excerpt' => 'Bilan de notre projet d\'accès à l\'eau potable au Mali : 12 puits, 15,000 bénéficiaires.',
                'status' => 'published',
                'days_ago' => 3
            ],
            [
                'title' => 'Formation aux premiers secours en Haïti',
                'slug' => 'formation-premiers-secours-haiti',
                'content' => '<p>Dans le cadre de notre programme de renforcement des capacités locales, VOCA a formé 50 bénévoles haïtiens aux premiers secours et à la préparation aux catastrophes.</p>
                <p>Cette formation, dispensée par nos équipes médicales, couvre :</p>
                <ul>
                    <li>Les gestes d\'urgence (arrêt cardiaque, hémorragies)</li>
                    <li>La stabilisation des victimes</li>
                    <li>La préparation aux ouragans et séismes</li>
                    <li>L\'organisation de la chaîne de secours</li>
                </ul>
                <p>Ces bénévoles pourront désormais réagir efficacement en cas de catastrophe dans leurs communautés.</p>',
                'excerpt' => '50 bénévoles formés aux premiers secours en Haïti pour renforcer la réponse aux catastrophes.',
                'status' => 'published',
                'days_ago' => 5
            ],
            [
                'title' => 'Article en cours de rédaction',
                'slug' => 'article-cours-redaction',
                'content' => '<p>Ceci est un brouillon d\'article en cours de rédaction...</p>',
                'excerpt' => 'Brouillon d\'article pour les rédacteurs.',
                'status' => 'draft',
                'days_ago' => 0
            ]
        ];
        
        // Récupérer un auteur (admin ou rédacteur)
        $author = $this->db->fetch("SELECT id FROM users WHERE role IN ('admin', 'redactor') LIMIT 1");
        $authorId = $author ? $author['id'] : 1;
        
        foreach ($articles as $article) {
            $daysAgo = $article['days_ago'];
            unset($article['days_ago']);
            
            $sql = "INSERT INTO articles (title, slug, content, excerpt, author_id, status, published_at) 
                    VALUES (:title, :slug, :content, :excerpt, :author_id, :status, 
                    DATE_SUB(NOW(), INTERVAL $daysAgo DAY))";
            
            $params = array_merge($article, ['author_id' => $authorId]);
            $this->db->prepare($sql, $params);
        }
        
        $this->log("   ✓ " . count($articles) . " articles créés");
    }
    
    /**
     * Seed la table contacts
     */
    private function seedContacts() {
        $this->log("✉️  Seeding contacts...");
        
        // Vérifier si des contacts existent déjà
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM contacts")['count'];
        if ($count > 0) {
            $this->log("   ℹ️  Table contacts déjà peuplée ($count contacts)");
            return;
        }
        
        $contacts = [
            [
                'name' => 'Marie Dupont',
                'email' => 'marie.dupont@email.com',
                'subject' => 'Question sur les dons',
                'message' => 'Bonjour, je souhaite faire un don mais j\'aimerais savoir comment il sera utilisé. Pouvez-vous me donner plus d\'informations sur la répartition des fonds ? Merci.',
                'days_ago' => 1
            ],
            [
                'name' => 'Jean Martin',
                'email' => 'jean.martin@email.com',
                'subject' => 'Demande de partenariat',
                'message' => 'Je représente une entreprise souhaitant s\'associer à VOCA pour une action humanitaire. Serait-il possible d\'échanger sur les possibilités ? Cordialement.',
                'days_ago' => 2
            ],
            [
                'name' => 'Sophie Bernard',
                'email' => 'sophie.bernard@email.com',
                'subject' => 'Candidature bénévolat',
                'message' => 'Je souhaite devenir bénévole pour VOCA. J\'ai des compétences en logistique et parle anglais, français et espagnol. Comment puis-je postuler ?',
                'days_ago' => 3
            ],
            [
                'name' => 'Lucas Petit',
                'email' => 'lucas.petit@email.com',
                'subject' => 'Information sur les missions',
                'message' => 'Je suis étudiant en médecine et souhaite participer à une mission humanitaire. Quelles sont les conditions ? Merci d\'avance.',
                'days_ago' => 4
            ],
            [
                'name' => 'Emma Richard',
                'email' => 'emma.richard@email.com',
                'subject' => 'Remerciement',
                'message' => 'Merci pour l\'incroyable travail que vous faites. Mon don mensuel est le meilleur investissement que je puisse faire. Continuez !',
                'days_ago' => 5
            ]
        ];
        
        foreach ($contacts as $contact) {
            $daysAgo = $contact['days_ago'];
            unset($contact['days_ago']);
            
            $sql = "INSERT INTO contacts (name, email, subject, message, created_at) 
                    VALUES (:name, :email, :subject, :message, DATE_SUB(NOW(), INTERVAL $daysAgo DAY))";
            $this->db->prepare($sql, $contact);
        }
        
        $this->log("   ✓ " . count($contacts) . " contacts créés");
    }
    
    /**
     * Seed la table settings
     */
    private function seedSettings() {
        $this->log("⚙️  Seeding settings...");
        
        // Vérifier si des settings existent déjà
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM settings")['count'];
        if ($count > 8) {
            $this->log("   ℹ️  Table settings déjà peuplée ($count paramètres)");
            return;
        }
        
        $settings = [
            ['site_phone', '+33 1 23 45 67 89', 'Téléphone de contact'],
            ['site_address', '123 Rue de la Solidarité, 75001 Paris, France', 'Adresse postale'],
            ['facebook_url', 'https://facebook.com/voca', 'Page Facebook'],
            ['twitter_url', 'https://twitter.com/voca', 'Compte Twitter'],
            ['linkedin_url', 'https://linkedin.com/company/voca', 'Page LinkedIn'],
            ['instagram_url', 'https://instagram.com/voca', 'Compte Instagram'],
            ['newsletter_enabled', '1', 'Activer la newsletter'],
            ['maintenance_mode', '0', 'Mode maintenance']
        ];
        
        foreach ($settings as $setting) {
            // Vérifier si le setting existe déjà
            $exists = $this->db->fetch(
                "SELECT id FROM settings WHERE setting_key = ?", 
                [$setting[0]]
            );
            
            if (!$exists) {
                $sql = "INSERT INTO settings (setting_key, setting_value, description) 
                        VALUES (?, ?, ?)";
                $this->db->prepare($sql, $setting);
            }
        }
        
        $this->log("   ✓ " . count($settings) . " paramètres créés");
    }
    
    /**
     * Affiche un message
     */
    private function log($message) {
        if ($this->verbose) {
            echo $message . "\n";
        }
    }
}

// Si exécuté en ligne de commande
if (php_sapi_name() === 'cli') {
    $seeder = new Seeder();
    $success = $seeder->run();
    exit($success ? 0 : 1);
}
