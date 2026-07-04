<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? e($title) : 'Admin Login — Nova Wood' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #0b192c;
            --accent-green: #4e6c50;
        }
        body {
            background-color: #0b192c;
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            padding: 40px 30px;
        }
        .form-control:focus {
            border-color: var(--accent-green);
            box-shadow: 0 0 0 0.25rem rgba(78, 108, 80, 0.25);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <i class="fas fa-user-shield text-success fs-1 mb-2"></i>
            <h4 class="fw-bold text-dark">NOVA WOOD</h4>
            <span class="badge bg-dark text-white px-3 py-2">Management Portal</span>
        </div>

        <?php if ($session->hasFlash('error')): ?>
            <div class="alert alert-danger border-0 small py-2 mb-3">
                <i class="fas fa-exclamation-circle me-1"></i> <?= $session->getFlash('error') ?>
            </div>
        <?php endif; ?>
        
        <?php if ($session->hasFlash('success')): ?>
            <div class="alert alert-success border-0 small py-2 mb-3">
                <i class="fas fa-check-circle me-1"></i> <?= $session->getFlash('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="email" class="form-label fw-bold small text-muted">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="far fa-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control" placeholder="admin@novawood.com" value="<?= isset($_SESSION['_flash']['old']['email']) ? e($_SESSION['_flash']['old']['email']) : '' ?>" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-bold small text-muted">Security Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold" style="background-color: var(--primary-dark); border-color: var(--primary-dark);">
                Authenticate Portal
            </button>
        </form>
    </div>

</body>
</html>
