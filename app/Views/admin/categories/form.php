<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= base_url('admin/categories') ?>" class="text-decoration-none text-muted small">
                <i class="fas fa-arrow-left me-1"></i>Back to Categories
            </a>
            <h3 class="fw-bold text-dark mt-1"><?= $title ?></h3>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm);">
                <form action="<?= $category ? '/admin/categories/'.$category['id'] : '/admin/categories' ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Category Name *</label>
                        <input type="text" name="name" class="form-control"
                               value="<?= e($category['name'] ?? '') ?>" required placeholder="e.g. Office Furniture">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Optional description..."><?= e($category['description'] ?? '') ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Parent Category ID</label>
                            <input type="number" name="parent_id" class="form-control"
                                   value="<?= e($category['parent_id'] ?? '') ?>" placeholder="Leave empty for root category">
                            <small class="text-muted">Leave blank if this is a top-level category.</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small text-dark">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="<?= e($category['sort_order'] ?? 0) ?>" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small text-dark">Icon Class</label>
                            <input type="text" name="icon" class="form-control"
                                   value="<?= e($category['icon'] ?? '') ?>" placeholder="fa-briefcase">
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                   <?= ($category['is_active'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="is_active">Active (visible on store)</label>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('admin/categories') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i><?= $category ? 'Update Category' : 'Create Category' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
