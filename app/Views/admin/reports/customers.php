<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Customer Report</h3>
            <p class="text-muted small mb-0">Top 50 customers by total spend.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm bg-white">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">#</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th class="text-center">Orders</th>
                        <th class="text-end pe-4">Total Spent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No customer data available.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $i + 1 ?></td>
                                <td>
                                    <div class="fw-semibold text-dark small"><?= e($row['first_name'] . ' ' . $row['last_name']) ?></div>
                                </td>
                                <td class="small text-muted"><?= e($row['email']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-secondary-subtle text-secondary"><?= $row['orders'] ?> orders</span>
                                </td>
                                <td class="text-end pe-4 fw-bold text-success small"><?= currency($row['spent'] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>