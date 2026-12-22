<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle='Korporat'; $activeNav='korporat'; $pageDescription='Kenali pengenalan, visi, misi dan portfolio Majlis Tertinggi Kolej Tuah.';
require __DIR__.'/includes/header.php';
page_hero('KENALI ORGANISASI','Korporat & Kepimpinan','Mengenali peranan, aspirasi serta nilai kepimpinan yang menggerakkan komuniti Kolej Tuah.','Korporat');
?>
<section class="section"><div class="container"><div class="split-layout intro-layout"><div class="reveal"><p class="eyebrow"><span class="eyebrow-dash"></span>SIAPA KAMI</p><h2>Memimpin Dengan Nilai. <span class="red-text">Bergerak Bersama.</span></h2><p class="body-large"><?= e(site_setting('corporate_intro')) ?></p><p>Website ini menjadi saluran maklumat umum dan tidak menggantikan pengumuman rasmi universiti atau pentadbiran kolej.</p><a href="<?= e(url('program.php')) ?>" class="text-link">Lihat aktiviti komuniti <?= icon('arrow-up-right') ?></a></div><div class="corporate-art reveal"><div class="corp-grid"></div><span class="corp-badge">TUAH LEADERSHIP</span><div class="corp-letter">T<span>.</span></div><span class="corp-caption">INTEGRITY • SERVICE • COMMUNITY</span></div></div></div></section>
<section class="section section-muted"><div class="container"><div class="section-heading reveal"><div><p class="eyebrow"><span class="eyebrow-dash"></span>HALA TUJU</p><h2>Visi, Misi & <span class="red-text">Nilai Teras.</span></h2></div></div><div class="vision-grid"><div class="vision-card reveal"><span class="vision-icon"><?= icon('target') ?></span><span class="vision-number">01 / VISI</span><h3><?= e(site_setting('vision_title')) ?></h3><p><?= e(site_setting('vision_body')) ?></p></div><div class="vision-card reveal"><span class="vision-icon"><?= icon('flag') ?></span><span class="vision-number">02 / MISI</span><h3><?= e(site_setting('mission_title')) ?></h3><p><?= e(site_setting('mission_body')) ?></p></div><div class="vision-card reveal"><span class="vision-icon"><?= icon('heart-handshake') ?></span><span class="vision-number">03 / NILAI</span><h3><?= e(site_setting('values_title')) ?></h3><p><?= e(site_setting('values_body')) ?></p></div></div></div></section>
<section class="section"><div class="container"><div class="section-heading reveal"><div><p class="eyebrow"><span class="eyebrow-dash"></span>STRUKTUR ORGANISASI</p><h2>Portfolio <span class="red-text">Kepimpinan.</span></h2><p class="section-lead">Paparan berdasarkan jawatan.</p></div></div>
<div class="org-chart">
<?php if (!$orgRoles): ?><div class="empty-state"><h3>Struktur belum diterbitkan</h3><p>Struktur jawatan akan dipaparkan selepas dikemas kini oleh MTKT.</p></div><?php else: ?>
<?php foreach ($orgRoles as $i=>$role): ?>
<?php if ($i===0): ?><div class="org-top reveal"><?php elseif ($i===1): ?><div class="org-mid reveal"><?php elseif ($i===2): ?><div class="org-departments"><?php endif; ?>
<div class="org-role <?= $i===0?'org-role-president':'' ?> reveal"><small><?= e($role['role_group']) ?></small><strong><?= e($role['role_name']) ?></strong><span><?= e($role['description']) ?></span></div>
<?php if ($i===0 || $i===1): ?></div><?php endif; ?>
<?php endforeach; ?>
<?php if (count($orgRoles)>2): ?></div><?php endif; ?>
<?php endif; ?>
</div><p class="note-text"><?= e(site_setting('corporate_note')) ?></p>
</div></section>
<section class="section section-muted"><div class="container"><div class="section-heading reveal"><div><p class="eyebrow"><span class="eyebrow-dash"></span>TERAS GERAK KERJA</p><h2>Empat Fokus <span class="red-text">Utama.</span></h2></div></div><div class="focus-grid"><div class="focus-card reveal"><?= icon('heart-handshake') ?><span>01</span><h3>Kebajikan</h3><p>Memupuk ekosistem kolej yang prihatin dan saling menyokong.</p></div><div class="focus-card reveal"><?= icon('users') ?><span>02</span><h3>Kepimpinan</h3><p>Mengasah potensi kepimpinan melalui pendedahan dan pengalaman.</p></div><div class="focus-card reveal"><?= icon('calendar-days') ?><span>03</span><h3>Penglibatan</h3><p>Menyatukan komuniti melalui program dan aktiviti berfaedah.</p></div><div class="focus-card reveal"><?= icon('sparkles') ?><span>04</span><h3>Inovasi</h3><p>Meningkatkan penyampaian maklumat menerusi pendekatan digital.</p></div></div></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
