<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 bg-light">
    <div class="container">
        <!-- Breadcrumb / Header -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-secondary text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active text-primary" aria-current="page">Search</li>
                    </ol>
                </nav>
                <h1 class="h2 fw-bold text-primary" style="font-family: 'Outfit', sans-serif;">
                    Search Results for "<?= e($q) ?>"
                </h1>
                <p class="text-muted small">
                    Found <?= (int)$total ?> product<?= $total !== 1 ? 's' : '' ?> matching your search.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Search Results -->
            <div class="col-12">
                <?php if (empty($products)): ?>
                    <div class="card border-0 shadow-sm p-5 text-center bg-white" style="border-radius: var(--radius-md);">
                        <div class="py-5">
                            <i class="fas fa-search text-muted display-1 mb-4" style="opacity: 0.2;"></i>
                            <h3 class="fw-bold text-dark">No Products Found</h3>
                            <p class="text-muted mx-auto" style="max-width: 450px;">
                                We couldn't find anything matching "<strong><?= e($q) ?></strong>". Try checking for spelling mistakes, using more general terms, or adjusting your keywords.
                            </p>
                            <a href="<?= base_url('products') ?>" class="btn btn-primary px-4 py-2 fw-semibold mt-3" style="border-radius: var(--radius-sm);">
                                Browse All Products
                            </a>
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
                                        <div class="mb-2">
                                            <span class="text-muted small fw-semibold uppercase"><?= e($product['category_name'] ?? 'Woodwork') ?></span>
                                        </div>
                                        <h5 class="card-title fw-bold mb-2">
                                            <a href="<?= base_url('products/' . $product['slug']) ?>" class="text-dark text-decoration-none hover-primary">
                                                <?php
                                                    // Highlight Name
                                                    $name = e($product['name']);
                                                    if ($q !== '') {
                                                        $name = preg_replace('/(' . preg_quote(e($q), '/') . ')/i', '<mark class="bg-warning text-dark p-0">$1</mark>', $name);
                                                    }
                                                    echo $name;
                                                ?>
                                            </a>
                                        </h5>
                                        <p class="card-text text-muted small flex-grow-1 mb-3">
                                            <?php
                                                // Highlight short description
                                                $desc = e($product['short_description'] ?? '');
                                                if ($q !== '') {
                                                    $desc = preg_replace('/(' . preg_quote(e($q), '/') . ')/i', '<mark class="bg-warning text-dark p-0">$1</mark>', $desc);
                                                }
                                                echo truncate($desc, 120);
                                            ?>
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
                        <nav aria-label="Search results pagination" class="mt-5">
                            <ul class="pagination justify-content-center">
                                <!-- Previous -->
                                <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= base_url('search?q=' . urlencode($q) . '&page=' . ($pagination['current'] - 1)) ?>" tabindex="-1">Previous</a>
                                </li>
                                
                                <!-- Numbers -->
                                <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                                    <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                                        <a class="page-link" href="<?= base_url('search?q=' . urlencode($q) . '&page=' . $i) ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>

                                <!-- Next -->
                                <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= base_url('search?q=' . urlencode($q) . '&page=' . ($pagination['current'] + 1)) ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
