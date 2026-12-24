<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="bg-white border-bottom py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none"><?= t('nav.home') ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= t('cart.title') ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <h1 class="h3 fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;"><?= t('cart.title') ?></h1>

    <?php if (empty($cart['items'])): ?>
        <div class="text-center py-5 bg-white border rounded shadow-sm" style="border-radius: var(--radius-md);">
            <i class="fas fa-shopping-bag text-muted fs-1 mb-3"></i>
            <h5><?= t('cart.empty') ?></h5>
            <p class="text-muted small"><?= t('cart.empty_desc') ?></p>
            <a href="<?= base_url('products') ?>" class="btn btn-primary px-4 py-2 mt-2"><?= t('cart.continue_shopping') ?></a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Left Column: Items List -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-muted small border-bottom">
                                    <th><?= t('cart.product') ?></th>
                                    <th><?= t('cart.price') ?></th>
                                    <th><?= t('cart.quantity') ?></th>
                                    <th><?= t('cart.total') ?></th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart['items'] as $item): ?>
                                    <tr id="cart-row-<?= $item['product_id'] ?>">
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= product_image($item['thumbnail'] ?? null, 'medium') ?>" 
                                                     class="cart-product-img" 
                                                     alt="<?= e($item['name']) ?>"
                                                     loading="lazy"
                                                     style="border-radius: 12px; object-fit: cover;"
                                                     onerror="this.src='https://placehold.co/100';">
                                                <div>
                                                    <a href="<?= base_url('products/' . $item['slug']) ?>" class="text-decoration-none text-dark fw-bold small cart-product-name"><?= e($item['name']) ?></a>
                                                    <div class="text-muted small" style="font-size: 0.75rem;"><?= t('product.sku_label') ?>: <?= e($item['sku']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= currency($item['current_price']) ?></td>
                                        <td>
                                            <div class="input-group input-group-sm" style="width: 100px;">
                                                <button class="btn btn-outline-secondary" type="button" onclick="updateQty(<?= $item['product_id'] ?>, -1)">-</button>
                                                <input type="number" id="qty-<?= $item['product_id'] ?>" class="form-control text-center bg-transparent border-secondary" value="<?= $item['quantity'] ?>" readonly>
                                                <button class="btn btn-outline-secondary" type="button" onclick="updateQty(<?= $item['product_id'] ?>, 1)">+</button>
                                            </div>
                                        </td>
                                        <td><span class="fw-bold text-dark" id="subtotal-<?= $item['product_id'] ?>"><?= currency($item['subtotal']) ?></span></td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItem(<?= $item['product_id'] ?>)" title="<?= t('cart.remove') ?>"><i class="fas fa-trash-alt"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="<?= base_url('products') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> <?= t('cart.continue_shopping') ?></a>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearCart()"><i class="fas fa-trash me-1"></i> <?= t('cart.clear_cart') ?></button>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="col-lg-4">
                <!-- Promo Code -->
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
                    <h6 class="fw-bold text-dark mb-3"><?= t('cart.apply_coupon') ?></h6>
                    <form id="coupon-form" class="d-flex gap-2">
                        <input type="text" name="coupon_code" id="coupon-code" class="form-control form-control-sm" placeholder="<?= t('cart.coupon_code') ?>" value="<?= e($cart['coupon_code'] ?? '') ?>" <?= !empty($cart['coupon_code']) ? 'disabled' : '' ?>>
                        <button class="btn btn-secondary btn-sm px-3" type="submit" <?= !empty($cart['coupon_code']) ? 'disabled' : '' ?>><?= t('cart.apply') ?></button>
                    </form>
                    <?php if (!empty($cart['coupon_code'])): ?>
                        <div class="text-success small mt-2 d-flex justify-content-between">
                            <span>Coupon <strong><?= e($cart['coupon_code']) ?></strong> <?= locale() === 'ar' ? 'تم التطبيق!' : 'Applied!' ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Order Totals -->
                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                    <h6 class="fw-bold text-dark mb-4 border-bottom pb-2"><?= t('checkout.order_summary') ?></h6>
                    
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span><?= t('cart.subtotal') ?></span>
                        <span><?= currency($cart['subtotal']) ?></span>
                    </div>

                    <?php if ($cart['discount'] > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-danger small">
                            <span><?= t('cart.discount') ?></span>
                            <span>- <?= currency($cart['discount']) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span><?= t('cart.shipping') ?></span>
                        <span><?= $cart['shipping'] > 0 ? currency($cart['shipping']) : 'FREE' ?></span>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold text-dark"><?= t('cart.grand_total') ?></span>
                        <span class="fw-bold text-success fs-5"><?= currency($cart['grand_total']) ?></span>
                    </div>

                    <a href="<?= base_url('checkout') ?>" class="btn btn-primary w-100 py-3 fw-bold"><?= t('cart.checkout') ?></a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    function updateQty(productId, amount) {
        const input = document.getElementById('qty-' + productId);
        let val = parseInt(input.value) + amount;
        if (val < 1) return;

        $.post('<?= base_url('cart/update') ?>', { product_id: productId, quantity: val }, function(response) {
            if (response.success) {
                location.reload();
            }
        });
    }

    function removeItem(productId) {
        if (confirm('Remove item from cart?')) {
            $.post('<?= base_url('cart/remove') ?>', { product_id: productId }, function(response) {
                if (response.success) {
                    location.reload();
                }
            });
        }
    }

    function clearCart() {
        if (confirm('Are you sure you want to clear your cart?')) {
            $.post('<?= base_url('cart/clear') ?>', {}, function(response) {
                if (response.success) {
                    location.reload();
                }
            });
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        $('#coupon-form').on('submit', function(e) {
            e.preventDefault();
            const code = $('#coupon-code').val();
            
            $.post('<?= base_url('cart/coupon') ?>', { coupon_code: code }, function(response) {
                if (response.success) {
                    showToast('Success', response.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('Error', response.message, 'danger');
                }
            });
        });
    });
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
