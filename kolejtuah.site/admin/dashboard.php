<?php
require_once __DIR__.'/../includes/auth.php'; require_admin();
$counts = [];
foreach (cms_types() as $type=>$schema) {
    $counts[$type] = db()->query('SELECT COUNT(*) AS total, SUM(CASE WHEN published=1 THEN 1 ELSE 0 END) AS live FROM '.$type)->fetch();
}
admin_header('Dashboard');
?><div class="admin-intro"><h2>Pusat Pengurusan Portal</h2><p>Kandungan awam dibaca terus daripada MySQL. Rekod draf tidak dipaparkan kepada pelawat.</p></div><div class="stats-grid">
<?php foreach(cms_types() as $type=>$schema): ?><a class="stat-card" href="<?= e(url('admin/content.php?type='.$type)) ?>"><span><?= e($schema['label']) ?></span><strong><?= (int)$counts[$type]['live'] ?> <small>diterbitkan</small></strong><span><?= (int)$counts[$type]['total'] ?> rekod keseluruhan</span></a><?php endforeach; ?></div>
<div class="admin-intro"><h2>Mula mengurus</h2><p>Tambahkan Program, Berita, Galeri, Direktori, FAQ dan Jawatan. Kemudian ubah identiti dan teks halaman melalui menu Tetapan Website.</p><a class="btn-primary" href="<?= e(url('admin/settings.php')) ?>">Tetapan Website →</a></div><?php admin_footer(); ?>
