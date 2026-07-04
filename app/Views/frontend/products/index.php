<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12" data-aos="fade-up">
                <h1 class="display-4 fw-bold text-primary mb-3" style="font-family: 'Outfit', sans-serif;">Shop Luxury Furniture</h1>
                <p class="lead text-muted" style="max-width: 600px;">Explore our premium collection of luxury furniture pieces.</p>
            </div>
        </div>

        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4" data-aos="fade-right">
                <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white p-4">
                    <h5 class="fw-bold mb-3">Search</h5>
                    <form action="<?= base_url('products') ?>" method="GET">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= e($search ?? '') ?>">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="row g-4 mb-5">
                    <?php if (empty($products)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-box-open fs-1 text-muted mb-3"></i>
                            <h4 class="text-muted">No products found.</h4>
                        </div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                                <?php require VIEW_PATH . '/frontend/products/_card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if (isset($pagination) && $pagination['last_page'] > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <?php if ($pagination['has_prev']): ?>
                                <li class="page-item"><a class="page-link text-primary" href="?page=<?= $pagination['current'] - 1 ?><?= $search ? '&q='.urlencode($search) : '' ?>">Previous</a></li>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                                <li class="page-item <?= $i === $pagination['current'] ? 'active' : '' ?>">
                                    <a class="page-link <?= $i === $pagination['current'] ? 'bg-primary border-primary' : 'text-primary' ?>" href="?page=<?= $i ?><?= $search ? '&q='.urlencode($search) : '' ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($pagination['has_next']): ?>
                                <li class="page-item"><a class="page-link text-primary" href="?page=<?= $pagination['current'] + 1 ?><?= $search ? '&q='.urlencode($search) : '' ?>">Next</a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
