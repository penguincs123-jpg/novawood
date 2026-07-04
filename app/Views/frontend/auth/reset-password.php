<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-sm-10" data-aos="fade-up">
                <!-- Auth Card -->
                <div class="luxury-card border-0 shadow-lg p-4 p-md-5 bg-white" style="border-radius: var(--radius-md);">
                    
                    <div class="text-center mb-4">
                        <i class="fas fa-unlock-alt text-success fs-1 mb-2"></i>
                        <h3 class="fw-bold text-primary" style="font-family: 'Outfit', sans-serif;">Choose New Password</h3>
                        <p class="text-muted">Enter a new secure password for your Nova Wood account.</p>
                    </div>

                    <!-- Reset Password Form -->
                    <form action="<?= base_url('reset-password') ?>" method="POST" id="reset-password-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="token" value="<?= e($token) ?>">

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">New Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                            <?php if (isset($_SESSION['_flash']['errors']['password'])): ?>
                                <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['password'][0] ?></small>
                            <?php endif; ?>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-bold">Confirm New Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="••••••••" required>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-3 mb-3 fw-bold" style="border-radius: var(--radius-sm);">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
