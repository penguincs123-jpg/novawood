<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <!-- Main Dashboard View -->
        <div class="col-lg-9 col-md-8" data-aos="fade-up">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-primary mb-1" style="font-family: 'Outfit', sans-serif;">Customer Dashboard</h4>
                    <p class="text-muted small mb-0">Manage your premium accounts, track orders, and customize shipping preferences.</p>
                </div>
            </div>

            <!-- Welcome Premium Banner -->
            <div class="card border-0 shadow-sm p-4 bg-white mb-4 dash-welcome-card" style="border-radius: var(--radius-md);">
                <h5 class="fw-bold text-primary mb-2" style="font-family: 'Outfit', sans-serif;">Welcome Back, <?= e($session->getUser()['first_name']) ?>!</h5>
                <p class="text-muted mb-0 small" style="max-width: 650px; line-height: 1.7;">From your premium account sanctuary, you can easily view your <a href="<?= base_url('account/orders') ?>" class="text-secondary fw-bold text-decoration-none">recent orders</a>, manage your <a href="<?= base_url('account/addresses') ?>" class="text-secondary fw-bold text-decoration-none">shipping addresses</a>, and configure your <a href="<?= base_url('account/profile') ?>" class="text-secondary fw-bold text-decoration-none">profile settings</a>.</p>
            </div>

            <div class="row g-4">
                <!-- Recent Orders Card -->
                <div class="col-md-7">
                    <div class="card border-0 shadow-sm p-4 bg-white h-100 dash-stat-mini-card" style="border-radius: var(--radius-md);">
                        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                            <h6 class="fw-bold text-primary mb-0" style="font-family: 'Outfit', sans-serif;"><i class="fas fa-shopping-bag me-1.5 text-muted"></i> Recent Orders</h6>
                            <a href="<?= base_url('account/orders') ?>" class="text-secondary small fw-bold text-decoration-none" style="font-size: 0.8rem;">View All</a>
                        </div>
                        
                        <?php if (empty($recentOrders)): ?>
                            <div class="text-center py-4 text-muted small">
                                <i class="fas fa-box-open fs-2 mb-2 text-black-50" style="opacity: 0.2;"></i>
                                <p class="mb-0">No orders placed yet.</p>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recentOrders as $order): ?>
                                    <a href="<?= base_url('account/orders/' . $order['id']) ?>" class="list-group-item list-group-item-action px-0 py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--border-color) !important;">
                                        <div>
                                            <span class="fw-bold text-dark small d-block"><?= e($order['order_number']) ?></span>
                                            <small class="text-muted" style="font-size: 0.7rem;"><i class="far fa-calendar-alt me-1"></i><?= format_date($order['created_at']) ?></small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white small px-2.5 py-1.5 mb-1" style="font-size: 0.65rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;"><?= ucfirst($order['status']) ?></span>
                                            <div class="fw-bold text-primary small" style="font-size: 0.8rem;"><?= currency($order['grand_total']) ?></div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Default Address Book Card -->
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm p-4 bg-white h-100 dash-stat-mini-card" style="border-radius: var(--radius-md);">
                        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                            <h6 class="fw-bold text-primary mb-0" style="font-family: 'Outfit', sans-serif;"><i class="fas fa-map-marker-alt me-1.5 text-muted"></i> Default Address</h6>
                            <a href="<?= base_url('account/addresses') ?>" class="text-secondary small fw-bold text-decoration-none" style="font-size: 0.8rem;">Manage</a>
                        </div>

                        <?php if (empty($defaultAddress)): ?>
                            <div class="text-center py-4 text-muted small">
                                <i class="fas fa-map-marked-alt fs-2 mb-2 text-black-50" style="opacity: 0.2;"></i>
                                <p class="mb-3">No default address set.</p>
                                <a href="<?= base_url('account/addresses') ?>" class="btn btn-primary btn-sm px-3" style="border-radius: var(--radius-sm);">Add Address</a>
                            </div>
                        <?php else: ?>
                            <div class="fw-bold small text-dark mb-1"><i class="far fa-user me-1 text-muted"></i> <?= e($defaultAddress['full_name']) ?></div>
                            <div class="small text-muted mb-4 mt-2" style="line-height: 1.6;">
                                <i class="fas fa-map-pin me-1 text-muted"></i> <?= e($defaultAddress['address_line1']) ?><br>
                                <span class="ms-3.5"><?= e($defaultAddress['city']) ?>, <?= e($defaultAddress['state'] ?? '') ?></span><br>
                                <span class="ms-3.5"><?= e($defaultAddress['country']) ?></span>
                            </div>
                            <a href="<?= base_url('account/addresses') ?>" class="btn btn-outline-primary btn-sm w-100 py-2" style="border-radius: var(--radius-sm); font-size: 0.8rem;"><i class="far fa-edit me-1"></i> Edit Address Details</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
