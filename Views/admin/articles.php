<?php $pageTitle = 'Gestion des articles'; ?>

<div class="admin-page">
    <div class="admin-page__header">
        <h1 class="admin-page__title">Articles</h1>
        <div class="admin-page__actions">
            <a href="/admin/articles/new" class="btn btn--primary">
                <span class="btn__icon">➕</span>
                Nouvel article
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="admin-filters">
        <div class="filter-group">
            <label for="statusFilter" class="filter-label">Statut:</label>
            <select id="statusFilter" class="filter-select">
                <option value="">Tous</option>
                <option value="published">Publié</option>
                <option value="draft">Brouillon</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="searchFilter" class="filter-label">Rechercher:</label>
            <input type="search" id="searchFilter" class="filter-input" placeholder="Rechercher un article...">
        </div>
        
        <div class="filter-group">
            <button class="btn btn--outline" id="resetFilters">Réinitialiser</button>
        </div>
    </div>

    <!-- Articles Table -->
    <div class="admin-card">
        <div class="admin-card__content">
            <?php if (!empty($articles)): ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Auteur</th>
                                <th>Statut</th>
                                <th>Date de publication</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles as $article): ?>
                                <tr data-status="<?= htmlspecialchars($article['status']) ?>">
                                    <td>
                                        <div class="article-title">
                                            <h4><?= htmlspecialchars($article['title']) ?></h4>
                                            <small class="article-slug">/<?= htmlspecialchars($article['slug']) ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="author-name"><?= htmlspecialchars($article['author_name']) ?></span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-badge--<?= $article['status'] ?>">
                                            <?= $article['status'] === 'published' ? 'Publié' : 'Brouillon' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($article['published_at']): ?>
                                            <span class="publish-date"><?= date('d/m/Y H:i', strtotime($article['published_at'])) ?></span>
                                        <?php else: ?>
                                            <span class="publish-date publish-date--none">Non publié</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="/article/<?= htmlspecialchars($article['slug']) ?>" 
                                               target="_blank" 
                                               class="btn btn--sm btn--outline" 
                                               title="Voir sur le site">
                                                <span>👁️</span>
                                            </a>
                                            <a href="/admin/articles/edit/<?= $article['id'] ?>" 
                                               class="btn btn--sm btn--primary" 
                                               title="Éditer">
                                                <span>✏️</span>
                                            </a>
                                            <?php if ($article['author_id'] == $_SESSION['user_id'] || $_SESSION['role'] === 'admin'): ?>
                                                <button type="button" 
                                                        class="btn btn--sm btn--danger" 
                                                        onclick="confirmDelete(<?= $article['id'] ?>, '<?= htmlspecialchars($article['title']) ?>')"
                                                        title="Supprimer">
                                                    <span>🗑️</span>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state__icon">📝</div>
                    <h3>Aucun article trouvé</h3>
                    <p>Commencez par créer votre premier article.</p>
                    <a href="/admin/articles/new" class="btn btn--primary">Créer un article</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Statistics -->
    <div class="admin-grid">
        <div class="admin-card">
            <div class="admin-card__header">
                <h2 class="admin-card__title">Statistiques</h2>
            </div>
            <div class="admin-card__content">
                <div class="stats-mini">
                    <div class="stat-mini">
                        <span class="stat-mini__number"><?= count(array_filter($articles, fn($a) => $a['status'] === 'published')) ?></span>
                        <span class="stat-mini__label">Articles publiés</span>
                    </div>
                    <div class="stat-mini">
                        <span class="stat-mini__number"><?= count(array_filter($articles, fn($a) => $a['status'] === 'draft')) ?></span>
                        <span class="stat-mini__label">Brouillons</span>
                    </div>
                    <div class="stat-mini">
                        <span class="stat-mini__number"><?= count($articles) ?></span>
                        <span class="stat-mini__label">Total</span>
                    </div>
                </div>
            </div>
        </div>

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
                    <a href="/admin/dashboard" class="quick-action">
                        <span class="quick-action__icon">📊</span>
                        <span class="quick-action__text">Tableau de bord</span>
                    </a>
                    <a href="/" target="_blank" class="quick-action">
                        <span class="quick-action__icon">🌐</span>
                        <span class="quick-action__text">Voir le site</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal__content">
        <div class="modal__header">
            <h3 class="modal__title">Confirmer la suppression</h3>
            <button type="button" class="modal__close" onclick="closeDeleteModal()">&times;</button>
        </div>
        <div class="modal__body">
            <p>Êtes-vous sûr de vouloir supprimer l'article "<span id="deleteArticleTitle"></span>" ?</p>
            <p class="modal__warning">Cette action est irréversible.</p>
        </div>
        <div class="modal__footer">
            <button type="button" class="btn btn--outline" onclick="closeDeleteModal()">Annuler</button>
            <form id="deleteForm" method="POST" style="display: inline;">
                <button type="submit" class="btn btn--danger">Supprimer</button>
            </form>
        </div>
    </div>
</div>

<script>
// Filter functionality
const statusFilter = document.getElementById('statusFilter');
const searchFilter = document.getElementById('searchFilter');
const resetFilters = document.getElementById('resetFilters');
const rows = document.querySelectorAll('.admin-table tbody tr');

function applyFilters() {
    const statusValue = statusFilter.value.toLowerCase();
    const searchValue = searchFilter.value.toLowerCase();
    
    rows.forEach(row => {
        const status = row.dataset.status;
        const title = row.querySelector('.article-title h4').textContent.toLowerCase();
        const slug = row.querySelector('.article-slug').textContent.toLowerCase();
        
        const statusMatch = !statusValue || status === statusValue;
        const searchMatch = !searchValue || title.includes(searchValue) || slug.includes(searchValue);
        
        row.style.display = statusMatch && searchMatch ? '' : 'none';
    });
}

statusFilter.addEventListener('change', applyFilters);
searchFilter.addEventListener('input', applyFilters);

resetFilters.addEventListener('click', function() {
    statusFilter.value = '';
    searchFilter.value = '';
    applyFilters();
});

// Delete modal functionality
function confirmDelete(id, title) {
    document.getElementById('deleteArticleTitle').textContent = title;
    document.getElementById('deleteForm').action = `/admin/articles/delete/${id}`;
    document.getElementById('deleteModal').style.display = 'block';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        closeDeleteModal();
    }
});
</script>
