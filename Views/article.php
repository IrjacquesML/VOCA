<?php 
$pageTitle = htmlspecialchars($article['title']); 
$pageDescription = htmlspecialchars($article['excerpt'] ?? substr(strip_tags($article['content']), 0, 160)); 

// Récupérer les pièces jointes si le modèle existe
$attachments = [];
if (class_exists('ArticleAttachment')) {
    $attachmentModel = new ArticleAttachment();
    $attachments = $attachmentModel->getByArticleId($article['id'] ?? 0);
}

// Fonction helper pour déterminer le type de fichier
function getFileIcon($mimeType) {
    if (strpos($mimeType, 'image/') === 0) return 'image';
    if (strpos($mimeType, 'video/') === 0) return 'video';
    if ($mimeType === 'application/pdf') return 'pdf';
    return 'document';
}

// Layout : simple par défaut (sans hero)
$useSimpleLayout = true;
?>


<!-- Article Content -->
<section class="article <?= $useSimpleLayout ? 'article--simple' : '' ?>">
    <div class="container">
        <div class="article__content">
            <div class="article__main">
                <header class="article__header-simple">
                    <?php if (!empty($article['category'])): ?>
                        <span class="article__badge"><?= htmlspecialchars($article['category']) ?></span>
                    <?php endif; ?>

                    <div class="article__meta">
                        <span class="article__date"><?= date('d F Y', strtotime($article['published_at'])) ?></span>
                        <span class="article__author">Par <?= htmlspecialchars($article['author_name']) ?></span>
                    </div>
                    <h1 class="article__title-simple"><?= htmlspecialchars($article['title']) ?></h1>
                </header>

                <?php
                    $articleCover = Article::resolveImageUrl($article);
                    $coverAttachmentPath = null;
                    if (!$articleCover && !empty($attachments)) {
                        foreach ($attachments as $att) {
                            if (($att['file_type'] ?? '') === 'image' || strpos($att['mime_type'] ?? '', 'image/') === 0) {
                                $coverAttachmentPath = ltrim($att['file_path'], '/');
                                $articleCover = rtrim(BASE_URL, '/') . '/' . $coverAttachmentPath;
                                break;
                            }
                        }
                    } elseif (!empty($article['featured_image'])) {
                        $coverAttachmentPath = ltrim($article['featured_image'], '/');
                    } elseif (!empty($article['attachment_image'])) {
                        $coverAttachmentPath = ltrim($article['attachment_image'], '/');
                    }

                    // Éviter d'afficher 2 fois la même image (couverture + pièces jointes)
                    $attachmentsToShow = array_values(array_filter($attachments, function ($attachment) use ($coverAttachmentPath, $articleCover) {
                        $isImage = strpos($attachment['mime_type'] ?? '', 'image/') === 0
                            || ($attachment['file_type'] ?? '') === 'image';
                        if (!$isImage) {
                            return true;
                        }
                        $path = ltrim($attachment['file_path'] ?? '', '/');
                        if ($coverAttachmentPath && $path === $coverAttachmentPath) {
                            return false;
                        }
                        $fullUrl = rtrim(BASE_URL, '/') . '/' . $path;
                        if ($articleCover && $fullUrl === $articleCover) {
                            return false;
                        }
                        return true;
                    }));
                ?>
                <?php if (!empty($articleCover)): ?>
                    <div class="article__cover">
                        <img src="<?= htmlspecialchars($articleCover, ENT_QUOTES) ?>"
                             alt="<?= htmlspecialchars($article['title']) ?>">
                    </div>
                <?php endif; ?>

                <!-- Pièces jointes en haut de l'article -->
                <?php if (!empty($attachmentsToShow)): ?>
                    <div class="article__attachments article__attachments--top">
                        <h3 class="attachments__title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
                            </svg>
                            Documents joints
                        </h3>
                        
                        <div class="attachments__list">
                            <?php foreach ($attachmentsToShow as $attachment): 
                                $fileIcon = getFileIcon($attachment['mime_type']);
                                $isImage = $fileIcon === 'image';
                                $isVideo = $fileIcon === 'video';
                            ?>
                                <div class="attachment__item <?= $isImage ? 'attachment--image' : 'attachment--file' ?>">
                                    <?php if ($isImage): ?>
                                        <!-- Image -->
                                        <div class="attachment__image-wrapper">
                                            <img src="<?= BASE_URL . htmlspecialchars($attachment['file_path']) ?>" 
                                                 alt="<?= htmlspecialchars($attachment['original_name']) ?>"
                                                 class="attachment__image"
                                                 onclick="window.open(this.src, '_blank')">
                                            <div class="attachment__overlay">
                                                <button class="btn btn--small btn--light" onclick="window.open('<?= BASE_URL . htmlspecialchars($attachment['file_path']) ?>', '_blank')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>
                                                    </svg>
                                                    Agrandir
                                                </button>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <!-- Document -->
                                        <div class="attachment__file-wrapper">
                                            <div class="attachment__icon">
                                                <?php if ($fileIcon === 'pdf'): ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                        <polyline points="14 2 14 8 20 8"/>
                                                        <path d="M10 13v-1a2 2 0 0 1 2-2h4"/>
                                                        <path d="M10 17h4"/>
                                                    </svg>
                                                <?php elseif ($isVideo): ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"/>
                                                        <line x1="7" y1="2" x2="7" y2="22"/>
                                                        <line x1="17" y1="2" x2="17" y2="22"/>
                                                        <line x1="2" y1="12" x2="22" y2="12"/>
                                                        <line x1="2" y1="7" x2="7" y2="7"/>
                                                        <line x1="2" y1="17" x2="7" y2="17"/>
                                                        <line x1="17" y1="17" x2="22" y2="17"/>
                                                        <line x1="17" y1="7" x2="22" y2="7"/>
                                                    </svg>
                                                <?php else: ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                        <polyline points="14 2 14 8 20 8"/>
                                                        <line x1="16" y1="13" x2="8" y2="13"/>
                                                        <line x1="16" y1="17" x2="8" y2="17"/>
                                                        <polyline points="10 9 9 9 8 9"/>
                                                    </svg>
                                                <?php endif; ?>
                                            </div>
                                            <div class="attachment__info">
                                                <p class="attachment__name"><?= htmlspecialchars($attachment['original_name']) ?></p>
                                                <p class="attachment__type"><?= strtoupper(pathinfo($attachment['original_name'], PATHINFO_EXTENSION)) ?> - <?= round($attachment['file_size'] / 1024, 1) ?> Ko</p>
                                            </div>
                                            <a href="<?= BASE_URL . htmlspecialchars($attachment['file_path']) ?>" 
                                               download 
                                               class="btn btn--outline btn--small">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                    <polyline points="7 10 12 15 17 10"/>
                                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                                </svg>
                                                Télécharger
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($article['excerpt'])): ?>
                    <div class="article__excerpt">
                        <p><?= htmlspecialchars($article['excerpt']) ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="article__body article__body--formatted">
                    <?= nl2br(htmlspecialchars($article['content']), false) ?>
                </div>
                
                <div class="article__footer">
                    <div class="article__share">
                        <h3>Partager cet article</h3>
                        <div class="share-links">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" 
                               target="_blank" class="share-link share-link--facebook">Facebook</a>
                            <a href="https://twitter.com/intent/tweet?url=<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>&text=<?= urlencode($article['title']) ?>" 
                               target="_blank" class="share-link share-link--twitter">Twitter</a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" 
                               target="_blank" class="share-link share-link--linkedin">LinkedIn</a>
                            <a href="mailto:?subject=<?= urlencode($article['title']) ?>&body=<?= urlencode('Je vous recommande cet article : ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" 
                               class="share-link share-link--email">Email</a>
                        </div>
                    </div>
                    
                    <div class="article__actions">
                        <a href="/news" class="btn btn--outline">← Retour aux actualités</a>
                        <a href="#donate" class="btn btn--primary">Soutenir nos actions</a>
                    </div>
                </div>
            </div>
            
            <aside class="article__sidebar">
                <div class="sidebar-card">
                    <h3>À propos de VOCA</h3>
                    <p>VOCA intervient depuis 2004 pour soulager les souffrances humaines et reconstruire des vies dans plus de 45 pays.</p>
                    <a href="/about" class="btn btn--outline btn--small">En savoir plus</a>
                </div>
                
                <div class="sidebar-card">
                    <h3>Actions urgentes</h3>
                    <p>Plusieurs crises humanitaires nécessitent votre aide aujourd'hui.</p>
                    <a href="#donate" class="btn btn--primary btn--small">Faire un don</a>
                </div>
                
                <div class="sidebar-card">
                    <h3>Newsletter</h3>
                    <p>Recevez nos actualités et alertes humanitaires.</p>
                    <form class="newsletter__form" action="/newsletter" method="POST">
                        <input type="email" name="email" placeholder="Votre email" required>
                        <button type="submit" class="btn btn--primary btn--small">S'inscrire</button>
                    </form>
                </div> 
            </aside>
        </div>
    </div>
