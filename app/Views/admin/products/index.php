<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Products Directory</h3>
            <p class="text-muted small mb-0">Manage wood products catalog, update prices, and track status indicators.</p>
        </div>
        <div>
            <a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Product
            </a>
        </div>
    </div>

    <!-- Filters Row -->
    <div class="card border-0 shadow-sm p-3 mb-4 bg-white" style="border-radius: var(--radius-sm);">
        <form method="GET" action="<?= base_url('admin/products') ?>" class="row g-2 g-md-3 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="fas fa-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0" placeholder="Search by name, SKU..." value="<?= e($search) ?>">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (int)$categoryId === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
            </div>

            <div class="col-6 col-md-2">
                <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="card border-0 shadow-sm bg-white" style="border-radius: var(--radius-sm);">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-4">Preview</th>
                        <th>Product Details</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Active</th>
                        <th>Featured</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">No products found match query.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $prod): ?>
                            <tr>
                                <td class="ps-4">
                                    <img src="<?= e(product_image($prod['thumbnail'])) ?>" class="rounded object-fit-cover" style="width: 50px; height: 50px;" onerror="this.src='https://placehold.co/100';">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-0"><?= e($prod['name']) ?></div>
                                    <small class="text-muted">Added: <?= format_date($prod['created_at']) ?></small>
                                </td>
                                <td><code class="text-dark fw-bold"><?= e($prod['sku']) ?></code></td>
                                <td><?= e($prod['category_name']) ?></td>
                                <td>
                                    <?php if ($prod['sale_price']): ?>
                                        <span class="text-danger fw-bold"><?= currency($prod['sale_price']) ?></span>
                                        <br><span class="text-muted text-decoration-line-through small" style="font-size: 0.75rem;"><?= currency($prod['price']) ?></span>
                                    <?php else: ?>
                                        <span class="text-dark fw-bold"><?= currency($prod['price']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($prod['stock_quantity'] <= 5): ?>
                                        <span class="badge bg-danger-subtle text-danger rounded-pill fw-bold"><?= $prod['stock_quantity'] ?> left</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success rounded-pill fw-bold"><?= $prod['stock_quantity'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input status-toggle-switch" type="checkbox" data-id="<?= $prod['id'] ?>" <?= $prod['is_active'] ? 'checked' : '' ?>>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($prod['is_featured']): ?>
                                        <span class="badge bg-warning text-white small"><i class="fas fa-star"></i> Featured</span>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?= base_url('admin/products/' . $prod['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form class="delete-product-form" action="<?= base_url('admin/products/' . $prod['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <?php if ($pagination['last_page'] > 1): ?>
            <div class="card-footer bg-white border-0 py-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current'] - 1 ?>&q=<?= e($search) ?>&category_id=<?= $categoryId ?>" aria-label="Previous">&laquo;</a>
                        </li>
                        <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                            <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&q=<?= e($search) ?>&category_id=<?= $categoryId ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current'] + 1 ?>&q=<?= e($search) ?>&category_id=<?= $categoryId ?>" aria-label="Next">&raquo;</a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Toggle Active AJAX switch
        $('.status-toggle-switch').on('change', function() {
            const id = $(this).data('id');
            const token = '<?= csrf_token() ?>';
            
            $.post('<?= base_url('admin/products') ?>/' + id + '/toggle', { _csrf_token: token }, function(response) {
                if (response.success) {
                    // Flash success alert dynamically
                    if (window.showToast) window.showToast('Success', response.message, 'success');
                } else {
                    if (window.showToast) window.showToast('Error', response.message, 'danger');
                }
            });
        });
    });
</script>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
