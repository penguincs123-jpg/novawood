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
            <?php if (!empty($product['sale_price'])): ?>
                <?php
                $discount = $product['price'] > 0
                    ? round((1 - ($product['sale_price'] / $product['price'])) * 100)
                    : 0;
                ?>
                <span class="nw-badge-sale">-<?= (int) $discount ?>%</span>
            <?php endif; ?>
            <?php if (!empty($product['is_new_arrival'])): ?>
                <span class="nw-badge-new">New</span>
            <?php endif; ?>
        </div>

        <!-- Wishlist overlay button with native click containment -->
        <button type="button"
                class="nw-wishlist-overlay-btn btn-wishlist-toggle <?= isset($wishlisted) && $wishlisted ? 'active' : '' ?>"
                data-id="<?= (int) $product['id'] ?>"
                title="Add to Wishlist"
                aria-label="Add to wishlist"
                onclick="event.stopPropagation(); event.preventDefault(); window.handleWishlistToggle(<?= (int)$product['id'] ?>, this);">
            <i class="<?= isset($wishlisted) && $wishlisted ? 'fas' : 'far' ?> fa-heart"></i>
        </button>
    </div>

    <!-- Body -->
    <div class="nw-product-body">
        <span class="nw-product-name"><?= e($product['name']) ?></span>

        <div class="text-warning small mb-2">
            <?= star_rating((float) ($product['avg_rating'] ?? 0)) ?>
            <span class="text-muted">(<?= (int) ($product['review_count'] ?? 0) ?>)</span>
        </div>

        <?php if (!empty($product['wood_type'])): ?>
            <p class="nw-product-wood-type">
                <i class="fas fa-tree me-1"></i><?= e($product['wood_type']) ?>
            </p>
        <?php endif; ?>

        <div class="nw-product-footer">
            <div class="nw-price-container">
                <?php if (!empty($product['sale_price'])): ?>
                    <span class="nw-price-current nw-price-sale"><?= currency((float) $product['sale_price']) ?></span>
                    <span class="nw-price-old"><?= currency((float) $product['price']) ?></span>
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
                    <i class="fas fa-shopping-bag"></i>
                </span>
                <span class="nw-atc-text">Add</span>
            </button>
        </div>
    </div>
</a>
