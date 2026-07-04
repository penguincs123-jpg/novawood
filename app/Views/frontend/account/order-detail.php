<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <!-- Order Detail View -->
        <div class="col-lg-9 col-md-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="<?= base_url('account/orders') ?>" class="text-decoration-none small text-muted"><i class="fas fa-arrow-left me-1"></i> Back to Orders</a>
                    <h4 class="fw-bold text-primary mt-2 mb-0" style="font-family: 'Outfit', sans-serif;">Order Details</h4>
                </div>
                <div>
                    <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white py-2 px-3 fs-6"><?= ucfirst($order['status']) ?></span>
                </div>
            </div>

            <!-- Summary Meta Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border p-3 bg-light" style="border-radius: var(--radius-sm);">
                        <span class="text-muted small">Order Reference</span>
                        <div class="fw-bold text-dark mt-1"><?= e($order['order_number']) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border p-3 bg-light" style="border-radius: var(--radius-sm);">
                        <span class="text-muted small">Date Placed</span>
                        <div class="fw-bold text-dark mt-1"><?= format_date($order['created_at']) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border p-3 bg-light" style="border-radius: var(--radius-sm);">
                        <span class="text-muted small">Payment Gateway</span>
                        <div class="fw-bold text-dark text-uppercase mt-1"><?= e($order['payment_method']) ?></div>
                    </div>
                </div>
            </div>

            <!-- Items Card -->
            <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
                <h6 class="fw-bold text-dark mb-4 border-bottom pb-2">Order Items</h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="/public/<?= e($item['thumbnail']) ?>" class="rounded" style="width: 40px; height: 40px; object-fit: cover;" onerror="this.src='https://placehold.co/100';">
                                            <span class="fw-bold small text-dark"><?= e($item['product_name']) ?></span>
                                        </div>
                                    </td>
                                    <td><code class="text-dark small"><?= e($item['sku']) ?></code></td>
                                    <td><?= currency($item['unit_price']) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td class="text-end fw-bold text-dark"><?= currency($item['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="row justify-content-end mt-4">
                    <div class="col-md-5">
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Subtotal</span>
                            <span><?= currency($order['subtotal']) ?></span>
                        </div>
                        <?php if ($order['discount_amount'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2 small text-danger">
                                <span>Discount</span>
                                <span>- <?= currency($order['discount_amount']) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Shipping Cost</span>
                            <span><?= $order['shipping_amount'] > 0 ? currency($order['shipping_amount']) : 'FREE' ?></span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between mb-0">
                            <span class="fw-bold text-dark">Grand Total</span>
                            <span class="fw-bold text-success fs-5"><?= currency($order['grand_total']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address Details -->
            <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
                <h6 class="fw-bold text-dark mb-3">Shipping Address</h6>
                <div class="fw-bold small"><?= e($order['shipping_address']['full_name']) ?></div>
                <p class="text-muted small mb-0 mt-1">
                    <?= e($order['shipping_address']['address_line1']) ?><br>
                    <?= e($order['shipping_address']['city']) ?>, <?= e($order['shipping_address']['state'] ?? '') ?><br>
                    <?= e($order['shipping_address']['country']) ?><br>
                    Phone: <?= e($order['shipping_address']['phone']) ?>
                </p>
            </div>

            <!-- Order Status History Log -->
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                <h6 class="fw-bold text-dark mb-4">Tracking History</h6>
                <div class="position-relative ps-4" style="border-left: 2px solid var(--border-color);">
                    <?php foreach ($order['status_history'] as $hist): ?>
                        <div class="position-relative mb-4">
                            <div class="position-absolute rounded-circle bg-success" style="width: 12px; height: 12px; left: -29px; top: 4px; border: 2px solid #fff;"></div>
                            <div class="fw-bold small text-dark"><?= ucfirst($hist['status']) ?></div>
                            <small class="text-muted d-block" style="font-size: 0.75rem;"><?= format_date($hist['created_at'], 'M j, Y h:i A') ?></small>
                            <?php if ($hist['comment']): ?>
                                <p class="text-muted small mb-0 mt-1">Comment: <?= e($hist['comment']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
