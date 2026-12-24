<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-decoration-none text-muted"><?= t('nav.home') ?></a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('account') ?>" class="text-decoration-none text-muted"><?= t('nav.dashboard') ?></a></li>
            <li class="breadcrumb-item active text-primary" aria-current="page"><?= t('orders.title') ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <!-- Orders list View -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-navy m-0" style="font-family: 'Poppins', 'Cairo', sans-serif; font-size: 1.8rem;">
                    <?= t('orders.title') ?>
                </h2>
                <span class="badge bg-gold-light text-primary px-3 py-2 rounded-pill fw-semibold">
                    <?= count($orders) ?> <?= t('cart.items') ?>
                </span>
            </div>

            <?php if (empty($orders)): ?>
                <div class="card border-0 shadow-sm text-center py-5 px-4 bg-white" style="border-radius: var(--radius-md);">
                    <div class="mb-4">
                        <i class="far fa-box-open fa-4x text-muted" style="opacity: 0.4;"></i>
                    </div>
                    <h4 class="fw-bold text-navy"><?= t('orders.no_orders') ?></h4>
                    <p class="text-muted max-width-xs mx-auto mb-4"><?= t('orders.no_orders_desc') ?></p>
                    <a href="<?= base_url('products') ?>" class="btn btn-primary btn-ripple px-4">
                        <?= t('orders.start_shopping') ?>
                    </a>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($orders as $order): ?>
                        <div class="card border-0 shadow-sm bg-white overflow-hidden nw-order-list-card" style="border-radius: var(--radius-md); transition: var(--transition);">
                            <div class="card-header bg-light border-0 py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div class="d-flex align-items-center gap-3">
                                    <div>
                                        <small class="text-muted d-block text-uppercase"><?= t('orders.order_id') ?></small>
                                        <span class="fw-bold text-navy"><?= e($order['order_number']) ?></span>
                                    </div>
                                    <div class="vr d-none d-sm-block"></div>
                                    <div>
                                        <small class="text-muted d-block text-uppercase"><?= t('orders.date') ?></small>
                                        <span class="text-dark small fw-medium"><?= format_date($order['created_at']) ?></span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white px-3 py-2 rounded-pill small text-uppercase fw-semibold" style="letter-spacing: 0.05em; font-size: 0.75rem;">
                                        <?= translate_status($order['status']) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-gold-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fas fa-shopping-bag fa-lg"></i>
                                    </div>
                                    <div>
                                        <span class="d-block text-dark small fw-medium">
                                            <?= (int)$order['item_count'] ?> <?= t('orders.items_count') ?>
                                        </span>
                                        <span class="text-muted small">
                                            <?= t('orders.payment') ?>: <strong class="text-navy text-uppercase"><?= e(payment_method_label($order)) ?></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-4">
                                    <div class="text-end">
                                        <small class="text-muted d-block"><?= t('cart.total') ?></small>
                                        <span class="fs-5 fw-bold text-primary"><?= currency($order['grand_total']) ?></span>
                                    </div>
                                    <a href="<?= base_url('account/orders/' . $order['id']) ?>" class="btn btn-nw-outline px-4 py-2" style="font-size: 0.85rem;">
                                        <?= t('orders.view_details') ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($pagination['last_page'] > 1): ?>
                    <div class="mt-4">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center mb-0">
                                <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $pagination['current'] - 1 ?>">&laquo;</a>
                                </li>
                                <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                                    <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $pagination['current'] + 1 ?>">&raquo;</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
