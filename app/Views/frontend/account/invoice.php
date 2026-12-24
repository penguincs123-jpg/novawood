<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="<?= base_url('account/orders') ?>" class="text-decoration-none small text-muted">
                        <i class="fas fa-arrow-left me-1"></i>Back to Orders
                    </a>
                    <h4 class="fw-bold text-primary mt-2 mb-0" style="font-family: 'Outfit', sans-serif;">
                        Invoice #<?= e($order['order_number']) ?>
                    </h4>
                </div>
                <button onclick="window.print()" class="btn btn-outline-secondary px-4" style="border-radius: 25px;">
                    <i class="fas fa-print me-2"></i>Print Invoice
                </button>
            </div>

            <div class="card border-0 shadow-sm p-5 bg-white" style="border-radius: var(--radius-md);" id="invoice-print">
                <!-- Invoice Header -->
                <div class="d-flex justify-content-between align-items-start mb-5">
                    <div>
                        <h3 class="fw-bold text-dark" style="font-family: 'Outfit', sans-serif;">Nova Wood</h3>
                        <p class="text-muted small mb-0">Premium Wood Furniture & Materials</p>
                        <p class="text-muted small mb-0"><?= \App\Services\AgentService::EMAIL ?> | <?= \App\Services\AgentService::phone() ?></p>
                        <p class="text-muted small mb-0">Egypt</p>
                    </div>
                    <div class="text-end">
                        <h5 class="fw-bold text-dark mb-1">INVOICE</h5>
                        <p class="text-muted small mb-1"><strong># <?= e($order['order_number']) ?></strong></p>
                        <p class="text-muted small mb-1">Date: <?= format_date($order['created_at']) ?></p>
                        <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white py-1 px-3">
                            <?= ucfirst($order['status']) ?>
                        </span>
                    </div>
                </div>

                <hr>

                <!-- Bill To -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark mb-2 text-uppercase small">Bill To:</h6>
                        <div class="fw-semibold text-dark"><?= e($order['shipping_address']['full_name'] ?? ($order['first_name'] . ' ' . $order['last_name'])) ?></div>
                        <p class="text-muted small mb-0">
                            <?= e($order['shipping_address']['address_line1'] ?? '') ?><br>
                            <?= e($order['shipping_address']['city'] ?? '') ?>
                            <?php if (!empty($order['shipping_address']['state'])): ?>, <?= e($order['shipping_address']['state']) ?><?php endif; ?><br>
                            <?= e($order['shipping_address']['country'] ?? 'Egypt') ?><br>
                            Phone: <?= e($order['shipping_address']['phone'] ?? '') ?>
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="fw-bold text-dark mb-2 text-uppercase small">Payment Method:</h6>
                        <span class="badge bg-light text-dark border text-uppercase"><?= e(payment_method_label($order)) ?></span>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="table-responsive mb-4">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr class="small text-muted">
                                <th>#</th>
                                <th>Product</th>
                                <th>SKU</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $i => $item): ?>
                                <tr>
                                    <td class="text-muted small"><?= $i + 1 ?></td>
                                    <td>
                                        <span class="fw-semibold small text-dark"><?= e($item['product_name']) ?></span>
                                    </td>
                                    <td><code class="small"><?= e($item['sku'] ?? '-') ?></code></td>
                                    <td class="text-center"><?= $item['quantity'] ?></td>
                                    <td class="text-end"><?= currency($item['unit_price']) ?></td>
                                    <td class="text-end fw-bold"><?= currency($item['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="row justify-content-end">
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
                            <span>Shipping</span>
                            <span><?= $order['shipping_amount'] > 0 ? currency($order['shipping_amount']) : 'FREE' ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold text-dark">Grand Total</span>
                            <span class="fw-bold text-success fs-5"><?= currency($order['grand_total']) ?></span>
                        </div>
                    </div>
                </div>

                <hr class="mt-4">
                <p class="text-center text-muted small mt-3">
                    Thank you for shopping with Nova Wood. For support, contact us at support@novawood.com
                </p>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    nav, .col-lg-3, .btn, footer, header { display: none !important; }
    #invoice-print { box-shadow: none !important; }
    body { padding: 0; }
}
</style>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
