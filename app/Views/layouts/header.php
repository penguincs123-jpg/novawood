<?php
use App\Services\AgentService;

$uriPath = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
$isHome = ($uriPath === '' || $uriPath === '/Nova-wood/public' || preg_match('#/public$#', $uriPath));
AgentService::sendHtmlHeaders(!empty($has_markdown));
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? e($title) : 'Nova Wood — Premium Egyptian Furniture' ?></title>
    <meta name="description" content="<?= isset($meta_desc) ? e($meta_desc) : 'Nova Wood crafts premium Egyptian furniture — office desks, wardrobes, bedrooms & custom wood designs built to last.' ?>">
    <meta name="csrf-token" content="<?= csrf_token() ?>">

    <!-- Fonts: Poppins + Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Swiper -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Nova Wood Design System -->
    <link href="<?= asset('css/style.css') ?>?v=<?= filemtime(PUBLIC_PATH . '/css/style.css') ?>" rel="stylesheet">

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
$headerClass = $isHome ? 'nw-header nw-header--hero' : 'nw-header nw-header--solid scrolled';
?>

<!-- ============================================================
     Premium Header
     ============================================================ -->
<header class="<?= $headerClass ?>" id="nwHeader" role="banner">
    <div class="container nw-header-inner">

        <!-- Logo -->
        <a class="nw-logo" href="<?= base_url() ?>" aria-label="Nova Wood Home">
            <?php if (is_file(PUBLIC_PATH . '/images/nova-wood-logo.png')): ?>
                <img src="<?= asset('images/nova-wood-logo.png') ?>" alt="Nova Wood">
            <?php else: ?>
                <span class="nw-logo-text">NOVA WOOD</span>
            <?php endif; ?>
        </a>

        <nav class="nw-nav-desktop d-none d-xl-flex mx-auto" aria-label="Main navigation">
            <ul class="nw-nav">
                <li>
                    <a class="nw-nav-link nw-nav-office-link" href="<?= base_url('category/office-furniture') ?>">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1" style="vertical-align:-1px"><rect x="4" y="6" width="16" height="12" rx="2"/><path d="M4 10h16"/></svg>
                        Office Furniture
                    </a>
                </li>
                <li><a class="nw-nav-link" href="<?= base_url('products') ?>">Products</a></li>
                <li class="dropdown">
                    <a class="nw-nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Categories</a>
                    <ul class="dropdown-menu nw-dropdown-menu">
                        <li><span class="dropdown-header" style="font-size:0.7rem;color:var(--nw-wood);letter-spacing:0.06em;font-weight:700;">OFFICE</span></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/office-furniture') ?>"><i class="far fa-desktop me-2"></i> Office Furniture</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/office-desks') ?>"><i class="far fa-table me-2"></i> Executive Desks</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/office-chairs') ?>"><i class="far fa-chair me-2"></i> Office Chairs</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><span class="dropdown-header" style="font-size:0.7rem;color:var(--nw-gray);letter-spacing:0.06em;font-weight:700;">HOME</span></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/living-room') ?>"><i class="far fa-tv me-2"></i> TV Units</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/bedroom') ?>"><i class="far fa-moon me-2"></i> Wardrobes & Bedrooms</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/kitchen') ?>"><i class="far fa-utensils me-2"></i> Dining & Kitchen</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/wood-materials') ?>"><i class="far fa-box me-2"></i> Storage</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('category/custom-designs') ?>"><i class="far fa-gem me-2"></i> Accessories</a></li>
                    </ul>
                </li>
                <li><a class="nw-nav-link" href="<?= $isHome ? '#projects' : base_url('#projects') ?>">Projects</a></li>
                <li><a class="nw-nav-link" href="<?= base_url('about') ?>">About</a></li>
                <li><a class="nw-nav-link" href="<?= base_url('contact') ?>">Contact</a></li>
            </ul>
        </nav>

        <!-- Search (Desktop) -->
        <div id="search-wrapper" class="nw-search nw-search-desktop d-none d-xl-block">
            <i class="fas fa-search nw-search-icon"></i>
            <input id="search-input" type="search" class="nw-search-input" placeholder="Search furniture..." autocomplete="off" aria-label="Search products">
            <div id="search-results-dropdown" class="list-group position-absolute w-100 mt-2 shadow-lg" style="display:none; z-index:1060; max-height:320px; overflow-y:auto;"></div>
        </div>

        <!-- Icons + CTA -->
        <div class="nw-header-icons ms-auto ms-xl-0">
            <a href="<?= base_url('wishlist') ?>" class="nw-icon-btn" title="Wishlist" aria-label="Wishlist">
                <i class="far fa-heart"></i>
            </a>
            <a href="<?= base_url('cart') ?>" class="nw-icon-btn" title="Cart" aria-label="Shopping cart">
                <i class="far fa-shopping-bag"></i>
                <span class="nw-badge cart-count-badge">0</span>
            </a>

            <?php if ($session->isLoggedIn()): ?>
                <div class="dropdown">
                    <button class="nw-icon-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                        <i class="far fa-user"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end nw-dropdown-menu">
                        <li class="px-3 py-2 border-bottom"><small class="text-muted">Signed in as</small><br><strong><?= e($session->getUser()['first_name']) ?></strong></li>
                        <li><a class="dropdown-item" href="<?= base_url('account') ?>"><i class="far fa-grid-2 me-2"></i> Dashboard</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('account/orders') ?>"><i class="far fa-box me-2"></i> My Orders</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('account/profile') ?>"><i class="far fa-user me-2"></i> Profile</a></li>
                        <?php if ($session->isAdmin()): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-navy" href="<?= base_url('admin') ?>"><i class="far fa-shield me-2"></i> Admin Panel</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="far fa-sign-out me-2"></i> Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="nw-icon-btn d-none d-md-flex" title="Account" aria-label="Login">
                    <i class="far fa-user"></i>
                </a>
            <?php endif; ?>

            <a href="<?= base_url('products') ?>" class="btn btn-nw-cta btn-ripple d-none d-lg-inline-flex ms-1">Shop Now</a>

            <button class="nw-mobile-toggle" type="button" id="nwMobileToggle" aria-label="Open menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="nw-mobile-overlay" id="nwMobileOverlay"></div>
