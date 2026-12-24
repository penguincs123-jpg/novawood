<?php
use App\Services\AgentService;

$uriPath = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
$isHome = ($uriPath === '' || $uriPath === '/Nova-wood/public' || preg_match('#/public$#', $uriPath));
AgentService::sendHtmlHeaders(!empty($has_markdown));
?>
<!DOCTYPE html>
<html lang="<?= locale() ?>" dir="<?= html_dir() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? e($title) : 'Nova Wood — Premium Egyptian Furniture' ?></title>
    <meta name="description" content="<?= isset($meta_desc) ? e($meta_desc) : 'Nova Wood crafts premium Egyptian furniture — office desks, wardrobes, bedrooms & custom wood designs built to last.' ?>">
    <meta name="google-site-verification" content="C1__poafiONDmo87IsI05r7cFV0U59fAa3O-fsxFgEM" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@500;700&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="<?= asset('images/brand/favicon.svg') ?>">
    <meta name="theme-color" content="#0B3558">

    <?php if (is_rtl()): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php else: ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>

    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link href="<?= asset('css/style.css') ?>?v=<?= filemtime(PUBLIC_PATH . '/css/style.css') ?>" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="<?= asset('css/brand.css') ?>?v=<?= filemtime(PUBLIC_PATH . '/css/brand.css') ?>" rel="stylesheet">
    <!-- Machine-readable data and tools for search engines and AI agents -->
    <?= AgentService::jsonLd(get_defined_vars(), $isHome) ?>

    <link rel="describedby" type="text/markdown" href="<?= e(AgentService::siteUrl()) ?>/llms.txt">
    <script src="<?= asset('js/webmcp.js') ?>?v=<?= filemtime(PUBLIC_PATH . '/js/webmcp.js') ?>" data-base="<?= e(rtrim(base_url(), '/')) ?>" data-site="<?= e(AgentService::siteUrl()) ?>"></script>

    <?php if (isset($extra_css)): ?>
        <?= $extra_css ?>
    <?php endif; ?>
</head>
<body class="has-fixed-header page-enter">

<?php
$headerClass = 'nw-header nw-header--solid scrolled';
?>

<div class="nb-bar">
    <div class="container">
        <p><?= locale() === 'ar' ? 'أثاث خشبي بيتصنع في مصر على مقاسك' : 'Wood furniture made in Egypt to your size' ?></p>
        <span><?= locale() === 'ar' ? 'للطلب والاستفسار' : 'Orders and questions' ?> <a href="tel:<?= AgentService::phone() ?>" dir="ltr"><?= AgentService::phone() ?></a></span>
    </div>
