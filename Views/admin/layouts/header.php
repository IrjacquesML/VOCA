<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>Administration VOCA</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
</head>
<body class="admin-body">
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="admin-header__content">
            <div class="admin-header__brand">
                <a href="/admin/dashboard" class="admin-logo">
                    <span class="admin-logo__text">VOCA</span>
                    <span class="admin-logo__badge">Admin</span>
                </a>
            </div>
            
            <nav class="admin-nav">
                <ul class="admin-nav__list">
                    <li class="admin-nav__item">
                        <a href="/admin/dashboard" class="admin-nav__link <?= basename($_SERVER['PHP_SELF']) === 'dashboard' ? 'admin-nav__link--active' : '' ?>">
                            <span class="admin-nav__icon">📊</span>
                            Tableau de bord
                        </a>
                    </li>
                    <li class="admin-nav__item">
                        <a href="/admin/articles" class="admin-nav__link <?= basename($_SERVER['PHP_SELF']) === 'articles' ? 'admin-nav__link--active' : '' ?>">
                            <span class="admin-nav__icon">📝</span>
                            Articles
                        </a>
                    </li>
                    <li class="admin-nav__item">
                        <a href="<?= BASE_URL ?>index.php?route=admin/carousel" class="admin-nav__link">
                            <span class="admin-nav__icon">🖼️</span>
                            Carrousel
                        </a>
                    </li>
                    <li class="admin-nav__item">
                        <a href="/admin/contacts" class="admin-nav__link <?= basename($_SERVER['PHP_SELF']) === 'contacts' ? 'admin-nav__link--active' : '' ?>">
                            <span class="admin-nav__icon">✉️</span>
                            Contacts
                        </a>
                    </li>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li class="admin-nav__item">
                        <a href="/admin/users" class="admin-nav__link <?= basename($_SERVER['PHP_SELF']) === 'users' ? 'admin-nav__link--active' : '' ?>">
                            <span class="admin-nav__icon">👥</span>
                            Utilisateurs
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <div class="admin-header__user">
                <div class="user-menu">
                    <span class="user-info">
                        <span class="user-name"><?= htmlspecialchars($_SESSION['username']) ?></span>
                        <span class="user-role"><?= htmlspecialchars($_SESSION['role']) ?></span>
                    </span>
                    <div class="user-dropdown">
                        <button class="user-dropdown__toggle" id="userDropdownToggle">
                            <span class="user-avatar"><?= strtoupper(substr($_SESSION['username'], 0, 1)) ?></span>
                        </button>
                        <div class="user-dropdown__menu" id="userDropdownMenu">
                            <a href="/" class="user-dropdown__item" target="_blank">
                                <span class="user-dropdown__icon">🌐</span>
                                Voir le site
                            </a>
                            <a href="/admin/logout" class="user-dropdown__item user-dropdown__item--logout">
                                <span class="user-dropdown__icon">🚪</span>
                                Déconnexion
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Messages flash -->
    <?php $flashMessages = $this->getFlashMessages(); ?>
    <?php if (!empty($flashMessages)): ?>
        <div class="admin-flash-messages">
            <?php foreach ($flashMessages as $type => $message): ?>
                <div class="admin-flash-message admin-flash-message--<?= $type ?>">
                    <span class="admin-flash-message__text"><?= htmlspecialchars($message) ?></span>
                    <button class="admin-flash-message__close" onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="admin-wrapper">
        <!-- Sidebar Mobile Toggle -->
        <button class="admin-sidebar__toggle" id="sidebarToggle">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <aside class="admin-sidebar" id="adminSidebar">
            <nav class="admin-sidebar__nav">
                <ul class="admin-sidebar__list">
                    <li class="admin-sidebar__item">
                        <a href="/admin/dashboard" class="admin-sidebar__link">
                            <span class="admin-sidebar__icon">📊</span>
                            Tableau de bord
                        </a>
                    </li>
                    <li class="admin-sidebar__item">
                        <a href="/admin/articles" class="admin-sidebar__link">
                            <span class="admin-sidebar__icon">📝</span>
                            Articles
                        </a>
                    </li>
                    <li class="admin-sidebar__item">
                        <a href="<?= BASE_URL ?>index.php?route=admin/carousel" class="admin-sidebar__link">
                            <span class="admin-sidebar__icon">🖼️</span>
                            Carrousel
                        </a>
                    </li>
                    <li class="admin-sidebar__item">
                        <a href="/admin/contacts" class="admin-sidebar__link">
                            <span class="admin-sidebar__icon">✉️</span>
                            Contacts
                        </a>
                    </li>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li class="admin-sidebar__item">
                        <a href="/admin/users" class="admin-sidebar__link">
                            <span class="admin-sidebar__icon">👥</span>
                            Utilisateurs
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </aside>

        <main class="admin-main">
