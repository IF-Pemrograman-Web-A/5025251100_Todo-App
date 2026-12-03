<?php
// ---------- Loader .env sederhana (tanpa Composer) ----------
function load_env(string $path): void {
    if (!is_readable($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) continue;
        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v);
        if (strlen($v) >= 2 && ($v[0] === '"' || $v[0] === "'") && substr($v, -1) === $v[0]) {
            $v = substr($v, 1, -1);
        }
        $_ENV[$k] = $v;
    }
}

function env(string $key, $default = null) {
    return array_key_exists($key, $_ENV) ? $_ENV[$key] : $default;
}

// Cari .env di folder proyek, lalu satu level di atasnya (di luar public_html = lebih aman)
load_env(__DIR__ . '/.env');
load_env(dirname(__DIR__) . '/.env');

$host    = env('DB_HOST', 'localhost');
$port    = env('DB_PORT', '3306');
$db      = env('DB_NAME', 'db_mytodo');
$user    = env('DB_USER', 'root');
$pass    = env('DB_PASS', '');
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$jwtSecret = env('JWT_SECRET', '');
if (strlen($jwtSecret) < 32 || strpos($jwtSecret, 'isi-dengan') === 0) {
    throw new RuntimeException('JWT_SECRET belum diatur di .env (minimal 32 karakter, bukan placeholder).');
}

define('JWT_SECRET', $jwtSecret);
define('JWT_TTL', (int) env('JWT_TTL', 60 * 60 * 24));
define('UPLOAD_DIR', __DIR__ . '/assets/uploads/');
define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024);

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}