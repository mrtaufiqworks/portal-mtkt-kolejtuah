<?php
declare(strict_types=1);
// Local command-line only. Do not expose a public registration/bootstrap form.
if (PHP_SAPI !== 'cli') {http_response_code(404);exit('Not found');}
require_once __DIR__.'/../includes/db.php';
echo "\nMTKT ADMIN SETUP (LOCAL CLI)\n----------------------------\n";
echo "Username (3-50, letters/numbers/underscore/dot/dash): ";
$username=trim((string)fgets(STDIN));
if(!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/',$username)){fwrite(STDERR,"Username tidak sah.\n");exit(1);}
echo "Password (min 12 aksara; input mungkin kelihatan pada terminal): ";
$password=rtrim((string)fgets(STDIN),"\r\n");
if(strlen($password)<12||strlen($password)>1024){fwrite(STDERR,"Password mesti 12-1024 aksara.\n");exit(1);}
echo "Ulang password: ";
$confirmation=rtrim((string)fgets(STDIN),"\r\n");
if(!hash_equals($password,$confirmation)){fwrite(STDERR,"Password tidak sama.\n");exit(1);}
try{$conn=db();$stmt=$conn->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$stmt->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);echo "\nBERJAYA. Login melalui /admin/login.php\n";}
catch(PDOException $e){fwrite(STDERR,"Gagal: semak database atau username sudah wujud.\n");exit(1);}
