<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Orders</h3>
            <p class="text-muted small mb-0">Manage and track all customer orders.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm p-3 mb-4 bg-white" style="border-radius: var(--radius-sm);">
        <form method="GET" action="<?= base_url('admin/orders') ?>" class="row g-2 g-md-3 align-items-center">
            <div class="col-12 col-md-4">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <?php foreach (['pending','processing','shipped','delivered','cancelled','refunded'] as $s): ?>
                        <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="fas fa-filter me-1"></i>Filter</button>
            </div>
            <div class="col-6 col-md-2">
                <a href="<?= base_url('admin/orders') ?>" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="card border-0 shadow-sm bg-white" style="border-radius: var(--radius-sm);">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No orders found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="ps-4">
                                    <a href="<?= base_url('admin/orders/' . $order['id']) ?>" class="fw-bold text-decoration-none text-dark">
                                        <?= e($order['order_number']) ?>
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold small text-dark"><?= e($order['first_name'] . ' ' . $order['last_name']) ?></div>
                                    <small class="text-muted"><?= e($order['email']) ?></small>
                                </td>
                                <td><span class="fw-bold text-dark"><?= currency($order['grand_total']) ?></span></td>
                                <td><span class="badge bg-light text-dark border text-uppercase small"><?= e(payment_method_label($order)) ?></span></td>
                                <td>
                                    <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white small">
                                        <?= ucfirst($order['status']) ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= format_date($order['created_at']) ?></td>
                                <td class="text-end pe-4">
                                    <a href="<?= base_url('admin/orders/' . $order['id']) ?>" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('admin/orders/' . $order['id'] . '/invoice') ?>" class="btn btn-sm btn-outline-secondary ms-1" title="Invoice">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pagination['last_page'] > 1): ?>
            <div class="card-footer bg-white border-0 py-3">
                <nav><ul class="pagination justify-content-center mb-0">
                    <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $pagination['current'] - 1 ?>&status=<?= $status ?>">&laquo;</a>
                    </li>
                    <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                        <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&status=<?= $status ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $pagination['current'] + 1 ?>&status=<?= $status ?>">&raquo;</a>
                    </li>
                </ul></nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
