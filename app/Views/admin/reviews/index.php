<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Reviews</h3>
            <p class="text-muted small mb-0">Manage customer product reviews and ratings.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2">
                <?= count(array_filter($reviews ?? [], fn($r) => !$r['is_approved'])) ?> Pending
            </span>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                <?= count(array_filter($reviews ?? [], fn($r) => $r['is_approved'])) ?> Approved
            </span>
        </div>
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
                        <th class="ps-4">Customer</th>
                        <th>Product</th>
                        <th class="text-center">Rating</th>
                        <th>Comment</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reviews)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No reviews yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <tr class="<?= !$review['is_approved'] ? 'table-warning' : '' ?>">
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark small"><?= e($review['first_name'] . ' ' . $review['last_name']) ?></div>
                                </td>
                                <td class="small">
                                    <a href="<?= base_url('products/' . ($review['product_slug'] ?? '#')) ?>" target="_blank" class="text-dark text-decoration-none">
                                        <?= e(truncate($review['product_name'], 35)) ?>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <div class="text-warning">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?= $i > $review['rating'] ? '-half-alt text-muted' : '' ?>" style="font-size:0.75rem;<?= $i > $review['rating'] ? 'opacity:0.3' : '' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <small class="text-muted"><?= $review['rating'] ?>/5</small>
                                </td>
                                <td class="small text-muted"><?= e(truncate($review['comment'] ?? '', 60)) ?></td>
                                <td class="text-center text-muted small"><?= date('M j, Y', strtotime($review['created_at'])) ?></td>
                                <td class="text-center">
                                    <?php if ($review['is_approved']): ?>
                                        <span class="badge bg-success-subtle text-success">Approved</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <?php if (!$review['is_approved']): ?>
                                            <form action="<?= base_url('admin/reviews/' . $review['id'] . '/approve') ?>" method="POST">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <form action="<?= base_url('admin/reviews/' . $review['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Delete this review?');">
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
