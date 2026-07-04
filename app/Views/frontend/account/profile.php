<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <!-- Profile Settings -->
        <div class="col-lg-9 col-md-8">
            <h4 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;">Profile Settings</h4>

            <?php if ($session->hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= e($session->getFlash('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($session->hasFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= e($session->getFlash('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                <form action="<?= base_url('account/profile') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">First Name</label>
                            <input type="text" name="first_name" class="form-control <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($user['first_name'] ?? '') ?>" required>
                            <?php if (isset($errors['first_name'])): ?>
                                <div class="invalid-feedback"><?= e($errors['first_name'][0]) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Last Name</label>
                            <input type="text" name="last_name" class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($user['last_name'] ?? '') ?>" required>
                            <?php if (isset($errors['last_name'])): ?>
                                <div class="invalid-feedback"><?= e($errors['last_name'][0]) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Email Address</label>
                            <input type="email" class="form-control bg-light" value="<?= e($user['email'] ?? '') ?>" disabled>
                            <small class="text-muted">Email cannot be changed.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Phone Number</label>
                            <input type="text" name="phone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($user['phone'] ?? '') ?>" required>
                            <?php if (isset($errors['phone'])): ?>
                                <div class="invalid-feedback"><?= e($errors['phone'][0]) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">
                                <i class="fas fa-user-shield me-1"></i>
                                Member since <?= format_date($user['created_at'] ?? '') ?>
                            </small>
                        </div>
                        <button type="submit" class="btn btn-primary px-4" style="border-radius: 25px;">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Change Password Quick Link -->
            <div class="card border-0 shadow-sm p-4 bg-white mt-4" style="border-radius: var(--radius-md);">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Password & Security</h6>
                        <p class="text-muted small mb-0">Change your account password for better security.</p>
                    </div>
                    <a href="<?= base_url('account/password') ?>" class="btn btn-outline-secondary px-4" style="border-radius: 25px;">
                        <i class="fas fa-key me-2"></i>Change Password
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
