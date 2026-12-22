<?php
http_response_code(404);
require_once __DIR__.'/includes/functions.php';
$pageTitle='Halaman Tidak Ditemui';$activeNav='';
require __DIR__.'/includes/header.php';
page_hero('RALAT 404','Halaman Tidak Ditemui','Pautan ini tidak tersedia atau mungkin telah berubah.','404');
?>
<section class="section"><div class="container empty-state"><h2>Kembali ke halaman utama</h2><p>Gunakan menu navigasi untuk meneroka portal MTKT.</p><a class="btn btn-primary" href="<?= e(url('index.php')) ?>">Ke Halaman Utama <?= icon('arrow-up-right') ?></a></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
