<?php $pageTitle = $isEdit ? 'Modifier l\'article' : 'Nouvel article'; ?>

<div class="admin-page">
    <div class="admin-page__header">
        <h1 class="admin-page__title"><?= $isEdit ? 'Modifier l\'article' : 'Nouvel article' ?></h1>
        <div class="admin-page__actions">
            <a href="/admin/articles" class="btn btn--outline">← Retour aux articles</a>
        </div>
    </div>

    <div class="admin-form">
        <form method="POST" 
              action="<?= $isEdit ? '/admin/articles/edit/' . $article['id'] : '/admin/articles/new' ?>" 
              class="form"
              enctype="multipart/form-data">
            <div class="admin-grid">
                <!-- Main Content -->
                <div class="admin-form__main">
                    <div class="admin-card">
                        <div class="admin-card__header">
                            <h2 class="admin-card__title">Contenu de l'article</h2>
                        </div>
                        <div class="admin-card__content">
                            <?php if (isset($errors['general'])): ?>
                                <div class="alert alert--error">
                                    <?= htmlspecialchars($errors['general']) ?>
                                </div>
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="title" class="form-label">Titre *</label>
                                <input type="text" 
                                       id="title" 
                                       name="title" 
                                       class="form-control" 
                                       value="<?= htmlspecialchars($article['title'] ?? $data['title'] ?? '') ?>" 
                                       required>
                                <?php if (isset($errors['title'])): ?>
                                    <span class="form-error"><?= htmlspecialchars($errors['title']) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="slug" class="form-label">Slug (URL)</label>
                                <input type="text" 
                                       id="slug" 
                                       name="slug" 
                                       class="form-control" 
                                       value="<?= htmlspecialchars($article['slug'] ?? '') ?>" 
                                       readonly>
                                <small class="form-help">Le slug est généré automatiquement à partir du titre.</small>
                            </div>

                            <div class="form-group">
                                <label for="excerpt" class="form-label">Extrait (résumé)</label>
                                <textarea id="excerpt" 
                                          name="excerpt" 
                                          class="form-control" 
                                          rows="3"
                                          placeholder="Court résumé de l'article pour les listes et réseaux sociaux..."><?= htmlspecialchars($article['excerpt'] ?? $data['excerpt'] ?? '') ?></textarea>
                                <small class="form-help">L'extrait est utilisé dans les listes d'articles et pour le SEO.</small>
                            </div>

                            <div class="form-group">
                                <label for="content" class="form-label">Contenu *</label>
                                <textarea id="content" 
                                          name="content" 
                                          class="form-control" 
                                          rows="20" 
                                          required><?= htmlspecialchars($article['content'] ?? $data['content'] ?? '') ?></textarea>
                                <?php if (isset($errors['content'])): ?>
                                    <span class="form-error"><?= htmlspecialchars($errors['content']) ?></span>
                                <?php endif; ?>
                                <small class="form-help">Vous pouvez utiliser du HTML pour le formatage. Utilisez [gallery] pour afficher les pièces jointes.</small>
                            </div>

                            <!-- Section Pièces Jointes -->
                            <div class="form-group attachments-section">
                                <label class="form-label">📎 Pièces jointes (Photos & Vidéos)</label>
                                
                                <!-- Upload Zone -->
                                <div class="upload-zone" id="uploadZone">
                                    <input type="file" 
                                           id="attachments" 
                                           name="attachments[]" 
                                           class="upload-input"
                                           accept="image/*,video/*"
                                           multiple
                                           style="display: none;">
                                    <div class="upload-prompt" onclick="document.getElementById('attachments').click()">
                                        <div class="upload-icon">📁</div>
                                        <p class="upload-text">Cliquez ou déposez des fichiers ici</p>
                                        <p class="upload-hint">Photos: JPG, PNG, GIF, WebP (max 10MB)<br>Vidéos: MP4, WebM, OGG (max 100MB)</p>
                                    </div>
                                </div>

                                <!-- Preview Zone -->
                                <div class="attachments-preview" id="attachmentsPreview">
                                    <?php if ($isEdit && !empty($attachments)): ?>
                                        <?php foreach ($attachments as $attachment): ?>
                                            <div class="attachment-item" data-id="<?= $attachment['id'] ?>">
                                                <?php if ($attachment['file_type'] === 'image'): ?>
                                                    <img src="<?= BASE_URL . $attachment['file_path'] ?>" 
                                                         alt="<?= htmlspecialchars($attachment['original_name']) ?>"
                                                         class="attachment-thumb">
                                                <?php else: ?>
                                                    <div class="attachment-video-icon">🎥</div>
                                                <?php endif; ?>
                                                <div class="attachment-info">
                                                    <span class="attachment-name"><?= htmlspecialchars($attachment['original_name']) ?></span>
                                                    <span class="attachment-type"><?= strtoupper($attachment['file_type']) ?></span>
                                                </div>
                                                <button type="button" 
                                                        class="attachment-delete" 
                                                        onclick="deleteAttachment(<?= $attachment['id'] ?>)"
                                                        title="Supprimer">
                                                    ✕
                                                </button>
                                                <input type="hidden" name="existing_attachments[]" value="<?= $attachment['id'] ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <!-- Upload Progress -->
                                <div class="upload-progress" id="uploadProgress" style="display: none;">
                                    <div class="progress-bar">
                                        <div class="progress-fill" id="progressFill"></div>
                                    </div>
                                    <span class="progress-text" id="progressText">0%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="admin-form__sidebar">
                    <div class="admin-card">
                        <div class="admin-card__header">
                            <h2 class="admin-card__title">Publication</h2>
                        </div>
                        <div class="admin-card__content">
                            <div class="form-group">
                                <label for="status" class="form-label">Statut</label>
                                <select id="status" name="status" class="form-control">
                                    <option value="draft" <?= ($article['status'] ?? $data['status'] ?? '') === 'draft' ? 'selected' : '' ?>>
                                        Brouillon
                                    </option>
                                    <option value="published" <?= ($article['status'] ?? $data['status'] ?? '') === 'published' ? 'selected' : '' ?>>
                                        Publié
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="publish_now" id="publishNow">
                                    <span class="checkbox-text">Publier immédiatement</span>
                                </label>
                            </div>

                            <hr>

                            <div class="form-group">
                                <label for="featured_image" class="form-label">Image à la une</label>
                                <input type="url" 
                                       id="featured_image" 
                                       name="featured_image" 
                                       class="form-control" 
                                       value="<?= htmlspecialchars($article['featured_image'] ?? $data['featured_image'] ?? '') ?>" 
                                       placeholder="https://example.com/image.jpg">
                                <small class="form-help">URL de l'image principale de l'article.</small>
                            </div>

                            <?php if (!empty($article['featured_image'])): ?>
                                <div class="image-preview">
                                    <img src="<?= htmlspecialchars($article['featured_image']) ?>" alt="Image à la une" style="max-width: 100%; height: auto;">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="admin-card">
                        <div class="admin-card__header">
                            <h2 class="admin-card__title">Actions</h2>
                        </div>
                        <div class="admin-card__content">
                            <div class="form-actions">
                                <button type="submit" class="btn btn--primary btn--block">
                                    <?= $isEdit ? 'Mettre à jour' : 'Créer' ?> l'article
                                </button>
                                
                                <?php if ($isEdit): ?>
                                    <a href="/article/<?= htmlspecialchars($article['slug']) ?>" 
                                       target="_blank" 
                                       class="btn btn--outline btn--block">
                                        Voir sur le site
                                    </a>
                                <?php endif; ?>
                                
                                <a href="/admin/articles" class="btn btn--text btn--block">
                                    Annuler
                                </a>
                            </div>
                        </div>
                    </div>

                    <?php if ($isEdit): ?>
                        <div class="admin-card">
                            <div class="admin-card__header">
                                <h2 class="admin-card__title">Informations</h2>
                            </div>
                            <div class="admin-card__content">
                                <div class="info-list">
                                    <div class="info-item">
                                        <span class="info-label">ID:</span>
                                        <span class="info-value"><?= $article['id'] ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Auteur:</span>
                                        <span class="info-value"><?= htmlspecialchars($article['author_name']) ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Créé le:</span>
                                        <span class="info-value"><?= date('d/m/Y H:i', strtotime($article['created_at'])) ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Modifié le:</span>
                                        <span class="info-value"><?= date('d/m/Y H:i', strtotime($article['updated_at'])) ?></span>
                                    </div>
                                    <?php if ($article['published_at']): ?>
                                        <div class="info-item">
                                            <span class="info-label">Publié le:</span>
                                            <span class="info-value"><?= date('d/m/Y H:i', strtotime($article['published_at'])) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-generate slug from title
