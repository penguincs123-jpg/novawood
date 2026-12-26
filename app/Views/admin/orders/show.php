<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="<?= base_url('admin/orders') ?>" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i>Back to Orders</a>
            <h3 class="fw-bold text-dark mt-1 mb-0">Order #<?= e($order['order_number']) ?></h3>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white py-2 px-3 fs-6"><?= ucfirst($order['status']) ?></span>
            <a href="<?= base_url('admin/orders/' . $order['id'] . '/invoice') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-file-invoice me-1"></i>Invoice
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Order Items -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                <h6 class="fw-bold text-dark mb-4 border-bottom pb-2">Order Items</h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr class="text-muted small">
                            <th>Product</th><th>SKU</th><th>Price</th><th class="text-center">Qty</th><th class="text-end">Total</th>
                        </tr></thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= e(product_image($item['thumbnail'] ?? '')) ?>" class="rounded" style="width:40px;height:40px;object-fit:cover;" onerror="this.src='https://placehold.co/80'">
                                            <span class="fw-semibold small text-dark"><?= e($item['product_name']) ?></span>
                                        </div>
                                    </td>
                                    <td><code class="small"><?= e($item['sku'] ?? '-') ?></code></td>
                                    <td><?= currency($item['unit_price']) ?></td>
                                    <td class="text-center"><?= $item['quantity'] ?></td>
                                    <td class="text-end fw-bold"><?= currency($item['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Totals -->
                <div class="row justify-content-end mt-2">
                    <div class="col-md-5">
                        <div class="d-flex justify-content-between mb-1 small text-muted"><span>Subtotal</span><span><?= currency($order['subtotal']) ?></span></div>
                        <?php if ($order['discount_amount'] > 0): ?>
                        <div class="d-flex justify-content-between mb-1 small text-danger"><span>Discount</span><span>- <?= currency($order['discount_amount']) ?></span></div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between mb-1 small text-muted"><span>Shipping</span><span><?= $order['shipping_amount'] > 0 ? currency($order['shipping_amount']) : 'FREE' ?></span></div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fw-bold"><span>Grand Total</span><span class="text-success fs-5"><?= currency($order['grand_total']) ?></span></div>
                    </div>
                </div>
            </div>

            <!-- Update Status -->
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm);">
                <h6 class="fw-bold text-dark mb-3">Update Order Status</h6>
                <form action="<?= base_url('admin/orders/' . $order['id'] . '/status') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <select name="status" class="form-select">
                                <?php foreach (['pending','processing','shipped','delivered','cancelled','refunded'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="note" class="form-control" placeholder="Note (optional)">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <!-- Customer -->
            <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                <h6 class="fw-bold text-dark mb-3">Customer</h6>
                <div class="fw-semibold text-dark small"><?= e($order['first_name'] . ' ' . $order['last_name']) ?></div>
                <div class="text-muted small"><?= e($order['email'] ?? '') ?></div>
                <?php if (!empty($order['user_id'])): ?>
                    <a href="<?= base_url('admin/customers/' . $order['user_id']) ?>" class="btn btn-sm btn-outline-secondary mt-2">View Customer</a>
                <?php endif; ?>
            </div>

            <!-- Shipping Address -->
            <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                <h6 class="fw-bold text-dark mb-3">Shipping Address</h6>
                <p class="text-muted small mb-0">
                    <?= e($order['shipping_address']['full_name'] ?? '') ?><br>
                    <?= e($order['shipping_address']['address_line1'] ?? '') ?><br>
                    <?= e($order['shipping_address']['city'] ?? '') ?>
                    <?php if (!empty($order['shipping_address']['state'])): ?>, <?= e($order['shipping_address']['state']) ?><?php endif; ?><br>
                    <?= e($order['shipping_address']['country'] ?? 'Egypt') ?><br>
                    <i class="fas fa-phone me-1"></i><?= e($order['shipping_address']['phone'] ?? '') ?>
                </p>
            </div>

            <!-- Payment -->
            <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                <h6 class="fw-bold text-dark mb-3">Payment Info</h6>
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Method</span>
                    <span class="badge bg-light text-dark border text-uppercase"><?= e(payment_method_label($order)) ?></span>
                </div>
                <div class="d-flex justify-content-between small mt-2">
                    <span class="text-muted">Status</span>
                    <span class="badge bg-<?= $order['payment_status'] === 'paid' ? 'success' : 'warning text-dark' ?>">
                        <?= ucfirst($order['payment_status']) ?>
                    </span>
                </div>
                <div class="d-flex justify-content-between small mt-2">
                    <span class="text-muted">Date</span>
                    <span class="text-dark"><?= format_date($order['created_at']) ?></span>
                </div>
            </div>

            <!-- Transfer Receipt (Vodafone Cash / InstaPay) -->
            <?php if (!empty($order['payment_receipt'])): ?>
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm); border-left: 4px solid #198754 !important;">
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fas fa-image text-success me-1"></i> Transfer Receipt
                    </h6>
                    <a href="<?= e($order['payment_receipt']) ?>" target="_blank" rel="noopener">
                        <img src="<?= e($order['payment_receipt']) ?>"
                             alt="Transfer Receipt"
                             class="img-fluid rounded border w-100"
                             style="max-height: 280px; object-fit: contain; background: #f8f9fa;"
                             onerror="this.outerHTML='<div class=\'alert alert-warning small mb-0\'>Image could not be loaded.</div>'">
                    </a>
                    <div class="mt-3 d-flex gap-2">
                        <a href="<?= e($order['payment_receipt']) ?>"
                           target="_blank"
                           class="btn btn-sm btn-outline-primary flex-fill"
                           rel="noopener">
                            <i class="fas fa-external-link-alt me-1"></i> View Full Size
                        </a>
                        <a href="<?= e($order['payment_receipt']) ?>"
                           download
                           class="btn btn-sm btn-success flex-fill">
                            <i class="fas fa-download me-1"></i> Download
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Status History -->
            <?php if (!empty($order['status_history'])): ?>
                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm);">
                    <h6 class="fw-bold text-dark mb-3">History</h6>
                    <div class="ps-3" style="border-left: 2px solid #e9ecef;">
                        <?php foreach ($order['status_history'] as $h): ?>
                            <div class="mb-3 position-relative">
                                <div class="position-absolute rounded-circle bg-success" style="width:10px;height:10px;left:-21px;top:5px;border:2px solid #fff;"></div>
                                <div class="fw-semibold small text-dark"><?= ucfirst($h['status']) ?></div>
                                <small class="text-muted"><?= format_date($h['created_at']) ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
