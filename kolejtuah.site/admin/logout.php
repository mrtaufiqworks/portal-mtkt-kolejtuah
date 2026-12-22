<?php
require_once __DIR__ . '/../includes/auth.php';
verify_csrf();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', ['expires'=>time()-3600,'path'=>$p['path'],'secure'=>$p['secure'],'httponly'=>true,'samesite'=>'Strict']);
}
session_destroy();
header('Location: ' . url('admin/login.php'), true, 303);
exit;
