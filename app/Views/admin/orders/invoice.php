<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= base_url('admin/orders/' . $order['id']) ?>" class="text-decoration-none text-muted small">
                <i class="fas fa-arrow-left me-1"></i>Back to Order
            </a>
            <h3 class="fw-bold text-dark mt-1">Invoice #<?= e($order['order_number']) ?></h3>
        </div>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="fas fa-print me-1"></i>Print
        </button>
    </div>

    <div class="card border-0 shadow-sm p-5 bg-white" style="border-radius: var(--radius-sm);" id="invoice-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-start mb-5">
            <div>
                <h3 class="fw-bold text-dark">Nova Wood</h3>
                <p class="text-muted small mb-0">Premium Wood Furniture & Materials</p>
                <p class="text-muted small mb-0"><?= \App\Services\AgentService::EMAIL ?></p>
            </div>
            <div class="text-end">
                <h5 class="fw-bold">INVOICE</h5>
                <p class="mb-1 small"><strong>#<?= e($order['order_number']) ?></strong></p>
                <p class="text-muted small mb-1">Date: <?= format_date($order['created_at']) ?></p>
                <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white"><?= ucfirst($order['status']) ?></span>
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-6">
                <h6 class="text-uppercase small fw-bold text-muted mb-2">Bill To:</h6>
                <div class="fw-semibold"><?= e($order['first_name'] . ' ' . $order['last_name']) ?></div>
                <div class="text-muted small"><?= e($order['email'] ?? '') ?></div>
                <div class="text-muted small mt-1">
                    <?= e($order['shipping_address']['address_line1'] ?? '') ?><br>
                    <?= e($order['shipping_address']['city'] ?? '') ?>
                    <?php if (!empty($order['shipping_address']['state'])): ?>, <?= e($order['shipping_address']['state']) ?><?php endif; ?>
                </div>
            </div>
            <div class="col-6 text-end">
                <h6 class="text-uppercase small fw-bold text-muted mb-2">Payment:</h6>
                <span class="badge bg-light text-dark border text-uppercase"><?= e(payment_method_label($order)) ?></span>
            </div>
        </div>

        <table class="table align-middle">
            <thead class="table-light">
                <tr class="small text-muted">
                    <th>#</th><th>Product</th><th>SKU</th><th class="text-center">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['items'] as $i => $item): ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td class="fw-semibold small"><?= e($item['product_name']) ?></td>
                        <td><code class="small"><?= e($item['sku'] ?? '-') ?></code></td>
                        <td class="text-center"><?= $item['quantity'] ?></td>
                        <td class="text-end"><?= currency($item['unit_price']) ?></td>
                        <td class="text-end fw-bold"><?= currency($item['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="row justify-content-end mt-3">
            <div class="col-md-4">
                <div class="d-flex justify-content-between small text-muted mb-1"><span>Subtotal</span><span><?= currency($order['subtotal']) ?></span></div>
                <?php if ($order['discount_amount'] > 0): ?>
                    <div class="d-flex justify-content-between small text-danger mb-1"><span>Discount</span><span>- <?= currency($order['discount_amount']) ?></span></div>
                <?php endif; ?>
                <div class="d-flex justify-content-between small text-muted mb-1"><span>Shipping</span><span><?= $order['shipping_amount'] > 0 ? currency($order['shipping_amount']) : 'FREE' ?></span></div>
                <hr><div class="d-flex justify-content-between fw-bold"><span>Total</span><span class="text-success"><?= currency($order['grand_total']) ?></span></div>
            </div>
        </div>
        <hr class="mt-4">
        <p class="text-center text-muted small mt-3">Thank you for your business — Nova Wood</p>
    </div>
</div>

<style>@media print { nav,.btn,h3+div { display:none!important; } #invoice-content { box-shadow:none!important; } }</style>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