const titleInput = document.getElementById('title');
const slugInput = document.getElementById('slug');
const publishNowCheckbox = document.getElementById('publishNow');
const statusSelect = document.getElementById('status');

function generateSlug(title) {
    return title
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

titleInput.addEventListener('input', function() {
    if (!slugInput.hasAttribute('data-original')) {
        slugInput.value = generateSlug(this.value);
    }
});

// Handle publish now checkbox
publishNowCheckbox.addEventListener('change', function() {
    if (this.checked) {
        statusSelect.value = 'published';
    }
});

statusSelect.addEventListener('change', function() {
    if (this.value === 'published') {
        publishNowCheckbox.checked = true;
    } else {
        publishNowCheckbox.checked = false;
    }
});

// Prevent accidental navigation
let formChanged = false;
const form = document.querySelector('.form');
const formInputs = form.querySelectorAll('input, textarea, select');

formInputs.forEach(input => {
    input.addEventListener('change', function() {
        formChanged = true;
    });
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
    }
});

// Auto-save draft (optional)
function autoSave() {
    if (formChanged && statusSelect.value === 'draft') {
        // Implement auto-save logic here if needed
        console.log('Auto-saving draft...');
    }
}

// Auto-save every 30 seconds
setInterval(autoSave, 30000);

// ==================== GESTION DES PIÈCES JOINTES ====================

