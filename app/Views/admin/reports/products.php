<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Product Sales Report</h3>
            <p class="text-muted small mb-0">Top 50 best-selling products by quantity sold.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm bg-white">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">#</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th class="text-center">Units Sold</th>
                        <th class="text-end pe-4">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No sales data available.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $i + 1 ?></td>
                                <td class="fw-semibold text-dark small"><?= e($row['name']) ?></td>
                                <td><code class="small text-muted"><?= e($row['sku'] ?? '-') ?></code></td>
                                <td class="text-center">
                                    <span class="badge bg-primary-subtle text-primary"><?= number_format($row['total_sold']) ?> units</span>
                                </td>
                                <td class="text-end pe-4 fw-bold text-success small"><?= currency($row['revenue']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>