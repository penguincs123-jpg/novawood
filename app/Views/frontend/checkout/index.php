<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="bg-white border-bottom py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none"><?= t('nav.home') ?></a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('cart') ?>" class="text-decoration-none"><?= t('nav.cart') ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= t('checkout.title') ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <h3 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;"><?= t('checkout.title') ?></h3>

    <form id="checkout-form" method="POST" action="<?= base_url('checkout/place-order') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row g-4">
            <!-- Left Column: Shipping & Billing Details -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
                    <h5 class="fw-bold text-primary mb-4"><?= t('checkout.shipping_info') ?></h5>

                    <!-- Prepopulated Addresses if Logged In -->
                    <?php if ($session->isLoggedIn() && !empty($addresses)): ?>
                        <div class="row g-3 mb-4">
                            <label class="form-label fw-bold small text-muted d-block"><?= locale() === 'ar' ? 'اختر عنواناً محفوظاً' : 'Select Saved Address' ?></label>
                            <?php foreach ($addresses as $addr): ?>
                                <div class="col-md-6">
                                    <div class="card border p-3 address-select-card" style="cursor: pointer; border-radius: var(--radius-sm);" onclick="populateAddress(<?= e(json_encode($addr)) ?>, this)">
                                        <div class="fw-bold small"><?= e($addr['full_name']) ?></div>
                                        <div class="text-muted small mt-1"><?= e($addr['address_line1']) ?>, <?= e($addr['city']) ?></div>
                                        <div class="text-muted small"><?= e($addr['phone']) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label fw-bold small"><?= t('checkout.full_name') ?> *</label>
                            <input type="text" name="full_name" id="full_name" class="form-control" value="<?= $session->isLoggedIn() ? e($session->getUser()['first_name'] . ' ' . $session->getUser()['last_name']) : '' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-bold small"><?= t('checkout.phone') ?> *</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="<?= $session->isLoggedIn() ? e($session->getUser()['phone']) : '' ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label fw-bold small"><?= t('checkout.email') ?> *</label>
                            <input type="email" name="email" id="email" class="form-control" value="<?= $session->isLoggedIn() ? e($session->getUser()['email']) : '' ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="address_line1" class="form-label fw-bold small"><?= t('checkout.address') ?> *</label>
                            <input type="text" name="address_line1" id="address_line1" class="form-control" placeholder="<?= locale() === 'ar' ? 'اسم الشارع، رقم المبنى، رقم الشقة' : 'Street Name, Building Number, Flat' ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="address_line2" class="form-label fw-bold small"><?= t('checkout.address_line2') ?></label>
                            <input type="text" name="address_line2" id="address_line2" class="form-control" placeholder="<?= locale() === 'ar' ? 'المنطقة، علامة مميزة' : 'District, Landmark' ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="city" class="form-label fw-bold small"><?= t('checkout.city') ?> *</label>
                            <input type="text" name="city" id="city" class="form-control" placeholder="<?= locale() === 'ar' ? 'مثال: القاهرة، الجيزة، الإسكندرية' : 'e.g. Cairo, Giza, Alexandria' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="state" class="form-label fw-bold small"><?= t('checkout.state') ?></label>
                            <input type="text" name="state" id="state" class="form-control" placeholder="<?= locale() === 'ar' ? 'مثال: محافظة القاهرة' : 'e.g. Cairo Governorate' ?>">
                        </div>
                    </div>
                </div>

                <!-- Payment Methods Card -->
                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                    <h5 class="fw-bold text-primary mb-3"><?= t('checkout.payment_method') ?></h5>

                    <div class="form-check mb-3 p-3 border rounded d-flex align-items-center gap-3">
                        <input class="form-check-input ms-0" type="radio" name="payment_method" id="pay-cash" value="cash" checked>
                        <label class="form-check-label fw-bold text-dark mb-0" for="pay-cash">
                            <i class="fas fa-money-bill-wave text-success me-2 fs-5"></i> <?= t('checkout.cash_on_delivery') ?>
                        </label>
                    </div>

                    <div class="form-check mb-3 p-3 border rounded d-flex align-items-center gap-3">
                        <input class="form-check-input ms-0" type="radio" name="payment_method" id="pay-vodafone" value="vodafone_cash">
                        <label class="form-check-label fw-bold text-dark mb-0" for="pay-vodafone">
                            <i class="fas fa-mobile-alt text-danger me-2 fs-5"></i> <?= t('checkout.vodafone_cash') ?> <span class="text-muted small">- 01099044970</span>
                        </label>
                    </div>

                    <div class="form-check p-3 border rounded d-flex align-items-center gap-3">
                        <input class="form-check-input ms-0" type="radio" name="payment_method" id="pay-instapay" value="instapay">
                        <label class="form-check-label fw-bold text-dark mb-0" for="pay-instapay">
                            <i class="fas fa-university text-info me-2 fs-5"></i> <?= t('checkout.instapay') ?>
                        </label>
                    </div>

                    <!-- Manual Payment Upload Section -->
                    <div id="manual-payment-upload" class="d-none mt-3 p-3 bg-light rounded border">
                        <label for="payment_receipt" class="form-label fw-bold small text-primary mb-2"><?= t('checkout.upload_receipt') ?> *</label>
                        <input type="file" name="payment_receipt" id="payment_receipt" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1">
                            <?php if (locale() === 'ar'): ?>
                                حوّل إجمالي المبلغ على فودافون كاش <strong dir="ltr">01099044970</strong> أو إنستاباي، وبعدها ارفع صورة إيصال التحويل (بحد أقصى 2 ميجا).
                            <?php else: ?>
                                Transfer the grand total to Vodafone Cash <strong>01099044970</strong> or InstaPay, then upload the receipt screenshot (2 MB maximum).
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Right Column: Summary & Checkout button -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                    <h5 class="fw-bold text-primary mb-4 border-bottom pb-2"><?= t('checkout.order_summary') ?></h5>

                    <div class="mb-4" style="max-height: 240px; overflow-y: auto;">
                        <?php foreach ($cart['items'] as $item): ?>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="<?= e(product_image($item['thumbnail'])) ?>" class="rounded" style="width: 45px; height: 45px; object-fit: cover;" onerror="this.src='https://placehold.co/100';">
                                    <div>
                                        <div class="fw-bold small text-dark" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= e($item['name']) ?></div>
                                        <small class="text-muted"><?= locale() === 'ar' ? 'الكمية:' : 'Qty:' ?> <?= $item['quantity'] ?></small>
                                    </div>
                                </div>
                                <span class="fw-bold text-dark small"><?= currency($item['subtotal']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Order Notes -->
                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold small"><?= t('checkout.notes') ?></label>
                        <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="<?= locale() === 'ar' ? 'تعليمات لشركة الشحن، مثل تفاصيل إضافية للعنوان...' : 'Instructions for courier...' ?>"></textarea>
                    </div>

                    <!-- Financials -->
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
                        <span><?= $cart['shipping'] > 0 ? currency($cart['shipping']) : (locale() === 'ar' ? 'مجاني' : 'FREE') ?></span>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold text-dark"><?= t('cart.grand_total') ?></span>
                        <span class="fw-bold text-success fs-5"><?= currency($cart['grand_total']) ?></span>
                    </div>

                    <button type="submit" id="btn-place-order" class="btn btn-dark w-100 py-3 fw-bold" style="letter-spacing:0.5px;">
                        <i class="fas fa-lock me-1"></i> <?= t('checkout.place_order') ?>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function safeShowToast(title, message, type) {
        if (window.showToast) {
            window.showToast(title, message, type);
        } else {
            console.log("Toast fallback: " + title + " - " + message);
            alert(title + ": " + message);
        }
    }

    function populateAddress(addr, cardEl) {
        document.getElementById('full_name').value     = addr.full_name     || '';
        document.getElementById('phone').value         = addr.phone         || '';
        document.getElementById('address_line1').value = addr.address_line1 || '';
        document.getElementById('address_line2').value = addr.address_line2 || '';
        document.getElementById('city').value          = addr.city          || '';
        document.getElementById('state').value         = addr.state         || '';

        document.querySelectorAll('.address-select-card').forEach(function(card) {
            card.classList.remove('border-success', 'bg-success-subtle');
        });
        cardEl.classList.add('border-success', 'bg-success-subtle');
    }

    document.addEventListener('DOMContentLoaded', function () {
        var paymentInputs = document.querySelectorAll('input[name="payment_method"]');
        var uploadSection = document.getElementById('manual-payment-upload');
        var receiptInput  = document.getElementById('payment_receipt');
        var form          = document.getElementById('checkout-form');
        var btn           = document.getElementById('btn-place-order');

        function toggleUpload() {
            var checkedEl = document.querySelector('input[name="payment_method"]:checked');
            var val = checkedEl ? checkedEl.value : 'cash';
            var needsUpload = (val === 'vodafone_cash' || val === 'instapay');
            if (needsUpload) {
                uploadSection.classList.remove('d-none');
                receiptInput.required = true;
            } else {
                uploadSection.classList.add('d-none');
                receiptInput.required = false;
                receiptInput.value    = '';
            }
        }

        paymentInputs.forEach(function (input) {
            input.addEventListener('change', toggleUpload);
        });

        receiptInput.addEventListener('change', function () {
            var file = this.files[0];
            if (!file) return;
            var allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            if (!allowed.includes(file.type)) {
                safeShowToast('Error', locale() === 'ar' ? 'نوع الملف غير صالح. يرجى رفع صورة (JPG أو PNG).' : 'Invalid file type. Please upload an image (JPG or PNG).', 'danger');
                this.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                safeShowToast('Error', locale() === 'ar' ? 'حجم الملف يتجاوز 2 ميجابايت. يرجى رفع ملف أصغر.' : 'File size exceeds 2 MB. Please upload a smaller file.', 'danger');
                this.value = '';
                return;
            }
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var checkedEl = document.querySelector('input[name="payment_method"]:checked');
            var method = checkedEl ? checkedEl.value : 'cash';
            if ((method === 'vodafone_cash' || method === 'instapay') && !receiptInput.files[0]) {
                safeShowToast('Required', locale() === 'ar' ? 'يرجى رفع إيصال التحويل للمتابعة.' : 'Please upload the transfer receipt to proceed.', 'danger');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Processing...';

            var formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(function (res) {
                var cloned = res.clone();
                return res.json().catch(function () {
                    return cloned.text().then(function (txt) {
                        console.error('[Checkout] Non-JSON response:', txt);
                        throw new Error('Server returned non-JSON response');
                    });
                });
            })
            .then(function (response) {
                if (response.success) {
                    // Force green color - strip all Bootstrap classes, apply custom style
                    btn.className = 'btn w-100 py-3 fw-bold';
                    btn.setAttribute('style', 'letter-spacing:0.5px;background-color:#16a34a;border-color:#16a34a;color:#ffffff;cursor:default;');
                    btn.innerHTML = '<i class="fas fa-check-circle me-2"></i> <?= t('checkout.order_placed') ?>';
                    btn.disabled = true;

                    updateCartBadge(0);
                    safeShowToast('<?= locale() === 'ar' ? 'تم تسجيل الطلب!' : 'Order Placed!' ?>', response.message || (locale() === 'ar' ? 'تم تسجيل طلبك بنجاح!' : 'Your order has been placed successfully!'), 'success');

                    setTimeout(function () {
                        window.location.href = response.data.redirect;
                    }, 2500);

                } else {
                    btn.disabled = false;
                    btn.className = 'btn btn-dark w-100 py-3 fw-bold';
                    btn.style.cssText = 'letter-spacing:0.5px;';
                    btn.innerHTML = '<i class="fas fa-lock me-1"></i> <?= t('checkout.place_order') ?>';
                    safeShowToast('Error', response.message || t('messages.error'), 'danger');
                }
            })
            .catch(function (err) {
                console.error('[Checkout] Fetch error:', err);
                btn.disabled = false;
                btn.className = 'btn btn-dark w-100 py-3 fw-bold';
                btn.style.cssText = 'letter-spacing:0.5px;';
                btn.innerHTML = '<i class="fas fa-lock me-1"></i> <?= t('checkout.place_order') ?>';
                safeShowToast('Connection Error', locale() === 'ar' ? 'حدث خطأ في الشبكة. يرجى المحاولة مرة أخرى.' : 'A network error occurred. Please try again.', 'danger');
            });
        });
    });

    function updateCartBadge(count) {
        var badges = document.querySelectorAll('.cart-count-badge, .cart-badge, #cart-badge');
        badges.forEach(function (badge) {
            badge.textContent = count;
            if (count > 0) {
                badge.classList.remove('d-none');
            } else {
                badge.classList.add('d-none');
            }
        });
    }
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
