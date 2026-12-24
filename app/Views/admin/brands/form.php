<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark"><?= e($title) ?></h3>
        </div>
        <a href="<?= base_url('admin/brands') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
    <div class="card border-0 shadow-sm p-4" style="max-width:600px;">
        <form action="<?= $brand ? base_url('admin/brands/' . $brand['id'] . '/update') : base_url('admin/brands') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Brand Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="<?= e($brand['name'] ?? '') ?>" required>
            </div>
            <?php if ($brand): ?>
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= ($brand['is_active'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="isActive">Active</label>
                </div>
            </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i><?= $brand ? 'Update' : 'Create' ?> Brand</button>
        </form>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
