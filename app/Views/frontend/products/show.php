<?php require VIEW_PATH . '/layouts/header.php'; ?>
<?php $mainProduct = $product; ?>

<!-- Breadcrumbs -->
<div class="bg-white border-bottom py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('products') ?>" class="text-decoration-none">Shop</a></li>
                <li class="breadcrumb-item"><a href="/category/<?= e($product['category_slug']) ?>" class="text-decoration-none"><?= e($product['category_name']) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- 1. Left Column: Product Gallery -->
            <div class="col-md-6">
                <!-- Large Active Image -->
                <div class="card border-0 shadow-sm overflow-hidden mb-3 bg-white" style="border-radius: var(--radius-md); height: 450px;">
                    <img id="active-gallery-image" src="<?= $product['thumbnail'] ? asset($product['thumbnail']) : 'https://placehold.co/600x600' ?>" class="w-100 h-100 object-fit-contain" alt="<?= e($product['name']) ?>" onerror="this.src='https://placehold.co/600x600';">
                </div>

                <!-- Gallery Thumbs -->
                <div class="d-flex gap-2 overflow-x-auto pb-2">
                    <!-- Default Thumbnail Link -->
                    <div class="gallery-thumb border rounded active-thumb p-1" style="width: 80px; height: 80px; cursor: pointer; background: #fff;">
                        <img src="<?= $product['thumbnail'] ? asset($product['thumbnail']) : 'https://placehold.co/100x100' ?>" class="w-100 h-100 object-fit-cover rounded" onclick="changeActiveImage(this.src)" onerror="this.src='https://placehold.co/100x100';">
                    </div>

                    <!-- Additional Images -->
                    <?php foreach ($images as $img): ?>
                        <div class="gallery-thumb border rounded p-1" style="width: 80px; height: 80px; cursor: pointer; background: #fff;">
                            <img src="<?= asset($img['image']) ?>" class="w-100 h-100 object-fit-cover rounded" onclick="changeActiveImage(this.src)">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 2. Right Column: Buy Details -->
            <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h1 class="fw-bold text-dark mb-1" style="font-family: 'Poppins', 'Cairo', sans-serif; font-size: 2.2rem;"><?= e($product['name']) ?></h1>
                        <span class="text-muted small">SKU: <?= e($product['sku']) ?></span>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-wishlist-toggle rounded-circle p-2" data-id="<?= $product['id'] ?>" style="width: 40px; height: 40px;">
                        <i class="far fa-heart"></i>
                    </button>
                </div>

                <!-- Rating -->
                <div class="d-flex align-items-center my-3">
                    <div class="text-warning me-2"><?= star_rating((float) $product['avg_rating']) ?></div>
                    <span class="text-muted small">(<?= count($reviews) ?> customer reviews)</span>
                </div>

                <!-- Price (Wood color) -->
                <div class="my-4 p-3 bg-white border rounded" style="border-left: 4px solid var(--nw-wood) !important;">
                    <?php if ($product['sale_price']): ?>
                        <h3 class="fw-bold mb-0" style="color: var(--nw-wood);"><?= currency($product['sale_price']) ?></h3>
                        <span class="text-muted text-decoration-line-through small">Original: <?= currency($product['price']) ?></span>
                    <?php else: ?>
                        <h3 class="fw-bold mb-0" style="color: var(--nw-wood);"><?= currency($product['price']) ?></h3>
                    <?php endif; ?>
                </div>

                <!-- Stock / Low Stock status -->
                <div class="mb-4">
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <span class="badge bg-success-subtle text-success py-2 px-3"><i class="fas fa-check-circle me-1"></i> In Stock (<?= $product['stock_quantity'] ?> left)</span>
                    <?php else: ?>
                        <span class="badge bg-danger-subtle text-danger py-2 px-3"><i class="fas fa-exclamation-circle me-1"></i> Out of Stock</span>
                    <?php endif; ?>
                </div>

                <!-- Short Desc -->
                <p class="text-muted mb-4" style="line-height: 1.8; font-size: 0.95rem;"><?= e($product['short_description'] ?: 'Luxury furniture handcrafted with precision and built with premium durability for office spaces, rooms, and living environments.') ?></p>

                <!-- Add to Cart actions / WhatsApp Inquiry -->
                <div class="d-flex gap-3 align-items-center mb-5 flex-wrap">
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <div class="input-group" style="width: 130px;">
                            <button class="btn btn-outline-secondary" type="button" onclick="adjustQty(-1)">-</button>
                            <input id="product-qty-input" type="number" class="form-control text-center" value="1" min="1" max="<?= $product['stock_quantity'] ?>" style="font-weight: 600;">
                            <button class="btn btn-outline-secondary" type="button" onclick="adjustQty(1)">+</button>
                        </div>
                        <button type="button" class="btn btn-primary px-5 py-3 btn-add-to-cart-large nw-premium-atc-btn-large" data-id="<?= $product['id'] ?>" style="border-radius: var(--radius-btn);">
                            <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                        </button>
                    <?php endif; ?>

                    <?php
                    $productUrl = base_url('products/' . $product['slug']);
                    $productPrice = $product['sale_price'] ? currency($product['sale_price']) : currency($product['price']);
                    $category = $product['category_name'] ?? 'General';
                    $sku = $product['sku'] ?? 'N/A';

                    $message = "السلام عليكم،\n\nأرغب في الاستفسار عن هذا المنتج:\n\n🪑 المنتج:\n" . $product['name'] . "\n\n💰 السعر:\n" . $productPrice . "\n\n📂 التصنيف:\n" . $category . "\n\n🔖 SKU:\n" . $sku . "\n\n🔗 رابط المنتج:\n" . $productUrl . "\n\nهل هذا المنتج متوفر حالياً؟\nوأود معرفة جميع التفاصيل الخاصة به.\n\nشكراً لكم.";

                    $whatsappUrl = "https://wa.me/201044195968?text=" . urlencode($message);
                    ?>
                    <a href="<?= $whatsappUrl ?>" class="btn btn-outline-success px-4 py-3 d-inline-flex align-items-center justify-content-center gap-2" style="border-radius: var(--radius-btn); border-color: #25d366; color: #25d366; font-weight: 600; min-height: 54px;" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Inquiry">
                        <i class="fab fa-whatsapp" style="font-size: 1.25rem;"></i> WhatsApp
                    </a>
                </div>

                <!-- Specs snapshot -->
                <div class="card border-light bg-light p-3" style="border-radius: var(--radius-sm);">
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle me-2"></i> Specifications Overview</h6>
                    <div class="row g-2">
                        <?php if ($product['wood_type']): ?>
                            <div class="col-6 small text-muted"><strong>Wood Type:</strong> <?= e($product['wood_type']) ?></div>
                        <?php endif; ?>
                        <?php if ($product['material']): ?>
                            <div class="col-6 small text-muted"><strong>Material:</strong> <?= e($product['material']) ?></div>
                        <?php endif; ?>
                        <?php if ($product['color']): ?>
                            <div class="col-6 small text-muted"><strong>Color:</strong> <?= e($product['color']) ?></div>
                        <?php endif; ?>
                        <?php if ($product['dimensions']): ?>
                            <div class="col-6 small text-muted"><strong>Dimensions:</strong> <?= e($product['dimensions']) ?></div>
                        <?php endif; ?>
                        <?php if ($product['warranty']): ?>
                            <div class="col-6 small text-muted"><strong>Warranty:</strong> <?= e($product['warranty']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Tabs Pane (Description / Specs / Reviews) -->
        <div class="row mt-5">
            <div class="col-12">
                <ul class="nav nav-tabs border-bottom mb-4" id="detailsTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active fw-bold text-dark px-4 py-2 border-0" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane" type="button" role="tab">Detailed Description</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold text-dark px-4 py-2 border-0" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button" role="tab">Reviews (<?= count($reviews) ?>)</button>
                    </li>
                </ul>

                <div class="tab-content" id="detailsTabsContent">
                    <!-- Description -->
                    <div class="tab-pane fade show active text-muted" id="desc-pane" role="tabpanel">
                        <div class="bg-white p-4 shadow-sm" style="border-radius: var(--radius-sm);">
                            <?= html_entity_decode($product['description'] ?: 'No long description provided.') ?>
                        </div>
                    </div>

                    <!-- Reviews -->
                    <div class="tab-pane fade" id="reviews-pane" role="tabpanel">
                        <div class="bg-white p-4 shadow-sm" style="border-radius: var(--radius-sm);">
                            <div class="row">
                                <!-- List Reviews -->
                                <div class="col-md-6 mb-4 mb-md-0">
                                    <h5 class="fw-bold mb-4">Customer Reviews</h5>
                                    <?php if (empty($reviews)): ?>
                                        <p class="text-muted">No reviews have been written for this product yet.</p>
                                    <?php else: ?>
                                        <?php foreach ($reviews as $rev): ?>
                                            <div class="border-bottom pb-3 mb-3">
                                                <div class="d-flex justify-content-between">
                                                    <span class="fw-bold text-dark"><?= e($rev['first_name'] . ' ' . $rev['last_name']) ?></span>
                                                    <span class="text-muted small"><?= format_date($rev['created_at']) ?></span>
                                                </div>
                                                <div class="text-warning my-1 small"><?= star_rating((float) $rev['rating']) ?></div>
                                                <p class="mb-0 text-muted small">"<?= e($rev['body']) ?>"</p>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <!-- Add Review Form -->
                                <div class="col-md-6">
                                    <h5 class="fw-bold mb-4">Submit Your Review</h5>
                                    <?php if ($session->isLoggedIn()): ?>
                                        <form action="/reviews" method="POST">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                                            <div class="mb-3">
                                                <label for="rating-select" class="form-label fw-bold small text-muted">Rating</label>
                                                <select name="rating" id="rating-select" class="form-select" required>
                                                    <option value="5">5 Stars — Excellent</option>
                                                    <option value="4">4 Stars — Good</option>
                                                    <option value="3">3 Stars — Average</option>
                                                    <option value="2">2 Stars — Bad</option>
                                                    <option value="1">1 Star — Very Poor</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="body" class="form-label fw-bold small text-muted">Your Review Comment</label>
                                                <textarea name="body" id="body" class="form-control" rows="4" placeholder="Share your experience with this item..." required></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-primary px-4 py-2">Submit Review</button>
                                        </form>
                                    <?php else: ?>
                                        <div class="alert alert-info border-0 text-center py-4 small">
                                            Please <a href="<?= base_url('login') ?>" class="fw-bold">Sign In</a> to write reviews for products.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Frequently Bought Together -->
        <?php if (!empty($frequentlyBought)): ?>
            <div class="row mt-5 pt-4">
                <div class="col-12">
                    <h4 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;">Frequently Bought Together</h4>
                    <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                        <div class="d-flex flex-wrap align-items-center gap-4">
                            <!-- Target Item -->
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= asset($product['thumbnail']) ?>" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                <div>
                                    <div class="fw-bold small"><?= e($product['name']) ?></div>
                                    <small class="text-success fw-bold"><?= currency($product['sale_price'] ?: $product['price']) ?></small>
                                </div>
                            </div>

                            <span class="fs-3 text-muted">+</span>

                            <!-- Extra bundle items -->
                            <?php foreach ($frequentlyBought as $fb): ?>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= asset($fb['thumbnail']) ?>" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold small"><?= e($fb['name']) ?></div>
                                        <small class="text-success fw-bold"><?= currency($fb['sale_price'] ?: $fb['price']) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <div class="ms-md-auto text-end">
                                <button type="button" class="btn btn-secondary px-4 py-2 small" onclick="addBundleToCart(<?= $product['id'] ?>, <?= json_encode(array_column($frequentlyBought, 'id')) ?>)">
                                    <i class="fas fa-shopping-bag me-1"></i> Add Bundle to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- 5. Related Products -->
        <?php if (!empty($related)): ?>
            <div class="row mt-5 pt-4">
                <div class="col-12">
                    <h4 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;">Related Masterpieces</h4>
                    <div class="row g-4">
                        <?php foreach ($related as $prod): ?>
                            <div class="col-lg-3 col-md-6">
                                <?php 
                                    $relProd = $prod;
                                    $product = $relProd;
                                    require VIEW_PATH . '/frontend/products/_card.php';
                                    $product = $mainProduct;
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Gallery and adjustment Script -->
<script>
    function changeActiveImage(src) {
        document.getElementById('active-gallery-image').src = src;
        
        // Remove active-thumb styling class
        const thumbs = document.querySelectorAll('.gallery-thumb');
        thumbs.forEach(t => t.classList.remove('active-thumb', 'border-primary'));
        
        // Add borders to clicked target
        event.currentTarget.classList.add('active-thumb', 'border-primary');
    }

    function adjustQty(amount) {
        const input = document.getElementById('product-qty-input');
        let val = parseInt(input.value) + amount;
        val = Math.max(1, Math.min(val, parseInt(input.getAttribute('max'))));
        input.value = val;
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Large Add to Cart Handler
        $('.btn-add-to-cart-large').on('click', function(e) {
            e.preventDefault();
            const $btn = $(this);
            const productId = $btn.data('id');
            const qty = $('#product-qty-input').val() || 1;

            if ($btn.prop('disabled')) return;

            // Loading state
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Adding...');

            $.post('<?= base_url('cart/add') ?>', { product_id: productId, quantity: qty }, function(response) {
                if (response.success) {
                    // Success state
                    $btn.removeClass('btn-primary').addClass('btn-success').html('<i class="fas fa-check me-2"></i>Added!');
                    
                    showToast('Added to Cart', response.message || 'Item added successfully.', 'success');
                    
                    // Sync counters globally
                    if (window.updateCartCount) window.updateCartCount();

                    // Restore button state after a delay
                    setTimeout(function() {
                        $btn.prop('disabled', false).removeClass('btn-success').addClass('btn-primary').html('<i class="fas fa-shopping-cart me-2"></i>Add to Cart');
                    }, 1800);
                } else {
                    $btn.prop('disabled', false).html('<i class="fas fa-shopping-cart me-2"></i>Add to Cart');
                    showToast('Error', response.message || 'Failed to add item.', 'danger');
                }
            }).fail(function() {
                $btn.prop('disabled', false).html('<i class="fas fa-shopping-cart me-2"></i>Add to Cart');
                showToast('Error', 'Could not add item. Please try again.', 'danger');
            });
        });
    });

    function addBundleToCart(mainId, listIds) {
        // Add main
        $.post('<?= base_url('cart/add') ?>', { product_id: mainId, quantity: 1 }, function() {
            // Add rest
            let queries = listIds.map(id => $.post('<?= base_url('cart/add') ?>', { product_id: id, quantity: 1 }));
            Promise.all(queries).then(() => {
                showToast('Success', 'Frequently bought together bundle added to cart!', 'success');
                setTimeout(() => window.location.href = '<?= base_url('cart') ?>', 1000);
            });
        });
    }
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
