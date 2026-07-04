<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <div class="d-flex align-items-center mb-4">
        <a href="<?= base_url('account/orders') ?>" class="text-decoration-none text-muted me-3">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
        <h4 class="fw-bold text-primary mb-0" style="font-family: 'Outfit', sans-serif;">
            Track Order #<?= e($order['order_number'] ?? '') ?>
        </h4>
    </div>

    <?php if (!$order): ?>
        <div class="alert alert-danger">Order not found.</div>
    <?php else: ?>
        <!-- Status Banner -->
        <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Current Status</span>
                    <h5 class="fw-bold text-dark mt-1 mb-0">
                        <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white py-2 px-3 fs-6">
                            <?= ucfirst($order['status']) ?>
                        </span>
                    </h5>
                </div>
                <div class="text-end">
                    <span class="text-muted small d-block">Order Date</span>
                    <span class="fw-bold text-dark"><?= format_date($order['created_at']) ?></span>
                </div>
            </div>
        </div>

        <!-- Visual Progress Tracker -->
        <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-md);">
            <?php
            $steps = ['pending', 'processing', 'shipped', 'delivered'];
            $stepLabels = ['Order Placed', 'Processing', 'Shipped', 'Delivered'];
            $stepIcons  = ['fa-shopping-cart', 'fa-cogs', 'fa-truck', 'fa-check-circle'];
            $currentIndex = array_search($order['status'], $steps);
            if ($currentIndex === false) $currentIndex = -1;
            ?>
            <div class="d-flex justify-content-between align-items-center position-relative" style="padding: 0 5%;">
                <!-- Progress Line -->
                <div class="position-absolute" style="height: 3px; background: #e9ecef; top: 20px; left: 10%; right: 10%; z-index: 0;"></div>
                <?php if ($currentIndex > 0): ?>
                    <div class="position-absolute bg-success" style="height: 3px; top: 20px; left: 10%; width: <?= min($currentIndex * 33.3, 90) ?>%; z-index: 1;"></div>
                <?php endif; ?>

                <?php foreach ($steps as $i => $step): ?>
                    <?php $done = $i <= $currentIndex; ?>
                    <div class="text-center position-relative" style="z-index: 2;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                             style="width: 40px; height: 40px; background: <?= $done ? '#28a745' : '#e9ecef' ?>; color: <?= $done ? '#fff' : '#adb5bd' ?>;">
                            <i class="fas <?= $stepIcons[$i] ?> small"></i>
                        </div>
                        <span class="small fw-semibold <?= $done ? 'text-dark' : 'text-muted' ?>"><?= $stepLabels[$i] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Status History Timeline -->
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
            <h6 class="fw-bold text-dark mb-4">Tracking History</h6>
            <?php if (!empty($order['status_history'])): ?>
                <div class="position-relative ps-4" style="border-left: 2px solid var(--border-color, #dee2e6);">
                    <?php foreach ($order['status_history'] as $hist): ?>
                        <div class="position-relative mb-4">
                            <div class="position-absolute rounded-circle bg-success"
                                 style="width: 12px; height: 12px; left: -29px; top: 4px; border: 2px solid #fff;"></div>
                            <div class="fw-bold small text-dark"><?= ucfirst($hist['status']) ?></div>
                            <small class="text-muted"><?= format_date($hist['created_at'], 'M j, Y h:i A') ?></small>
                            <?php if ($hist['comment']): ?>
                                <p class="text-muted small mb-0 mt-1"><?= e($hist['comment']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small">No tracking updates yet.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
