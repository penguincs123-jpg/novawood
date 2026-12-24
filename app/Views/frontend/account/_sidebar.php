<?php
$user = $session->getUser();
$initials = strtoupper(substr($user['first_name'] ?? 'N', 0, 1) . substr($user['last_name'] ?? 'W', 0, 1));
?>
<div class="card customer-sidebar shadow-sm">
    <div class="account-avatar-wrapper text-center">
        <div class="account-avatar-circle mb-2">
            <?= e($initials) ?>
        </div>
        <h6 class="fw-bold text-white mb-0" style="font-family: 'Outfit', sans-serif;"><?= e($user['first_name'] . ' ' . $user['last_name']) ?></h6>
        <span class="badge bg-white-50 text-white-50 small mt-1" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);"><?= e($user['email']) ?></span>
    </div>

    <div class="card-body p-3">
        <div class="list-group customer-sidebar-menu">
            <a href="<?= base_url('account') ?>" class="list-group-item list-group-item-action d-flex align-items-center <?= $currentUrl === '/account' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt me-2 <?= $currentUrl === '/account' ? 'text-white' : 'text-muted' ?>"></i> <?= t('account.dashboard') ?>
            </a>
            <a href="<?= base_url('account/orders') ?>" class="list-group-item list-group-item-action d-flex align-items-center <?= str_starts_with($currentUrl, '/account/orders') ? 'active' : '' ?>">
                <i class="fas fa-shopping-bag me-2 <?= str_starts_with($currentUrl, '/account/orders') ? 'text-white' : 'text-muted' ?>"></i> <?= t('account.my_orders') ?>
            </a>
            <a href="<?= base_url('account/addresses') ?>" class="list-group-item list-group-item-action d-flex align-items-center <?= $currentUrl === '/account/addresses' ? 'active' : '' ?>">
                <i class="fas fa-map-marker-alt me-2 <?= $currentUrl === '/account/addresses' ? 'text-white' : 'text-muted' ?>"></i> <?= t('account.addresses') ?>
            </a>
            <a href="<?= base_url('wishlist') ?>" class="list-group-item list-group-item-action d-flex align-items-center <?= $currentUrl === '/wishlist' ? 'active' : '' ?>">
                <i class="fas fa-heart me-2 <?= $currentUrl === '/wishlist' ? 'text-white' : 'text-muted' ?>"></i> <?= t('nav.wishlist') ?>
            </a>
            <a href="<?= base_url('account/profile') ?>" class="list-group-item list-group-item-action d-flex align-items-center <?= $currentUrl === '/account/profile' ? 'active' : '' ?>">
                <i class="fas fa-user-cog me-2 <?= $currentUrl === '/account/profile' ? 'text-white' : 'text-muted' ?>"></i> <?= t('account.profile') ?>
            </a>
            <a href="<?= base_url('logout') ?>" class="list-group-item list-group-item-action d-flex align-items-center text-danger">
                <i class="fas fa-sign-out-alt me-2 text-danger"></i> <?= t('nav.logout') ?>
            </a>
        </div>
    </div>
</div>
