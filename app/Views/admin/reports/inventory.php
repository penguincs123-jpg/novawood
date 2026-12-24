<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Inventory Report</h3>
            <p class="text-muted small mb-0">Stock levels sorted by quantity (lowest first).</p>
        </div>
        <?php $lowCount = count(array_filter($data ?? [], fn($d) => $d['quantity'] <= $d['low_stock_threshold'])); ?>
        <?php if ($lowCount > 0): ?>
            <span class="badge bg-danger px-3 py-2"><?= $lowCount ?> Low Stock</span>
        <?php endif; ?>
    </div>

    <div class="card border-0 shadow-sm bg-white">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">Product</th>
                        <th>SKU</th>
                        <th class="text-center">In Stock</th>
                        <th class="text-center">Low Stock Threshold</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No inventory data available.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data as $row): ?>
                            <?php $isLow = $row['quantity'] <= $row['low_stock_threshold']; ?>
                            <tr class="<?= $isLow ? 'table-danger' : '' ?>">
                                <td class="ps-4 fw-semibold text-dark small"><?= e($row['name']) ?></td>
                                <td><code class="small text-muted"><?= e($row['sku'] ?? '-') ?></code></td>
                                <td class="text-center">
                                    <span class="fw-bold <?= $row['quantity'] <= 0 ? 'text-danger' : ($isLow ? 'text-warning' : 'text-success') ?>">
                                        <?= number_format($row['quantity']) ?>
                                    </span>
                                </td>
                                <td class="text-center text-muted small"><?= $row['low_stock_threshold'] ?></td>
                                <td class="text-center">
                                    <?php if ($row['quantity'] <= 0): ?>
                                        <span class="badge bg-danger">Out of Stock</span>
                                    <?php elseif ($isLow): ?>
                                        <span class="badge bg-warning text-dark">Low Stock</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success">In Stock</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>