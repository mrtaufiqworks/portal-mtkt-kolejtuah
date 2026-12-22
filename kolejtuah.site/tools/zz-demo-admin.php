<?php
declare(strict_types=1);
// ZZ: akaun admin DEMO untuk localhost (dijalankan oleh zz_setup.bat).
if (PHP_SAPI !== 'cli') { http_response_code(404); exit('Not found'); }
require_once __DIR__ . '/../includes/db.php';
$u = 'admin_demo'; $kl = 'Demo-Kolej-2027!';
db()->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)')->execute([$u, password_hash($kl, PASSWORD_DEFAULT)]);
$info = "Portal MTKT (Kolej Tuah) - DEMO localhost\nAwam : http://localhost/zz_kolejtuah/kolejtuah.site/\nAdmin: http://localhost/zz_kolejtuah/kolejtuah.site/admin/login.php\n\nAdmin: $u / $kl\n";
file_put_contents(dirname(__DIR__, 2) . '/zz_LOGIN-INFO.txt', $info);
echo $info;
