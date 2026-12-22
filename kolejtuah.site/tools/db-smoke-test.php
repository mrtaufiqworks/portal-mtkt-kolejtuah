<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {http_response_code(404);exit('Not found');}
require_once __DIR__.'/../includes/db.php';
$pdo=db();
$slug='smoke-test-'.bin2hex(random_bytes(5));
$pdo->beginTransaction();
try {
    $pdo->prepare('INSERT INTO programs(slug,title,category,date,end_date,time,venue,summary,description,published) VALUES(?,?,?,?,?,?,?,?,?,?)')
    ->execute([$slug,'TEST ONLY','Ujian',date('Y-m-d'),date('Y-m-d'),'','','Temporary DB test','Temporary DB test',0]);
    $stmt=$pdo->prepare('SELECT COUNT(*) FROM programs WHERE published=1 AND slug=?');
    $stmt->execute([$slug]);if((int)$stmt->fetchColumn()!==0)throw new RuntimeException('Draft unexpectedly public');
    $pdo->prepare('UPDATE programs SET published=1 WHERE slug=?')->execute([$slug]);
    $stmt->execute([$slug]);if((int)$stmt->fetchColumn()!==1)throw new RuntimeException('Publish not visible');
    $pdo->prepare('UPDATE programs SET title=? WHERE slug=?')->execute(['EDITED TEST',$slug]);
    $stmt=$pdo->prepare('SELECT title FROM programs WHERE slug=?');$stmt->execute([$slug]);
    if($stmt->fetchColumn()!=='EDITED TEST')throw new RuntimeException('Update failed');
    $pdo->prepare('DELETE FROM programs WHERE slug=?')->execute([$slug]);
    $stmt->execute([$slug]);if($stmt->fetchColumn()!==false)throw new RuntimeException('Delete failed');
    $pdo->rollBack();
    echo "[OK] CREATE / READ / UPDATE / DELETE / DRAFT / PUBLISH. All test changes rolled back.\n";
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();fwrite(STDERR,'[FAIL] '.$e->getMessage()."\n");exit(1);}
