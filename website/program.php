<?php
require_once __DIR__.'/includes/functions.php';
$pageTitle='Program & Aktiviti';$activeNav='program';$pageDescription='Senarai program, aktiviti dan takwim Majlis Tertinggi Kolej Tuah.';
$rawCategory = $_GET['kategori'] ?? 'Semua';
$rawQuery = $_GET['cari'] ?? '';
$category = is_string($rawCategory) ? trim($rawCategory) : 'Semua';
$query = is_string($rawQuery) ? substr(trim($rawQuery), 0, 100) : '';
$categories = array_values(array_unique(array_column($programs,'category')));
if ($category !== 'Semua' && !in_array($category,$categories,true)) $category='Semua';
$filtered=array_values(array_filter($programs, static function($p) use ($category,$query){return ($category==='Semua'||$p['category']===$category) && ($query===''||stripos($p['title'].' '.$p['summary'].' '.$p['category'],$query)!==false);}));
require __DIR__.'/includes/header.php';
page_hero('AKTIVITI & PENGLIBATAN','Program & Aktiviti','Teroka inspirasi dan inisiatif yang mencorakkan semangat komuniti Kolej Tuah.','Program');
?>
<section class="section"><div class="container"><div class="section-heading reveal"><div><p class="eyebrow"><span class="eyebrow-dash"></span>PROGRAM TERKINI</p><h2>Terokai <span class="red-text">Aktiviti.</span></h2><p class="section-lead">Gunakan carian dan kategori untuk mencari program yang telah diterbitkan oleh MTKT.</p></div></div>
<form class="filter-bar" action="<?= e(url('program.php')) ?>" method="get" role="search"><label class="search-field"><?= icon('search') ?><span class="sr-only">Cari program</span><input type="search" name="cari" placeholder="Cari nama program..." value="<?= e($query) ?>" maxlength="100"></label><label class="select-field"><span class="sr-only">Kategori program</span><select name="kategori"><option value="Semua">Semua kategori</option><?php foreach($categories as $cat): ?><option value="<?= e($cat) ?>" <?= $category===$cat?'selected':'' ?>><?= e($cat) ?></option><?php endforeach; ?></select><?= icon('chevron-down') ?></label><button class="btn btn-primary" type="submit">Cari <?= icon('arrow-right') ?></button><a class="filter-reset" href="<?= e(url('program.php')) ?>">Set semula</a></form>
<div class="results-count"><?= count($filtered) ?> program dipaparkan</div>
<?php if (!$filtered): ?><div class="empty-state"><?= icon('search') ?><h3>Tiada program dijumpai</h3><p>Cuba gunakan kata carian atau kategori yang berbeza.</p><a class="btn btn-outline" href="<?= e(url('program.php')) ?>">Lihat semua program</a></div><?php else: ?><div class="card-grid three-col"><?php foreach($filtered as $p): $status=event_status($p); ?><article class="content-card reveal"><a class="card-image" href="<?= e(program_link($p)) ?>"><img src="<?= e(media_url($p['poster'])) ?>" alt="Ilustrasi <?= e($p['title']) ?>" loading="lazy"><span class="status-pill status-<?= e($status[1]) ?>"><?= e($status[0]) ?></span></a><div class="card-body"><div class="card-meta"><?= icon('calendar-days') ?><?= e(display_date($p['date'])) ?><span class="meta-sep">•</span><?= e($p['category']) ?></div><h3><a href="<?= e(program_link($p)) ?>"><?= e($p['title']) ?></a></h3><p><?= e($p['summary']) ?></p><a class="card-link" href="<?= e(program_link($p)) ?>">Maklumat program <?= icon('arrow-up-right') ?></a></div></article><?php endforeach; ?></div><?php endif; ?>
</div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
