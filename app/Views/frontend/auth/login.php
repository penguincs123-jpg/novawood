<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-sm-10" data-aos="fade-up">
                <!-- Auth Card -->
                <div class="luxury-card border-0 shadow-lg p-4 p-md-5 bg-white" style="border-radius: var(--radius-md);">
                    
                    <div class="text-center mb-4">
                        <img class="mb-3" src="<?= asset('images/brand/mark.svg') ?>" alt="" width="67" height="48">
                        <h1 class="h3 fw-bold text-primary" style="font-family: 'Outfit', sans-serif;"><?= locale() === 'ar' ? 'مرحباً بعودتك' : 'Welcome Back' ?></h1>
                        <p class="text-muted"><?= locale() === 'ar' ? 'سجل دخولك لمتابعة تجربة التسوق الفاخرة الخاصة بك' : 'Sign in to continue your premium shopping experience' ?></p>
                    </div>
 
                    <!-- Login Form -->
                    <form action="<?= base_url('login') ?>" method="POST" id="login-form">
                        <?= csrf_field() ?>
 
                        <!-- Email Input -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold"><?= locale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' ?></label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="far fa-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control border-start-0" placeholder="name@example.com" value="<?= isset($_SESSION['_flash']['old']['email']) ? e($_SESSION['_flash']['old']['email']) : '' ?>" required>
                            </div>
                            <?php if (isset($_SESSION['_flash']['errors']['email'])): ?>
                                <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['email'][0] ?></small>
                            <?php endif; ?>
                        </div>
 
                        <!-- Password Input -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <label for="password" class="form-label fw-bold mb-0"><?= locale() === 'ar' ? 'كلمة المرور' : 'Password' ?></label>
                                <a href="<?= base_url('forgot-password') ?>" class="text-secondary text-decoration-none small"><?= locale() === 'ar' ? 'نسيت كلمة المرور؟' : 'Forgot Password?' ?></a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control border-start-0" placeholder="••••••••" required>
                            </div>
                            <?php if (isset($_SESSION['_flash']['errors']['password'])): ?>
                                <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['password'][0] ?></small>
                            <?php endif; ?>
                        </div>
 
                        <!-- Remember Me -->
                        <div class="mb-4 form-check d-flex align-items-center justify-content-between">
                            <div>
                                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                <label for="remember" class="form-check-label text-muted small"><?= locale() === 'ar' ? 'تذكرني على هذا الجهاز' : 'Remember Me' ?></label>
                            </div>
                        </div>
 
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-3 mb-3 fw-bold" style="border-radius: var(--radius-sm);">
                            <?= locale() === 'ar' ? 'تسجيل الدخول' : 'Sign In' ?>
                        </button>
 
                        <div class="text-center mt-3">
                            <p class="text-muted small"><?= locale() === 'ar' ? 'ليس لديك حساب؟' : "Don't have an account?" ?> <a href="<?= base_url('register') ?>" class="text-secondary fw-bold text-decoration-none"><?= locale() === 'ar' ? 'أنشئ حساباً جديداً' : 'Create Account' ?></a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
