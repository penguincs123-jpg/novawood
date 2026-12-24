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
                    <?php if (is_file(PUBLIC_PATH . '/images/nova-wood-logo.png')): ?>
                        <img src="<?= asset('images/nova-wood-logo.png') ?>" alt="Nova Wood">
                    <?php else: ?>
                        <img class="nb-footer-logo mb-3" src="<?= asset('images/brand/logo-light.svg') ?>" alt="NOVA WOOD" width="190" height="148">
                    <?php endif; ?>
                </div>
                <p class="mb-4" style="line-height:1.8;">
                    <?= t('footer.tagline') ?>
                </p>
                <div class="d-flex gap-2">
                    <a href="https://www.facebook.com/profile.php?id=61590947944087" class="nw-social-btn" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com/novawood" class="nw-social-btn" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="nw-footer-heading"><?= t('footer.quick_links') ?></h6>
                <ul class="list-unstyled nw-footer-links">
                    <li><a href="<?= base_url('products') ?>"><?= t('footer.shop_all') ?></a></li>
                    <li><a href="<?= base_url('about') ?>"><?= t('footer.about_us') ?></a></li>
                    <li><a href="<?= base_url('#projects') ?>"><?= t('footer.projects') ?></a></li>
                    <li><a href="<?= base_url('contact') ?>"><?= t('footer.contact') ?></a></li>
                    <li><a href="<?= base_url('terms') ?>"><?= t('footer.terms') ?></a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="col-lg-2 col-md-6">
                <h6 class="nw-footer-heading"><?= t('footer.categories') ?></h6>
                <ul class="list-unstyled nw-footer-links">
                    <li><a href="<?= base_url('category/office-furniture') ?>"><?= t('footer.office_desks') ?></a></li>
                    <li><a href="<?= base_url('category/living-room') ?>"><?= t('footer.tv_units') ?></a></li>
                    <li><a href="<?= base_url('category/bedroom') ?>"><?= t('footer.wardrobes') ?></a></li>
                    <li><a href="<?= base_url('category/kitchen') ?>"><?= t('footer.dining') ?></a></li>
                    <li><a href="<?= base_url('category/custom-designs') ?>"><?= t('footer.custom_furniture') ?></a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="col-lg-4 col-md-6">
                <h6 class="nw-footer-heading"><?= t('footer.support') ?></h6>
                <ul class="list-unstyled nw-footer-links mb-4">
                    <li><a href="<?= base_url('refund-policy') ?>"><?= t('footer.returns_refunds') ?></a></li>
                    <li><a href="<?= base_url('privacy') ?>"><?= t('footer.privacy_policy') ?></a></li>
                    <li><a href="<?= base_url('contact') ?>"><?= t('footer.help_center') ?></a></li>
                </ul>
                <div class="d-flex align-items-center gap-2 text-white-50 small">
                    <i class="far fa-envelope"></i>
                    <a href="mailto:<?= \App\Services\AgentService::EMAIL ?>" class="text-reset text-decoration-none"><?= \App\Services\AgentService::EMAIL ?></a>
                </div>
                <div class="d-flex align-items-center gap-2 text-white-50 small mt-2">
                    <i class="fab fa-whatsapp"></i>
                    <a href="tel:<?= \App\Services\AgentService::phone() ?>" class="text-reset text-decoration-none" dir="ltr"><?= \App\Services\AgentService::phone() ?></a>
                </div>
            </div>
        </div>

        <hr class="nw-footer-divider">

        <div class="row align-items-center pb-4">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 small">&copy; <?= date('Y') ?> Nova Wood. <?= t('footer.craftsmanship') ?>. <?= t('footer.rights') ?>.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <span class="small text-white-50 me-3"><i class="fas fa-mobile-screen me-1"></i> Vodafone Cash</span>
                <span class="small text-white-50"><i class="fas fa-building-columns me-1"></i> InstaPay</span>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp Floating Button -->
<?php
$waNumber = \App\Services\AgentService::phoneDigits();
$waText = locale() === 'ar' ? 'مرحبا Nova Wood، حابب أستفسر عن المنتجات' : 'Hello Nova Wood, I would like to inquire about products';

if (isset($product) && is_array($product) && isset($product['slug'])) {
    $productUrl = base_url('products/' . $product['slug']);
    $productPrice = $product['sale_price'] ? currency($product['sale_price']) : currency($product['price']);
    $category = $product['category_name'] ?? 'General';
    $sku = $product['sku'] ?? 'N/A';

    if (locale() === 'ar') {
        $waText = "السلام عليكم،\n\nأرغب في الاستفسار عن هذا المنتج:\n\n🪑 المنتج:\n" . $product['name'] . "\n\n💰 السعر:\n" . $productPrice . "\n\n📂 التصنيف:\n" . $category . "\n\n🔖 SKU:\n" . $sku . "\n\n🔗 رابط المنتج:\n" . $productUrl . "\n\nهل هذا المنتج متوفر حالياً؟\nوأود معرفة جميع التفاصيل الخاصة به.\n\nشكراً لكم.";
    } else {
        $waText = "Hello,\n\nI would like to inquire about this product:\n\n🪑 Product:\n" . $product['name'] . "\n\n💰 Price:\n" . $productPrice . "\n\n📂 Category:\n" . $category . "\n\n🔖 SKU:\n" . $sku . "\n\n🔗 Product Link:\n" . $productUrl . "\n\nIs this product currently in stock?\nThank you.";
    }
}
$whatsappUrl = "https://api.whatsapp.com/send?phone=" . $waNumber . "&text=" . urlencode($waText);
?>
<a href="<?= $whatsappUrl ?>"
   class="nw-whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="تواصل معنا عبر واتساب">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="30" height="30" fill="currentColor">
        <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
    </svg>
 </a>

 <!-- Scripts -->
 <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
 <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
 <script src="<?= asset('js/app.js') ?>?v=<?= filemtime(PUBLIC_PATH . '/js/app.js') ?>"></script>

 <script>
     window.NW_LANG = <?= json_encode(\App\Libraries\Lang::all()['messages'] ?? []) ?>;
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
                     showToast(<?= json_encode(locale() === 'ar' ? 'نجاح' : 'Success', JSON_UNESCAPED_UNICODE) ?>, response.message, 'success');
                     form.find('input[name="email"]').val('');
                 } else {
                     showToast(<?= json_encode(locale() === 'ar' ? 'تنبيه' : 'Notice', JSON_UNESCAPED_UNICODE) ?>, response.message, 'warning');
                 }
             },
             error: function() {
                 showToast(<?= json_encode(locale() === 'ar' ? 'خطأ' : 'Error', JSON_UNESCAPED_UNICODE) ?>, <?= json_encode(locale() === 'ar' ? 'فشل الاشتراك. يرجى المحاولة مرة أخرى.' : 'Failed to subscribe. Please try again.', JSON_UNESCAPED_UNICODE) ?>, 'danger');
             }
         });
     });
 </script>

<?php if (isset($extra_js)): ?>
    <?= $extra_js ?>
<?php endif; ?>
</body>
</html>
