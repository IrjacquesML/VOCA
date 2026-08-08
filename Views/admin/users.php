<?php $pageTitle = 'Gestion des utilisateurs'; ?>

<div class="admin-page">
    <div class="admin-page__header">
        <h1 class="admin-page__title">Utilisateurs</h1>
        <div class="admin-page__actions">
            <a href="/admin/users/new" class="btn btn--primary">
                <span class="btn__icon">➕</span>
                Nouvel utilisateur
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="admin-filters">
        <div class="filter-group">
            <label for="roleFilter" class="filter-label">Rôle:</label>
            <select id="roleFilter" class="filter-select">
                <option value="">Tous les rôles</option>
                <option value="admin">Administrateur</option>
                <option value="redactor">Rédacteur</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="searchFilter" class="filter-label">Rechercher:</label>
            <input type="search" id="searchFilter" class="filter-input" placeholder="Rechercher un utilisateur...">
        </div>
        
        <div class="filter-group">
            <button class="btn btn--outline" id="resetFilters">Réinitialiser</button>
        </div>
    </div>

    <!-- Users Table -->
    <div class="admin-card">
        <div class="admin-card__content">
            <?php if (!empty($users)): ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nom d'utilisateur</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Date de création</th>
                                <th>Dernière connexion</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr data-role="<?= htmlspecialchars($user['role']) ?>">
                                    <td>
                                        <div class="user-info">
                                            <div class="user-avatar"><?= strtoupper(substr($user['username'], 0, 1)) ?></div>
                                            <div class="user-details">
                                                <span class="user-username"><?= htmlspecialchars($user['username']) ?></span>
                                                <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                                    <span class="user-badge user-badge--self">Vous</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="mailto:<?= htmlspecialchars($user['email']) ?>" class="user-email">
                                            <?= htmlspecialchars($user['email']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="role-badge role-badge--<?= $user['role'] ?>">
                                            <?= $user['role'] === 'admin' ? 'Administrateur' : 'Rédacteur' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="creation-date"><?= date('d/m/Y', strtotime($user['created_at'])) ?></span>
                                    </td>
                                    <td>
                                        <span class="last-login">
                                            <?= date('d/m/Y H:i', strtotime($user['updated_at'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <button type="button" 
                                                    class="btn btn--sm btn--primary" 
                                                    onclick="editUser(<?= $user['id'] ?>)"
                                                    title="Éditer">
                                                <span>✏️</span>
                                            </button>
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                <button type="button" 
                                                        class="btn btn--sm btn--danger" 
                                                        onclick="confirmDelete(<?= $user['id'] ?>, '<?= htmlspecialchars($user['username']) ?>')"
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
                    <div class="empty-state__icon">👥</div>
                    <h3>Aucun utilisateur trouvé</h3>
                    <p>Commencez par créer un nouvel utilisateur.</p>
                    <a href="/admin/users/new" class="btn btn--primary">Créer un utilisateur</a>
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
                    <?php foreach ($userStats as $stat): ?>
                        <div class="stat-mini">
                            <span class="stat-mini__number"><?= $stat['count'] ?></span>
                            <span class="stat-mini__label">
                                <?= $stat['role'] === 'admin' ? 'Administrateurs' : 'Rédacteurs' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                    <div class="stat-mini">
                        <span class="stat-mini__number"><?= count($users) ?></span>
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
                    <a href="/admin/users/new" class="quick-action">
                        <span class="quick-action__icon">➕</span>
                        <span class="quick-action__text">Nouvel utilisateur</span>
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
            <p>Êtes-vous sûr de vouloir supprimer l'utilisateur "<span id="deleteUserName"></span>" ?</p>
            <p class="modal__warning">Cette action est irréversible et supprimera également tous les articles associés.</p>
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
const roleFilter = document.getElementById('roleFilter');
const searchFilter = document.getElementById('searchFilter');
const resetFilters = document.getElementById('resetFilters');
const rows = document.querySelectorAll('.admin-table tbody tr');

function applyFilters() {
    const roleValue = roleFilter.value.toLowerCase();
    const searchValue = searchFilter.value.toLowerCase();
    
    rows.forEach(row => {
        const role = row.dataset.role;
        const text = row.textContent.toLowerCase();
        
        const roleMatch = !roleValue || role === roleValue;
        const searchMatch = !searchValue || text.includes(searchValue);
        
        row.style.display = roleMatch && searchMatch ? '' : 'none';
    });
}

roleFilter.addEventListener('change', applyFilters);
searchFilter.addEventListener('input', applyFilters);

resetFilters.addEventListener('click', function() {
    roleFilter.value = '';
    searchFilter.value = '';
    applyFilters();
});

// Edit user (placeholder function)
function editUser(id) {
    // Implement edit user functionality
    alert('Fonctionnalité d\'édition d\'utilisateur à implémenter');
}

// Delete modal functionality
function confirmDelete(id, username) {
    document.getElementById('deleteUserName').textContent = username;
    document.getElementById('deleteForm').action = `/admin/users/delete/${id}`;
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
