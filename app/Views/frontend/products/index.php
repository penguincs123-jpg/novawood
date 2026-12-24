<?php require VIEW_PATH . '/layouts/header.php'; ?>

<?php $ar = locale() === 'ar'; ?>
<section class="nb-page-head">
    <div class="container">
        <h1><?= $ar ? 'كل المنتجات' : 'All products' ?></h1>
        <p><?= $ar ? 'كل قطعة بمقاسها وسعرها. ولو محتاج مقاس مختلف، نعملهولك.' : 'Every piece with its size and price. Need a different size? We can make it.' ?></p>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="nb-toolbar">
            <nav class="nb-filter" aria-label="<?= $ar ? 'الأقسام' : 'Categories' ?>">
                <a href="<?= base_url('products') ?>" aria-current="page"><?= $ar ? 'الكل' : 'All' ?></a>
                <a href="<?= base_url('category/office-furniture') ?>"><?= t('categories.office_furniture') ?></a>
                <a href="<?= base_url('#custom') ?>"><?= $ar ? 'على مقاسك' : 'Made to size' ?></a>
            </nav>
            <form class="nb-search" action="<?= base_url('products') ?>" method="GET" role="search">
                <input type="search" name="q" class="form-control" placeholder="<?= t('nav.search_placeholder') ?>" aria-label="<?= t('nav.search_placeholder') ?>" value="<?= e($search ?? '') ?>">
                <button type="submit" class="btn btn-primary" aria-label="<?= $ar ? 'بحث' : 'Search' ?>"><i class="fas fa-search"></i></button>
            </form>
        </div>
        <div>
            <!-- Products Grid -->
            <div>
                <div class="nb-products mb-5">
                    <?php if (empty($products)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-box-open fs-1 text-muted mb-3"></i>
                            <h4 class="text-muted"><?= locale() === 'ar' ? 'لم يتم العثور على منتجات.' : 'No products found.' ?></h4>
                        </div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <?php require VIEW_PATH . '/frontend/products/_card.php'; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if (isset($pagination) && $pagination['last_page'] > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <?php if ($pagination['has_prev']): ?>
                                <li class="page-item"><a class="page-link text-primary" href="?page=<?= $pagination['current'] - 1 ?><?= $search ? '&q='.urlencode($search) : '' ?>"><?= locale() === 'ar' ? 'السابق' : 'Previous' ?></a></li>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                                <li class="page-item <?= $i === $pagination['current'] ? 'active' : '' ?>">
                                    <a class="page-link <?= $i === $pagination['current'] ? 'bg-primary border-primary' : 'text-primary' ?>" href="?page=<?= $i ?><?= $search ? '&q='.urlencode($search) : '' ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($pagination['has_next']): ?>
                                <li class="page-item"><a class="page-link text-primary" href="?page=<?= $pagination['current'] + 1 ?><?= $search ? '&q='.urlencode($search) : '' ?>"><?= locale() === 'ar' ? 'التالي' : 'Next' ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