</section>

<!-- Related Articles -->
<?php
// Récupérer 3 articles récents (à implémenter dans le contrôleur)
$relatedArticles = $relatedArticles ?? [];
?>
<?php if (!empty($relatedArticles)): ?>
    <section class="related-articles">
        <div class="container">
            <div class="section-header">
                <h2>Articles similaires</h2>
                <p>Découvrez d'autres actualités de VOCA</p>
            </div>
            
            <div class="news__grid">
                <?php foreach ($relatedArticles as $related): ?>
                    <article class="news-card">
                        <?php $relatedImage = Article::resolveImageUrl($related); ?>
                        <div class="news-card__image">
                            <?php if (!empty($relatedImage)): ?>
                                <img src="<?= htmlspecialchars($relatedImage, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($related['title']) ?>">
                            <?php else: ?>
                                <img src="<?= IMAGES_URL ?>article-placeholder.jpg" alt="<?= htmlspecialchars($related['title']) ?>">
                            <?php endif; ?>
                        </div>
                        <div class="news-card__content">
                            <div class="news-card__meta">
                                <span class="news-card__date"><?= date('d/m/Y', strtotime($related['published_at'])) ?></span>
                            </div>
                            <h3 class="news-card__title">
                                <a href="<?= BASE_URL ?>index.php?route=article/<?= htmlspecialchars($related['slug']) ?>">
                                    <?= htmlspecialchars($related['title']) ?>
                                </a>
                            </h3>
                            <p class="news-card__excerpt"><?= htmlspecialchars($related['excerpt'] ?? substr(strip_tags($related['content']), 0, 150) . '...') ?></p>
                            <a href="<?= BASE_URL ?>index.php?route=article/<?= htmlspecialchars($related['slug']) ?>" class="news-card__link">Lire la suite →</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Call to Action -->
<section class="cta-section" id="donate">
    <div class="container">
        <div class="cta__content">
            <h2> Votre aide peut faire la différence</h2>
            <p>Chaque don nous permet d'intervenir plus rapidement et d'aider plus de personnes en détresse.</p>
            <div class="cta__actions">
                <a href="/donate" class="btn btn--primary btn--large">Faire un don maintenant</a>
                <a href="/contact" class="btn btn--secondary btn--large">Nous contacter</a>
            </div>
        </div>
    </div>
</section>
