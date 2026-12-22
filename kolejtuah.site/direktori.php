<?php
require_once __DIR__.'/includes/functions.php';
$pageTitle='Direktori';$activeNav='direktori';$pageDescription='Direktori portal maklumat, panduan, aktiviti dan perkhidmatan umum kolej.';
require __DIR__.'/includes/header.php';
page_hero('SATU HAB MAKLUMAT','Direktori Tuah','Pusat pautan berguna untuk meneroka maklumat, perkhidmatan dan panduan yang berkaitan.','Direktori');
?>
<section class="section"><div class="container"><div class="section-heading reveal"><div><p class="eyebrow"><span class="eyebrow-dash"></span>AKSES MUDAH</p><h2>Semua Dalam <span class="red-text">Satu Tempat.</span></h2><p class="section-lead">Pautan yang disediakan membawa kepada halaman portal atau laman universiti.</p></div></div><?php if (!$directory): ?><div class="empty-state"><h3>Belum ada pautan diterbitkan</h3><p>Sila semak semula kemudian.</p></div><?php endif; ?><div class="directory-grid"><?php foreach($directory as $item): $href=$item['external']?$item['href']:url($item['href']); ?><a class="directory-card reveal" href="<?= e($href) ?>" <?= $item['external']?'target="_blank" rel="noopener noreferrer"':'' ?>><span class="directory-icon"><?= icon($item['icon']) ?></span><small><?= e($item['category']) ?></small><h3><?= e($item['name']) ?></h3><p><?= e($item['description']) ?></p><span class="directory-arrow"><?= icon($item['external']?'external-link':'arrow-up-right') ?></span></a><?php endforeach; ?></div>
<div class="directory-note reveal"><div><?= icon('info') ?><strong>Maklumat tempahan & felo bertugas</strong></div><p>Fungsi tempahan yang memerlukan data individu dan senarai telefon petugas tidak dimasukkan dalam portal awam ini. Pautan ke perkhidmatan rasmi boleh ditambah selepas diluluskan oleh pengurusan kolej, tanpa menyimpan maklumat tersebut dalam MySQL portal.</p></div>
</div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
