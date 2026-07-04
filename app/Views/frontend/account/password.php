<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <!-- Change Password -->
        <div class="col-lg-9 col-md-8">
            <h4 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;">Change Password</h4>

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

            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                <p class="text-muted small mb-4">
                    <i class="fas fa-info-circle me-1 text-primary"></i>
                    Your password must be at least 8 characters and include a mix of letters and numbers.
                </p>

                <form action="<?= base_url('account/password') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">Current Password</label>
                        <div class="input-group">
                            <input type="password" name="current_password" id="current_password"
                                   class="form-control <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>"
                                   placeholder="Enter your current password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="current_password">
                                <i class="fas fa-eye"></i>
                            </button>
                            <?php if (isset($errors['current_password'])): ?>
                                <div class="invalid-feedback"><?= e($errors['current_password'][0]) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">New Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="new_password"
                                   class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                   placeholder="Enter new password (min. 8 characters)" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password">
                                <i class="fas fa-eye"></i>
                            </button>
                            <?php if (isset($errors['password'])): ?>
                                <div class="invalid-feedback"><?= e($errors['password'][0]) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark small">Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="confirm_password"
                                   class="form-control" placeholder="Re-enter new password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="confirm_password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= base_url('account/profile') ?>" class="btn btn-link text-muted text-decoration-none">
                            <i class="fas fa-arrow-left me-1"></i>Back to Profile
                        </a>
                        <button type="submit" class="btn btn-primary px-4" style="border-radius: 25px;">
                            <i class="fas fa-lock me-2"></i>Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function() {
        const target = document.getElementById(this.dataset.target);
        const icon = this.querySelector('i');
        if (target.type === 'password') {
            target.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            target.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
});
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
