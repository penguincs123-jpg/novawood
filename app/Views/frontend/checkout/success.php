<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10" data-aos="fade-up">
                <div class="card border-0 shadow-lg p-5 text-center bg-white" style="border-radius: var(--radius-md);">
                    <i class="fas fa-check-circle text-success display-1 mb-4"></i>
                    
                    <h3 class="fw-bold text-primary mb-2" style="font-family: 'Outfit', sans-serif;">Thank You for Your Order!</h3>
                    <p class="text-muted">Your order has been placed successfully. A confirmation email and catalog receipt will be dispatched shortly.</p>

                    <div class="card border-light bg-light p-4 my-4" style="border-radius: var(--radius-sm);">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Order Number:</span>
                            <span class="fw-bold text-dark small"><?= e($order['order_number']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Total Charged:</span>
                            <span class="fw-bold text-success small"><?= currency($order['grand_total']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Payment Method:</span>
                            <span class="badge bg-dark text-white text-uppercase small"><?= e($order['payment_method']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Est. Delivery:</span>
                            <span class="fw-bold text-dark small">3 - 7 Business Days</span>
                        </div>
                    </div>

                    <div class="d-flex gap-3 justify-content-center">
                        <a href="<?= base_url('products') ?>" class="btn btn-outline-primary px-4 py-2 small">Continue Shopping</a>
                        <?php if ($session->isLoggedIn()): ?>
                            <a href="<?= base_url('account/orders') ?>" class="btn btn-primary px-4 py-2 small">Track Order</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
