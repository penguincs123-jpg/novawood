<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Contact Messages</h3>
            <p class="text-muted small mb-0">Customer inquiries and contact form submissions.</p>
        </div>
        <?php
            $unread = count(array_filter($messages ?? [], fn($m) => !$m['read_at']));
        ?>
        <?php if ($unread > 0): ?>
            <span class="badge bg-danger px-3 py-2"><?= $unread ?> Unread</span>
        <?php endif; ?>
    </div>

    <?php if ($session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= e($session->getFlash('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm bg-white">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No messages yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <tr class="<?= !$msg['read_at'] ? 'table-warning fw-semibold' : '' ?>">
                                <td class="ps-4">
                                    <div class="small text-dark"><?= e($msg['name']) ?></div>
                                    <?php if (!$msg['read_at']): ?>
                                        <span class="badge bg-danger-subtle text-danger" style="font-size:0.65rem;">NEW</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-muted"><?= e($msg['email']) ?></td>
                                <td class="small"><?= e(truncate($msg['subject'] ?? 'No Subject', 50)) ?></td>
                                <td class="text-center">
                                    <?php
                                        $statusColors = ['new' => 'warning', 'read' => 'info', 'replied' => 'success', 'closed' => 'secondary'];
                                        $s = $msg['status'] ?? 'new';
                                    ?>
                                    <span class="badge bg-<?= $statusColors[$s] ?? 'secondary' ?>-subtle text-<?= $statusColors[$s] ?? 'secondary' ?>"><?= ucfirst($s) ?></span>
                                </td>
                                <td class="text-center text-muted small"><?= date('M j, Y', strtotime($msg['created_at'])) ?></td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?= base_url('admin/messages/' . $msg['id']) ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="<?= base_url('admin/messages/' . $msg['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Delete this message?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>