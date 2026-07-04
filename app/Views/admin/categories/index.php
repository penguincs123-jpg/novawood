<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Categories</h3>
            <p class="text-muted small mb-0">Manage product categories and subcategories.</p>
        </div>
        <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Add Category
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
                        <th>Slug</th>
                        <th>Parent</th>
                        <th class="text-center">Products</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Sort</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr><td colspan="8" class="text-center py-5 text-muted">No categories found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $cat['id'] ?></td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        <?= $cat['parent_id'] ? '<span class="text-muted me-1">↳</span>' : '' ?>
                                        <?php if ($cat['icon']): ?>
                                            <i class="fas <?= e($cat['icon']) ?> me-1 text-muted"></i>
                                        <?php endif; ?>
                                        <?= e($cat['name']) ?>
                                    </div>
                                </td>
                                <td><code class="small text-muted"><?= e($cat['slug']) ?></code></td>
                                <td class="text-muted small"><?= $cat['parent_id'] ? '#'.$cat['parent_id'] : '<span class="badge bg-light text-muted border">Root</span>' ?></td>
                                <td class="text-center">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill"><?= $cat['product_count'] ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ($cat['is_active']): ?>
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-muted small"><?= $cat['sort_order'] ?></td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?= base_url('admin/categories/' . $cat['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form action="<?= base_url('admin/categories/' . $cat['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Delete this category?');">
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
