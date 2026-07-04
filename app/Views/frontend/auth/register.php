<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-9 col-sm-11" data-aos="fade-up">
                <!-- Auth Card -->
                <div class="luxury-card border-0 shadow-lg p-4 p-md-5 bg-white" style="border-radius: var(--radius-md);">
                    
                    <div class="text-center mb-4">
                        <i class="fas fa-user-plus text-success fs-1 mb-2"></i>
                        <h3 class="fw-bold text-primary" style="font-family: 'Outfit', sans-serif;">Create Your Account</h3>
                        <p class="text-muted">Join Nova Wood for exclusive access to custom designs, tracking, and promotions</p>
                    </div>

                    <!-- Register Form -->
                    <form action="<?= base_url('register') ?>" method="POST" id="register-form">
                        <?= csrf_field() ?>

                        <div class="row">
                            <!-- First Name -->
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label fw-bold">First Name</label>
                                <input type="text" name="first_name" id="first_name" class="form-control" placeholder="John" value="<?= isset($_SESSION['_flash']['old']['first_name']) ? e($_SESSION['_flash']['old']['first_name']) : '' ?>" required>
                                <?php if (isset($_SESSION['_flash']['errors']['first_name'])): ?>
                                    <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['first_name'][0] ?></small>
                                <?php endif; ?>
                            </div>

                            <!-- Last Name -->
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label fw-bold">Last Name</label>
                                <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Doe" value="<?= isset($_SESSION['_flash']['old']['last_name']) ? e($_SESSION['_flash']['old']['last_name']) : '' ?>" required>
                                <?php if (isset($_SESSION['_flash']['errors']['last_name'])): ?>
                                    <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['last_name'][0] ?></small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Email Input -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="far fa-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control border-start-0" placeholder="john.doe@example.com" value="<?= isset($_SESSION['_flash']['old']['email']) ? e($_SESSION['_flash']['old']['email']) : '' ?>" required>
                            </div>
                            <?php if (isset($_SESSION['_flash']['errors']['email'])): ?>
                                <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['email'][0] ?></small>
                            <?php endif; ?>
                        </div>

                        <!-- Phone Number -->
                        <div class="mb-3">
                            <label for="phone" class="form-label fw-bold">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fas fa-phone-alt"></i></span>
                                <input type="text" name="phone" id="phone" class="form-control border-start-0" placeholder="+201000000000" value="<?= isset($_SESSION['_flash']['old']['phone']) ? e($_SESSION['_flash']['old']['phone']) : '' ?>" required>
                            </div>
                            <?php if (isset($_SESSION['_flash']['errors']['phone'])): ?>
                                <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['phone'][0] ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="row">
                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                                <?php if (isset($_SESSION['_flash']['errors']['password'])): ?>
                                    <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['password'][0] ?></small>
                                <?php endif; ?>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6 mb-4">
                                <label for="password_confirmation" class="form-label fw-bold">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mb-4 form-check">
                            <input type="checkbox" name="terms" id="terms" class="form-check-input" required>
                            <label for="terms" class="form-check-label text-muted small">I agree to the <a href="<?= base_url('terms') ?>" class="text-secondary text-decoration-none fw-bold">Terms of Service</a> & <a href="<?= base_url('privacy') ?>" class="text-secondary text-decoration-none fw-bold">Privacy Policy</a></label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-3 mb-3 fw-bold" style="border-radius: var(--radius-sm);">
                            Register Account
                        </button>

                        <div class="text-center mt-3">
                            <p class="text-muted small">Already have an account? <a href="<?= base_url('login') ?>" class="text-secondary fw-bold text-decoration-none">Sign In</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
