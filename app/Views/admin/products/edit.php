<?php $enable_image_cropper = true; ?>
<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <!-- Header -->
    <div class="mb-4">
        <a href="<?= base_url('admin/products') ?>" class="text-decoration-none small text-muted"><i class="fas fa-arrow-left me-1"></i> Back to Products</a>
        <h3 class="fw-bold text-dark mt-2">Edit Product details</h3>
        <p class="text-muted small">Update properties, override prices, configure inventory tags, and catalog filters.</p>
    </div>

    <form action="<?= base_url('admin/products/' . $product['id']) ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row g-4">
            <!-- Left Column: Fields -->
            <div class="col-lg-8">
                <!-- Core Description Card -->
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                    <h5 class="fw-bold text-primary mb-3">Product Description</h5>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold small">Product Name *</label>
                        <input type="text" name="name" id="name" class="form-control" value="<?= e($product['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label fw-bold small">Short Description</label>
                        <textarea name="short_description" id="short_description" class="form-control" rows="2"><?= e($product['short_description'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold small">Detailed Description</label>
                        <textarea name="description" id="description" class="form-control" rows="6"><?= e($product['description'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Pricing & Stock Card -->
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                    <h5 class="fw-bold text-primary mb-3">Pricing & Stock Settings</h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="price" class="form-label fw-bold small">Retail Price (EGP) *</label>
                            <input type="number" step="0.01" name="price" id="price" class="form-control" value="<?= e($product['price']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="sale_price" class="form-label fw-bold small">Sale Price (EGP)</label>
                            <input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control" value="<?= e($product['sale_price'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="cost_price" class="form-label fw-bold small">Supplier Cost Price (EGP)</label>
                            <input type="number" step="0.01" name="cost_price" id="cost_price" class="form-control" value="<?= e($product['cost_price'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Current Stock (Update in Inventory tab)</label>
                            <input type="text" class="form-control bg-light" value="<?= $product['stock_quantity'] ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="low_stock_alert" class="form-label fw-bold small">Low Stock Alert Limit</label>
                            <input type="number" name="low_stock_alert" id="low_stock_alert" class="form-control" value="<?= $product['low_stock_alert'] ?>">
                        </div>
                    </div>
                </div>

                <!-- Variants & Specifications Card -->
                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm);">
                    <h5 class="fw-bold text-primary mb-3">Material & Dimensions Settings</h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="wood_type" class="form-label fw-bold small">Wood Type</label>
                            <input type="text" name="wood_type" id="wood_type" class="form-control" value="<?= e($product['wood_type'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="material" class="form-label fw-bold small">Material Structure</label>
                            <input type="text" name="material" id="material" class="form-control" value="<?= e($product['material'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="color" class="form-label fw-bold small">Color Shade</label>
                            <input type="text" name="color" id="color" class="form-control" value="<?= e($product['color'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="dimensions" class="form-label fw-bold small">Dimensions (W x D x H cm)</label>
                            <input type="text" name="dimensions" id="dimensions" class="form-control" value="<?= e($product['dimensions'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="warranty" class="form-label fw-bold small">Warranty</label>
                            <input type="text" name="warranty" id="warranty" class="form-control" value="<?= e($product['warranty'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings & Uploads -->
            <div class="col-lg-4">
                <!-- Thumbnail Image upload -->
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                    <h5 class="fw-bold text-primary mb-3">Product Thumbnail</h5>

                    <div class="mb-2 text-center">
                        <div class="nw-thumb-preview-wrap">
                            <img id="image-preview" src="<?= $product['thumbnail'] ? asset($product['thumbnail']) : 'https://placehold.co/300x300?text=Upload+Image' ?>" alt="Product preview" onerror="this.src='https://placehold.co/300x300';">
                        </div>
                        <input
                            type="file"
                            name="thumbnail"
                            id="thumbnail-input"
                            class="form-control"
                            accept="image/*"
                            data-image-cropper
                            data-crop-preview="#image-preview"
                            data-crop-trigger="#btn-recrop-image"
                            data-crop-status="#crop-status-badge"
                            data-crop-aspect="1">
                        <div class="d-grid mt-2">
                            <button type="button" id="btn-recrop-image" class="btn btn-outline-success btn-sm <?= $product['thumbnail'] ? '' : 'd-none' ?>">
                                <i class="fas fa-crop-alt me-1"></i> قص / تعديل الصورة / Crop Image
                            </button>
                        </div>
                        <span id="crop-status-badge" class="d-none" dir="rtl"></span>
                        <div class="form-text mt-2" dir="rtl">عند اختيار صورة جديدة ستفتح نافذة القص تلقائياً، ويمكنك قص الصورة الحالية أيضاً.</div>
                    </div>
                </div>

                <!-- Catalog settings -->
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                    <h5 class="fw-bold text-primary mb-3">Catalog Details</h5>
                    
                    <div class="mb-3">
                        <label for="sku" class="form-label fw-bold small">SKU Barcode Reference *</label>
                        <input type="text" name="sku" id="sku" class="form-control" value="<?= e($product['sku']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="barcode" class="form-label fw-bold small">Universal Barcode</label>
                        <input type="text" name="barcode" id="barcode" class="form-control" value="<?= e($product['barcode'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-bold small">Parent Category *</label>
                        <select name="category_id" id="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= (int)$product['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="brand_id" class="form-label fw-bold small">Brand Partner</label>
                        <select name="brand_id" id="brand_id" class="form-select">
                            <option value="">Select Brand</option>
                            <?php foreach ($brands as $br): ?>
                                <option value="<?= $br['id'] ?>" <?= (int)$product['brand_id'] === (int)$br['id'] ? 'selected' : '' ?>><?= e($br['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="supplier_id" class="form-label fw-bold small">Product Supplier</label>
                        <select name="supplier_id" id="supplier_id" class="form-select">
                            <option value="">Select Supplier</option>
                            <?php foreach ($suppliers as $sup): ?>
                                <option value="<?= $sup['id'] ?>" <?= (int)$product['supplier_id'] === (int)$sup['id'] ? 'selected' : '' ?>><?= e($sup['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Status Promos -->
                <div class="card border-0 shadow-sm p-4 bg-white mb-4" style="border-radius: var(--radius-sm);">
                    <h5 class="fw-bold text-primary mb-3">Publish Indicators</h5>
                    
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= $product['is_active'] ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-bold" for="is_active">Active (Visible in Catalog)</label>
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-bold" for="is_featured">Featured Showcase</label>
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_new_arrival" id="is_new_arrival" value="1" <?= $product['is_new_arrival'] ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-bold" for="is_new_arrival">New Arrival Badge</label>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_best_seller" id="is_best_seller" value="1" <?= $product['is_best_seller'] ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-bold" for="is_best_seller">Best Seller Recommendation</label>
                    </div>
                </div>

                <!-- Submit Card -->
                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold"><i class="fas fa-save me-1"></i> Update Product</button>
            </div>
        </div>
    </form>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
