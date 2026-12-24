<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-decoration-none text-muted"><?= t('nav.home') ?></a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('account') ?>" class="text-decoration-none text-muted"><?= t('nav.dashboard') ?></a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('account/orders') ?>" class="text-decoration-none text-muted"><?= t('orders.title') ?></a></li>
            <li class="breadcrumb-item active text-primary" aria-current="page"><?= t('orders.order_details') ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <!-- Order Detail View -->
        <div class="col-lg-9 col-md-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <a href="<?= base_url('account/orders') ?>" class="text-decoration-none small text-muted">
                        <i class="fas <?= is_rtl() ? 'fa-arrow-right' : 'fa-arrow-left' ?> me-1"></i> <?= t('orders.back_to_orders') ?>
                    </a>
                    <h2 class="fw-bold text-navy mt-2 mb-0" style="font-family: 'Poppins', 'Cairo', sans-serif; font-size: 1.8rem;"><?= t('orders.order_details') ?></h2>
                </div>
                <div>
                    <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white py-2 px-3 fs-6 rounded-pill fw-semibold text-uppercase">
                        <?= translate_status($order['status']) ?>
                    </span>
                </div>
            </div>

            <!-- Summary Meta Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: var(--radius-sm);">
                        <span class="text-muted small"><?= t('orders.order_id') ?></span>
                        <div class="fw-bold text-navy mt-1"><?= e($order['order_number']) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: var(--radius-sm);">
                        <span class="text-muted small"><?= t('orders.date') ?></span>
                        <div class="fw-bold text-navy mt-1"><?= format_date($order['created_at']) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: var(--radius-sm);">
                        <span class="text-muted small"><?= t('orders.payment') ?></span>
                        <div class="fw-bold text-navy text-uppercase mt-1"><?= e(payment_method_label($order)) ?></div>
                    </div>
                </div>
            </div>

            <!-- Items Card -->
            <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
                <h5 class="fw-bold text-navy mb-4 border-bottom pb-2" style="font-family: 'Poppins', 'Cairo', sans-serif;"><?= t('orders.items') ?></h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th><?= t('cart.product') ?></th>
                                <th><?= t('product.sku') ?></th>
                                <th><?= t('product.price') ?></th>
                                <th><?= t('product.quantity') ?></th>
                                <th class="text-end"><?= t('cart.total') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="<?= asset(e($item['thumbnail'])) ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='https://placehold.co/100';">
                                            <span class="fw-bold small text-navy"><?= e($item['product_name']) ?></span>
                                        </div>
                                    </td>
                                    <td><code class="text-navy small"><?= e($item['sku']) ?></code></td>
                                    <td><?= currency($item['unit_price']) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td class="text-end fw-bold text-navy"><?= currency($item['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="row justify-content-end mt-4">
                    <div class="col-md-5">
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span><?= t('cart.subtotal') ?></span>
                            <span><?= currency($order['subtotal']) ?></span>
                        </div>
                        <?php if ($order['discount_amount'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2 small text-danger">
                                <span><?= t('cart.discount') ?></span>
                                <span>- <?= currency($order['discount_amount']) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span><?= t('cart.shipping') ?></span>
                            <span><?= $order['shipping_amount'] > 0 ? currency($order['shipping_amount']) : t('cart.free_shipping') ?></span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between mb-0">
                            <span class="fw-bold text-navy"><?= t('cart.grand_total') ?></span>
                            <span class="fw-bold text-primary fs-5"><?= currency($order['grand_total']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address Details -->
            <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
                <h5 class="fw-bold text-navy mb-3" style="font-family: 'Poppins', 'Cairo', sans-serif;"><?= t('orders.shipping_address') ?></h5>
                <div class="fw-bold text-navy small"><?= e($order['shipping_address']['full_name']) ?></div>
                <p class="text-muted small mb-0 mt-1" style="line-height: 1.6;">
                    <?= e($order['shipping_address']['address_line1']) ?><br>
                    <?= e($order['shipping_address']['city']) ?>, <?= e($order['shipping_address']['state'] ?? '') ?><br>
                    <?= e($order['shipping_address']['country']) ?><br>
                    <?= t('checkout.phone') ?>: <?= e($order['shipping_address']['phone']) ?>
                </p>
            </div>

            <!-- Order Status History Log -->
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                <h5 class="fw-bold text-navy mb-4" style="font-family: 'Poppins', 'Cairo', sans-serif;"><?= t('orders.status_history') ?></h5>
                <div class="position-relative ps-4" style="border-left: 2px solid var(--border-color);">
                    <?php foreach ($order['status_history'] as $hist): ?>
                        <div class="position-relative mb-4">
                            <div class="position-absolute rounded-circle bg-primary" style="width: 12px; height: 12px; <?= is_rtl() ? 'right' : 'left' ?>: -29px; top: 4px; border: 2px solid #fff;"></div>
                            <div class="fw-bold small text-navy text-uppercase"><?= translate_status($hist['status']) ?></div>
                            <small class="text-muted d-block" style="font-size: 0.75rem;"><?= format_date($hist['created_at'], 'M j, Y h:i A') ?></small>
                            <?php if ($hist['comment']): ?>
                                <p class="text-muted small mb-0 mt-1"><?= t('checkout.notes') ?>: <?= e($hist['comment']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
