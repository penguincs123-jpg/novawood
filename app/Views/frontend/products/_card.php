<?php
/**
 * Revamped Product Card — Nova Wood
 * - Fully clickable semantic anchor wrapper
 * - Clean premium layout (Image, Name, Price, Add to Cart)
 * - Stopped event propagation natively for all buttons
 */
$productUrl = base_url('products/' . e($product['slug']));
?>
<a href="<?= $productUrl ?>"
   class="luxury-card nw-product-card nw-clickable-card-wrapper"
   aria-label="<?= e($product['name']) ?>"
   style="text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%;">

    <!-- Image Wrap -->
    <div class="nw-product-img-wrap">
        <img src="<?= product_image($product['thumbnail'] ?? null, 'medium') ?>"
             alt="<?= e($product['name']) ?>"
             loading="lazy"
             onerror="this.src='https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=600&auto=format&fit=crop';">

        <!-- Badges -->
        <div class="nw-product-badges">
            <?php if (!empty($product['sale_price']) && (float) $product['sale_price'] < (float) $product['price']): ?>
                <?php
                $discount = $product['price'] > 0
                    ? round((1 - ($product['sale_price'] / $product['price'])) * 100)
                    : 0;
                ?>
                <span class="nw-badge-sale"><bdi dir="ltr">-<?= (int) $discount ?>%</bdi></span>
            <?php endif; ?>
            <?php if (!empty($product['is_new_arrival'])): ?>
                <span class="nw-badge-new"><?= t('product.new') ?></span>
            <?php endif; ?>
        </div>

        <!-- Wishlist overlay button with native click containment -->
        <button type="button"
                class="nw-wishlist-overlay-btn btn-wishlist-toggle <?= isset($wishlisted) && $wishlisted ? 'active' : '' ?>"
                data-id="<?= (int) $product['id'] ?>"
                title="<?= t('product.add_to_wishlist') ?>"
                aria-label="<?= t('product.add_to_wishlist') ?>"
                onclick="event.stopPropagation(); event.preventDefault(); window.handleWishlistToggle(<?= (int)$product['id'] ?>, this);">
            <svg class="nw-svg-icon" width="19" height="19" viewBox="0 0 24 24" fill="<?= isset($wishlisted) && $wishlisted ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78a5.5 5.5 0 0 0 0-7.78z"></path></svg>
        </button>
    </div>

    <!-- Body -->
    <div class="nw-product-body">
        <span class="nw-product-name"><?= e($product['name']) ?></span>

        <?php if ((float) ($product['avg_rating'] ?? 0) > 0): ?>
            <div class="text-warning small mb-1"><?= star_rating((float) $product['avg_rating']) ?></div>
        <?php endif; ?>

        <?php if (!empty($product['wood_type'])): ?>
            <p class="nw-product-wood-type">
                <?= e($product['wood_type']) ?>
            </p>
        <?php endif; ?>

        <?php if ($size = product_dimensions($product['dimensions'] ?? null)): ?>
            <span class="nb-dim" title="<?= locale() === 'ar' ? 'العرض × العمق × الارتفاع' : 'Width × depth × height' ?>"><bdi dir="ltr"><?= implode(' × ', $size) ?></bdi> <?= locale() === 'ar' ? 'سم' : 'cm' ?></span>
        <?php endif; ?>

        <div class="nw-product-footer">
            <div class="nw-price-container">
                <?php if (!empty($product['sale_price'])): ?>
                    <span class="nw-price-current nw-price-sale"><?= currency((float) $product['sale_price']) ?></span>
                    <?php if ((float) $product['price'] > (float) $product['sale_price']): ?><span class="nw-price-old"><?= currency((float) $product['price']) ?></span><?php endif; ?>
                <?php else: ?>
                    <span class="nw-price-current"><?= currency((float) $product['price']) ?></span>
                <?php endif; ?>
            </div>

            <!-- Premium Gradient Add to Cart Button with native click containment -->
            <button type="button"
                    class="btn-add-to-cart nw-premium-atc-btn"
                    data-id="<?= (int) $product['id'] ?>"
                    aria-label="Add <?= e($product['name']) ?> to cart"
                    onclick="event.stopPropagation(); event.preventDefault(); window.handleCardAddToCart(<?= (int)$product['id'] ?>, this);">
                <span class="nw-atc-icon-wrap">
                    <svg class="nw-svg-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                </span>
                <span class="nw-atc-text"><?= t('product.add_to_cart') ?></span>
            </button>
        </div>
    </div>
</a>
