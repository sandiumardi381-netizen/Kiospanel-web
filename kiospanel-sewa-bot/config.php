<?php
declare(strict_types=1);
session_start();

define('APP_NAME', 'KiosPanel Sewa Bot');
define('APP_URL', 'https://example.com'); // Ganti dengan URL panel kamu, tanpa slash di akhir
define('DB_HOST', 'localhost');
define('DB_NAME', 'kiospanel_sewa');
define('DB_USER', 'root');
define('DB_PASS', '');

define('PAYMENT_INSTRUCTIONS', "Transfer ke rekening/QRIS milik usaha kamu.\nCantumkan nomor order pada berita transfer. Unggah bukti pembayaran di halaman Pesanan.");

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function logged_in(): bool { return isset($_SESSION['user']['id']); }
function require_login(): void { if (!logged_in()) { header('Location: '.APP_URL.'/login.php'); exit; } }
function is_admin(): bool { return logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin'; }
function require_admin(): void { require_login(); if (!is_admin()) { http_response_code(403); exit('Akses ditolak'); } }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Token keamanan tidak valid. Muat ulang halaman.');
    }
}
function flash(string $msg, string $type='success'): void { $_SESSION['flash'] = [$msg,$type]; }
function get_flash(): ?array { $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
function money(int|float $n): string { return 'Rp'.number_format((float)$n,0,',','.'); }
