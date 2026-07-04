<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="bg-white border-bottom py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('cart') ?>" class="text-decoration-none">Cart</a></li>
                <li class="breadcrumb-item active" aria-current="page">Checkout</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <h3 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;">Checkout</h3>

    <form id="checkout-form" method="POST" action="<?= base_url('checkout/place-order') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row g-4">
            <!-- Left Column: Shipping & Billing Details -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
                    <h5 class="fw-bold text-primary mb-4">Shipping Information</h5>

                    <!-- Prepopulated Addresses if Logged In -->
                    <?php if ($session->isLoggedIn() && !empty($addresses)): ?>
                        <div class="row g-3 mb-4">
                            <label class="form-label fw-bold small text-muted d-block">Select Saved Address</label>
                            <?php foreach ($addresses as $addr): ?>
                                <div class="col-md-6">
                                    <div class="card border p-3 address-select-card" style="cursor: pointer; border-radius: var(--radius-sm);" onclick="populateAddress(<?= e(json_encode($addr)) ?>)">
                                        <div class="fw-bold small"><?= e($addr['full_name']) ?></div>
                                        <div class="text-muted small mt-1"><?= e($addr['address_line1']) ?>, <?= e($addr['city']) ?></div>
                                        <div class="text-muted small"><?= e($addr['phone']) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="row g-3">
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label for="full_name" class="form-label fw-bold small">Recipient Full Name *</label>
                            <input type="text" name="full_name" id="full_name" class="form-control" value="<?= $session->isLoggedIn() ? e($session->getUser()['first_name'] . ' ' . $session->getUser()['last_name']) : '' ?>" required>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-bold small">Contact Phone Number *</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="<?= $session->isLoggedIn() ? e($session->getUser()['phone']) : '' ?>" required>
                        </div>

                        <!-- Email Address -->
                        <div class="col-12">
                            <label for="email" class="form-label fw-bold small">Email Address *</label>
                            <input type="email" name="email" id="email" class="form-control" value="<?= $session->isLoggedIn() ? e($session->getUser()['email']) : '' ?>" required>
                        </div>

                        <!-- Address Line 1 -->
                        <div class="col-12">
                            <label for="address_line1" class="form-label fw-bold small">Shipping Address *</label>
                            <input type="text" name="address_line1" id="address_line1" class="form-control" placeholder="Street Name, Building Number, Flat" required>
                        </div>

                        <!-- Address Line 2 -->
                        <div class="col-12">
                            <label for="address_line2" class="form-label fw-bold small">Address Line 2 (Optional)</label>
                            <input type="text" name="address_line2" id="address_line2" class="form-control" placeholder="District, Landmark">
                        </div>

                        <!-- City -->
                        <div class="col-md-6">
                            <label for="city" class="form-label fw-bold small">City / Region *</label>
                            <input type="text" name="city" id="city" class="form-control" placeholder="e.g. Cairo, Giza, Alexandria" required>
                        </div>

                        <!-- State -->
                        <div class="col-md-6">
                            <label for="state" class="form-label fw-bold small">State / Governorate</label>
                            <input type="text" name="state" id="state" class="form-control" placeholder="e.g. Cairo Governorate">
                        </div>
                    </div>
                </div>

                <!-- Payment Methods Card -->
                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                    <h5 class="fw-bold text-primary mb-3">Payment Method</h5>
                    
                    <div class="form-check mb-3 p-3 border rounded d-flex align-items-center gap-3">
                        <input class="form-check-input ms-0" type="radio" name="payment_method" id="pay-cash" value="cash" checked>
                        <label class="form-check-label fw-bold text-dark mb-0" for="pay-cash">
                            <i class="fas fa-money-bill-wave text-success me-2 fs-5"></i> Cash on Delivery (COD)
                        </label>
                    </div>

                    <div class="form-check mb-3 p-3 border rounded d-flex align-items-center gap-3">
                        <input class="form-check-input ms-0" type="radio" name="payment_method" id="pay-vodafone" value="vodafone_cash">
                        <label class="form-check-label fw-bold text-dark mb-0" for="pay-vodafone">
                            <i class="fas fa-mobile-alt text-danger me-2 fs-5"></i> Vodafone Cash (01044195968)
                        </label>
                    </div>

                    <div class="form-check mb-3 p-3 border rounded d-flex align-items-center gap-3">
                        <input class="form-check-input ms-0" type="radio" name="payment_method" id="pay-instapay" value="instapay">
                        <label class="form-check-label fw-bold text-dark mb-0" for="pay-instapay">
                            <i class="fas fa-university text-info me-2 fs-5"></i> InstaPay
                        </label>
                    </div>

                    <div class="form-check p-3 border rounded d-flex align-items-center gap-3">
                        <input class="form-check-input ms-0" type="radio" name="payment_method" id="pay-card" value="visa">
                        <label class="form-check-label fw-bold text-dark mb-0" for="pay-card">
                            <i class="fas fa-credit-card text-primary me-2 fs-5"></i> Credit Card / Debit Card (Simulation)
                        </label>
                    </div>

                    <!-- Manual Payment Upload Section -->
                    <div id="manual-payment-upload" class="d-none mt-3 p-3 bg-light rounded border border-dashed">
                        <label for="payment_receipt" class="form-label fw-bold small text-primary mb-2">Upload Transfer Receipt / Screenshot *</label>
                        <input type="file" name="payment_receipt" id="payment_receipt" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1">Please transfer the grand total to Vodafone Cash number <strong>01044195968</strong> or our InstaPay address and upload the receipt screenshot.</small>
                    </div>
                </div>
            </div>

            <!-- Right Column: Summary & Checkout button -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                    <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">Order Verification</h5>
                    
                    <div class="mb-4" style="max-height: 240px; overflow-y: auto;">
                        <?php foreach ($cart['items'] as $item): ?>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="/public/<?= e($item['thumbnail']) ?>" class="rounded" style="width: 45px; height: 45px; object-fit: cover;" onerror="this.src='https://placehold.co/100';">
                                    <div>
                                        <div class="fw-bold small text-dark" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= e($item['name']) ?></div>
                                        <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                                    </div>
                                </div>
                                <span class="fw-bold text-dark small"><?= currency($item['subtotal']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Checkout notes -->
                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold small">Special Instructions (Optional)</label>
                        <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Instructions for courier..."></textarea>
                    </div>

                    <!-- Financials -->
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>Subtotal</span>
                        <span><?= currency($cart['subtotal']) ?></span>
                    </div>

                    <?php if ($cart['discount'] > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-danger small">
                            <span>Discount code</span>
                            <span>- <?= currency($cart['discount']) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>Shipping Courier</span>
                        <span><?= $cart['shipping'] > 0 ? currency($cart['shipping']) : 'FREE' ?></span>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold text-dark">Grand Total</span>
                        <span class="fw-bold text-success fs-5"><?= currency($cart['grand_total']) ?></span>
                    </div>

                    <button type="submit" id="btn-place-order" class="btn btn-primary w-100 py-3 fw-bold">Place Order (Securely)</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function populateAddress(addr) {
        document.getElementById('full_name').value = addr.full_name;
        document.getElementById('phone').value = addr.phone;
        document.getElementById('address_line1').value = addr.address_line1;
        document.getElementById('address_line2').value = addr.address_line2 || '';
        document.getElementById('city').value = addr.city;
        document.getElementById('state').value = addr.state || '';
        
        // Highlight active address card
        $('.address-select-card').removeClass('border-success bg-success-subtle');
        $(event.currentTarget).addClass('border-success bg-success-subtle');
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Show/hide upload section based on payment method
        $('input[name="payment_method"]').on('change', function() {
            var val = $(this).val();
            if (val === 'vodafone_cash' || val === 'instapay') {
                $('#manual-payment-upload').removeClass('d-none');
                $('#payment_receipt').prop('required', true);
            } else {
                $('#manual-payment-upload').addClass('d-none');
                $('#payment_receipt').prop('required', false);
            }
        });

        $('#checkout-form').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btn-place-order');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing Order...');

            var formData = new FormData(this);

            $.ajax({
                url: '/checkout/place-order',
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.success) {
                        showToast('Success', response.message, 'success');
                        setTimeout(() => window.location.href = response.data.redirect, 1500);
                    } else {
                        btn.prop('disabled', false).html('Place Order (Securely)');
                        showToast('Error', response.message, 'danger');
                    }
                },
                error: function() {
                    btn.prop('disabled', false).html('Place Order (Securely)');
                    showToast('Error', 'Connection failed. Please try again.', 'danger');
                }
            });
        });
    });
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
