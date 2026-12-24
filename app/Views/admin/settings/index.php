<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Store Settings</h3>
            <p class="text-muted small mb-0">Configure your store name, contact info, and preferences.</p>
        </div>
    </div>

    <?php if ($session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= e($session->getFlash('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/settings') ?>" method="POST">
        <?= csrf_field() ?>

        <div class="row g-4">
            <!-- Store Info -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                    <h6 class="fw-bold text-dark mb-4 border-bottom pb-2">Store Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Store Name *</label>
                            <input type="text" name="store_name" class="form-control" value="<?= e($settings['store_name'] ?? 'Nova Wood') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Store Email *</label>
                            <input type="email" name="store_email" class="form-control" value="<?= e($settings['store_email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Store Phone</label>
                            <input type="text" name="store_phone" class="form-control" value="<?= e($settings['store_phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Currency Symbol</label>
                            <input type="text" name="currency_symbol" class="form-control" value="<?= e($settings['currency_symbol'] ?? 'EGP') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Store Address</label>
                            <textarea name="store_address" class="form-control" rows="2"><?= e($settings['store_address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Store Description</label>
                            <textarea name="store_description" class="form-control" rows="3" placeholder="Brief description of your store..."><?= e($settings['store_description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Shipping Settings -->
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                    <h6 class="fw-bold text-dark mb-4 border-bottom pb-2">Shipping & Orders</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Default Shipping Cost (EGP)</label>
                            <input type="number" name="shipping_cost" class="form-control" value="<?= e($settings['shipping_cost'] ?? '50') ?>" step="0.01" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Free Shipping Threshold (EGP)</label>
                            <input type="number" name="free_shipping_threshold" class="form-control" value="<?= e($settings['free_shipping_threshold'] ?? '500') ?>" step="0.01" min="0">
                            <small class="text-muted">Set to 0 to disable free shipping.</small>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm);">
                    <h6 class="fw-bold text-dark mb-4 border-bottom pb-2">Social Media Links</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small"><i class="fab fa-facebook text-primary me-1"></i>Facebook</label>
                            <input type="url" name="social_facebook" class="form-control" value="<?= e($settings['social_facebook'] ?? '') ?>" placeholder="https://facebook.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small"><i class="fab fa-instagram text-danger me-1"></i>Instagram</label>
                            <input type="url" name="social_instagram" class="form-control" value="<?= e($settings['social_instagram'] ?? '') ?>" placeholder="https://instagram.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small"><i class="fab fa-whatsapp text-success me-1"></i>WhatsApp Number</label>
                            <input type="text" name="social_whatsapp" class="form-control" value="<?= e($settings['social_whatsapp'] ?? '') ?>" placeholder="201xxxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small"><i class="fab fa-tiktok me-1"></i>TikTok</label>
                            <input type="url" name="social_tiktok" class="form-control" value="<?= e($settings['social_tiktok'] ?? '') ?>" placeholder="https://tiktok.com/@...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Side Card -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                    <h6 class="fw-bold text-dark mb-3">Maintenance Mode</h6>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenanceMode" value="1" <?= !empty($settings['maintenance_mode']) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="maintenanceMode">Enable Maintenance Mode</label>
                    </div>
                    <small class="text-muted d-block mt-2">When enabled, the storefront will show a maintenance notice to visitors.</small>
                </div>

                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm);">
                    <h6 class="fw-bold text-dark mb-3">Payment Methods</h6>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="pay_cash" id="payCash" value="1" <?= !isset($settings['pay_cash']) || $settings['pay_cash'] ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="payCash">Cash on Delivery</label>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="pay_vodafone" id="payVodafone" value="1" <?= !empty($settings['pay_vodafone']) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="payVodafone">Vodafone Cash</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="pay_instapay" id="payInstapay" value="1" <?= !empty($settings['pay_instapay']) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="payInstapay">InstaPay</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-5 py-2">
                <i class="fas fa-save me-2"></i>Save Settings
            </button>
        </div>
    </form>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>