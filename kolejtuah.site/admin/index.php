<?php
require_once __DIR__.'/../includes/auth.php';
header('Location: '.url(is_admin() ? 'admin/dashboard.php' : 'admin/login.php'), true, 302);
exit;
