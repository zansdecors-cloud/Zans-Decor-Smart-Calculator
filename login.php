<?php
require_once __DIR__ . '/modules/auth.php';
attempt_remember_login($pdo);
if (current_user()) { redirect('dashboard.php'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Token keamanan tidak valid.';
    } elseif (login_user($pdo, trim($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''), isset($_POST['remember']))) {
        redirect('dashboard.php');
    } else {
        $error = 'Email atau password salah.';
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login - <?= e(APP_NAME) ?></title><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body class="login-page"><main class="login-card"><div class="text-center mb-4"><div class="login-logo"><i class="fa-solid fa-calculator"></i></div><h1>Zans Decor Smart Calculator Pro</h1><p>Masuk untuk mengelola kalkulasi bisnis gorden.</p></div><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post" novalidate><?= csrf_field() ?><div class="mb-3"><label class="form-label">Email</label><input class="form-control form-control-lg" type="email" name="email" value="<?= e($_POST['email'] ?? 'admin@zansdecor.local') ?>" required></div><div class="mb-3"><label class="form-label">Password</label><input class="form-control form-control-lg" type="password" name="password" placeholder="admin123" required></div><div class="d-flex justify-content-between align-items-center mb-4"><label class="form-check"><input class="form-check-input" type="checkbox" name="remember"> <span class="form-check-label">Remember login</span></label></div><button class="btn btn-primary btn-lg w-100" type="submit"><i class="fa-solid fa-right-to-bracket"></i> Login</button></form></main></body></html>
