<?php
require_once __DIR__ . '/../includes/auth.php';
if (is_admin()) admin_go('dashboard.php');
$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username) && strlen($password) <= 1024) {
        $stmt = db()->prepare('SELECT * FROM admins WHERE username=? LIMIT 1');
        $stmt->execute([$username]); $admin = $stmt->fetch();
        if ($admin) {
            $locked = !empty($admin['locked_until']) && strtotime($admin['locked_until']) > time();
            if (!$locked && password_verify($password, $admin['password_hash'])) {
                db()->prepare('UPDATE admins SET failed_attempts=0,locked_until=NULL,last_login_at=NOW() WHERE id=?')->execute([$admin['id']]);
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['last_activity'] = time();
                unset($_SESSION['csrf']);
                admin_go('dashboard.php');
            }
            if (!$locked) {
                $attempts = (int)$admin['failed_attempts'] + 1;
                $until = $attempts >= 5 ? date('Y-m-d H:i:s', time()+900) : null;
                db()->prepare('UPDATE admins SET failed_attempts=?, locked_until=? WHERE id=?')->execute([$until?0:$attempts,$until,$admin['id']]);
            }
        }
    }
    $error = 'Log masuk gagal. Semak username/password atau cuba lagi selepas 15 minit jika akaun terkunci.';
}
?><!doctype html><html lang="ms"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Log Masuk · MTKT Admin</title><link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>?v=2.0"></head><body class="login-body"><main class="login-card"><img class="login-mark" src="<?= e(asset('img/brand-mark.svg')) ?>" alt=""><small>MTKT DIGITAL PORTAL</small><h1>Admin Login</h1><p>Akses terhad kepada pentadbir yang diberi kuasa.</p>
<?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
<?php if (isset($_GET['expired'])): ?><div class="flash flash-error">Sesi tamat. Sila log masuk semula.</div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Username<input type="text" name="username" maxlength="50" autocomplete="username" required autofocus></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button class="btn-primary" type="submit">Log Masuk</button></form><a href="<?= e(url('index.php')) ?>">← Kembali ke portal</a></main></body></html>
