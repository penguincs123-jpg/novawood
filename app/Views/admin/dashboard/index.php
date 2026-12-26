<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Dashboard Overview</h3>
            <p class="text-muted small mb-0">Overview of the store status, sales trends, and inventory levels.</p>
        </div>
        <div>
            <span class="badge bg-light text-dark shadow-sm border py-2 px-3 admin-date-badge">
                <i class="far fa-calendar-alt me-1"></i> Today is <?= date('l, d F Y') ?>
            </span>
        </div>
    </div>

    <!-- Stats Cards Row -->
    <div class="row g-4 mb-4">
        <!-- Revenue Card -->
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card bg-white p-3">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="min-w-0">
                        <span class="text-muted small fw-bold uppercase">Total Revenue</span>
                        <h3 class="fw-bold text-dark mt-2 mb-0"><?= currency($revenue) ?></h3>
                    </div>
                    <div class="bg-success-subtle text-success rounded-circle p-3 d-flex align-items-center justify-content-center stat-card-icon">
                        <i class="fas fa-coins fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card bg-white p-3">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="min-w-0">
                        <span class="text-muted small fw-bold uppercase">Total Orders</span>
                        <h3 class="fw-bold text-dark mt-2 mb-0"><?= $ordersCount ?></h3>
                    </div>
                    <div class="bg-primary-subtle text-primary rounded-circle p-3 d-flex align-items-center justify-content-center stat-card-icon">
                        <i class="fas fa-shopping-bag fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customers Card -->
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card bg-white p-3">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="min-w-0">
                        <span class="text-muted small fw-bold uppercase">Customers</span>
                        <h3 class="fw-bold text-dark mt-2 mb-0"><?= $usersCount ?></h3>
                    </div>
                    <div class="bg-info-subtle text-info rounded-circle p-3 d-flex align-items-center justify-content-center stat-card-icon">
                        <i class="fas fa-users fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Queue Card -->
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card bg-white p-3">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="min-w-0">
                        <span class="text-muted small fw-bold uppercase">Pending Orders</span>
                        <h3 class="fw-bold text-dark mt-2 mb-0"><?= $pendingCount ?></h3>
                    </div>
                    <div class="bg-warning-subtle text-warning rounded-circle p-3 d-flex align-items-center justify-content-center stat-card-icon">
                        <i class="fas fa-clock fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Alerts Row -->
    <div class="row g-4 mb-4">
        <!-- Sales Chart -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 12px;">
                <h5 class="fw-bold mb-3 mb-md-4">Sales Performance (EGP)</h5>
                <div class="admin-chart-wrap">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Inventory low stock Alerts -->
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 12px; height: 100%;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0">Low Stock Alerts</h5>
                    <a href="<?= base_url('admin/inventory/low-stock') ?>" class="small text-decoration-none">View All</a>
                </div>

                <?php if (empty($lowStock)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-check-circle text-success fs-1 mb-2"></i>
                        <p class="mb-0">All items are sufficiently stocked.</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush" style="max-height: 280px; overflow-y: auto;">
                        <?php foreach ($lowStock as $item): ?>
                            <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center gap-2">
                                <div class="admin-list-item-body">
                                    <div class="fw-bold small text-dark text-truncate-2"><?= e($item['name']) ?></div>
                                    <small class="text-muted">SKU: <?= e($item['sku']) ?></small>
                                </div>
                                <span class="badge bg-danger text-white rounded-pill flex-shrink-0">
                                    Only <?= $item['quantity'] ?> left
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Best Sellers Row -->
    <div class="row g-4">
        <!-- Recent Orders Table -->
        <div class="col-xl-7">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 12px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Recent Orders</h5>
                    <a href="<?= base_url('admin/orders') ?>" class="btn btn-sm btn-outline-secondary">View All</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">No orders placed yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td>
                                            <a href="<?= base_url('admin/orders/' . $order['id']) ?>" class="fw-bold text-decoration-none">
                                                <?= e($order['order_number']) ?>
                                            </a>
                                        </td>
                                        <td><?= e($order['first_name'] . ' ' . $order['last_name']) ?></td>
                                        <td><?= currency($order['grand_total']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white small">
                                                <?= ucfirst($order['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= format_date($order['created_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Best Sellers Panel -->
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 12px;">
                <h5 class="fw-bold mb-3">Best Selling Products</h5>
                <div class="list-group list-group-flush">
                    <?php if (empty($bestSellers)): ?>
                        <div class="text-center py-4 text-muted">No sales logged yet.</div>
                    <?php else: ?>
                        <?php foreach ($bestSellers as $prod): ?>
                            <div class="list-group-item px-0 py-2 d-flex align-items-center gap-2">
                                <img src="<?= e(product_image($prod['thumbnail'])) ?>" class="rounded flex-shrink-0" style="width: 48px; height: 48px; object-fit: cover;" onerror="this.src='https://placehold.co/100';">
                                <div class="flex-grow-1 admin-list-item-body">
                                    <div class="fw-bold small text-dark text-truncate-2"><?= e($prod['name']) ?></div>
                                    <small class="text-muted"><?= $prod['total_sold'] ?> sold</small>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <span class="fw-bold text-dark small"><?= currency($prod['total_revenue']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Convert monthly stats to JSON for chart rendering
$months = [];
$revenues = [];
$orders = [];
foreach ($chartData as $data) {
    $months[] = $data['month'];
    $revenues[] = (float) $data['revenue'];
    $orders[] = (int) $data['orders'];
}
?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($months) ?>,
                datasets: [{
                    label: 'Revenue',
                    data: <?= json_encode($revenues) ?>,
                    backgroundColor: 'rgba(78, 108, 80, 0.1)',
                    borderColor: 'rgba(78, 108, 80, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                }, {
                    label: 'Orders Count',
                    data: <?= json_encode($orders) ?>,
                    backgroundColor: 'rgba(11, 25, 44, 0.1)',
                    borderColor: 'rgba(11, 25, 44, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return value + ' EGP'; }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
