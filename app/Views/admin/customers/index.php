<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Customers</h3>
            <p class="text-muted small mb-0">View and manage registered customers.</p>
        </div>
    </div>

    <!-- Search -->
    <div class="card border-0 shadow-sm p-3 mb-4 bg-white" style="border-radius: var(--radius-sm);">
        <form method="GET" action="<?= base_url('admin/customers') ?>" class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="Search by name or email..." value="<?= e($search) ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="fas fa-filter me-1"></i>Search</button>
            </div>
            <div class="col-md-2">
                <a href="<?= base_url('admin/customers') ?>" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm bg-white" style="border-radius: var(--radius-sm);">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">Customer</th>
                        <th>Phone</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th>Verified</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No customers found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center"
                                             style="width:36px;height:36px;flex-shrink:0;">
                                            <?= strtoupper(substr($customer['first_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark small"><?= e($customer['first_name'] . ' ' . $customer['last_name']) ?></div>
                                            <small class="text-muted"><?= e($customer['email']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted small"><?= e($customer['phone'] ?? '-') ?></td>
                                <td class="text-muted small"><?= format_date($customer['created_at']) ?></td>
                                <td>
                                    <?php if ($customer['is_active']): ?>
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger">Suspended</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($customer['is_verified']): ?>
                                        <i class="fas fa-check-circle text-success" title="Verified"></i>
                                    <?php else: ?>
                                        <i class="fas fa-times-circle text-muted" title="Not verified"></i>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="<?= base_url('admin/customers/' . $customer['id']) ?>" class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="<?= base_url('admin/customers/' . $customer['id'] . '/toggle') ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-<?= $customer['is_active'] ? 'warning' : 'success' ?>" title="Toggle Status">
                                                <i class="fas fa-<?= $customer['is_active'] ? 'ban' : 'check' ?>"></i>
                                            </button>
                                        </form>
                                        <form action="<?= base_url('admin/customers/' . $customer['id'] . '/delete') ?>" method="POST"
                                              onsubmit="return confirm('Delete this customer permanently?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    </div>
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
                        <a class="page-link" href="?page=<?= $pagination['current'] - 1 ?>&search=<?= urlencode($search) ?>">&laquo;</a>
                    </li>
                    <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                        <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $pagination['current'] + 1 ?>&search=<?= urlencode($search) ?>">&raquo;</a>
                    </li>
                </ul></nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
