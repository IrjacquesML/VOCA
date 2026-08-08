<?php $pageTitle = 'Messages de contact'; ?>

<div class="admin-page">
    <div class="admin-page__header">
        <h1 class="admin-page__title">Messages de contact</h1>
        <div class="admin-page__actions">
            <span class="badge badge--info"><?= $totalContacts ?> messages</span>
        </div>
    </div>

    <!-- Filters -->
    <div class="admin-filters">
        <div class="filter-group">
            <label for="searchFilter" class="filter-label">Rechercher:</label>
            <input type="search" id="searchFilter" class="filter-input" placeholder="Rechercher un message...">
        </div>
        
        <div class="filter-group">
            <label for="dateFilter" class="filter-label">Période:</label>
            <select id="dateFilter" class="filter-select">
                <option value="">Toutes les périodes</option>
                <option value="today">Aujourd'hui</option>
                <option value="week">Cette semaine</option>
                <option value="month">Ce mois</option>
                <option value="year">Cette année</option>
            </select>
        </div>
        
        <div class="filter-group">
            <button class="btn btn--outline" id="resetFilters">Réinitialiser</button>
        </div>
    </div>

    <!-- Contacts Table -->
    <div class="admin-card">
        <div class="admin-card__content">
            <?php if (!empty($contacts)): ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Sujet</th>
                                <th>Message</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contacts as $contact): ?>
                                <tr data-date="<?= date('Y-m-d', strtotime($contact['created_at'])) ?>">
                                    <td>
                                        <span class="contact-date"><?= date('d/m/Y H:i', strtotime($contact['created_at'])) ?></span>
                                    </td>
                                    <td>
                                        <span class="contact-name"><?= htmlspecialchars($contact['name']) ?></span>
                                    </td>
                                    <td>
                                        <a href="mailto:<?= htmlspecialchars($contact['email']) ?>" 
                                           class="contact-email"><?= htmlspecialchars($contact['email']) ?></a>
                                    </td>
                                    <td>
                                        <span class="contact-subject"><?= htmlspecialchars($contact['subject']) ?></span>
                                    </td>
                                    <td>
                                        <div class="contact-message">
                                            <span class="message-excerpt"><?= htmlspecialchars(substr($contact['message'], 0, 100)) ?>...</span>
                                            <button type="button" 
                                                    class="btn btn--sm btn--text" 
                                                    onclick="toggleMessage(<?= $contact['id'] ?>)">
                                                Voir plus
                                            </button>
                                        </div>
                                        <div class="message-full" id="message-<?= $contact['id'] ?>" style="display: none;">
                                            <?= nl2br(htmlspecialchars($contact['message'])) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <button type="button" 
                                                    class="btn btn--sm btn--primary" 
                                                    onclick="replyToContact('<?= htmlspecialchars($contact['email']) ?>', '<?= htmlspecialchars(addslashes($contact['subject'])) ?>')"
                                                    title="Répondre">
                                                <span>↩️</span>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn--sm btn--danger" 
                                                    onclick="confirmDelete(<?= $contact['id'] ?>, '<?= htmlspecialchars($contact['name']) ?>')"
                                                    title="Supprimer">
                                                <span>🗑️</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <div class="pagination__info">
                            Page <?= $currentPage ?> sur <?= $totalPages ?> (<?= $totalContacts ?> messages)
                        </div>
                        <div class="pagination__links">
                            <?php if ($currentPage > 1): ?>
                                <a href="/admin/contacts?page=<?= $currentPage - 1 ?>" class="pagination__link pagination__link--prev">← Précédent</a>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $currentPage - 2);
                            $end = min($totalPages, $currentPage + 2);
                            
                            if ($start > 1) {
                                echo '<a href="/admin/contacts?page=1" class="pagination__link">1</a>';
                                if ($start > 2) echo '<span class="pagination__dots">...</span>';
                            }
                            
                            for ($i = $start; $i <= $end; $i++) {
                                $class = $i == $currentPage ? 'pagination__link pagination__link--active' : 'pagination__link';
                                echo '<a href="/admin/contacts?page=' . $i . '" class="' . $class . '">' . $i . '</a>';
                            }
                            
                            if ($end < $totalPages) {
                                if ($end < $totalPages - 1) echo '<span class="pagination__dots">...</span>';
                                echo '<a href="/admin/contacts?page=' . $totalPages . '" class="pagination__link">' . $totalPages . '</a>';
                            }
                            ?>

                            <?php if ($currentPage < $totalPages): ?>
                                <a href="/admin/contacts?page=<?= $currentPage + 1 ?>" class="pagination__link pagination__link--next">Suivant →</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state__icon">✉️</div>
                    <h3>Aucun message trouvé</h3>
                    <p>Personne n'a encore contacté l'ONG.</p>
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
                        <span class="stat-mini__number"><?= $totalContacts ?></span>
                        <span class="stat-mini__label">Total des messages</span>
                    </div>
                    <div class="stat-mini">
                        <span class="stat-mini__number">
                            <?php 
                            $todayCount = $this->db->fetch("SELECT COUNT(*) as count FROM contacts WHERE DATE(created_at) = CURDATE()");
                            echo $todayCount['count'];
                            ?>
                        </span>
                        <span class="stat-mini__label">Aujourd'hui</span>
                    </div>
                    <div class="stat-mini">
                        <span class="stat-mini__number">
                            <?php 
                            $weekCount = $this->db->fetch("SELECT COUNT(*) as count FROM contacts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
                            echo $weekCount['count'];
                            ?>
                        </span>
                        <span class="stat-mini__label">Cette semaine</span>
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
                    <a href="mailto:contact@voca.org" class="quick-action">
                        <span class="quick-action__icon">✉️</span>
                        <span class="quick-action__text">Vérifier les emails</span>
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
            <p>Êtes-vous sûr de vouloir supprimer le message de "<span id="deleteContactName"></span>" ?</p>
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
// Toggle message display
function toggleMessage(id) {
    const messageFull = document.getElementById(`message-${id}`);
    const button = event.target;
    
    if (messageFull.style.display === 'none') {
        messageFull.style.display = 'block';
        button.textContent = 'Voir moins';
    } else {
        messageFull.style.display = 'none';
        button.textContent = 'Voir plus';
    }
}

// Reply to contact
function replyToContact(email, subject) {
    const mailtoLink = `mailto:${email}?subject=Re: ${encodeURIComponent(subject)}`;
    window.location.href = mailtoLink;
}

// Filter functionality
const searchFilter = document.getElementById('searchFilter');
const dateFilter = document.getElementById('dateFilter');
const resetFilters = document.getElementById('resetFilters');
const rows = document.querySelectorAll('.admin-table tbody tr');

function applyFilters() {
    const searchValue = searchFilter.value.toLowerCase();
    const dateValue = dateFilter.value;
    const today = new Date();
    
    rows.forEach(row => {
        const date = new Date(row.dataset.date);
        let dateMatch = true;
        
        if (dateValue) {
            switch (dateValue) {
                case 'today':
                    dateMatch = date.toDateString() === today.toDateString();
                    break;
                case 'week':
                    const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                    dateMatch = date >= weekAgo;
                    break;
                case 'month':
                    const monthAgo = new Date(today.getTime() - 30 * 24 * 60 * 60 * 1000);
                    dateMatch = date >= monthAgo;
                    break;
                case 'year':
                    const yearAgo = new Date(today.getTime() - 365 * 24 * 60 * 60 * 1000);
                    dateMatch = date >= yearAgo;
                    break;
            }
        }
        
        const searchMatch = !searchValue || 
            row.textContent.toLowerCase().includes(searchValue);
        
        row.style.display = dateMatch && searchMatch ? '' : 'none';
    });
}

searchFilter.addEventListener('input', applyFilters);
dateFilter.addEventListener('change', applyFilters);

resetFilters.addEventListener('click', function() {
    searchFilter.value = '';
    dateFilter.value = '';
    applyFilters();
});

// Delete modal functionality
function confirmDelete(id, name) {
    document.getElementById('deleteContactName').textContent = name;
    document.getElementById('deleteForm').action = `/admin/contacts/delete/${id}`;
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
