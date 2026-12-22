<?php
require_once __DIR__.'/includes/functions.php';
$rawSlug=$_GET['slug']??'';$slug=is_string($rawSlug)?$rawSlug:'';$post=find_by_slug($news,$slug);
if (!$post) {http_response_code(404);$pageTitle='Berita Tidak Ditemui';$activeNav='berita';require __DIR__.'/includes/header.php';page_hero('RALAT 404','Berita Tidak Ditemui','Artikel yang dicari tidak wujud.','Berita');echo '<section class="section"><div class="container"><a class="btn btn-primary" href="'.e(url('berita.php')).'">'.icon('arrow-left').' Kembali ke Berita</a></div></section>';require __DIR__.'/includes/footer.php';exit;}
$pageTitle=$post['title'];$activeNav='berita';$pageDescription=$post['summary'];require __DIR__.'/includes/header.php';
page_hero($post['category'],$post['title'],$post['summary'],'Berita');
?>
<section class="section"><div class="container article-container"><a href="<?= e(url('berita.php')) ?>" class="back-link"><?= icon('arrow-left') ?> Semua berita</a><div class="article-meta"><?= icon('calendar-days') ?> <?= e(display_date($post['date'])) ?> <span>•</span><?= e($post['category']) ?></div><img class="article-cover" src="<?= e(media_url($post['poster'])) ?>" alt="Ilustrasi <?= e($post['title']) ?>"><article class="article-copy"><p class="article-intro"><?= e($post['summary']) ?></p><?php foreach($post['body'] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?></article><a class="text-link" href="<?= e(url('berita.php')) ?>"><?= icon('arrow-left') ?> Kembali ke arkib berita</a></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
