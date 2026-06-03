<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

attempt_remember_login($pdo);

function require_login(): void
{
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Akses ditolak.');
    }
}
