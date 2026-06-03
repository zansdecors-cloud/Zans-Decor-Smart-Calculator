<?php
require_once __DIR__ . '/modules/middleware.php';
require_login();
$user = current_user(); $message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $nama = trim(strip_tags($_POST['nama'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($nama !== '') {
        if ($password !== '') {
            $pdo->prepare('UPDATE users SET nama = ?, password = ? WHERE id = ?')->execute([$nama, password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        } else {
            $pdo->prepare('UPDATE users SET nama = ? WHERE id = ?')->execute([$nama, $user['id']]);
        }
        $_SESSION['user']['nama'] = $nama;
        log_activity($pdo, (int)$user['id'], 'Memperbarui profil');
        $message = 'Profil berhasil diperbarui.';
    }
}
$pageTitle = 'Profil Pengguna';
require __DIR__ . '/views/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-7"><div class="panel"><h5>Profil Akun</h5><?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="nama" value="<?= e(current_user()['nama']) ?>" required></div><div class="mb-3"><label class="form-label">Email</label><input class="form-control" value="<?= e(current_user()['email']) ?>" disabled></div><div class="mb-3"><label class="form-label">Role</label><input class="form-control" value="<?= e(current_user()['role']) ?>" disabled></div><div class="mb-3"><label class="form-label">Password Baru</label><input class="form-control" type="password" name="password" placeholder="Kosongkan jika tidak diganti"></div><button class="btn btn-primary">Simpan Profil</button></form></div></div></div>
<?php require __DIR__ . '/views/footer.php'; ?>
