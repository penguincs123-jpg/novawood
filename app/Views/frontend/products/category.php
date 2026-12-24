<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="nb-page-head">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>"><?= t('nav.home') ?></a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('products') ?>"><?= t('nav.shop') ?></a></li>
            </ol>
        </nav>
        <h1><?= e(category_label($category['slug'], $category['name'])) ?></h1>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <!-- 1. Filters Sidebar (Left Column) -->
        <div class="col-lg-3 col-md-4 order-2 order-md-1">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-md);">
                <h5 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;"><?= locale() === 'ar' ? 'فلاتر التصفية' : 'Filters' ?></h5>

                <form id="filter-form" method="GET" action="/category/<?= e($category['slug']) ?>">
                    <!-- Hidden field to keep sort order -->
                    <input type="hidden" name="sort" value="<?= e($sort) ?>">

                    <!-- Wood Type Filter -->
                    <?php if (!empty($woodTypes)): ?>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-dark uppercase mb-2"><?= t('cart.filter_wood') ?></h6>
                            <?php foreach ($woodTypes as $wt): ?>
                                <div class="form-check mb-1">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="wood_type" value="<?= e($wt['wood_type']) ?>" id="wt-<?= slug($wt['wood_type']) ?>" <?= $filters['wood_type'] === $wt['wood_type'] ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="wt-<?= slug($wt['wood_type']) ?>">
                                        <?= e($wt['wood_type']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Material Filter -->
                    <?php if (!empty($materials)): ?>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-dark uppercase mb-2"><?= t('cart.filter_material') ?></h6>
                            <?php foreach ($materials as $mat): ?>
                                <div class="form-check mb-1">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="material" value="<?= e($mat['material']) ?>" id="mat-<?= slug($mat['material']) ?>" <?= $filters['material'] === $mat['material'] ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="mat-<?= slug($mat['material']) ?>">
                                        <?= e($mat['material']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Price Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold small text-dark uppercase mb-2"><?= t('cart.filter_price') ?></h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control form-control-sm" placeholder="<?= t('cart.filter_min') ?>" value="<?= e($filters['min_price'] ?? '') ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control form-control-sm" placeholder="<?= t('cart.filter_max') ?>" value="<?= e($filters['max_price'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Stock Status -->
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input filter-checkbox" type="checkbox" name="in_stock" id="in_stock" value="1" <?= $filters['in_stock'] ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-bold" for="in_stock"><?= t('cart.in_stock_only') ?></label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-sm py-2"><?= t('cart.apply_filters') ?></button>
                    <a href="/category/<?= e($category['slug']) ?>" class="btn btn-outline-secondary w-100 btn-sm mt-2 py-2"><?= t('cart.clear_filters') ?></a>
                </form>
            </div>
        </div>

        <!-- 2. Products Grid (Right Column) -->
        <div class="col-lg-9 col-md-8 order-1 order-md-2">
            <!-- Header sorting control -->
            <div class="d-flex justify-content-between align-items-center bg-white p-3 mb-4 shadow-sm" style="border-radius: var(--radius-sm);">
                <div class="small text-muted"><?= t('cart.showing_products', ['count' => count($products), 'total' => $total]) ?></div>
                
                <div class="d-flex align-items-center">
                    <label for="sort-select" class="small text-muted me-2 mb-0 text-nowrap"><?= t('cart.sort_by') ?>:</label>
                    <select id="sort-select" class="form-select form-select-sm" style="width: 180px;">
                        <option value="created_at DESC" <?= $sort === 'created_at DESC' ? 'selected' : '' ?>><?= t('cart.sort_newest') ?></option>
                        <option value="price ASC" <?= $sort === 'price ASC' ? 'selected' : '' ?>><?= t('cart.sort_price_asc') ?></option>
                        <option value="price DESC" <?= $sort === 'price DESC' ? 'selected' : '' ?>><?= t('cart.sort_price_desc') ?></option>
                        <option value="avg_rating DESC" <?= $sort === 'avg_rating DESC' ? 'selected' : '' ?>><?= t('cart.sort_rating') ?></option>
                    </select>
                </div>
            </div>

            <!-- Products listing -->
            <div class="row g-4">
                <?php if (empty($products)): ?>
                    <div class="col-12 py-5 text-center text-muted">
                        <i class="fas fa-search fs-1 mb-3"></i>
                        <h5><?= locale() === 'ar' ? 'لم يتم العثور على منتجات' : 'No Products Found' ?></h5>
                        <p class="small"><?= locale() === 'ar' ? 'حاول إزالة فلاتر التصفية أو تصفح أقسام أخرى.' : 'Try clearing filters or checking other categories.' ?></p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="col-xl-4 col-sm-6" data-aos="fade-up">
                            <?php require VIEW_PATH . '/frontend/products/_card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pagination['last_page'] > 1): ?>
                <nav aria-label="Page navigation" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current'] - 1 ?>&brand=<?= e($filters['brand_id']) ?>&wood_type=<?= e($filters['wood_type']) ?>&material=<?= e($filters['material']) ?>&min_price=<?= e($filters['min_price']) ?>&max_price=<?= e($filters['max_price']) ?>&in_stock=<?= $filters['in_stock'] ? '1' : '' ?>&sort=<?= e($sort) ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        
                        <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                            <li class="page-item <?= $pagination['current'] === $i ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&brand=<?= e($filters['brand_id']) ?>&wood_type=<?= e($filters['wood_type']) ?>&material=<?= e($filters['material']) ?>&min_price=<?= e($filters['min_price']) ?>&max_price=<?= e($filters['max_price']) ?>&in_stock=<?= $filters['in_stock'] ? '1' : '' ?>&sort=<?= e($sort) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current'] + 1 ?>&brand=<?= e($filters['brand_id']) ?>&wood_type=<?= e($filters['wood_type']) ?>&material=<?= e($filters['material']) ?>&min_price=<?= e($filters['min_price']) ?>&max_price=<?= e($filters['max_price']) ?>&in_stock=<?= $filters['in_stock'] ? '1' : '' ?>&sort=<?= e($sort) ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Trigger page refresh on Sort Change
        document.getElementById('sort-select').addEventListener('change', function() {
            const form = document.getElementById('filter-form');
            form.querySelector('input[name="sort"]').value = this.value;
            form.submit();
        });

        // Trigger filters form submission on checkbox clicks immediately
        const checkBoxes = document.querySelectorAll('.filter-checkbox');
        checkBoxes.forEach(function(box) {
            box.addEventListener('change', function() {
                // Remove other empty options to keep clean URLs
                const form = document.getElementById('filter-form');
                form.submit();
            });
        });
    });
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
