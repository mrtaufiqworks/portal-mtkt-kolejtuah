<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/admin-schema.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_name('MTKT_ADMIN');
    session_set_cookie_params(['lifetime'=>0,'path'=>SITE_BASE_PATH === '' ? '/' : SITE_BASE_PATH.'/',
        'secure'=>$secure,'httponly'=>true,'samesite'=>'Strict']);
    ini_set('session.use_strict_mode', '1');
    session_start();
}
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !is_string($_POST['csrf'] ?? null) ||
        !hash_equals(csrf_token(), $_POST['csrf'])) {
        http_response_code(403); exit('Permintaan tidak sah (CSRF). Sila buka semula borang.');
    }
}
function is_admin(): bool { return isset($_SESSION['admin_id']) && is_int($_SESSION['admin_id']); }
function require_admin(): void {
    if (!is_admin()) {header('Location: ' . url('admin/login.php')); exit;}
    if (time() - (int)($_SESSION['last_activity'] ?? 0) > 3600) {
        $_SESSION = []; session_regenerate_id(true);
        header('Location: ' . url('admin/login.php?expired=1')); exit;
    }
    $_SESSION['last_activity'] = time();
}
function admin_go(string $path): never { header('Location: ' . url('admin/' . ltrim($path, '/')), true, 303); exit; }
function flash(string $message, bool $error = false): void {
    $_SESSION['flash'] = ['text'=>$message,'error'=>$error];
}
function show_flash(): void {
    if (!isset($_SESSION['flash'])) return;
    $item = $_SESSION['flash']; unset($_SESSION['flash']);
    echo '<div class="flash ' . ($item['error'] ? 'flash-error' : 'flash-ok') . '">' . e($item['text']) . '</div>';
}
function admin_header(string $title): void {
    $types = cms_types();
    ?><!doctype html><html lang="ms"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#9f1239"><title><?= e($title) ?> · MTKT Admin</title><link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>"><link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>?v=2.0"></head><body>
    <div class="admin-shell"><aside class="sidebar"><a class="admin-brand" href="<?= e(url('admin/dashboard.php')) ?>"><img src="<?= e(asset('img/brand-mark.svg')) ?>" alt=""><span><b>MTKT.</b><small>CONTENT STUDIO</small></span></a>
      <nav aria-label="Menu pentadbir"><a href="<?= e(url('admin/dashboard.php')) ?>">Dashboard</a>
      <?php foreach ($types as $key=>$schema): ?><a href="<?= e(url('admin/content.php?type='.$key)) ?>"><?= e($schema['label']) ?></a><?php endforeach; ?>
      <a href="<?= e(url('admin/settings.php')) ?>">Tetapan Website</a><a href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">Lihat Website ↗</a></nav>
      <form method="post" action="<?= e(url('admin/logout.php')) ?>"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button class="logout" type="submit">Log Keluar</button></form>
    </aside><main class="main"><header class="admin-top"><div><small>MAJLIS TERTINGGI KOLEJ TUAH</small><h1><?= e($title) ?></h1></div><span class="admin-user">@<?= e((string)($_SESSION['admin_username'] ?? 'admin')) ?></span></header><?php show_flash(); ?>
    <?php
}
function admin_footer(): void { echo '</main></div></body></html>'; }