</div>
<header class="<?= $headerClass ?>" id="nwHeader" role="banner">
    <div class="container nw-header-inner">

        <a class="nw-logo" href="<?= base_url() ?>" aria-label="Nova Wood Home">
            <?php if (is_file(PUBLIC_PATH . '/images/nova-wood-logo.png')): ?>
                <img src="<?= asset('images/nova-wood-logo.png') ?>" alt="Nova Wood">
            <?php else: ?>
                <img class="nb-mark" src="<?= asset('images/brand/mark.svg') ?>" alt="" width="50" height="36"><img class="nb-wordmark" src="<?= asset('images/brand/wordmark.svg') ?>" alt="NOVA WOOD" width="143" height="17">
            <?php endif; ?>
        </a>

        <nav class="nw-nav-desktop d-none d-xl-flex mx-auto" aria-label="Main navigation">
            <ul class="nw-nav">
                <li><a class="nw-nav-link" href="<?= base_url('products') ?>"><?= t('nav.products') ?></a></li>
                <li class="dropdown">
                    <a class="nw-nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false"><?= t('nav.categories') ?></a>
                    <ul class="dropdown-menu nw-dropdown-menu">
                        <li><span class="dropdown-header" style="font-size:0.7rem;color:var(--nw-wood);letter-spacing:0.06em;font-weight:700;"><?= t('categories.office') ?></span></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/office-furniture') ?>"><i class="fas fa-desktop me-2"></i> <?= t('categories.office_furniture') ?></a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/office-desks') ?>"><i class="fas fa-table me-2"></i> <?= t('categories.executive_desks') ?></a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/office-chairs') ?>"><i class="fas fa-chair me-2"></i> <?= t('categories.office_chairs') ?></a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><span class="dropdown-header" style="font-size:0.7rem;color:var(--nw-gray);letter-spacing:0.06em;font-weight:700;"><?= t('categories.home') ?></span></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/bedroom') ?>"><i class="fas fa-bed me-2"></i> <?= t('categories.wardrobes_bedrooms') ?></a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/kitchen') ?>"><i class="fas fa-utensils me-2"></i> <?= t('categories.dining_kitchen') ?></a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/custom-designs') ?>"><i class="fas fa-gem me-2"></i> <?= t('categories.accessories') ?></a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/living-room') ?>"><i class="fas fa-couch me-2"></i> <?= t('categories.tv_units') ?></a></li>
                    </ul>
                </li>
                <li><a class="nw-nav-link" href="<?= $isHome ? '#projects' : base_url('#projects') ?>"><?= t('nav.projects') ?></a></li>
                <li><a class="nw-nav-link" href="<?= base_url('about') ?>"><?= t('nav.about') ?></a></li>
                <li><a class="nw-nav-link" href="<?= base_url('contact') ?>"><?= t('nav.contact') ?></a></li>
            </ul>
        </nav>

        <div id="search-wrapper" class="nw-search nw-search-desktop d-none d-xl-block" role="search">
            <svg class="nw-search-icon nw-svg-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
            <input id="search-input" type="search" class="nw-search-input" placeholder="<?= t('nav.search_placeholder') ?>" autocomplete="off" aria-label="Search products">
            <div id="search-results-dropdown" class="list-group position-absolute w-100 mt-2 shadow-lg" style="display:none; z-index:1060; max-height:320px; overflow-y:auto;"></div>
        </div>

        <div class="nw-header-icons ms-auto ms-xl-0 d-flex align-items-center gap-2">
            <form action="<?= base_url('lang/switch') ?>" method="POST" class="d-inline-block lang-switch-form mb-0">
                <?= csrf_field() ?>
                <input type="hidden" name="locale" value="<?= locale() === 'ar' ? 'en' : 'ar' ?>">
                <button type="submit" class="btn btn-nw-lang-pill" title="<?= locale() === 'ar' ? 'Switch to English' : 'تغيير إلى العربية' ?>">
                    <svg class="nw-svg-icon me-1" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M2 12h20"></path><path d="M12 2a15.3 15.3 0 0 1 0 20"></path><path d="M12 2a15.3 15.3 0 0 0 0 20"></path></svg>
                    <span><?= locale() === 'ar' ? 'EN' : 'العربية' ?></span>
                </button>
            </form>

            <a href="<?= base_url('cart') ?>" class="nw-icon-btn animate-hover" title="<?= t('nav.cart') ?>" aria-label="Shopping cart">
                <svg class="nw-svg-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h7.78a2 2 0 0 0 2-1.58L20.13 7H5.12"></path></svg>
                <span class="nw-badge cart-count-badge">0</span>
            </a>

            <?php if ($session->isLoggedIn()): ?>
                <div class="dropdown">
                    <button class="nw-icon-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                        <svg class="nw-svg-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end nw-dropdown-menu">
                        <li class="px-3 py-2 border-bottom"><small class="text-muted"><?= t('nav.signed_in_as') ?></small><br><strong><?= e($session->getUser()['first_name']) ?></strong></li>
                        <li><a class="dropdown-item" href="<?= base_url('account') ?>"><i class="fas fa-table-columns me-2"></i> <?= t('nav.dashboard') ?></a></li>
                        <li><a class="dropdown-item" href="<?= base_url('account/orders') ?>"><i class="fas fa-box me-2"></i> <?= t('nav.my_orders') ?></a></li>
                        <li><a class="dropdown-item" href="<?= base_url('account/profile') ?>"><i class="fas fa-user me-2"></i> <?= t('nav.profile') ?></a></li>
                        <?php if ($session->isAdmin()): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-navy" href="<?= base_url('admin') ?>"><i class="fas fa-shield-halved me-2"></i> <?= t('nav.admin_panel') ?></a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-right-from-bracket me-2"></i> <?= t('nav.logout') ?></a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="nw-icon-btn d-none d-md-flex animate-hover" title="<?= t('nav.login') ?>" aria-label="Login">
                    <svg class="nw-svg-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </a>
            <?php endif; ?>

            <button class="nw-mobile-toggle" type="button" id="nwMobileToggle" aria-controls="nwMobileMenu" aria-expanded="false" aria-label="Open menu">
                <svg class="nw-svg-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16"></path><path d="M4 12h16"></path><path d="M4 18h16"></path></svg>
            </button>
        </div>
    </div>
</header>

