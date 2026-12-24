<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="mb-4">
        <a href="/admin/brands" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i> Back to Brands</a>
        <h3 class="fw-bold text-dark mt-2">Edit Brand</h3>
    </div>

    <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: var(--radius-sm); max-width: 600px;">
        <form action="/admin/brands/<?= $brand['id'] ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="name" class="form-label fw-bold small">Brand Name</label>
                <input type="text" name="name" id="name" class="form-control" value="<?= e($brand['name']) ?>" required>
                <?php if (isset($_SESSION['_flash']['errors']['name'])): ?>
                    <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['name'][0] ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label fw-bold small">Description</label>
                <textarea name="description" id="description" rows="3" class="form-control"><?= e($brand['description']) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="sort_order" class="form-label fw-bold small">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control" value="<?= (int) $brand['sort_order'] ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="is_active" class="form-label fw-bold small">Status</label>
                    <select name="is_active" id="is_active" class="form-select">
                        <option value="1" <?= $brand['is_active'] ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= !$brand['is_active'] ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2.5 fw-bold">Update Brand</button>
        </form>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
