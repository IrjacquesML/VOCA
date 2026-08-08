<?php $pageTitle = 'Page non trouvée'; $pageDescription = 'La page que vous recherchez n\'existe pas'; ?>

<!-- Hero Section -->
<section class="hero hero--small hero--error">
    <div class="hero__background"></div>
    <div class="container">
        <div class="hero__content">
            <h1 class="hero__title">404</h1>
            <p class="hero__subtitle">Page non trouvée</p>
        </div>
    </div>
</section>

<!-- 404 Content -->
<section class="error-page">
    <div class="container">
        <div class="error__content">
            <div class="error__icon">🔍</div>
            <h2>Oops! La page que vous cherchez n'existe pas.</h2>
            <p>Il semble que vous vous soyez égaré. Mais ne vous inquiétez pas, nous sommes là pour vous aider.</p>
            
            <div class="error__actions">
                <a href="/" class="btn btn--primary btn--large">Retour à l'accueil</a>
                <a href="/about" class="btn btn--secondary btn--large">Découvrir VOCA</a>
            </div>
            
            <div class="error__help">
                <h3>Vous cherchiez peut-être :</h3>
                <ul>
                    <li><a href="/">La page d'accueil</a></li>
                    <li><a href="/about">Nos missions et valeurs</a></li>
                    <li><a href="/news">Nos dernières actualités</a></li>
                    <li><a href="/contact">Nous contacter</a></li>
                    <li><a href="#donate">Faire un don</a></li>
                </ul>
            </div>
            
            <div class="error__search">
                <h3>Rechercher sur le site</h3>
                <form class="search-form" action="/search" method="GET">
                    <input type="search" name="q" placeholder="Que recherchez-vous ?" required>
                    <button type="submit" class="btn btn--primary">Rechercher</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="container">
        <div class="cta__content">
            <h2>Pendant que vous êtes ici...</h2>
            <p>Découvrez comment VOCA aide les victimes à travers le monde.</p>
            <div class="cta__actions">
                <a href="/about" class="btn btn--primary">Découvrir nos missions</a>
                <a href="#donate" class="btn btn--secondary">Soutenir nos actions</a>
            </div>
        </div>
    </div>
</section>
