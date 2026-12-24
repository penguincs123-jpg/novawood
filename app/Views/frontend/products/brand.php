<?php require VIEW_PATH . '/layouts/header.php'; ?>

<!-- Brand Header -->
<section class="nb-page-head">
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
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-secondary text-decoration-none"><?= t('nav.home') ?></a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('products') ?>" class="text-secondary text-decoration-none"><?= t('nav.shop') ?></a></li>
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
                <h4 class="fw-bold text-dark mb-0"><?= t('cart.products_by_brand', ['brand' => e($brand['name'])]) ?></h4>
                <span class="text-muted small"><?= t('cart.products_found', ['count' => $total]) ?></span>
            </div>
        </div>

        <?php if (empty($products)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm p-5 text-center bg-white" style="border-radius: var(--radius-md);">
                        <div class="py-5">
                            <i class="fas fa-box-open text-muted display-1 mb-4" style="opacity: 0.2;"></i>
                            <h3 class="fw-bold text-dark"><?= locale() === 'ar' ? 'لا توجد منتجات متوفرة' : 'No Products Available' ?></h3>
                            <p class="text-muted"><?= t('cart.no_products_brand') ?></p>
                            <a href="<?= base_url('products') ?>" class="btn btn-primary px-4 py-2 fw-semibold mt-3" style="border-radius: var(--radius-sm);">
                                <?= t('cart.browse_other') ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4">
                <?php foreach ($products as $product): ?>
                    <div class="col">
                        <?php require VIEW_PATH . '/frontend/products/_card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>


            <!-- Pagination -->
            <?php if (!empty($pagination) && $pagination['last_page'] > 1): ?>
                <nav aria-label="Brand products pagination" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= base_url('brand/' . urlencode($brand['slug']) . '?page=' . ($pagination['current'] - 1)) ?>" tabindex="-1"><?= locale() === 'ar' ? 'السابق' : 'Previous' ?></a>
                        </li>
                        <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                            <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                                <a class="page-link" href="<?= base_url('brand/' . urlencode($brand['slug']) . '?page=' . $i) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= base_url('brand/' . urlencode($brand['slug']) . '?page=' . ($pagination['current'] + 1)) ?>"><?= locale() === 'ar' ? 'التالي' : 'Next' ?></a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
