<?php $pageTitle = 'Carrousel d\'accueil'; ?>

<div class="admin-page">
    <div class="admin-page__header">
        <h1 class="admin-page__title">Carrousel d'accueil</h1>
        <div class="admin-page__actions">
            <a href="<?= BASE_URL ?>index.php?route=admin/carousel/new" class="btn btn--primary">
                <span class="btn__icon">➕</span>
                Ajouter une image
            </a>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card__content">
            <?php if (empty($images)): ?>
                <div class="empty-state">
                    <p>Aucune image dans le carrousel pour le moment.</p>
                    <a href="<?= BASE_URL ?>index.php?route=admin/carousel/new" class="btn btn--primary">Ajouter la première image</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Aperçu</th>
                                <th>Titre / Alt</th>
                                <th>Ordre</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($images as $image): ?>
                                <?php $url = $carouselModel->getPublicUrl($image); ?>
                                <tr>
                                    <td>
                                        <img src="<?= htmlspecialchars($url, ENT_QUOTES) ?>"
                                             alt="<?= htmlspecialchars($image['alt_text']) ?>"
                                             style="width: 120px; height: 68px; object-fit: cover; border-radius: 4px;">
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($image['title'] ?: 'Sans titre') ?></strong>
                                        <br>
                                        <small><?= htmlspecialchars($image['alt_text']) ?></small>
                                    </td>
                                    <td><?= (int) $image['sort_order'] ?></td>
                                    <td>
                                        <span class="status-badge status-badge--<?= $image['is_active'] ? 'published' : 'draft' ?>">
                                            <?= $image['is_active'] ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="<?= BASE_URL ?>index.php?route=admin/carousel/edit/<?= (int) $image['id'] ?>"
                                               class="btn btn--sm btn--primary"
                                               title="Modifier">✏️</a>
                                            <a href="<?= BASE_URL ?>index.php?route=admin/carousel/delete/<?= (int) $image['id'] ?>"
                                               class="btn btn--sm btn--danger"
                                               title="Supprimer"
                                               onclick="return confirm('Supprimer cette image du carrousel ?');">🗑️</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
