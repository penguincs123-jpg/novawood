<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark"><?= e($title) ?></h3>
            <p class="text-muted small mb-0">Fill in the coupon details below.</p>
        </div>
        <a href="<?= base_url('admin/coupons') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Coupons
        </a>
    </div>

    <div class="card border-0 shadow-sm p-4" style="max-width:680px;">
        <form action="<?= $coupon ? base_url('admin/coupons/' . $coupon['id'] . '/update') : base_url('admin/coupons') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Coupon Code <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control text-uppercase fw-bold" value="<?= e($coupon['code'] ?? '') ?>" placeholder="e.g. SAVE20" required style="letter-spacing:0.1em;">
                <div class="form-text">Will be auto-uppercased.</div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Discount Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-select" required>
                        <option value="percentage" <?= ($coupon['type'] ?? '') === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                        <option value="fixed" <?= ($coupon['type'] ?? '') === 'fixed' ? 'selected' : '' ?>>Fixed Amount (EGP)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Value <span class="text-danger">*</span></label>
                    <input type="number" name="value" class="form-control" value="<?= $coupon['value'] ?? '' ?>" placeholder="e.g. 20" step="0.01" min="0" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Usage Limit</label>
                    <input type="number" name="usage_limit" class="form-control" value="<?= $coupon['usage_limit'] ?? '' ?>" placeholder="Leave blank for unlimited" min="1">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Starts At</label>
                    <input type="datetime-local" name="starts_at" class="form-control" value="<?= $coupon['starts_at'] ? date('Y-m-d\TH:i', strtotime($coupon['starts_at'])) : '' ?>">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Expires At</label>
                <input type="datetime-local" name="expires_at" class="form-control" value="<?= !empty($coupon['expires_at']) ? date('Y-m-d\TH:i', strtotime($coupon['expires_at'])) : '' ?>">
                <div class="form-text">Leave blank for no expiry.</div>
            </div>

            <?php if ($coupon): ?>
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= ($coupon['is_active'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold" for="isActive">Active</label>
                </div>
            </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-1"></i><?= $coupon ? 'Update Coupon' : 'Create Coupon' ?>
            </button>
        </form>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
