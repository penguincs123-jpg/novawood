<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">System Activity Logs</h3>
            <p class="text-muted small mb-0">Track and audit administrative modifications and logins.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm bg-white" style="border-radius: var(--radius-sm);">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">ID</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Component</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th class="text-end pe-4">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No activity logs found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $log['id'] ?></td>
                                <td>
                                    <?php if ($log['user_id']): ?>
                                        <div class="fw-semibold text-dark"><?= e($log['first_name'] . ' ' . $log['last_name']) ?></div>
                                        <small class="text-muted"><?= e($log['email']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted small">System / Guest</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                        $badgeClass = match($log['action']) {
                                            'admin_login' => 'bg-success-subtle text-success',
                                            'admin_logout' => 'bg-secondary-subtle text-secondary',
                                            'product_create' => 'bg-primary-subtle text-primary',
                                            'product_update' => 'bg-info-subtle text-info',
                                            'product_delete' => 'bg-danger-subtle text-danger',
                                            default => 'bg-light text-dark'
                                        };
                                    ?>
                                    <span class="badge <?= $badgeClass ?> small"><?= e(strtoupper(str_replace('_', ' ', $log['action']))) ?></span>
                                </td>
                                <td>
                                    <code class="small text-muted"><?= e($log['model'] ?: '-') ?></code>
                                    <?php if ($log['model_id']): ?>
                                        <span class="badge bg-light text-muted border small">#<?= $log['model_id'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="small" style="max-width: 250px; white-space: normal;"><?= e($log['description'] ?: '-') ?></td>
                                <td class="small text-muted"><?= e($log['ip_address'] ?: '-') ?></td>
                                <td class="text-end pe-4 text-muted small"><?= format_date($log['created_at'], 'M j, Y H:i:s') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (!empty($pagination) && $pagination['last_page'] > 1): ?>
            <div class="card-footer bg-white border-0 py-3">
                <nav aria-label="Activity logs pagination">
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
