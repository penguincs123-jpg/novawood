<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold text-primary mb-1" style="font-family: 'Outfit', sans-serif;"><?= t('nav.wishlist') ?></h1>
            <p class="text-muted small mb-0"><?= locale() === 'ar' ? "يوجد " . count($items) . " منتجات محفوظة" : count($items) . " saved items" ?></p>
        </div>
        <a href="<?= base_url('products') ?>" class="btn btn-outline-secondary" style="border-radius: 25px;">
            <i class="fas fa-shopping-bag me-2"></i><?= t('cart.continue_shopping') ?>
        </a>
    </div>

    <div id="wishlist-container">
        <?php if (empty($items)): ?>
            <div class="card border-0 shadow-sm p-5 bg-white text-center" style="border-radius: var(--radius-md);">
                <i class="far fa-heart text-muted" style="font-size: 4rem; opacity: 0.2;"></i>
                <h5 class="fw-bold text-dark mt-4 mb-2"><?= locale() === 'ar' ? 'قائمة مفضلتك فارغة' : 'Your Wishlist is Empty' ?></h5>
                <p class="text-muted mb-4"><?= locale() === 'ar' ? 'احفظ المنتجات التي تحبها هنا لتستعرضها وتشتريها لاحقاً.' : 'Save products you love to review and purchase later.' ?></p>
                <a href="<?= base_url('products') ?>" class="btn btn-primary mx-auto px-5" style="border-radius: 25px; width: fit-content;">
                    <i class="fas fa-search me-2"></i><?= locale() === 'ar' ? 'تصفح المنتجات' : 'Browse Products' ?>
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($items as $item): ?>
                    <?php $price = $item['sale_price'] ?: $item['price']; ?>
                    <div class="col-lg-3 col-md-4 col-sm-6" id="wish-item-<?= $item['product_id'] ?>">
                        <div class="card border-0 shadow-sm h-100 product-card" style="border-radius: var(--radius-md); overflow: hidden;">
                            <!-- Product Image -->
                            <div class="position-relative overflow-hidden" style="height: 220px;">
                                <a href="<?= base_url('products/' . $item['slug']) ?>">
                                    <img src="<?= e(product_image($item['thumbnail'])) ?>"
                                         class="w-100 h-100 object-fit-cover"
                                         onerror="this.src='https://placehold.co/400x300?text=Nova+Wood'"
                                         alt="<?= e($item['name']) ?>">
                                </a>
                                <?php if ($item['sale_price']): ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-2"><?= t('product.sale') ?></span>
                                <?php endif; ?>

                                <!-- Remove from Wishlist -->
                                <button class="btn btn-sm btn-light position-absolute top-0 end-0 m-2 rounded-circle remove-wishlist-btn"
                                        data-product-id="<?= $item['product_id'] ?>"
                                        title="<?= t('product.remove_from_wishlist') ?>"
                                        style="width: 32px; height: 32px; padding: 0;">
                                    <i class="fas fa-heart text-danger small"></i>
                                </button>
                            </div>

                            <!-- Product Info -->
                            <div class="card-body d-flex flex-column p-3">
                                <a href="<?= base_url('products/' . $item['slug']) ?>" class="text-decoration-none text-dark fw-semibold small mb-2 lh-sm">
                                    <?= e($item['name']) ?>
                                </a>

                                <div class="mt-auto">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <span class="fw-bold text-primary"><?= currency($price) ?></span>
                                        <?php if ($item['sale_price']): ?>
                                            <span class="text-muted text-decoration-line-through small"><?= currency($item['price']) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <button type="button" class="btn btn-secondary w-100 btn-sm btn-add-to-cart" 
                                             data-id="<?= $item['product_id'] ?>" 
                                             data-qty="1" 
                                             style="border-radius: 20px;">
                                        <i class="fas fa-cart-plus me-1"></i><?= t('product.add_to_cart') ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.querySelectorAll('.remove-wishlist-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const token = '<?= csrf_token() ?>';
        fetch('<?= base_url('wishlist/remove') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${productId}&_csrf_token=${token}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const el = document.getElementById('wish-item-' + productId);
                if (el) {
                    el.style.transition = 'opacity 0.3s';
                    el.style.opacity = '0';
                    setTimeout(() => {
                        el.remove();
                        
                        // Update remaining item count and UI
                        const remaining = document.querySelectorAll('[id^="wish-item-"]').length;
                        const countEl = document.querySelector('.text-muted.small.mb-0');
                        if (countEl) {
                            countEl.textContent = remaining + ' saved item' + (remaining !== 1 ? 's' : '');
                        }
                        
                        // If no items remaining, show empty state
                        if (remaining === 0) {
                            const wishlistContainer = document.getElementById('wishlist-container');
                            if (wishlistContainer) {
                                wishlistContainer.innerHTML = `
                                    <div class="card border-0 shadow-sm p-5 bg-white text-center" style="border-radius: var(--radius-md);">
                                        <i class="far fa-heart text-muted" style="font-size: 4rem; opacity: 0.2;"></i>
                                        <h5 class="fw-bold text-dark mt-4 mb-2">Your Wishlist is Empty</h5>
                                        <p class="text-muted mb-4">Save products you love to review and purchase later.</p>
                                        <a href="<?= base_url('products') ?>" class="btn btn-primary mx-auto px-5" style="border-radius: 25px; width: fit-content;">
                                            <i class="fas fa-search me-2"></i>Browse Products
                                        </a>
                                    </div>
                                `;
                            }
                        }
                    }, 300);
                }
                if (window.showToast) window.showToast('Success', data.message, 'success');
            } else {
                if (window.showToast) window.showToast('Error', data.message || 'Failed to remove item.', 'danger');
            }
        })
        .catch(err => {
            if (window.showToast) window.showToast('Error', 'Something went wrong.', 'danger');
        });
    });
});
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
