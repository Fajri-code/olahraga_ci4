<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.4);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .login-header {
            background: linear-gradient(135deg,#4e54c8,#8f94fb);
            padding: 36px 32px 28px;
            text-align: center;
        }
        .logo-circle {
            width: 64px; height: 64px;
            background: rgba(255,255,255,.2);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
        .login-body { padding: 32px; }
        .form-control:focus { border-color: #4e54c8; box-shadow: 0 0 0 .2rem rgba(78,84,200,.2); }
        .btn-login {
            background: linear-gradient(135deg,#4e54c8,#8f94fb);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 10px;
            border-radius: 10px;
            transition: opacity .2s;
        }
        .btn-login:hover { opacity: .9; color: #fff; }
        .input-group-text { background: #f8f9fa; border-right: 0; }
        .form-control { border-left: 0; }
        .form-control:focus + * { border-color: #4e54c8; }
        .eye-btn { background: #f8f9fa; border: 1px solid #dee2e6; border-left: 0; cursor: pointer; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <div class="logo-circle">
            <i class="bi bi-dribbble text-white fs-3"></i>
        </div>
        <h5 class="text-white fw-bold mb-1">Sport Center</h5>
        <p class="text-white opacity-75 small mb-0">Panel Admin — Sistem Reservasi Lapangan</p>
    </div>

    <div class="login-body">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small">
                <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 small">
                <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login/attempt') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="username"
                           class="form-control <?= $validation->hasError('username') ? 'is-invalid' : '' ?>"
                           value="<?= old('username') ?>" placeholder="Masukkan username" autofocus>
                    <div class="invalid-feedback"><?= $validation->getError('username') ?></div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" id="passwordInput"
                           class="form-control <?= $validation->hasError('password') ? 'is-invalid' : '' ?>"
                           placeholder="Masukkan password">
                    <button type="button" class="eye-btn px-3" onclick="togglePass()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                    <div class="invalid-feedback"><?= $validation->getError('password') ?></div>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="<?= base_url('book') ?>" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Booking
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
