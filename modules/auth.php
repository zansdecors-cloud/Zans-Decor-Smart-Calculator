<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';

function login_user(PDO $pdo, string $email, string $password, bool $remember = false): bool
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'aktif' LIMIT 1");
    $stmt->execute([filter_var($email, FILTER_SANITIZE_EMAIL)]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'nama' => $user['nama'],
        'email' => $user['email'],
        'role' => $user['role'],
        'foto' => $user['foto'],
    ];

    if ($remember) {
        $token = bin2hex(random_bytes(32));
        $pdo->prepare('UPDATE users SET remember_token = ? WHERE id = ?')->execute([hash('sha256', $token), $user['id']]);
        setcookie('remember_zans', $user['id'] . ':' . $token, time() + (86400 * 30), '/', '', !empty($_SERVER['HTTPS']), true);
    }

    log_activity($pdo, (int) $user['id'], 'Login ke sistem');
    return true;
}

function attempt_remember_login(PDO $pdo): void
{
    if (isset($_SESSION['user']) || empty($_COOKIE['remember_zans'])) {
        return;
    }

    [$id, $token] = array_pad(explode(':', $_COOKIE['remember_zans'], 2), 2, '');
    if (!ctype_digit($id) || $token === '') {
        return;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND status = 'aktif' LIMIT 1");
    $stmt->execute([(int) $id]);
    $user = $stmt->fetch();

    if ($user && hash_equals((string) $user['remember_token'], hash('sha256', $token))) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role'],
            'foto' => $user['foto'],
        ];
    }
}

function logout_user(PDO $pdo): void
{
    $user = current_user();
    if ($user) {
        $pdo->prepare('UPDATE users SET remember_token = NULL WHERE id = ?')->execute([$user['id']]);
        log_activity($pdo, (int) $user['id'], 'Logout dari sistem');
    }
    setcookie('remember_zans', '', time() - 3600, '/', '', !empty($_SERVER['HTTPS']), true);
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }
    session_destroy();
}
