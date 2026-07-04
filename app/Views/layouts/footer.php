</main>

<!-- ============================================================
     Premium Footer
     ============================================================ -->
<footer class="nw-footer mt-0">
    <div class="container">
        <div class="row g-4 g-lg-5">

            <!-- Brand -->
            <div class="col-lg-4 col-md-6">
                <div class="nw-footer-logo">
                    <img src="<?= asset('images/nova-wood-logo.png') ?>"
                         alt="Nova Wood"
                         onerror="this.outerHTML='<span class=\'d-block fw-bold text-white fs-4 mb-3\' style=\'letter-spacing:0.08em;\'>NOVA WOOD</span>';">
                </div>
                <p class="mb-4" style="line-height:1.8;">
                    Premium Egyptian furniture crafted with natural wood, modern manufacturing, and timeless design. Built to last for years.
                </p>
                <div class="d-flex gap-2">
                    <a href="https://www.facebook.com/profile.php?id=61590947944087" class="nw-social-btn" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com/novawood" class="nw-social-btn" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://pinterest.com" class="nw-social-btn" target="_blank" rel="noopener" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="nw-footer-heading">Quick Links</h6>
                <ul class="list-unstyled nw-footer-links">
                    <li><a href="<?= base_url('products') ?>">Shop All</a></li>
                    <li><a href="<?= base_url('about') ?>">About Us</a></li>
                    <li><a href="<?= base_url('#projects') ?>">Projects</a></li>
                    <li><a href="<?= base_url('contact') ?>">Contact</a></li>
                    <li><a href="<?= base_url('terms') ?>">Terms</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="col-lg-2 col-md-6">
                <h6 class="nw-footer-heading">Categories</h6>
                <ul class="list-unstyled nw-footer-links">
                    <li><a href="<?= base_url('category/office-furniture') ?>">Office Desks</a></li>
                    <li><a href="<?= base_url('category/living-room') ?>">TV Units</a></li>
                    <li><a href="<?= base_url('category/bedroom') ?>">Wardrobes</a></li>
                    <li><a href="<?= base_url('category/kitchen') ?>">Dining</a></li>
                    <li><a href="<?= base_url('category/custom-designs') ?>">Custom Furniture</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="col-lg-4 col-md-6">
                <h6 class="nw-footer-heading">Support</h6>
                <ul class="list-unstyled nw-footer-links mb-4">
                    <li><a href="<?= base_url('refund-policy') ?>">Returns & Refunds</a></li>
                    <li><a href="<?= base_url('privacy') ?>">Privacy Policy</a></li>
                    <li><a href="<?= base_url('contact') ?>">Help Center</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2 text-white-50 small">
                    <i class="far fa-envelope"></i>
                    <span>noreply@novawood.com</span>
                </div>
                <div class="d-flex align-items-center gap-2 text-white-50 small mt-2">
                    <i class="fab fa-whatsapp"></i>
                    <span><?= e(config('WHATSAPP_NUMBER', '+201000000000')) ?></span>
                </div>
            </div>
        </div>

        <hr class="nw-footer-divider">

        <div class="row align-items-center pb-4">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 small">&copy; <?= date('Y') ?> Nova Wood. Egyptian Craftsmanship. All Rights Reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <span class="small text-white-50 me-3"><i class="far fa-credit-card me-1"></i> Visa</span>
                <span class="small text-white-50 me-3"><i class="far fa-credit-card me-1"></i> Vodafone Cash</span>
                <span class="small text-white-50"><i class="far fa-credit-card me-1"></i> InstaPay</span>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp -->
<?php $wa = preg_replace('/[^0-9]/', '', (string) config('WHATSAPP_NUMBER', '201000000000')); ?>
<a href="https://wa.me/<?= $wa ?>?text=Hello%20Nova%20Wood,%20I'm%20interested%20in%20your%20furniture."
   class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="<?= asset('js/app.js') ?>?v=<?= filemtime(PUBLIC_PATH . '/js/app.js') ?>"></script>

<script>
    AOS.init({ duration: 700, once: true, easing: 'ease-out-cubic', offset: 40 });

    $('#newsletter-footer-form, #newsletter-home-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const email = form.find('input[name="email"]').val();
        $.ajax({
            url: '<?= base_url('newsletter/subscribe') ?>',
            method: 'POST',
            data: { email: email, _csrf_token: '<?= csrf_token() ?>' },
            success: function(response) {
                if (response.success) {
                    showToast('Success', response.message, 'success');
                    form.find('input[name="email"]').val('');
                } else {
                    showToast('Notice', response.message, 'warning');
                }
            },
            error: function() {
                showToast('Error', 'Failed to subscribe. Please try again.', 'danger');
            }
        });
    });
</script>

<?php if (isset($extra_js)): ?>
    <?= $extra_js ?>
<?php endif; ?>
</body>
</html>
