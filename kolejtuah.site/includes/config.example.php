<?php
declare(strict_types=1);

// Only database credentials and non-content application configuration live here.
// Edit these four values to match phpMyAdmin / your hosting control panel.
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'zz_kolejtuah');   // LOCALHOST (XAMPP) - data demo
define('DB_USER', 'root');
define('DB_PASS', '');

// Public site lives in /mtkt-fasa2 on XAMPP or at the domain root on production.
$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$scriptDirectory = preg_replace('~/(admin|tools)$~', '', $scriptDirectory) ?? $scriptDirectory;
define('SITE_BASE_PATH', ($scriptDirectory === '/' || $scriptDirectory === '.') ? '' : rtrim($scriptDirectory, '/'));
date_default_timezone_set('Asia/Kuala_Lumpur');
