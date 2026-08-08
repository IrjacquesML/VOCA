<?php $pageTitle = 'Actualités'; $pageDescription = 'Découvrez les dernières actualités et interventions de VOCA'; ?>

<!-- News Section -->
<section class="news">
    <div class="container">
        <h1>Actualités</h1>
        <p class="section-intro">Nos dernières interventions et actions sur le terrain</p>
        
        <?php if (empty($articles)): ?>
            <div class="empty-state">
                <p>Aucun article disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="news__grid">
                <?php foreach ($articles as $article): ?>
                    <article class="news-card">
                        <div class="news-card__image">
                            <?php $cardImageUrl = Article::resolveImageUrl($article); ?>
                            <?php if (!empty($cardImageUrl)): ?>
                                <img src="<?= htmlspecialchars($cardImageUrl, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($article['title']) ?>">
                            <?php else: ?>
                                <img src="<?= IMAGES_URL ?>article-placeholder.jpg" alt="<?= htmlspecialchars($article['title']) ?>">
                            <?php endif; ?>
                        </div>
                        <div class="news-card__content">
                            <div class="news-card__meta">
                                <span class="news-card__date"><?= date('d F Y', strtotime($article['published_at'] ?? $article['created_at'])) ?></span>
                                <span class="news-card__author"><?= htmlspecialchars($article['author_name'] ?? 'VOCA') ?></span>
                            </div>
                            <h3 class="news-card__title"><?= htmlspecialchars($article['title']) ?></h3>
                            <p class="news-card__excerpt"><?= htmlspecialchars($article['excerpt'] ?? substr(strip_tags($article['content']), 0, 120) . '...') ?></p>
                            <a href="<?= BASE_URL ?>index.php?route=article/<?= htmlspecialchars($article['slug']) ?>" class="btn btn--outline btn--small">Lire la suite</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= BASE_URL ?>index.php?route=news&page=<?= $currentPage - 1 ?>" class="btn btn--outline">← Précédent</a>
                    <?php endif; ?>
                    
                    <span class="pagination__info">Page <?= $currentPage ?> sur <?= $totalPages ?></span>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= BASE_URL ?>index.php?route=news&page=<?= $currentPage + 1 ?>" class="btn btn--outline">Suivant →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
