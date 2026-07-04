<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <div class="col-lg-9 col-md-8">
            <h4 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;">Notifications</h4>

            <div class="card border-0 shadow-sm bg-white" style="border-radius: var(--radius-md);">
                <?php if (empty($notifications)): ?>
                    <div class="p-5 text-center">
                        <i class="far fa-bell-slash text-muted fs-1 mb-3" style="opacity: 0.3;"></i>
                        <h6 class="text-muted fw-semibold">No Notifications Yet</h6>
                        <p class="text-muted small mb-0">We'll notify you about order updates and promotions.</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($notifications as $notif): ?>
                            <div class="list-group-item px-4 py-3 d-flex align-items-start gap-3 <?= !$notif['read_at'] ? 'bg-light' : '' ?>" style="<?= !$notif['read_at'] ? 'border-left: 3px solid var(--bs-primary);' : '' ?>">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                                     style="width: 36px; height: 36px;">
                                    <i class="fas fa-bell text-white small"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-1 fw-semibold text-dark small"><?= e($notif['title'] ?? 'Notification') ?></p>
                                    <p class="mb-1 text-muted small"><?= e($notif['body'] ?? '') ?></p>
                                    <small class="text-muted"><?= time_ago($notif['created_at'] ?? '') ?></small>
                                </div>
                                <?php if (!$notif['read_at']): ?>
                                    <form action="<?= base_url('account/notifications/' . $notif['id'] . '/read') ?>" method="POST" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-primary py-1 px-2 fw-semibold" style="font-size: 0.75rem; border-radius: var(--radius-sm);">
                                            Mark Read
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
