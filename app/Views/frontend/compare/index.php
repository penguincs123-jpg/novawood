<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 bg-light" style="min-height: 80vh;">
    <div class="container">
        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-secondary text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Compare</li>
            </ol>
        </nav>

        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="fw-bold text-primary mb-0" style="font-family: 'Outfit', sans-serif;">Product Comparison</h2>
                <?php if (!empty($products)): ?>
                    <form action="<?= base_url('compare/clear') ?>" method="POST" class="m-0">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                            <i class="far fa-trash-alt me-1"></i> Clear List
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($products)): ?>
            <div class="card border-0 shadow-sm p-5 text-center bg-white" style="border-radius: var(--radius-md);">
                <div class="py-5">
                    <i class="fas fa-columns text-muted display-1 mb-4" style="opacity: 0.2;"></i>
                    <h3 class="fw-bold text-dark">Comparison List is Empty</h3>
                    <p class="text-muted mx-auto" style="max-width: 450px;">
                        Add products to compare their features, prices, and specifications side-by-side.
                    </p>
                    <a href="<?= base_url('products') ?>" class="btn btn-primary px-4 py-2 fw-semibold mt-3" style="border-radius: var(--radius-sm);">
                        Browse Products
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm overflow-hidden bg-white compare-table-wrap" style="border-radius: var(--radius-md);">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0" style="min-width: 600px;">
                        <tbody>
                            <!-- Product Name & Remove Button -->
                            <tr>
                                <th style="width: 20%; background-color: #fcfcfc;" class="fw-bold text-secondary">Product</th>
                                <?php foreach ($products as $product): ?>
                                    <td class="p-4 text-center" style="width: <?= 80 / count($products) ?>%;">
                                        <div class="position-relative mb-3">
                                            <!-- Remove button -->
                                            <form action="<?= base_url('compare/remove') ?>" method="POST" class="position-absolute top-0 end-0">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" title="Remove">
                                                    <i class="fas fa-times text-white small"></i>
                                                </button>
                                            </form>
                                            
                                            <a href="<?= base_url('products/' . $product['slug']) ?>">
                                                <img src="<?= product_image($product['thumbnail'], 'medium') ?>" class="rounded bg-light object-fit-cover mb-3" style="width: 140px; height: 140px;" alt="<?= e($product['name']) ?>">
                                            </a>
                                            <h6 class="fw-bold text-dark mb-1">
                                                <a href="<?= base_url('products/' . $product['slug']) ?>" class="text-dark text-decoration-none hover-primary">
                                                    <?= e($product['name']) ?>
                                                </a>
                                            </h6>
                                            <span class="text-muted small"><?= e($product['sku']) ?></span>
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- Category -->
                            <tr>
                                <th style="background-color: #fcfcfc;" class="fw-bold text-secondary">Category</th>
                                <?php foreach ($products as $product): ?>
                                    <td class="p-3 text-center"><?= e($product['category_name'] ?? 'General') ?></td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- Price -->
                            <tr>
                                <th style="background-color: #fcfcfc;" class="fw-bold text-secondary">Price</th>
                                <?php foreach ($products as $product): ?>
                                    <td class="p-3 text-center">
                                        <?php if (!empty($product['sale_price']) && (float)$product['sale_price'] < (float)$product['price']): ?>
                                            <span class="text-muted text-decoration-line-through small me-2"><?= currency($product['price']) ?></span>
                                            <strong class="text-danger fs-5"><?= currency($product['sale_price']) ?></strong>
                                        <?php else: ?>
                                            <strong class="text-primary fs-5"><?= currency($product['price']) ?></strong>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- Material / Wood Type -->
                            <tr>
                                <th style="background-color: #fcfcfc;" class="fw-bold text-secondary">Material</th>
                                <?php foreach ($products as $product): ?>
                                    <td class="p-3 text-center"><?= e($product['material'] ?: ($product['wood_type'] ?: 'Solid Wood')) ?></td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- Dimensions -->
                            <tr>
                                <th style="background-color: #fcfcfc;" class="fw-bold text-secondary">Dimensions</th>
                                <?php foreach ($products as $product): ?>
                                    <td class="p-3 text-center"><?= e($product['dimensions'] ?: 'N/A') ?></td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- Color -->
                            <tr>
                                <th style="background-color: #fcfcfc;" class="fw-bold text-secondary">Color</th>
                                <?php foreach ($products as $product): ?>
                                    <td class="p-3 text-center"><?= e($product['color'] ?: 'N/A') ?></td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- Weight -->
                            <tr>
                                <th style="background-color: #fcfcfc;" class="fw-bold text-secondary">Weight</th>
                                <?php foreach ($products as $product): ?>
                                    <td class="p-3 text-center"><?= !empty($product['weight']) ? $product['weight'] . ' kg' : 'N/A' ?></td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- Actions -->
                            <tr>
                                <th style="background-color: #fcfcfc;" class="fw-bold text-secondary">Action</th>
                                <?php foreach ($products as $product): ?>
                                    <td class="p-4 text-center">
                                        <form action="<?= base_url('cart/add') ?>" method="POST" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold w-100" style="border-radius: var(--radius-sm);">
                                                <i class="fas fa-shopping-cart me-1"></i> Add To Cart
                                            </button>
                                        </form>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
