<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-sm-10" data-aos="fade-up">
                <!-- Auth Card -->
                <div class="luxury-card border-0 shadow-lg p-4 p-md-5 bg-white" style="border-radius: var(--radius-md);">
                    
                    <div class="text-center mb-4">
                        <i class="fas fa-key text-success fs-1 mb-2"></i>
                        <h3 class="fw-bold text-primary" style="font-family: 'Outfit', sans-serif;">Reset Password</h3>
                        <p class="text-muted">Enter your registered email address and we'll send you a link to reset your password.</p>
                    </div>

                    <!-- Forgot Password Form -->
                    <form action="<?= base_url('forgot-password') ?>" method="POST" id="forgot-password-form">
                        <?= csrf_field() ?>

                        <!-- Email Input -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="far fa-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control border-start-0" placeholder="name@example.com" required>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-3 mb-3 fw-bold" style="border-radius: var(--radius-sm);">
                            Send Reset Link
                        </button>

                        <div class="text-center mt-3">
                            <p class="text-muted small"><a href="<?= base_url('login') ?>" class="text-secondary fw-bold text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Back to Login</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
