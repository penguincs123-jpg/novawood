<?php require VIEW_PATH . '/layouts/header.php'; ?>

<!-- Brand Header -->
<section class="py-5 bg-light border-bottom">
    <div class="container">
        <div class="row align-items-center g-4">
            <?php if (!empty($brand['logo'])): ?>
                <div class="col-md-2 col-sm-3 text-center text-md-start">
                    <img src="<?= asset($brand['logo']) ?>" class="img-fluid rounded shadow-sm bg-white p-2" style="max-height: 120px; object-fit: contain;" alt="<?= e($brand['name']) ?>">
                </div>
            <?php endif; ?>
            <div class="<?= !empty($brand['logo']) ? 'col-md-10 col-sm-9' : 'col-12' ?> text-center text-sm-start">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-secondary text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('products') ?>" class="text-secondary text-decoration-none">Shop</a></li>
                        <li class="breadcrumb-item active text-primary" aria-current="page"><?= e($brand['name']) ?></li>
                    </ol>
                </nav>
                <h1 class="fw-bold text-primary mb-2" style="font-family: 'Outfit', sans-serif;"><?= e($brand['name']) ?></h1>
                <?php if (!empty($brand['description'])): ?>
                    <p class="text-muted mb-0 max-width-md"><?= e($brand['description']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Brand Products -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="fw-bold text-dark mb-0">Products from <?= e($brand['name']) ?></h4>
                <span class="text-muted small"><?= (int)$total ?> Product<?= $total !== 1 ? 's' : '' ?> Found</span>
            </div>
        </div>

        <?php if (empty($products)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm p-5 text-center bg-white" style="border-radius: var(--radius-md);">
                        <div class="py-5">
                            <i class="fas fa-box-open text-muted display-1 mb-4" style="opacity: 0.2;"></i>
                            <h3 class="fw-bold text-dark">No Products Available</h3>
                            <p class="text-muted">Currently there are no active products under this brand.</p>
                            <a href="<?= base_url('products') ?>" class="btn btn-primary px-4 py-2 fw-semibold mt-3" style="border-radius: var(--radius-sm);">
                                Browse Other Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4">
                <?php foreach ($products as $product): ?>
                    <div class="col">
                        <!-- Product Card -->
                        <div class="card h-100 border-0 shadow-sm overflow-hidden bg-white hover-shadow transition" style="border-radius: var(--radius-md);">
                            <div class="position-relative">
                                <a href="<?= base_url('products/' . $product['slug']) ?>" class="d-block">
                                    <img src="<?= product_image($product['thumbnail'], 'medium') ?>" class="w-100 object-fit-cover" style="height: 250px;" alt="<?= e($product['name']) ?>">
                                </a>
                                <?php if (!empty($product['sale_price']) && (float)$product['sale_price'] < (float)$product['price']): ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-2 py-1 fw-bold" style="border-radius: var(--radius-sm); font-size: 0.75rem;">SALE</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="card-title fw-bold mb-2">
                                    <a href="<?= base_url('products/' . $product['slug']) ?>" class="text-dark text-decoration-none hover-primary">
                                        <?= e($product['name']) ?>
                                    </a>
                                </h5>
                                <p class="card-text text-muted small flex-grow-1 mb-3">
                                    <?= e(truncate($product['short_description'] ?? '', 120)) ?>
                                </p>
                                <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                                    <div>
                                        <?php if (!empty($product['sale_price']) && (float)$product['sale_price'] < (float)$product['price']): ?>
                                            <span class="text-muted text-decoration-line-through small me-2"><?= currency($product['price']) ?></span>
                                            <span class="text-danger fw-bold fs-5"><?= currency($product['sale_price']) ?></span>
                                        <?php else: ?>
                                            <span class="text-primary fw-bold fs-5"><?= currency($product['price']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if (!empty($pagination) && $pagination['last_page'] > 1): ?>
                <nav aria-label="Brand products pagination" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= base_url('brand/' . urlencode($brand['slug']) . '?page=' . ($pagination['current'] - 1)) ?>" tabindex="-1">Previous</a>
                        </li>
                        <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                            <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                                <a class="page-link" href="<?= base_url('brand/' . urlencode($brand['slug']) . '?page=' . $i) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= base_url('brand/' . urlencode($brand['slug']) . '?page=' . ($pagination['current'] + 1)) ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
