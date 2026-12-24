<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5" style="min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <div class="luxury-card border-0 shadow-sm p-4 p-md-5 bg-white" style="border-radius: var(--radius-md);">
                    <h1 class="fw-bold mb-1" style="font-family: 'Outfit', sans-serif;">Privacy Policy</h1>
                    <p class="text-muted mb-4 small">Last updated: <?= date('F Y') ?></p>

                    <p>At <strong>Nova Wood</strong>, your privacy is of the utmost importance. This policy outlines how we collect, use, and protect your personal information when you interact with our website and services.</p>

                    <h5 class="fw-bold mt-4">1. Information We Collect</h5>
                    <p>We collect the following types of information:</p>
                    <ul>
                        <li><strong>Personal Information</strong>: Name, email address, phone number, and delivery address provided during registration or checkout.</li>
                        <li><strong>Usage Data</strong>: Pages visited, products viewed, and interactions with our website.</li>
                        <li><strong>Cookies</strong>: Session cookies and preference cookies to improve your browsing experience.</li>
                    </ul>

                    <h5 class="fw-bold mt-4">2. How We Use Your Information</h5>
                    <ul>
                        <li>To process and fulfill your orders.</li>
                        <li>To send order confirmations, shipping updates, and customer service communications.</li>
                        <li>To send promotional newsletters (only if you have subscribed).</li>
                        <li>To improve our website and services.</li>
                    </ul>

                    <h5 class="fw-bold mt-4">3. Data Security</h5>
                    <p>We implement appropriate technical and organizational measures to protect your personal data against unauthorized access, alteration, disclosure, or destruction. Your password is stored using strong bcrypt encryption.</p>

                    <h5 class="fw-bold mt-4">4. Sharing of Information</h5>
                    <p>We do not sell, trade, or transfer your personal information to third parties without your consent, except as necessary to fulfill your order (e.g., delivery partners) or as required by law.</p>

                    <h5 class="fw-bold mt-4">5. Cookies</h5>
                    <p>Our website uses cookies to enhance your experience. You may disable cookies in your browser settings; however, some features may not function correctly without them.</p>

                    <h5 class="fw-bold mt-4">6. Your Rights</h5>
                    <p>You have the right to access, correct, or delete your personal data. To exercise these rights, please <a href="<?= base_url('contact') ?>" class="text-secondary fw-bold">contact us</a>.</p>

                    <h5 class="fw-bold mt-4">7. Contact</h5>
                    <p>If you have any questions about this Privacy Policy, please contact us at <strong><?= \App\Services\AgentService::EMAIL ?></strong> or through our <a href="<?= base_url('contact') ?>" class="text-secondary fw-bold">contact page</a>.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