<div class="nw-mobile-menu" id="nwMobileMenu" aria-hidden="true">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold text-dark" style="font-size:0.9rem;letter-spacing:0.04em;">MENU</span>
        <button class="btn btn-sm btn-outline-secondary rounded-circle" id="nwMobileClose" aria-label="Close menu" style="width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="nw-search mb-3">
        <i class="fas fa-search nw-search-icon" style="color:var(--nw-gray);"></i>
        <input type="search" class="nw-search-input" style="background:var(--nw-bg);border-color:var(--border-color);color:var(--nw-dark);" placeholder="Search furniture..." id="search-input-mobile">
    </div>
    <nav aria-label="Mobile navigation" style="display:flex;flex-direction:column;">
        <a class="nw-nav-link" href="<?= base_url() ?>"><i class="fas fa-house me-2 text-muted" style="width:16px;"></i>Home</a>
        <a class="nw-nav-link nw-mobile-office-link" href="<?= base_url('category/office-furniture') ?>"><i class="fas fa-briefcase me-2" style="width:16px;color:var(--nw-wood);"></i>Office Furniture</a>
        <a class="nw-nav-link" href="<?= base_url('products') ?>"><i class="fas fa-grip me-2 text-muted" style="width:16px;"></i>Products</a>
        <a class="nw-nav-link" href="<?= base_url('category/bedroom') ?>"><i class="fas fa-bed me-2 text-muted" style="width:16px;"></i>Bedroom</a>
        <a class="nw-nav-link" href="<?= base_url('category/living-room') ?>"><i class="fas fa-tv me-2 text-muted" style="width:16px;"></i>Living Room</a>
        <a class="nw-nav-link" href="<?= base_url('category/kitchen') ?>"><i class="fas fa-utensils me-2 text-muted" style="width:16px;"></i>Kitchen</a>
        <a class="nw-nav-link" href="<?= $isHome ? '#projects' : base_url('#projects') ?>"><i class="fas fa-images me-2 text-muted" style="width:16px;"></i>Projects</a>
        <a class="nw-nav-link" href="<?= base_url('about') ?>"><i class="fas fa-circle-info me-2 text-muted" style="width:16px;"></i>About</a>
        <a class="nw-nav-link" href="<?= base_url('contact') ?>"><i class="fas fa-envelope me-2 text-muted" style="width:16px;"></i>Contact</a>
        <a class="nw-nav-link" href="<?= base_url('wishlist') ?>"><i class="fas fa-heart me-2 text-muted" style="width:16px;"></i>Wishlist</a>
        <a class="nw-nav-link" href="<?= base_url('cart') ?>"><i class="fas fa-bag-shopping me-2 text-muted" style="width:16px;"></i>Cart</a>
        <?php if (!$session->isLoggedIn()): ?>
            <a class="nw-nav-link" href="<?= base_url('login') ?>"><i class="fas fa-user me-2 text-muted" style="width:16px;"></i>Login / Register</a>
        <?php endif; ?>
    </nav>
    <a href="<?= base_url('products') ?>" class="btn btn-primary w-100 mt-4 btn-ripple">Shop Now</a>
</div>

<!-- Flash Messages -->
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
