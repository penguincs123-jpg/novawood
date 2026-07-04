<?php require VIEW_PATH . '/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 col-md-4">
            <?php require VIEW_PATH . '/frontend/account/_sidebar.php'; ?>
        </div>

        <!-- Orders list View -->
        <div class="col-lg-9 col-md-8">
            <h4 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;">My Orders</h4>

            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr class="text-muted small">
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">You have not placed any orders yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><span class="fw-bold text-dark"><?= e($order['order_number']) ?></span></td>
                                        <td><?= format_date($order['created_at']) ?></td>
                                        <td><span class="fw-bold text-dark"><?= currency($order['grand_total']) ?></span></td>
                                        <td>
                                            <span class="badge bg-light text-dark border small text-uppercase"><?= e($order['payment_method']) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= order_status_badge($order['status']) ?> text-white small"><?= ucfirst($order['status']) ?></span>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= base_url('account/orders/' . $order['id']) ?>" class="btn btn-sm btn-secondary px-3" style="border-radius: 20px;">Details</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($pagination['last_page'] > 1): ?>
                    <div class="mt-4">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center mb-0">
                                <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $pagination['current'] - 1 ?>">&laquo;</a>
                                </li>
                                <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                                    <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $pagination['current'] + 1 ?>">&raquo;</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
