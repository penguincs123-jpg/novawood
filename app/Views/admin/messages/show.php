<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= base_url('admin/messages') ?>" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i>Back to Messages</a>
            <h3 class="fw-bold text-dark mt-1">Message from <?= e($message['name']) ?></h3>
        </div>
        <form action="<?= base_url('admin/messages/' . $message['id'] . '/status') ?>" method="POST" class="d-flex gap-2 align-items-center">
            <?= csrf_field() ?>
            <select name="status" class="form-select form-select-sm">
                <?php foreach (['new', 'read', 'replied', 'closed'] as $s): ?>
                    <option value="<?= $s ?>" <?= ($message['status'] ?? 'new') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Update Status</button>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm);">
                <h6 class="fw-bold text-dark mb-4 border-bottom pb-2">
                    <?= e($message['subject'] ?? 'No Subject') ?>
                </h6>
                <p class="text-muted" style="white-space: pre-wrap; line-height: 1.8;"><?= e($message['message']) ?></p>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                <h6 class="fw-bold text-dark mb-3">Sender Details</h6>
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width:42px;height:42px;font-size:1.2rem;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-dark small"><?= e($message['name']) ?></div>
                        <div class="text-muted small"><?= e($message['email']) ?></div>
                    </div>
                </div>
                <?php if (!empty($message['phone'])): ?>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Phone</span>
                        <span><?= e($message['phone']) ?></span>
                    </div>
                <?php endif; ?>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Received</span>
                    <span><?= date('M j, Y H:i', strtotime($message['created_at'])) ?></span>
                </div>
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Read at</span>
                    <span><?= $message['read_at'] ? date('M j, Y H:i', strtotime($message['read_at'])) : '<span class="text-warning">Unread</span>' ?></span>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm);">
                <h6 class="fw-bold text-dark mb-3">Quick Reply</h6>
                <a href="mailto:<?= e($message['email']) ?>?subject=Re: <?= e(rawurlencode($message['subject'] ?? '')) ?>" class="btn btn-outline-primary w-100">
                    <i class="fas fa-reply me-2"></i>Reply via Email
                </a>
                <form action="<?= base_url('admin/messages/' . $message['id'] . '/delete') ?>" method="POST" class="mt-2" onsubmit="return confirm('Delete this message permanently?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="fas fa-trash-alt me-2"></i>Delete Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>