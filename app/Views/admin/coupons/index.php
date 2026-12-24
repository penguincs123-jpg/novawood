<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Coupons</h3>
            <p class="text-muted small mb-0">Manage discount coupons and promo codes.</p>
        </div>
        <a href="<?= base_url('admin/coupons/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Add Coupon
        </a>
    </div>

    <?php if ($session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= e($session->getFlash('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm bg-white">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">Code</th>
                        <th class="text-center">Type</th>
                        <th class="text-center">Value</th>
                        <th class="text-center">Used / Limit</th>
                        <th class="text-center">Expires</th>
                        <th class="text-center">Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($coupons)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No coupons found. <a href="<?= base_url('admin/coupons/create') ?>">Create one</a></td></tr>
                    <?php else: ?>
                        <?php foreach ($coupons as $coupon): ?>
                            <tr>
                                <td class="ps-4">
                                    <code class="fw-bold text-dark fs-6"><?= e($coupon['code']) ?></code>
                                </td>
                                <td class="text-center">
                                    <?php if ($coupon['type'] === 'percentage'): ?>
                                        <span class="badge bg-primary-subtle text-primary">Percentage</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning">Fixed</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center fw-semibold">
                                    <?= $coupon['type'] === 'percentage' ? $coupon['value'] . '%' : 'EGP ' . number_format($coupon['value'], 2) ?>
                                </td>
                                <td class="text-center text-muted small">
                                    <?= $coupon['used_count'] ?? 0 ?> / <?= $coupon['usage_limit'] ?? '∞' ?>
                                </td>
                                <td class="text-center text-muted small">
                                    <?= $coupon['expires_at'] ? date('M j, Y', strtotime($coupon['expires_at'])) : '<span class="text-success">No expiry</span>' ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($coupon['is_active']): ?>
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?= base_url('admin/coupons/' . $coupon['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form action="<?= base_url('admin/coupons/' . $coupon['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Delete coupon ' + '<?= e($coupon['code']) ?>' + '?');">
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
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
