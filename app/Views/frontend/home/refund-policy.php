<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5" style="min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <div class="luxury-card border-0 shadow-sm p-4 p-md-5 bg-white" style="border-radius: var(--radius-md);">
                    <h1 class="fw-bold mb-1" style="font-family: 'Outfit', sans-serif;">Returns &amp; Refunds Policy</h1>
                    <p class="text-muted mb-4 small">Last updated: <?= date('F Y') ?></p>

                    <p>At <strong>Nova Wood</strong>, we are committed to your satisfaction. If you are not fully satisfied with your purchase, please review our returns and refunds policy below.</p>

                    <h5 class="fw-bold mt-4">1. Eligibility for Returns</h5>
                    <p>Items are eligible for return within <strong>7 days</strong> of delivery if:</p>
                    <ul>
                        <li>The item is unused and in its original packaging.</li>
                        <li>The item is defective or damaged upon arrival.</li>
                        <li>The wrong item was delivered.</li>
                    </ul>
                    <p>Custom-made and bespoke furniture orders are <strong>non-refundable</strong> unless the product is defective.</p>

                    <h5 class="fw-bold mt-4">2. How to Initiate a Return</h5>
                    <ol>
                        <li>Contact our support team via the <a href="<?= base_url('contact') ?>" class="text-secondary fw-bold">contact page</a> or WhatsApp within 7 days of receiving your order.</li>
                        <li>Provide your order number, a description of the issue, and clear photos of the item.</li>
                        <li>Our team will review your request and respond within 2 business days.</li>
                        <li>If approved, we will arrange for a pickup or guide you on how to return the item.</li>
                    </ol>

                    <h5 class="fw-bold mt-4">3. Refunds</h5>
                    <p>Once the returned item is received and inspected:</p>
                    <ul>
                        <li>If the return is approved, a refund will be processed to your original payment method within <strong>5–10 business days</strong>.</li>
                        <li>Shipping fees are non-refundable unless the return is due to our error.</li>
                    </ul>

                    <h5 class="fw-bold mt-4">4. Exchanges</h5>
                    <p>We offer exchanges for defective or damaged items. If you wish to exchange your item for a different product, please contact our support team.</p>

                    <h5 class="fw-bold mt-4">5. Contact Us</h5>
                    <p>For any return or refund inquiries, please reach us through our <a href="<?= base_url('contact') ?>" class="text-secondary fw-bold">contact page</a> or WhatsApp at <strong dir="ltr"><?= \App\Services\AgentService::phone() ?></strong>.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
