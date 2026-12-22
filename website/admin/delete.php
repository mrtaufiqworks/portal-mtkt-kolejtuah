<?php
require_once __DIR__.'/../includes/auth.php'; require_admin(); verify_csrf();
$type=is_string($_POST['type']??null)?$_POST['type']:'';
$id=filter_var($_POST['id']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) ?: 0;
if (!cms_schema($type) || !$id) {http_response_code(400);exit('Rekod tidak sah.');}
$stmt=db()->prepare('DELETE FROM '.$type.' WHERE id=?');$stmt->execute([$id]);
flash('Rekod telah dipadam.'); admin_go('content.php?type='.$type);
