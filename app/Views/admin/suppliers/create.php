<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/suppliers') ?>" class="text-decoration-none">Suppliers</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add Supplier</li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark">Add Supplier</h3>
    </div>

    <?php if ($session->hasFlash('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($session->getFlash('errors') as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm bg-white p-4" style="border-radius: var(--radius-sm); max-width: 800px;">
        <form action="<?= base_url('admin/suppliers') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="row g-3">
                <!-- Name -->
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold small">Supplier Name *</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= e($session->getFlash('old')['name'] ?? '') ?>" placeholder="e.g. Mahmoud Yasser" required>
                </div>

                <!-- Company -->
                <div class="col-md-6">
                    <label for="company" class="form-label fw-semibold small">Company / Brand Name</label>
                    <input type="text" name="company" id="company" class="form-control" value="<?= e($session->getFlash('old')['company'] ?? '') ?>" placeholder="e.g. Yasser Wood Factory">
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?= e($session->getFlash('old')['email'] ?? '') ?>" placeholder="e.g. info@supplier.com">
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="<?= e($session->getFlash('old')['phone'] ?? '') ?>" placeholder="e.g. +20 100 000 0000">
                </div>

                <!-- Country -->
                <div class="col-md-6">
                    <label for="country" class="form-label fw-semibold small">Country</label>
                    <input type="text" name="country" id="country" class="form-control" value="<?= e($session->getFlash('old')['country'] ?? 'Egypt') ?>">
                </div>

                <!-- Active Status -->
                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                        <label class="form-check-label fw-semibold small" for="is_active">Active & Enabled</label>
                    </div>
                </div>

                <!-- Address -->
                <div class="col-12">
                    <label for="address" class="form-label fw-semibold small">Office Address</label>
                    <textarea name="address" id="address" class="form-control" rows="2" placeholder="e.g. Ring road, New Cairo"><?= e($session->getFlash('old')['address'] ?? '') ?></textarea>
                </div>

                <!-- Notes -->
                <div class="col-12">
                    <label for="notes" class="form-label fw-semibold small">Internal Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Additional info or specs..."><?= e($session->getFlash('old')['notes'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Save Supplier</button>
                <a href="<?= base_url('admin/suppliers') ?>" class="btn btn-light px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
