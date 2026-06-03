<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_samesite', 'Lax');

    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }

    session_start();
}

define('APP_NAME', 'Zans Decor Smart Calculator Pro');
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\') === '' ? '' : rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));
define('DB_HOST', getenv('ZANS_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('ZANS_DB_NAME') ?: 'zans_decor');
define('DB_USER', getenv('ZANS_DB_USER') ?: 'root');
define('DB_PASS', getenv('ZANS_DB_PASS') ?: '');
define('DB_PORT', getenv('ZANS_DB_PORT') ?: '3306');
define('DB_CHARSET', 'utf8mb4');

function render_database_error(): never
{
    http_response_code(500);
    $host = htmlspecialchars((string) DB_HOST, ENT_QUOTES, 'UTF-8');
    $db = htmlspecialchars((string) DB_NAME, ENT_QUOTES, 'UTF-8');

    echo <<<HTML
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Database belum terhubung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="card border-0 shadow-sm mx-auto" style="max-width:760px">
            <div class="card-body p-4 p-md-5">
                <span class="badge bg-danger mb-3">Database Error</span>
                <h1 class="h3 fw-bold">Koneksi database belum berhasil.</h1>
                <p class="text-muted mb-4">Aplikasi sudah berjalan, tetapi MySQL belum bisa diakses. Pastikan database <strong>{$db}</strong> sudah dibuat, file <code>database/database.sql</code> sudah di-import, dan kredensial di <code>config/config.php</code> sudah sesuai.</p>
                <div class="alert alert-primary mb-0">
                    Host aktif: <strong>{$host}</strong><br>
                    Database aktif: <strong>{$db}</strong>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
HTML;
    exit;
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    render_database_error();
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah(float $value): string
{
    return 'Rp ' . number_format($value, 0, ',', '.');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function log_activity(PDO $pdo, ?int $userId, string $activity): void
{
    $stmt = $pdo->prepare('INSERT INTO activity_logs (user_id, aktivitas) VALUES (?, ?)');
    $stmt->execute([$userId, mb_substr($activity, 0, 255)]);
}

function json_response(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function number_input(string $key, float $default = 0): float
{
    $raw = $_POST[$key] ?? $default;

    if (is_string($raw)) {
        $value = trim(str_replace(' ', '', $raw));
        $hasComma = str_contains($value, ',');
        $hasDot = str_contains($value, '.');

        if ($hasComma && $hasDot) {
            $value = strrpos($value, ',') > strrpos($value, '.')
                ? str_replace(['.', ','], ['', '.'], $value)
                : str_replace(',', '', $value);
        } elseif ($hasComma) {
            $value = str_replace(',', '.', $value);
        }
    } else {
        $value = (string) $raw;
    }

    return max(0, (float) $value);
}
