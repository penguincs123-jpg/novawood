<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Suppliers</h3>
            <p class="text-muted small mb-0">Manage woodwork and material suppliers.</p>
        </div>
        <a href="<?= base_url('admin/suppliers/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Add Supplier
        </a>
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
                        <th>Name</th>
                        <th>Company</th>
                        <th>Contact info</th>
                        <th class="text-center">Products</th>
                        <th class="text-center">Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($suppliers)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No suppliers found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($suppliers as $supplier): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $supplier['id'] ?></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= e($supplier['name']) ?></div>
                                    <small class="text-muted"><?= e($supplier['country'] ?? 'Egypt') ?></small>
                                </td>
                                <td><?= e($supplier['company'] ?: '-') ?></td>
                                <td>
                                    <div class="small"><i class="far fa-envelope me-1 text-muted"></i><?= e($supplier['email'] ?: 'No email') ?></div>
                                    <div class="small mt-1"><i class="fas fa-phone me-1 text-muted"></i><?= e($supplier['phone'] ?: 'No phone') ?></div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill"><?= $supplier['product_count'] ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ($supplier['is_active']): ?>
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?= base_url('admin/suppliers/' . $supplier['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form action="<?= base_url('admin/suppliers/' . $supplier['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this supplier? This will detach the supplier from all products.');">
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
        
        <?php if (!empty($pagination) && $pagination['last_page'] > 1): ?>
            <div class="card-footer bg-white border-0 py-3">
                <nav aria-label="Suppliers list pagination">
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
