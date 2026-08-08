<?php
$pageTitle = $isEdit ? 'Modifier l\'image' : 'Nouvelle image carrousel';
$formData = $data ?? [];
$current = $image ?? [];
?>

<div class="admin-page">
    <div class="admin-page__header">
        <h1 class="admin-page__title"><?= $isEdit ? 'Modifier l\'image' : 'Nouvelle image carrousel' ?></h1>
        <div class="admin-page__actions">
            <a href="<?= BASE_URL ?>index.php?route=admin/carousel" class="btn btn--outline">← Retour au carrousel</a>
        </div>
    </div>

    <div class="admin-form">
        <form method="POST"
              action="<?= BASE_URL ?>index.php?route=admin/carousel/<?= $isEdit ? 'edit/' . (int) $current['id'] : 'new' ?>"
              class="form"
              enctype="multipart/form-data">

            <div class="admin-card">
                <div class="admin-card__header">
                    <h2 class="admin-card__title">Détails de l'image</h2>
                </div>
                <div class="admin-card__content">
                    <?php if (isset($errors['general'])): ?>
                        <div class="alert alert--error"><?= htmlspecialchars($errors['general']) ?></div>
                    <?php endif; ?>

                    <?php if ($isEdit && !empty($current['file_path'])): ?>
                        <div class="form-group">
                            <label class="form-label">Aperçu actuel</label>
                            <img src="<?= htmlspecialchars($carouselModel->getPublicUrl($current), ENT_QUOTES) ?>"
                                 alt="<?= htmlspecialchars($current['alt_text'] ?? '') ?>"
                                 style="max-width: 100%; max-height: 280px; object-fit: cover; border-radius: 8px;">
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="image" class="form-label">
                            Image <?= $isEdit ? '(laisser vide pour conserver)' : '*' ?>
                        </label>
                        <input type="file"
                               id="image"
                               name="image"
                               class="form-control"
                               accept="image/jpeg,image/png,image/gif,image/webp"
                               <?= $isEdit ? '' : 'required' ?>>
                        <?php if (isset($errors['image'])): ?>
                            <span class="form-error"><?= htmlspecialchars($errors['image']) ?></span>
                        <?php endif; ?>
                        <small class="form-help">JPG, PNG, GIF ou WebP — max. 10 Mo. Idéalement format large (16:9).</small>
                    </div>

                    <div class="form-group">
                        <label for="title" class="form-label">Titre (interne)</label>
                        <input type="text"
                               id="title"
                               name="title"
                               class="form-control"
                               value="<?= htmlspecialchars($formData['title'] ?? $current['title'] ?? '') ?>"
                               placeholder="Ex: Catastrophes naturelles">
                    </div>

                    <div class="form-group">
                        <label for="alt_text" class="form-label">Texte alternatif *</label>
                        <input type="text"
                               id="alt_text"
                               name="alt_text"
                               class="form-control"
                               value="<?= htmlspecialchars($formData['alt_text'] ?? $current['alt_text'] ?? '') ?>"
                               required
                               placeholder="Description accessible de l'image">
                        <?php if (isset($errors['alt_text'])): ?>
                            <span class="form-error"><?= htmlspecialchars($errors['alt_text']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="sort_order" class="form-label">Ordre d'affichage</label>
                        <input type="number"
                               id="sort_order"
                               name="sort_order"
                               class="form-control"
                               min="0"
                               value="<?= htmlspecialchars((string) ($formData['sort_order'] ?? $current['sort_order'] ?? 0)) ?>">
                        <small class="form-help">Plus le nombre est petit, plus l'image apparaît tôt.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="display:flex; align-items:center; gap:0.5rem;">
                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   <?= ((int) ($formData['is_active'] ?? $current['is_active'] ?? 1) === 1) ? 'checked' : '' ?>>
                            Afficher sur la page d'accueil
                        </label>
                    </div>

                    <div class="form-actions" style="display:flex; gap:1rem; margin-top:1.5rem;">
                        <button type="submit" class="btn btn--primary">
                            <?= $isEdit ? 'Enregistrer' : 'Ajouter au carrousel' ?>
                        </button>
                        <a href="<?= BASE_URL ?>index.php?route=admin/carousel" class="btn btn--outline">Annuler</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
