<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {http_response_code(404);exit('Not found');}
require_once __DIR__.'/../includes/db.php';

echo "MTKT FASA 2 - CHECK INSTALL\n==========================\n";
$fail=0;
function check(bool $ok,string $label):void {global $fail;echo ($ok?'[OK] ':'[FAIL] ').$label."\n";if(!$ok)$fail++;}
check(PHP_VERSION_ID>=80100,'PHP 8.1 or newer: '.PHP_VERSION);
check(extension_loaded('pdo_mysql'),'PDO MySQL extension enabled');
check(extension_loaded('fileinfo'),'PHP fileinfo extension enabled');
check(is_dir(__DIR__.'/../uploads') && is_writable(__DIR__.'/../uploads'),'Uploads directory writable');
if(extension_loaded('pdo_mysql')){
 try{
    $pdo=db();check(true,'MySQL connection: '.DB_NAME);
    $tables=['admins','settings','programs','news','gallery_images','directory_links','faqs','org_roles'];
    foreach($tables as $table){$stmt=$pdo->query('SELECT COUNT(*) FROM '.$table);check((bool)$stmt,'Table '.$table);}
    $count=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();check($count>=1,'At least one admin exists');
    check((int)$pdo->query('SELECT COUNT(*) FROM settings')->fetchColumn()>=20,'Settings rows imported');
 }catch(Throwable $e){check(false,'DB check: '.$e->getMessage());}
}
echo $fail===0?"\nREADY FOR LOCAL TESTING\n":"\nFix the failed checks before continuing.\n";
exit($fail===0?0:1);
