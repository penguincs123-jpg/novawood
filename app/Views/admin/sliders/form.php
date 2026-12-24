<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark"><?= e($title) ?></h3>
            <p class="text-muted small mb-0">Fill in the slider details below.</p>
        </div>
        <a href="<?= base_url('admin/sliders') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Sliders
        </a>
    </div>

    <div class="card border-0 shadow-sm p-4" style="max-width:720px;">
        <form action="<?= $slider ? base_url('admin/sliders/' . $slider['id'] . '/update') : base_url('admin/sliders') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="<?= e($slider['title'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Subtitle</label>
                <textarea name="subtitle" class="form-control" rows="2"><?= e($slider['subtitle'] ?? '') ?></textarea>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Button Text</label>
                    <input type="text" name="button_text" class="form-control" value="<?= e($slider['button_text'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Button URL</label>
                    <input type="text" name="button_url" class="form-control" value="<?= e($slider['button_url'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Image</label>
                <?php if (!empty($slider['image'])): ?>
                    <div class="mb-2"><img src="<?= asset($slider['image']) ?>" style="height:80px;border-radius:6px;"></div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
                <div class="form-text">Recommended: 1920×700px (JPG/PNG/WebP)</div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= $slider['sort_order'] ?? 0 ?>" min="0">
                </div>
                <?php if ($slider): ?>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= ($slider['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="isActive">Active</label>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-1"></i><?= $slider ? 'Update Slider' : 'Create Slider' ?>
            </button>
        </form>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
