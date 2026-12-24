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
    <!-- Custom Style Sheet -->
    <style>
        :root {
            --primary-dark: #0b192c;
            --accent-green: #4e6c50;
            --light-bg: #f4f6f9;
            --sidebar-width: 260px;
        }
        body {
            background-color: var(--light-bg);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        #sidebar-wrapper {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--primary-dark);
            color: #ffffff;
            position: fixed;
            left: 0;
            top: 0;
            transition: all 0.3s;
            z-index: 1000;
        }
        #page-content-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            transition: all 0.3s;
        }
        .sidebar-heading {
            padding: 20px 15px;
            font-size: 1.2rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .list-group-item-action {
            color: rgba(255,255,255,0.8);
            background-color: transparent;
            border: none;
            padding: 12px 20px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            font-weight: 500;
        }
        .list-group-item-action:hover, .list-group-item-action.active {
            background-color: rgba(255,255,255,0.1);
            color: #ffffff;
            border-left: 4px solid var(--accent-green);
        }
        .list-group-item-action i {
            width: 24px;
            margin-right: 10px;
        }
        .admin-navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 15px 30px;
        }
        .btn-add-product-icon {
            display: inline-flex;
            align-items: center;
            background-color: var(--accent-green);
            color: #ffffff;
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 16px;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-add-product-icon:hover {
            background-color: #3b523c;
            color: #ffffff;
            transform: scale(1.03);
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            transition: all 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading d-flex align-items-center">
            <i class="fas fa-tree text-success me-2 fs-4"></i>
            <span>NOVA WOOD</span>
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
    </div>

    <!-- Page Content -->
    <div id="page-content-wrapper">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light admin-navbar">
            <div class="container-fluid">
                <h5 class="m-0 fw-bold">Admin Portal</h5>
                
                <div class="d-flex align-items-center ms-auto">
                    <!-- Quick Add Product Icon Button -->
                    <a href="<?= base_url('admin/products/create') ?>" class="btn-add-product-icon me-3" title="Add Product">
                        <i class="fas fa-plus-circle me-1"></i> Add Product
                    </a>
                    
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center text-dark text-decoration-none" href="#" id="adminMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle fs-4 me-1 text-muted"></i>
                            <span class="fw-bold small"><?= e($session->getUser()['first_name']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="adminMenu">
                            <li><a class="dropdown-item" href="/"><i class="fas fa-globe me-2"></i>Visit Store</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= base_url('admin/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Session Message Banner -->
        <div class="container-fluid mt-4 px-4">
            <?php if ($session->hasFlash('success')): ?>
                <div class="alert alert-success border-0 py-2.5 shadow-sm small alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-1"></i> <?= $session->getFlash('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($session->hasFlash('error')): ?>
                <div class="alert alert-danger border-0 py-2.5 shadow-sm small alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-1"></i> <?= $session->getFlash('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
