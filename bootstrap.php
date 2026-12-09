<?php
session_start();
date_default_timezone_set('Asia/Makassar');
foreach (['Database', 'Validator', 'Notifikasi', 'PengaduanRepository', 'PengaduanService', 'layout'] as $f) {
    require __DIR__ . "/src/$f.php";
}

function e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function input(array $s, string $k): string { return isset($s[$k]) && is_string($s[$k]) ? $s[$k] : ''; }
function ke(string $url): never { header("Location: $url"); exit; }
function flash(array $error, string $sukses = 'Berhasil disimpan.'): void
{
    $_SESSION['flash'] = $error ? ['gagal', implode(' ', $error)] : ['sukses', $sukses];
}
function csrf(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function cekCsrf(): void
{
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], input($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Permintaan ditolak. Muat ulang halaman.');
    }
}
function wajibLogin(): array
{
    return $_SESSION['user'] ?? ke('index.php');
}
function wajibAdmin(): array
{
    $u = wajibLogin();
    if ($u['role'] !== 'admin') { http_response_code(403); exit('Khusus admin.'); }
    return $u;
}

$db = Database::get();
$repo = new PengaduanRepository($db);
$notif = new Notifikasi($db);
$layanan = new PengaduanService($db, $repo, $notif);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
}
