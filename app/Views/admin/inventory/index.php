<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Inventory Management</h3>
            <p class="text-muted small mb-0">Monitor stock levels and update quantities.</p>
        </div>
        <a href="<?= base_url('admin/inventory/low-stock') ?>" class="btn btn-outline-danger">
            <i class="fas fa-exclamation-triangle me-1"></i>Low Stock Alerts
        </a>
    </div>

    <div class="card border-0 shadow-sm bg-white" style="border-radius: var(--radius-sm);">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">Product</th>
                        <th>SKU</th>
                        <th class="text-center">Stock</th>
                        <th class="text-center">Threshold</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Update Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No inventory records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-dark small"><?= e($item['name']) ?></td>
                                <td><code class="small"><?= e($item['sku']) ?></code></td>
                                <td class="text-center">
                                    <?php if ($item['quantity'] <= ($item['low_stock_alert'] ?? 3)): ?>
                                        <span class="badge bg-danger-subtle text-danger fw-bold"><?= $item['quantity'] ?></span>
                                    <?php elseif ($item['quantity'] <= (($item['low_stock_alert'] ?? 3) * 2)): ?>
                                        <span class="badge bg-warning-subtle text-warning fw-bold"><?= $item['quantity'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success fw-bold"><?= $item['quantity'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-muted small"><?= $item['low_stock_alert'] ?? 3 ?></td>
                                <td class="text-center">
                                    <?php if ($item['quantity'] <= ($item['low_stock_alert'] ?? 3)): ?>
                                        <span class="badge bg-danger text-white small">Low Stock</span>
                                    <?php elseif ($item['is_active']): ?>
                                        <span class="badge bg-success text-white small">In Stock</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary text-white small">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <form class="inventory-update-form d-flex justify-content-center gap-2" data-id="<?= $item['id'] ?>">
                                        <?= csrf_field() ?>
                                        <input type="number" class="form-control form-control-sm text-center" name="quantity"
                                               value="<?= $item['quantity'] ?>" min="0" style="width: 80px;">
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.inventory-update-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const id = this.dataset.id;
        const qty = this.querySelector('[name="quantity"]').value;
        const token = '<?= csrf_token() ?>';
        fetch('<?= base_url("admin/inventory") ?>/' + id, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `quantity=${qty}&_csrf_token=${token}`
        })
        .then(r => r.json())
        .then(data => {
            if (window.showToast) window.showToast('Updated', data.message, data.success ? 'success' : 'danger');
        });
    });
});
</script>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
