<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Sliders</h3>
            <p class="text-muted small mb-0">Manage homepage hero sliders.</p>
        </div>
        <a href="<?= base_url('admin/sliders/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Add Slider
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
                        <th class="ps-4">ID</th>
                        <th>Title</th>
                        <th>Subtitle</th>
                        <th>Button</th>
                        <th>Image</th>
                        <th class="text-center">Sort</th>
                        <th class="text-center">Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sliders)): ?>
                        <tr><td colspan="8" class="text-center py-5 text-muted">No sliders found. <a href="<?= base_url('admin/sliders/create') ?>">Add one</a></td></tr>
                    <?php else: ?>
                        <?php foreach ($sliders as $slider): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $slider['id'] ?></td>
                                <td class="fw-semibold text-dark"><?= e($slider['title']) ?></td>
                                <td class="text-muted small"><?= e(truncate($slider['subtitle'] ?? '', 50)) ?></td>
                                <td class="small">
                                    <?php if ($slider['button_text']): ?>
                                        <a href="<?= e($slider['button_url']) ?>" target="_blank" class="text-primary"><?= e($slider['button_text']) ?></a>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($slider['image'])): ?>
                                        <img src="<?= asset($slider['image']) ?>" alt="" style="height:40px;width:70px;object-fit:cover;border-radius:4px;">
                                    <?php else: ?>
                                        <span class="text-muted small">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-muted small"><?= $slider['sort_order'] ?></td>
                                <td class="text-center">
                                    <?php if ($slider['is_active']): ?>
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?= base_url('admin/sliders/' . $slider['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form action="<?= base_url('admin/sliders/' . $slider['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Delete this slider?');">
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
