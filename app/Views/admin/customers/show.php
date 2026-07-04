<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="mb-4">
        <a href="<?= base_url('admin/customers') ?>" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i>Back</a>
        <h3 class="fw-bold text-dark mt-1">Customer Profile</h3>
    </div>

    <div class="row g-4">
        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 bg-white text-center mb-4" style="border-radius: var(--radius-sm);">
                <div class="rounded-circle bg-primary-subtle text-primary fw-bold mx-auto d-flex align-items-center justify-content-center mb-3"
                     style="width:80px;height:80px;font-size:2rem;">
                    <?= strtoupper(substr($user['first_name'], 0, 1)) ?>
                </div>
                <h5 class="fw-bold text-dark mb-1"><?= e($user['first_name'] . ' ' . $user['last_name']) ?></h5>
                <p class="text-muted small mb-2"><?= e($user['email']) ?></p>
                <?php if ($user['is_active']): ?>
                    <span class="badge bg-success-subtle text-success">Active</span>
                <?php else: ?>
                    <span class="badge bg-danger-subtle text-danger">Suspended</span>
                <?php endif; ?>

                <hr>
                <div class="text-start small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Phone</span>
                        <span class="text-dark fw-semibold"><?= e($user['phone'] ?? '-') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Registered</span>
                        <span class="text-dark fw-semibold"><?= format_date($user['created_at']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Last Login</span>
                        <span class="text-dark fw-semibold"><?= $user['last_login_at'] ? format_date($user['last_login_at']) : 'Never' ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Verified</span>
                        <span class="text-<?= $user['is_verified'] ? 'success' : 'warning' ?> fw-semibold">
                            <?= $user['is_verified'] ? 'Yes' : 'No' ?>
                        </span>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2 justify-content-center">
                    <form action="<?= base_url('admin/customers/' . $user['id'] . '/toggle') ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-<?= $user['is_active'] ? 'warning' : 'success' ?>">
                            <?= $user['is_active'] ? 'Suspend' : 'Activate' ?>
                        </button>
                    </form>
                    <form action="<?= base_url('admin/customers/' . $user['id'] . '/delete') ?>" method="POST"
                          onsubmit="return confirm('Delete this customer permanently?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Orders -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm);">
                <h6 class="fw-bold text-dark mb-3">Recent Orders</h6>
                <?php if (empty($orders)): ?>
                    <p class="text-muted small text-center py-4">No orders placed yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 small">
                            <thead><tr class="text-muted">
                                <th>Order #</th><th>Total</th><th>Status</th><th>Date</th><th></th>
                            </tr></thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e($order['order_number']) ?></td>
                                        <td class="fw-bold"><?= currency($order['grand_total']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white small">
                                                <?= ucfirst($order['status']) ?>
                                            </span>
                                        </td>
                                        <td class="text-muted"><?= format_date($order['created_at']) ?></td>
                                        <td>
                                            <a href="<?= base_url('admin/orders/' . $order['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
