<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Sales Report</h3>
            <p class="text-muted small mb-0">Revenue and order volume over time.</p>
        </div>
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="small text-muted fw-semibold">Period:</label>
            <select name="period" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ([7 => 'Last 7 days', 30 => 'Last 30 days', 90 => 'Last 90 days', 365 => 'Last Year'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= (int)$period === $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php
        $totalRevenue = array_sum(array_column($data, 'revenue'));
        $totalOrders  = array_sum(array_column($data, 'orders'));
        $avgOrder     = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
    ?>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 bg-white text-center">
                <div class="text-muted small fw-bold mb-1">Total Revenue</div>
                <h3 class="fw-bold text-success"><?= currency($totalRevenue) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 bg-white text-center">
                <div class="text-muted small fw-bold mb-1">Total Orders</div>
                <h3 class="fw-bold text-primary"><?= number_format($totalOrders) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 bg-white text-center">
                <div class="text-muted small fw-bold mb-1">Avg. Order Value</div>
                <h3 class="fw-bold text-dark"><?= currency($avgOrder) ?></h3>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm bg-white mb-4">
        <div class="p-4 border-bottom">
            <h6 class="fw-bold text-dark mb-0">Daily Breakdown</h6>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">Date</th>
                        <th class="text-center">Orders</th>
                        <th class="text-end pe-4">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="3" class="text-center py-5 text-muted">No data for this period.</td></tr>
                    <?php else: ?>
                        <?php foreach (array_reverse($data) as $row): ?>
                            <tr>
                                <td class="ps-4 small text-dark"><?= date('D, M j Y', strtotime($row['date'])) ?></td>
                                <td class="text-center small"><?= $row['orders'] ?></td>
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