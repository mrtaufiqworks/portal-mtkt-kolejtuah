<?php
require_once __DIR__.'/includes/functions.php';
$pageTitle='Berita & Hebahan';$activeNav='berita';$pageDescription='Berita dan hebahan terkini daripada Portal Digital MTKT.';
$rawQuery=$_GET['cari']??'';
$query=is_string($rawQuery)?substr(trim($rawQuery),0,100):'';
$filtered=array_values(array_filter($news,static fn($n)=>$query===''||stripos($n['title'].' '.$n['summary'].' '.$n['category'],$query)!==false));
require __DIR__.'/includes/header.php';
page_hero('INFO & PENGUMUMAN','Berita & Hebahan','Ikuti berita, pengumuman dan cerita di sebalik inisiatif komuniti Tuah.','Berita');
?>
<section class="section"><div class="container"><div class="section-heading reveal"><div><p class="eyebrow"><span class="eyebrow-dash"></span>ARKIB BERITA</p><h2>Khabar Dari <span class="red-text">Tuah.</span></h2><p class="section-lead">Baca artikel dan hebahan yang telah diterbitkan oleh MTKT.</p></div></div><form class="filter-bar filter-bar-compact" role="search" action="<?= e(url('berita.php')) ?>" method="get"><label class="search-field"><?= icon('search') ?><span class="sr-only">Cari berita</span><input type="search" name="cari" maxlength="100" value="<?= e($query) ?>" placeholder="Cari tajuk atau kategori berita..."></label><button class="btn btn-primary" type="submit">Cari <?= icon('arrow-right') ?></button><a class="filter-reset" href="<?= e(url('berita.php')) ?>">Set semula</a></form><div class="results-count"><?= count($filtered) ?> artikel dipaparkan</div>
<?php if (!$filtered): ?><div class="empty-state"><h3>Tiada berita ditemui</h3><p>Cuba kata kunci lain.</p></div><?php else: ?><div class="card-grid three-col"><?php foreach($filtered as $post): ?><article class="content-card reveal"><a class="card-image" href="<?= e(news_link($post)) ?>"><img src="<?= e(media_url($post['poster'])) ?>" alt="Ilustrasi berita <?= e($post['title']) ?>" loading="lazy"></a><div class="card-body"><div class="card-meta"><?= icon('calendar-days') ?><?= e(display_date($post['date'])) ?><span class="meta-sep">•</span><?= e($post['category']) ?></div><h3><a href="<?= e(news_link($post)) ?>"><?= e($post['title']) ?></a></h3><p><?= e($post['summary']) ?></p><a class="card-link" href="<?= e(news_link($post)) ?>">Baca artikel <?= icon('arrow-up-right') ?></a></div></article><?php endforeach; ?></div><?php endif; ?>
</div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
