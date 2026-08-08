<?php $pageTitle = 'Tableau de bord'; ?>

<div class="admin-page">
    <div class="admin-page__header">
        <h1 class="admin-page__title">Tableau de bord</h1>
        <p class="admin-page__subtitle">Bienvenue, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card stat-card--primary">
            <div class="stat-card__icon">📝</div>
            <div class="stat-card__content">
                <h3 class="stat-card__number"><?= $stats['total_articles'] ?></h3>
                <p class="stat-card__label">Articles publiés</p>
            </div>
            <div class="stat-card__trend">
                <span class="trend-indicator trend-indicator--up">+12%</span>
                <span class="trend-text">ce mois</span>
            </div>
        </div>

        <div class="stat-card stat-card--success">
            <div class="stat-card__icon">✉️</div>
            <div class="stat-card__content">
                <h3 class="stat-card__number"><?= $stats['total_contacts'] ?></h3>
                <p class="stat-card__label">Messages reçus</p>
            </div>
            <div class="stat-card__trend">
                <span class="trend-indicator trend-indicator--up">+8%</span>
                <span class="trend-text">ce mois</span>
            </div>
        </div>

        <div class="stat-card stat-card--warning">
            <div class="stat-card__icon">📈</div>
            <div class="stat-card__content">
                <h3 class="stat-card__number"><?= $stats['recent_contacts'] ?></h3>
                <p class="stat-card__label">Contacts récents</p>
            </div>
            <div class="stat-card__trend">
                <span class="trend-indicator trend-indicator--up">+25%</span>
                <span class="trend-text">7 derniers jours</span>
            </div>
        </div>

        <div class="stat-card stat-card--info">
            <div class="stat-card__icon">👥</div>
            <div class="stat-card__content">
                <h3 class="stat-card__number">
                    <?= array_sum(array_column($stats['user_stats'], 'count')) ?>
                </h3>
                <p class="stat-card__label">Utilisateurs</p>
            </div>
            <div class="stat-card__trend">
                <span class="trend-indicator trend-indicator--stable">0%</span>
                <span class="trend-text">stable</span>
            </div>
        </div>
    </div>

    <div class="admin-grid">
        <!-- Recent Articles -->
        <div class="admin-card">
            <div class="admin-card__header">
                <h2 class="admin-card__title">Articles récents</h2>
                <a href="/admin/articles" class="btn btn--outline btn--small">Voir tout</a>
            </div>
            <div class="admin-card__content">
                <?php
                $recentArticles = $this->db->fetchAll("SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    ORDER BY a.created_at DESC LIMIT 5");
                ?>
                
                <?php if (!empty($recentArticles)): ?>
                    <div class="recent-list">
                        <?php foreach ($recentArticles as $article): ?>
                            <div class="recent-item">
                                <div class="recent-item__content">
                                    <h4 class="recent-item__title">
                                        <a href="/admin/articles/edit/<?= $article['id'] ?>">
                                            <?= htmlspecialchars($article['title']) ?>
                                        </a>
                                    </h4>
                                    <div class="recent-item__meta">
                                        <span class="recent-item__author">Par <?= htmlspecialchars($article['author_name']) ?></span>
                                        <span class="recent-item__date"><?= date('d/m/Y', strtotime($article['created_at'])) ?></span>
                                        <span class="recent-item__status recent-item__status--<?= $article['status'] ?>">
                                            <?= $article['status'] === 'published' ? 'Publié' : 'Brouillon' ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="recent-item__actions">
                                    <a href="/admin/articles/edit/<?= $article['id'] ?>" class="btn btn--sm btn--outline">Éditer</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Aucun article pour le moment.</p>
                        <a href="/admin/articles/new" class="btn btn--primary">Créer un article</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Contacts -->
        <div class="admin-card">
            <div class="admin-card__header">
                <h2 class="admin-card__title">Messages récents</h2>
                <a href="/admin/contacts" class="btn btn--outline btn--small">Voir tout</a>
            </div>
            <div class="admin-card__content">
                <?php
                $recentContacts = $this->db->fetchAll("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
                ?>
                
                <?php if (!empty($recentContacts)): ?>
                    <div class="recent-list">
                        <?php foreach ($recentContacts as $contact): ?>
                            <div class="recent-item">
                                <div class="recent-item__content">
                                    <h4 class="recent-item__title">
                                        <?= htmlspecialchars($contact['subject']) ?>
                                    </h4>
                                    <div class="recent-item__meta">
                                        <span class="recent-item__author"><?= htmlspecialchars($contact['name']) ?></span>
                                        <span class="recent-item__date"><?= date('d/m/Y H:i', strtotime($contact['created_at'])) ?></span>
                                    </div>
                                    <p class="recent-item__excerpt">
                                        <?= htmlspecialchars(substr($contact['message'], 0, 100)) ?>...
                                    </p>
                                </div>
                                <div class="recent-item__actions">
                                    <a href="/admin/contacts" class="btn btn--sm btn--outline">Voir</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Aucun message reçu.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="admin-card">
        <div class="admin-card__header">
            <h2 class="admin-card__title">Actions rapides</h2>
        </div>
        <div class="admin-card__content">
            <div class="quick-actions">
                <a href="/admin/articles/new" class="quick-action">
                    <span class="quick-action__icon">➕</span>
                    <span class="quick-action__text">Nouvel article</span>
                </a>
                <a href="/admin/articles" class="quick-action">
                    <span class="quick-action__icon">📝</span>
                    <span class="quick-action__text">Gérer les articles</span>
                </a>
                <a href="<?= BASE_URL ?>index.php?route=admin/carousel" class="quick-action">
                    <span class="quick-action__icon">🖼️</span>
                    <span class="quick-action__text">Gérer le carrousel</span>
                </a>
                <a href="/admin/contacts" class="quick-action">
                    <span class="quick-action__icon">✉️</span>
                    <span class="quick-action__text">Voir les messages</span>
                </a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="/admin/users" class="quick-action">
                    <span class="quick-action__icon">👥</span>
                    <span class="quick-action__text">Gérer les utilisateurs</span>
                </a>
                <?php endif; ?>
                <a href="/" target="_blank" class="quick-action">
                    <span class="quick-action__icon">🌐</span>
                    <span class="quick-action__text">Voir le site</span>
                </a>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="admin-card">
        <div class="admin-card__header">
            <h2 class="admin-card__title">Informations système</h2>
        </div>
        <div class="admin-card__content">
            <div class="system-info">
                <div class="system-info__item">
                    <span class="system-info__label">Version PHP:</span>
                    <span class="system-info__value"><?= PHP_VERSION ?></span>
                </div>
                <div class="system-info__item">
                    <span class="system-info__label">Version MySQL:</span>
                    <span class="system-info__value">
                        <?php 
                        $version = $this->db->fetch("SELECT VERSION() as version");
                        echo $version['version'] ?? 'Inconnue';
                        ?>
                    </span>
                </div>
                <div class="system-info__item">
                    <span class="system-info__label">Fuseau horaire:</span>
                    <span class="system-info__value"><?= date_default_timezone_get() ?></span>
                </div>
                <div class="system-info__item">
                    <span class="system-info__label">Dernière connexion:</span>
                    <span class="system-info__value"><?= date('d/m/Y H:i:s') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
