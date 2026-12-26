<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? e($title) : 'Nova Wood - Admin Panel' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <?php if (!empty($enable_image_cropper)): ?>
        <!-- Cropper.js CSS -->
        <link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css" rel="stylesheet">
    <?php endif; ?>
    <!-- Admin Responsive Stylesheet -->
    <link href="<?= asset('css/admin.css') ?>?v=<?= filemtime(PUBLIC_PATH . '/css/admin.css') ?>" rel="stylesheet">
    <?php if (isset($extra_css)): ?>
        <?= $extra_css ?>
    <?php endif; ?>
</head>
<body>

    <!-- Mobile Sidebar Backdrop -->
    <div id="adminSidebarBackdrop" class="admin-sidebar-backdrop" aria-hidden="true"></div>

    <!-- Sidebar -->
    <aside id="sidebar-wrapper" aria-label="Admin navigation">
        <div class="sidebar-heading d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <i class="fas fa-tree text-success me-2 fs-4"></i>
                <span>NOVA WOOD</span>
            </div>
            <button type="button" id="adminSidebarClose" class="sidebar-close-btn d-lg-none" aria-label="Close navigation menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="list-group list-group-flush mt-3">
            <a href="<?= base_url('admin/dashboard') ?>" class="list-group-item-action <?= $currentUrl === '/admin/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="<?= base_url('admin/products') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/products') ? 'active' : '' ?>">
                <i class="fas fa-couch"></i> Products
            </a>
            <a href="<?= base_url('admin/categories') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/categories') ? 'active' : '' ?>">
                <i class="fas fa-folder"></i> Categories
            </a>
            <a href="<?= base_url('admin/brands') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/brands') ? 'active' : '' ?>">
                <i class="fas fa-copyright"></i> Brands
            </a>
            <a href="<?= base_url('admin/suppliers') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/suppliers') ? 'active' : '' ?>">
                <i class="fas fa-truck"></i> Suppliers
            </a>
            <a href="<?= base_url('admin/orders') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/orders') ? 'active' : '' ?>">
                <i class="fas fa-shopping-cart"></i> Orders
            </a>
            <a href="<?= base_url('admin/customers') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/customers') ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Customers
            </a>
            <a href="<?= base_url('admin/inventory') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/inventory') ? 'active' : '' ?>">
                <i class="fas fa-boxes"></i> Inventory
            </a>
            <a href="<?= base_url('admin/coupons') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/coupons') ? 'active' : '' ?>">
                <i class="fas fa-ticket-alt"></i> Coupons
            </a>
            <a href="<?= base_url('admin/sliders') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/sliders') ? 'active' : '' ?>">
                <i class="fas fa-sliders-h"></i> Sliders
            </a>

            <a href="<?= base_url('admin/reviews') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/reviews') ? 'active' : '' ?>">
                <i class="fas fa-star"></i> Reviews
            </a>
            <a href="<?= base_url('admin/messages') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/messages') ? 'active' : '' ?>">
                <i class="fas fa-envelope"></i> Messages
            </a>
            <a href="<?= base_url('admin/newsletter') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/newsletter') ? 'active' : '' ?>">
                <i class="fas fa-paper-plane"></i> Newsletter
            </a>
            <a href="<?= base_url('admin/activity') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/activity') ? 'active' : '' ?>">
                <i class="fas fa-history"></i> Activity Logs
            </a>
            <!-- Reports Dropdown -->
            <div class="<?= str_starts_with($currentUrl, '/admin/reports') ? 'reports-open' : '' ?>">
                <div class="list-group-item-action d-flex align-items-center justify-content-between <?= str_starts_with($currentUrl, '/admin/reports') ? 'active' : '' ?>" style="cursor:pointer;" onclick="document.getElementById('reportsSubmenu').classList.toggle('d-none')">
                    <span><i class="fas fa-chart-line"></i> Reports</span>
                    <i class="fas fa-chevron-down small"></i>
                </div>
                <div id="reportsSubmenu" class="<?= str_starts_with($currentUrl, '/admin/reports') ? '' : 'd-none' ?>" style="background: rgba(0,0,0,0.05); padding-left: 1rem;">
                    <a href="<?= base_url('admin/reports/sales') ?>" class="list-group-item-action small <?= $currentUrl === '/admin/reports/sales' ? 'active' : '' ?>">
                        <i class="fas fa-dollar-sign" style="width:20px;"></i> Sales
                    </a>
                    <a href="<?= base_url('admin/reports/products') ?>" class="list-group-item-action small <?= $currentUrl === '/admin/reports/products' ? 'active' : '' ?>">
                        <i class="fas fa-box" style="width:20px;"></i> Products
                    </a>
                    <a href="<?= base_url('admin/reports/customers') ?>" class="list-group-item-action small <?= $currentUrl === '/admin/reports/customers' ? 'active' : '' ?>">
                        <i class="fas fa-user-friends" style="width:20px;"></i> Customers
                    </a>
                    <a href="<?= base_url('admin/reports/inventory') ?>" class="list-group-item-action small <?= $currentUrl === '/admin/reports/inventory' ? 'active' : '' ?>">
                        <i class="fas fa-warehouse" style="width:20px;"></i> Inventory
                    </a>
                </div>
            </div>
            <a href="<?= base_url('admin/settings') ?>" class="list-group-item-action <?= str_starts_with($currentUrl, '/admin/settings') ? 'active' : '' ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
            <a href="<?= base_url('admin/logout') ?>" class="list-group-item-action text-danger mt-4">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Page Content -->
    <div id="page-content-wrapper">
        <!-- Top Navbar -->
        <nav class="navbar navbar-light admin-navbar">
            <div class="container-fluid">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button type="button" id="adminSidebarToggle" class="admin-menu-toggle d-lg-none" aria-label="Open navigation menu" aria-controls="sidebar-wrapper" aria-expanded="false">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h5 class="m-0 fw-bold admin-portal-title">Admin Portal</h5>
                </div>

                <div class="d-flex align-items-center gap-2 gap-sm-3 ms-auto flex-shrink-0">
                    <!-- Quick Add Product Icon Button -->
                    <a href="<?= base_url('admin/products/create') ?>" class="btn-add-product-icon" title="Add Product">
                        <i class="fas fa-plus-circle"></i>
                        <span class="d-none d-sm-inline">Add Product</span>
                        <span class="d-sm-none">Add</span>
                    </a>

                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center text-dark text-decoration-none" href="#" id="adminMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle fs-4 me-1 text-muted"></i>
                            <span class="fw-bold small d-none d-sm-inline"><?= e($session->getUser()['first_name']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="adminMenu">
                            <li class="dropdown-header d-sm-none fw-bold text-dark"><?= e($session->getUser()['first_name']) ?></li>
                            <li><a class="dropdown-item" href="/"><i class="fas fa-globe me-2"></i>Visit Store</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= base_url('admin/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Session Message Banner -->
        <?php if ($session->hasFlash('success') || $session->hasFlash('error')): ?>
            <div class="container-fluid mt-3 px-4 admin-flash-wrap">
                <?php if ($session->hasFlash('success')): ?>
                    <div class="alert alert-success border-0 py-2.5 shadow-sm small alert-dismissible fade show mb-0" role="alert">
                        <i class="fas fa-check-circle me-1"></i> <?= $session->getFlash('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if ($session->hasFlash('error')): ?>
                    <div class="alert alert-danger border-0 py-2.5 shadow-sm small alert-dismissible fade show mb-0" role="alert">
                        <i class="fas fa-exclamation-circle me-1"></i> <?= $session->getFlash('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
