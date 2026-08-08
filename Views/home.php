<?php $pageTitle = 'Accueil'; $pageDescription = 'VOCA - Victimes d\'Oppressions, Catastrophes et Atrocités. Aide humanitaire mondiale.'; ?>

<?php
$heroSlides = [];

if (!empty($carouselImages)) {
    foreach ($carouselImages as $slide) {
        $heroSlides[] = [
            'url' => $carouselModel->getPublicUrl($slide),
            'alt' => $slide['alt_text'] ?? ($slide['title'] ?? 'VOCA'),
        ];
    }
}

// Repli si aucune image active en base
if (empty($heroSlides)) {
    $fallback = [
        ['image' => 'carousel-oppression.jpg', 'alt' => 'Solidarité face aux oppressions et violations des droits humains'],
        ['image' => 'carousel-catastrophe.jpg', 'alt' => 'Populations touchées par une catastrophe naturelle'],
        ['image' => 'carousel-atrocites.jpg', 'alt' => 'Commémoration digne des victimes d\'atrocités'],
        ['image' => 'carousel-aide.jpg', 'alt' => 'Aide humanitaire VOCA sur le terrain'],
    ];
    foreach ($fallback as $slide) {
        $heroSlides[] = [
            'url' => IMAGES_URL . $slide['image'],
            'alt' => $slide['alt'],
        ];
    }
}
?>

<!-- Hero carrousel plein écran -->
<section class="hero hero--carousel" id="donate" aria-label="Accueil VOCA">
    <div class="hero-carousel" data-hero-carousel>
        <div class="hero-carousel__track" aria-live="polite">
            <?php foreach ($heroSlides as $index => $slide): ?>
            <div class="hero-carousel__slide<?= $index === 0 ? ' is-active' : '' ?>"
                data-slide="<?= $index ?>"
                <?= $index === 0 ? '' : 'aria-hidden="true"' ?>>
                <img
                    src="<?= htmlspecialchars($slide['url'], ENT_QUOTES) ?>"
                    alt="<?= htmlspecialchars($slide['alt'], ENT_QUOTES) ?>"
                    class="hero-carousel__image"
                    <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="hero-carousel__shade" aria-hidden="true"></div>

        <button type="button" class="hero-carousel__nav hero-carousel__nav--prev" data-carousel-prev aria-label="Image précédente">
            <span aria-hidden="true">‹</span>
        </button>
        <button type="button" class="hero-carousel__nav hero-carousel__nav--next" data-carousel-next aria-label="Image suivante">
            <span aria-hidden="true">›</span>
        </button>

        <div class="hero-carousel__dots" role="tablist" aria-label="Diapositives du carrousel">
            <?php foreach ($heroSlides as $index => $slide): ?>
            <button
                type="button"
                class="hero-carousel__dot<?= $index === 0 ? ' is-active' : '' ?>"
                data-carousel-dot="<?= $index ?>"
                role="tab"
                aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
                aria-label="Aller à l'image <?= $index + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="container">
        <div class="hero__content">
            <p class="hero__brand">VOCA</p>
            <h1 class="hero__title">Victimes d'oppressions, catastrophes et atrocités</h1>
            <p class="hero__subtitle">Depuis 2004, nous soulageons les souffrances humaines et accompagnons les communautés vers la reconstruction.</p>
            <div class="hero__actions">
                <a href="#donate-form" class="btn btn--primary btn--large">Faire un don maintenant</a>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="about">
    <div class="container">
        <div class="about__text">
            <h2>Notre Mission</h2>
            <p>Apporter une aide humanitaire d'urgence aux victimes de conflits, de catastrophes naturelles et
                d'atrocités, tout en œuvrant pour la reconstruction à long terme des communautés affectées.</p>
        </div>

        <div class="values">
            <div class="value">
                <h3>Aide d'urgence</h3>
                <p>Nous intervenons rapidement lors de crises humanitaires pour fournir une assistance vitale aux
                    populations affectées.</p>
            </div>
            <div class="value">
                <h3>Soins médicaux</h3>
                <p>Nos équipes médicales apportent des soins essentiels aux victimes de conflits et de catastrophes
                    naturelles.</p>
            </div>
            <div class="value">
                <h3>Reconstruction</h3>
                <p>Nous accompagnons les communautés dans la reconstruction des infrastructures et des moyens de
                    subsistance.</p>
            </div>
        </div>
    </div>
</section>

<!-- Latest News -->
<section class="news">
    <div class="container">
        <h1>Dernières Actualités</h1>
        <p class="section-intro">Découvrez nos dernières interventions et actions sur le terrain</p>

        <?php if (empty($latestArticles)): ?>
        <div class="empty-state">
            <p>Aucun article disponible pour le moment.</p>
        </div>
        <?php else: ?>
        <div class="news__grid">
            <?php foreach ($latestArticles as $article): ?>
            <article class="news-card">
                <div class="news-card__image">
                    <?php
                                $cardImageUrl = Article::resolveImageUrl($article);
                            ?>
                    <?php if (!empty($cardImageUrl)): ?>
                    <img src="<?= htmlspecialchars($cardImageUrl, ENT_QUOTES) ?>"
                        alt="<?= htmlspecialchars($article['title']) ?>">
                    <?php else: ?>
                    <img src="<?= IMAGES_URL ?>article-placeholder.jpg"
                        alt="<?= htmlspecialchars($article['title']) ?>">
                    <?php endif; ?>
                </div>
                <div class="news-card__content">
                    <div class="news-card__meta">
                        <span
                            class="news-card__date"><?= date('d F Y', strtotime($article['published_at'] ?? $article['created_at'])) ?></span>
                        <span
                            class="news-card__author"><?= htmlspecialchars($article['author_name'] ?? 'VOCA') ?></span>
                    </div>
                    <h3 class="news-card__title"><?= htmlspecialchars($article['title']) ?></h3>
                    <p class="news-card__excerpt">
                        <?= htmlspecialchars($article['excerpt'] ?? substr(strip_tags($article['content']), 0, 120) . '...') ?>
                    </p>
                    <a href="<?= BASE_URL ?>index.php?route=article/<?= htmlspecialchars($article['slug']) ?>"
                        class="btn btn--outline btn--small">Lire la suite</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="<?= BASE_URL ?>index.php?route=news" class="btn btn--primary">Voir toutes les actualités</a>
        </div>
    </div>
</section>

<!-- Donation CTA -->
<section class="contact" id="donate-form">
    <div class="container">
        <div class="contact__info">
            <h1>Votre don fait la différence</h1>
            <p>Chaque contribution nous permet d'intervenir plus rapidement et d'aider plus de personnes en détresse.
            </p>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 1rem; margin: 2rem 0;">
                <button class="btn btn--secondary">25$</button>
                <button class="btn btn--secondary">50$</button>
                <button class="btn btn--secondary">100$</button>
                <button class="btn btn--secondary">250$</button>
            </div>

            <button class="btn btn--primary btn--large">Je fais un don</button>
        </div>
    </div>
</section>