const attachmentsInput = document.getElementById('attachments');
const attachmentsPreview = document.getElementById('attachmentsPreview');
const uploadZone = document.getElementById('uploadZone');
const uploadProgress = document.getElementById('uploadProgress');
const progressFill = document.getElementById('progressFill');
const progressText = document.getElementById('progressText');

let newAttachments = [];

// Drag & Drop
document.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadZone.classList.add('drag-over');
});

document.addEventListener('dragleave', (e) => {
    e.preventDefault();
    uploadZone.classList.remove('drag-over');
});

document.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadZone.classList.remove('drag-over');
    
    if (e.dataTransfer.files.length > 0) {
        handleFiles(e.dataTransfer.files);
    }
});

// File input change
attachmentsInput.addEventListener('change', function() {
    if (this.files.length > 0) {
        handleFiles(this.files);
    }
});

// Handle selected files
function handleFiles(files) {
    Array.from(files).forEach(file => {
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4', 'video/webm', 'video/ogg'];
        if (!allowedTypes.includes(file.type)) {
            alert(`Type de fichier non supporté: ${file.name}`);
            return;
        }
        
        // Validate file size
        const maxSize = file.type.startsWith('image/') ? 10 * 1024 * 1024 : 100 * 1024 * 1024;
        if (file.size > maxSize) {
            const maxSizeMB = maxSize / (1024 * 1024);
            alert(`Fichier trop volumineux: ${file.name}. Maximum: ${maxSizeMB}MB`);
            return;
        }
        
        // Create preview
        createPreview(file);
        newAttachments.push(file);
    });
    
    updateFormData();
}

// Create file preview
function createPreview(file) {
    const div = document.createElement('div');
    div.className = 'attachment-item attachment-new';
    div.dataset.filename = file.name;
    
    const isImage = file.type.startsWith('image/');
    
    if (isImage) {
        const reader = new FileReader();
        reader.onload = function(e) {
            div.innerHTML = `
                <img src="${e.target.result}" alt="${file.name}" class="attachment-thumb">
                <div class="attachment-info">
                    <span class="attachment-name">${file.name}</span>
                    <span class="attachment-type">IMAGE</span>
                </div>
                <button type="button" class="attachment-delete" onclick="removeNewAttachment('${file.name}')" title="Supprimer">
                    ✕
                </button>
            `;
        };
        reader.readAsDataURL(file);
    } else {
        div.innerHTML = `
            <div class="attachment-video-icon">🎥</div>
            <div class="attachment-info">
                <span class="attachment-name">${file.name}</span>
                <span class="attachment-type">VIDEO</span>
            </div>
            <button type="button" class="attachment-delete" onclick="removeNewAttachment('${file.name}')" title="Supprimer">
                ✕
            </button>
        `;
    }
    
    attachmentsPreview.appendChild(div);
}

// Remove new attachment
function removeNewAttachment(filename) {
    const item = attachmentsPreview.querySelector(`[data-filename="${filename}"]`);
    if (item) {
        item.remove();
    }
    
    newAttachments = newAttachments.filter(f => f.name !== filename);
    updateFormData();
}

// Delete existing attachment (AJAX)
function deleteAttachment(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette pièce jointe ?')) {
        return;
    }
    
    fetch(`/admin/attachments/delete/${id}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const item = attachmentsPreview.querySelector(`[data-id="${id}"]`);
            if (item) {
                item.remove();
            }
        } else {
            alert('Erreur lors de la suppression: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erreur lors de la suppression');
    });
}

// Update form data for new attachments
function updateFormData() {
    // Create a DataTransfer object to update the file input
    const dataTransfer = new DataTransfer();
    newAttachments.forEach(file => {
        dataTransfer.items.add(file);
    });
    attachmentsInput.files = dataTransfer.files;
}
</script>
