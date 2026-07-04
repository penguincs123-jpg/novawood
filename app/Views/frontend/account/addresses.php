<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <!-- Address Book -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-primary mb-0" style="font-family: 'Outfit', sans-serif;">Address Book</h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAddressModal" style="border-radius: 25px;">
                    <i class="fas fa-plus me-2"></i>Add New Address
                </button>
            </div>

            <?php if ($session->hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i><?= e($session->getFlash('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($session->hasFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i><?= e($session->getFlash('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (empty($addresses)): ?>
                <div class="card border-0 shadow-sm p-5 bg-white text-center" style="border-radius: var(--radius-md);">
                    <i class="fas fa-map-marker-alt text-muted fs-1 mb-3" style="opacity: 0.3;"></i>
                    <h6 class="text-muted fw-semibold">No Addresses Saved</h6>
                    <p class="text-muted small mb-4">Add a shipping address to speed up checkout.</p>
                    <button class="btn btn-primary mx-auto px-4" data-bs-toggle="modal" data-bs-target="#addAddressModal" style="border-radius: 25px; width: fit-content;">
                        <i class="fas fa-plus me-2"></i>Add Address
                    </button>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($addresses as $address): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm p-4 bg-white h-100 position-relative" style="border-radius: var(--radius-md); <?= $address['is_default'] ? 'border: 2px solid var(--primary) !important;' : '' ?>">
                                <?php if ($address['is_default']): ?>
                                    <span class="badge bg-primary position-absolute top-0 end-0 m-3">
                                        <i class="fas fa-star me-1"></i>Default
                                    </span>
                                <?php endif; ?>

                                <h6 class="fw-bold text-dark mb-1"><?= e($address['full_name']) ?></h6>
                                <p class="text-muted small mb-1">
                                    <i class="fas fa-phone me-1"></i><?= e($address['phone']) ?>
                                </p>
                                <p class="text-muted small mb-3">
                                    <?= e($address['address_line1']) ?>
                                    <?php if ($address['address_line2']): ?>
                                        , <?= e($address['address_line2']) ?>
                                    <?php endif; ?><br>
                                    <?= e($address['city']) ?>
                                    <?php if ($address['state']): ?>, <?= e($address['state']) ?><?php endif; ?><br>
                                    <?= e($address['country']) ?>
                                </p>

                                <form action="<?= base_url('account/addresses/' . $address['id'] . '/delete') ?>" method="POST"
                                      onsubmit="return confirm('Delete this address?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 20px;">
                                        <i class="fas fa-trash-alt me-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Address Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: var(--radius-md);">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="addAddressModalLabel">
                    <i class="fas fa-map-marker-alt me-2 text-primary"></i>Add New Address
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('account/addresses') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" required placeholder="John Doe">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Phone *</label>
                            <input type="text" name="phone" class="form-control" required placeholder="+20 100 000 0000">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small text-dark">Address Line 1 *</label>
                            <input type="text" name="address_line1" class="form-control" required placeholder="Street, Building, Floor">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small text-dark">Address Line 2 <span class="text-muted">(optional)</span></label>
                            <input type="text" name="address_line2" class="form-control" placeholder="Apartment, Suite, etc.">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">City *</label>
                            <input type="text" name="city" class="form-control" required placeholder="Cairo">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">State / Governorate</label>
                            <input type="text" name="state" class="form-control" placeholder="Cairo Governorate">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Country</label>
                            <input type="text" name="country" class="form-control" value="Egypt">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" id="is_default" value="1">
                                <label class="form-check-label small text-dark" for="is_default">
                                    Set as default shipping address
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4" style="border-radius: 25px;">
                        <i class="fas fa-save me-2"></i>Save Address
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