<div class="nw-mobile-overlay" id="nwMobileOverlay" aria-hidden="true"></div>
<aside class="nw-mobile-menu" id="nwMobileMenu" aria-hidden="true" aria-labelledby="nwMobileMenuTitle">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold text-dark nw-mobile-menu-title" id="nwMobileMenuTitle"><?= t('nav.menu') ?></span>
        <div class="d-flex align-items-center gap-2">
            <form action="<?= base_url('lang/switch') ?>" method="POST" class="d-inline-block lang-switch-form mb-0">
                <?= csrf_field() ?>
                <input type="hidden" name="locale" value="<?= locale() === 'ar' ? 'en' : 'ar' ?>">
                <button type="submit" class="btn btn-nw-lang-pill" title="<?= locale() === 'ar' ? 'Switch to English' : 'تغيير إلى العربية' ?>">
                    <svg class="nw-svg-icon me-1" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M2 12h20"></path><path d="M12 2a15.3 15.3 0 0 1 0 20"></path><path d="M12 2a15.3 15.3 0 0 0 0 20"></path></svg>
                    <span><?= locale() === 'ar' ? 'EN' : 'العربية' ?></span>
                </button>
            </form>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" id="nwMobileClose" aria-label="Close menu" style="width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <div class="nw-search mb-3" id="search-wrapper-mobile" role="search" style="position:relative;">
        <i class="fas fa-search nw-search-icon" style="color:var(--nw-gray);"></i>
        <input type="search" class="nw-search-input" style="background:var(--nw-bg);border-color:var(--border-color);color:var(--nw-dark);" placeholder="<?= t('nav.search_placeholder') ?>" id="search-input-mobile">
        <div id="search-results-dropdown-mobile" class="list-group position-absolute w-100 mt-2 shadow-lg" style="display:none; z-index:1060; max-height:320px; overflow-y:auto;"></div>
    </div>
    <nav aria-label="Mobile navigation" style="display:flex;flex-direction:column;">
        <a class="nw-nav-link" href="<?= base_url() ?>"><i class="fas fa-house me-2 text-muted" style="width:16px;"></i><?= t('nav.home') ?></a>
        <a class="nw-nav-link nw-mobile-office-link" href="<?= base_url('category/office-furniture') ?>"><i class="fas fa-briefcase me-2" style="width:16px;color:var(--nw-wood);"></i><?= t('nav.office_furniture') ?></a>
        <a class="nw-nav-link" href="<?= base_url('products') ?>"><i class="fas fa-grip me-2 text-muted" style="width:16px;"></i><?= t('nav.products') ?></a>
        <a class="nw-nav-link" href="<?= base_url('category/bedroom') ?>"><i class="fas fa-bed me-2 text-muted" style="width:16px;"></i><?= t('categories.wardrobes_bedrooms') ?></a>
        <a class="nw-nav-link" href="<?= base_url('category/kitchen') ?>"><i class="fas fa-utensils me-2 text-muted" style="width:16px;"></i><?= t('categories.dining_kitchen') ?></a>
        <a class="nw-nav-link" href="<?= base_url('category/custom-designs') ?>"><i class="fas fa-gem me-2 text-muted" style="width:16px;"></i><?= t('categories.accessories') ?></a>
        <a class="nw-nav-link" href="<?= base_url('category/living-room') ?>"><i class="fas fa-couch me-2 text-muted" style="width:16px;"></i><?= t('categories.tv_units') ?></a>
        <a class="nw-nav-link" href="<?= $isHome ? '#projects' : base_url('#projects') ?>"><i class="fas fa-images me-2 text-muted" style="width:16px;"></i><?= t('nav.projects') ?></a>
        <a class="nw-nav-link" href="<?= base_url('about') ?>"><i class="fas fa-circle-info me-2 text-muted" style="width:16px;"></i><?= t('nav.about') ?></a>
        <a class="nw-nav-link" href="<?= base_url('contact') ?>"><i class="fas fa-envelope me-2 text-muted" style="width:16px;"></i><?= t('nav.contact') ?></a>
        <a class="nw-nav-link" href="<?= base_url('cart') ?>"><i class="fas fa-bag-shopping me-2 text-muted" style="width:16px;"></i><?= t('nav.cart') ?></a>
        <?php if (!$session->isLoggedIn()): ?>
            <a class="nw-nav-link" href="<?= base_url('login') ?>"><i class="fas fa-user me-2 text-muted" style="width:16px;"></i><?= t('nav.login') ?> / <?= t('nav.register') ?></a>
        <?php endif; ?>
    </nav>
    <a href="<?= base_url('products') ?>" class="btn btn-primary w-100 mt-4 btn-ripple"><?= t('nav.shop_now') ?></a>
</aside>

<?php if ($session->hasFlash('success') || $session->hasFlash('error')): ?>
<div class="nw-flash-container">
    <?php if ($session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= $session->getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($session->hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= $session->getFlash('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<main>
