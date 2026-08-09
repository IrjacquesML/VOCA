<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>VOCA</title>
    <meta name="description" content="<?= isset($pageDescription) ? htmlspecialchars($pageDescription) : 'Victimes d\'Oppressions, Catastrophes et Atrocités' ?>">
    
    <!-- Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/responsive.css">
    
    <!-- CSS inspiré Solidarités.org -->
    <style>
        /* Design inspiré de Solidarités.org pour VOCA */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            overflow-x: hidden;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333333;
            background: #FFFFFF;
        }
        
        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        @media (min-width: 640px) {
            .container {
                max-width: 640px;
            }
        }
        
        @media (min-width: 768px) {
            .container {
                max-width: 768px;
            }
        }
        
        @media (min-width: 1024px) {
            .container {
                max-width: 1024px;
            }
        }
        
        @media (min-width: 1280px) {
            .container {
                max-width: 1280px;
            }
        }
        
        /* Header style Solidarités.org - FIXE EN SCROLLANT */
        .header {
            background: #FFFFFF;
            border-bottom: 1px solid #E5E5E5;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            width: 100%;
        }
        
        /* Compensation pour le header fixe */
        body {
            padding-top: 80px;
        }
        
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }
        
        .nav-brand {
            display: flex;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #00A652;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .logo-image {
            width: 48px;
            height: 48px;
            max-width: none;
            object-fit: cover;
            object-position: center;
            border-radius: 50%;
            background: #000;
            transition: transform 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(0, 0, 0, 0.08);
        }
        
        .logo:hover .logo-image {
            transform: scale(1.05);
        }
        
        .logo-text {
            color: #00A652;
            letter-spacing: -0.5px;
            display: inline;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .nav-toggle {
            display: none;
            flex-direction: column;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
        }
        
        .nav-toggle span {
            width: 24px;
            height: 2px;
            background: #333333;
            margin: 3px 0;
            transition: 0.3s;
        }
        
        .nav-menu {
            display: flex;
            align-items: center;
        }
        
        .nav-list {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
            margin: 0;
            padding: 0;
        }
        
        .nav-link {
            color: #333333;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            font-size: 0.95rem;
        }
        
        .nav-link:hover {
            color: #00A652;
        }
        
        .nav-link--donate {
            background: #00A652;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .nav-link--donate:hover {
            background: #008F45;
            transform: translateY(-2px);
        }
        
        .nav-link--admin {
            background: #6c757d;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-link--admin:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        /* Hero carrousel plein écran */
        .hero {
            position: relative;
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0b1f14;
            overflow: hidden;
        }

        .hero--carousel {
            min-height: calc(100vh - 80px);
        }

        .hero-carousel {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-carousel__track,
        .hero-carousel__slide {
            position: absolute;
            inset: 0;
        }

        .hero-carousel__slide {
            opacity: 0;
            visibility: hidden;
            transition: opacity 1s ease, visibility 1s ease;
        }

        .hero-carousel__slide.is-active {
            opacity: 1;
            visibility: visible;
        }

        .hero-carousel__image {
            width: 100%;
            height: 100%;
            max-width: none;
            object-fit: cover;
            object-position: center;
            transform: scale(1.04);
            transition: transform 7s ease-out;
        }

        .hero-carousel__slide.is-active .hero-carousel__image {
            transform: scale(1);
        }

        .hero-carousel__shade {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(180deg, rgba(6, 24, 16, 0.55) 0%, rgba(6, 24, 16, 0.35) 45%, rgba(6, 24, 16, 0.72) 100%),
                linear-gradient(90deg, rgba(0, 90, 45, 0.28), transparent 55%);
            pointer-events: none;
        }

        .hero-carousel__nav {
            position: absolute;
            top: 50%;
            z-index: 3;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.28);
            color: #fff;
            font-size: 2rem;
            line-height: 1;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: background 0.25s ease, border-color 0.25s ease;
        }

        .hero-carousel__nav:hover {
            background: rgba(0, 166, 82, 0.85);
            border-color: rgba(255, 255, 255, 0.8);
        }

        .hero-carousel__nav--prev { left: 1rem; }
        .hero-carousel__nav--next { right: 1rem; }

        .hero-carousel__dots {
            position: absolute;
            left: 50%;
            bottom: 1.5rem;
            z-index: 3;
            transform: translateX(-50%);
            display: flex;
            gap: 0.6rem;
        }

        .hero-carousel__dot {
            width: 10px;
            height: 10px;
            border: 0;
            border-radius: 50%;
            padding: 0;
            background: rgba(255, 255, 255, 0.45);
            cursor: pointer;
            transition: transform 0.25s ease, background 0.25s ease;
        }

        .hero-carousel__dot.is-active {
            background: #FF6B35;
            transform: scale(1.25);
        }
        
        .hero--with-background .hero__background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('assets/images/voca_logo.png');
            background-size: cover;
            background-position: center;
            opacity: 0.15;
            z-index: 1;
        }
        
        .hero__content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            max-width: 100%;
            width: 100%;
            margin: 0 auto;
            padding: 2rem 1rem 4.5rem;
            animation: heroContentIn 0.9s ease both;
        }
        
        @media (min-width: 768px) {
            .hero__content {
                max-width: 900px;
            }
        }

        .hero__brand {
            font-size: clamp(2.5rem, 7vw, 5rem);
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #fff;
            margin-bottom: 0.75rem;
            text-shadow: 0 2px 18px rgba(0, 0, 0, 0.45);
        }
        
        .hero__title {
            font-size: clamp(1.5rem, 3.4vw, 2.5rem);
            font-weight: 700;
            margin-bottom: 1.25rem;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
        }
        
        .hero__subtitle {
            font-size: clamp(1rem, 2vw, 1.25rem);
            margin-bottom: 2.25rem;
            line-height: 1.6;
            max-width: 38rem;
            margin-left: auto;
            margin-right: auto;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.4);
            font-weight: 400;
        }
        
        .hero__actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        @keyframes heroContentIn {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Boutons style Solidarités.org */
        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn--primary {
            background: #FF6B35;
            color: white;
        }
        
        .btn--primary:hover {
            background: #E55A2B;
            transform: translateY(-2px);
        }
        
        .btn--secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn--secondary:hover {
            background: white;
            color: #00A652;
        }
        
        .btn--large {
            padding: 1.25rem 2.5rem;
            font-size: 1.125rem;
        }
        
        /* Sections style Solidarités.org */
        .stats {
            padding: 5rem 0;
            background: #F8F9FA;
        }
        
        .stats__grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
        }
        
        .stat {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .stat:hover {
            transform: translateY(-5px);
        }
        
        .stat__number {
            font-size: 3.5rem;
            font-weight: 700;
            color: #00A652;
            margin-bottom: 0.5rem;
            line-height: 1;
        }
        
        .stat__label {
            color: #666666;
            font-weight: 500;
            font-size: 1.125rem;
        }
        
        .about {
            padding: 5rem 0;
            background: white;
        }
        
        .about__content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: start;
        }

        @media (min-width: 992px) {
            .about__content {
                grid-template-columns: 2fr 1fr;
                gap: 4rem;
            }
        }
        
        .about__text h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #00A652;
            margin-bottom: 2rem;
        }
        
        .about__text h2 {
            font-size: 1.875rem;
            font-weight: 600;
            color: #333333;
            margin-bottom: 1rem;
        }
        
        .about__text p {
            font-size: 1.125rem;
            line-height: 1.7;
            color: #666666;
            margin-bottom: 1.5rem;
        }
        
        .values {
            display: grid;
            gap: 1.5rem;
        }
        
        .value {
            background: #F8F9FA;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #00A652;
        }
        
        .value h3 {
            color: #00A652;
            margin-bottom: 0.5rem;
            font-size: 1.25rem;
        }
        
        .value p {
            color: #666666;
            margin: 0;
            line-height: 1.6;
        }
        
        .news {
            padding: 5rem 0;
            background: #F8F9FA;
        }
        
        .news h1 {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
            color: #00A652;
        }
        
        .section-intro {
            text-align: center;
            font-size: 1.125rem;
            color: #666666;
            margin-bottom: 3rem;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }
        
        @media (min-width: 768px) {
            .section-intro {
                max-width: 600px;
            }
        }
        
        .news__grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        @media (min-width: 640px) {
            .news__grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }
        }
        
        @media (min-width: 1024px) {
            .news__grid {
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            }
        }
        
        .news-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .news-card:hover {
            transform: translateY(-5px);
        }
        
        .news-card__image {
            height: 220px;
            overflow: hidden;
            position: relative;
            background: #e9ecef;
        }

        .news-card__image img {
            width: 100%;
            height: 100%;
            max-width: none;
            object-fit: cover;
            display: block;
        }

        .article__cover {
            margin: 0 0 1.75rem;
            border-radius: 8px;
            overflow: hidden;
            background: #e9ecef;
        }

        .article__cover img {
            width: 100%;
            height: auto;
            max-height: 480px;
            object-fit: cover;
            display: block;
        }
        
        .news-card__content {
            padding: 1.5rem;
        }
        
        .news-card__title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #00A652;
            margin-bottom: 0.5rem;
        }
        
        .news-card__excerpt {
            color: #666666;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .news-card__meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            color: #999999;
        }
        
        .contact {
            padding: 5rem 0;
            background: white;
        }
        
        .contact__content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 992px) {
            .contact__content {
                grid-template-columns: 1fr 1fr;
                gap: 4rem;
            }
        }
        
        .contact__info h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #00A652;
            margin-bottom: 1rem;
        }
        
        .contact__info h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333333;
            margin-bottom: 1rem;
        }
        
        .contact__info p {
            color: #666666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .contact__methods {
            display: grid;
            gap: 1.5rem;
        }
        
        .contact-method {
            background: #F8F9FA;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .contact-method:hover {
            transform: translateY(-3px);
        }
        
        .contact-method__icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .contact-method h3 {
            color: #00A652;
            margin-bottom: 0.5rem;
            font-size: 1.125rem;
        }
        
        .contact-method a {
            color: #00A652;
            text-decoration: none;
            font-weight: 500;
        }
        
        .contact-form {
            background: #F8F9FA;
            padding: 2rem;
            border-radius: 8px;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333333;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.875rem;
            border: 1px solid #E5E5E5;
            border-radius: 4px;
            font-family: inherit;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #00A652;
        }
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        /* Footer style Solidarités.org */
        .footer {
            background: #00A652;
            color: white;
            padding: 3rem 0 1rem;
        }
        
        .footer__content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer__section h3 {
            margin-bottom: 1rem;
            color: white;
            font-size: 1.125rem;
        }
        
        .footer__section ul {
            list-style: none;
        }
        
        .footer__section li {
            margin-bottom: 0.5rem;
        }
        
        .footer__section a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer__section a:hover {
            color: white;
        }
        
        .footer__bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #fff;
            margin-bottom: 1rem;
        }

        .footer-logo {
            width: 56px;
            height: 56px;
            max-width: none;
            object-fit: cover;
            object-position: center;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.35);
            background: #000;
        }

        .footer-brand__name {
            display: inline;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #fff;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-admin-link {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-size: 0.875rem;
            padding: 0.35rem 0.75rem;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 4px;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .footer-admin-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .nav-toggle {
                display: flex;
            }
            
            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            }
            
            .nav-menu.active {
                display: block;
            }
            
            .nav-list {
                flex-direction: column;
                padding: 1rem;
            }
            
            .hero--carousel {
                min-height: calc(100vh - 70px);
            }

            .hero-carousel__nav {
                width: 40px;
                height: 40px;
                font-size: 1.6rem;
            }

            .hero-carousel__nav--prev { left: 0.6rem; }
            .hero-carousel__nav--next { right: 0.6rem; }

            .hero-carousel__dots {
                bottom: 1rem;
            }
            
            .about__content,
            .contact__content {
                grid-template-columns: 1fr !important;
                gap: 1.5rem;
            }

            .about,
            .contact {
                padding: 2.5rem 0;
            }

            .about__text h1,
            .contact__info h1 {
                font-size: 1.75rem;
                line-height: 1.2;
            }

            .about__text h2,
            .contact__info h2 {
                font-size: 1.2rem;
                line-height: 1.35;
                overflow-wrap: anywhere;
                word-break: break-word;
            }

            .about__text p,
            .contact__info p,
            .contact-method a {
                font-size: 1rem;
                overflow-wrap: anywhere;
                word-break: break-word;
            }

            .about__sidebar {
                position: static;
                width: 100%;
            }

            .values {
                grid-template-columns: 1fr;
            }

            .contact-method {
                text-align: left;
                padding: 1rem;
            }

            .contact__form .form,
            .form {
                padding: 1.25rem;
                width: 100%;
                max-width: 100%;
                box-sizing: border-box;
            }

            .form-control {
                font-size: 16px;
                max-width: 100%;
                box-sizing: border-box;
            }

            .form .btn {
                width: 100%;
            }

            .social-links {
                flex-wrap: wrap;
            }
            
            .stats__grid {
                grid-template-columns: 1fr;
            }
            
            .stat__number {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            .about__text h1,
            .contact__info h1 {
                font-size: 1.5rem;
            }

            .sidebar-stats {
                grid-template-columns: 1fr 1fr;
            }

            .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- Meta tags pour le partage -->
    <meta property="og:title" content="<?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'VOCA' ?>">
    <meta property="og:description" content="<?= isset($pageDescription) ? htmlspecialchars($pageDescription) : 'Victimes d\'Oppressions, Catastrophes et Atrocités' ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://voca.org<?= $_SERVER['REQUEST_URI'] ?>">
    <meta property="og:image" content="assets/images/og-image.jpg">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'VOCA' ?>">
    <meta name="twitter:description" content="<?= isset($pageDescription) ? htmlspecialchars($pageDescription) : 'Victimes d\'Oppressions, Catastrophes et Atrocités' ?>">
    <meta name="twitter:image" content="assets/images/og-image.jpg">
</head>
<body>
    <!-- Barre de progression de lecture (utilisée notamment sur les pages article) -->
    <div class="reading-progress" id="readingProgress"></div>

    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-brand">
                    <a href="<?= BASE_URL ?>index.php" class="logo">
                        <img src="<?= IMAGES_URL ?>voca_logo.png" alt="VOCA Logo" class="logo-image">
                        <span class="logo-text">VOCA</span>
                    </a>
                </div>
                
                <button class="nav-toggle" id="navToggle" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                
                <div class="nav-menu" id="navMenu">
                    <ul class="nav-list">
                        <li><a href="<?= BASE_URL ?>index.php" class="nav-link">Accueil</a></li>
                        <li><a href="<?= BASE_URL ?>index.php?route=service" class="nav-link">Nos services</a></li>
                        <li><a href="<?= BASE_URL ?>index.php?route=about" class="nav-link">À propos</a></li>
                        <li><a href="<?= BASE_URL ?>index.php?route=news" class="nav-link">Actualités</a></li>
                        <li><a href="<?= BASE_URL ?>index.php?route=contact" class="nav-link">Contact</a></li>
                        <li><a href="#donate" class="nav-link nav-link--donate">Faire un don</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Messages flash -->
    <?php $flashMessages = $this->getFlashMessages(); ?>
    <?php if (!empty($flashMessages)): ?>
        <div class="flash-messages">
            <?php foreach ($flashMessages as $type => $message): ?>
                <div class="flash-message flash-message--<?= $type ?>">
                    <span class="flash-message__text"><?= htmlspecialchars($message) ?></span>
                    <button class="flash-message__close" onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <main>
