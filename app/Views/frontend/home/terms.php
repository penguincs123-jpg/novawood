<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5" style="min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <div class="luxury-card border-0 shadow-sm p-4 p-md-5 bg-white" style="border-radius: var(--radius-md);">
                    <h1 class="fw-bold mb-1" style="font-family: 'Outfit', sans-serif;">Terms &amp; Conditions</h1>
                    <p class="text-muted mb-4 small">Last updated: <?= date('F Y') ?></p>

                    <p>Welcome to <strong>Nova Wood</strong>. By accessing or using our website and services, you agree to be bound by the following terms and conditions. Please read them carefully before making a purchase or using our platform.</p>

                    <h5 class="fw-bold mt-4">1. Acceptance of Terms</h5>
                    <p>By using Nova Wood's website, you accept these Terms & Conditions in full. If you disagree with any part of these terms, please do not use our website.</p>

                    <h5 class="fw-bold mt-4">2. Products & Pricing</h5>
                    <p>All prices listed on our website are in Egyptian Pounds (EGP) and are subject to change without prior notice. We reserve the right to modify product descriptions, images, and specifications at any time.</p>

                    <h5 class="fw-bold mt-4">3. Orders & Payments</h5>
                    <p>Orders are confirmed only after successful payment processing. Nova Wood reserves the right to cancel any order due to pricing errors, product unavailability, or suspected fraud.</p>

                    <h5 class="fw-bold mt-4">4. Delivery & Shipping</h5>
                    <p>Delivery timelines are estimates and may vary depending on location and product availability. A shipping fee of EGP 50 applies to orders below EGP 500. Orders above EGP 500 qualify for free delivery.</p>

                    <h5 class="fw-bold mt-4">5. Returns & Refunds</h5>
                    <p>Please refer to our <a href="<?= base_url('refund-policy') ?>" class="text-secondary fw-bold">Returns & Refunds Policy</a> for complete information on eligible returns and the refund process.</p>

                    <h5 class="fw-bold mt-4">6. Intellectual Property</h5>
                    <p>All content on this website, including text, images, designs, and logos, is the intellectual property of Nova Wood. Reproduction or distribution without written consent is strictly prohibited.</p>

                    <h5 class="fw-bold mt-4">7. Limitation of Liability</h5>
                    <p>Nova Wood shall not be liable for any indirect, incidental, or consequential damages arising from the use or inability to use our products or services.</p>

                    <h5 class="fw-bold mt-4">8. Contact</h5>
                    <p>For any questions regarding these terms, please <a href="<?= base_url('contact') ?>" class="text-secondary fw-bold">contact us</a>.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
