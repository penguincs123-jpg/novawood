<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Newsletter Subscribers</h3>
            <p class="text-muted small mb-0">View and manage email subscriptions for updates and campaigns.</p>
        </div>
        <?php if (!empty($subscribers)): ?>
            <a href="<?= base_url('admin/newsletter/export') ?>" class="btn btn-outline-success">
                <i class="fas fa-file-csv me-1"></i>Export to CSV
            </a>
        <?php endif; ?>
    </div>

    <?php if ($session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= e($session->getFlash('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm bg-white" style="border-radius: var(--radius-sm);">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">ID</th>
                        <th>Email</th>
                        <th>Name</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Subscribed At</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($subscribers)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No subscribers found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($subscribers as $sub): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $sub['id'] ?></td>
                                <td class="fw-semibold text-dark"><?= e($sub['email']) ?></td>
                                <td><?= e($sub['name'] ?: '-') ?></td>
                                <td class="text-center">
                                    <?php if ($sub['is_confirmed']): ?>
                                        <span class="badge bg-success-subtle text-success">Confirmed</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning">Unconfirmed</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-muted small"><?= format_date($sub['subscribed_at'], 'M j, Y H:i') ?></td>
                                <td class="text-end pe-4">
                                    <form action="<?= base_url('admin/newsletter/' . $sub['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Remove this email from the newsletter list?');" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt me-1"></i>Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (!empty($pagination) && $pagination['last_page'] > 1): ?>
            <div class="card-footer bg-white border-0 py-3">
                <nav aria-label="Newsletter list pagination">
                    <ul class="pagination pagination-sm justify-content-center mb-0">
                        <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current'] - 1 ?>">Previous</a>
                        </li>
                        <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                            <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current'] + 1 ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
