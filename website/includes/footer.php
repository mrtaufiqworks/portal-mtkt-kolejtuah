</main>
<footer class="site-footer">
 <div class="container">
  <div class="footer-top">
   <div class="footer-about">
    <a href="<?= e(url('index.php')) ?>" class="brand brand-footer"><img src="<?= e(asset('img/brand-mark.svg')) ?>" alt="" width="51" height="51"><span class="brand-copy"><strong><?= e(site_setting('site_short_name')) ?><span class="brand-dot">.</span></strong><small><?= e(site_setting('site_name')) ?></small></span></a>
    <p><?= e(site_setting('footer_description')) ?></p>
    <span class="footer-pill"><?= icon('shield-check') ?> Laman sesawang rasmi MTKT</span>
   </div>
   <div class="footer-links"><h3>Pautan Pantas</h3><a href="<?= e(url('korporat.php')) ?>">Kenali MTKT</a><a href="<?= e(url('program.php')) ?>">Program & Aktiviti</a><a href="<?= e(url('berita.php')) ?>">Berita & Hebahan</a><a href="<?= e(url('galeri.php')) ?>">Galeri</a></div>
   <div class="footer-links"><h3>Maklumat</h3><a href="<?= e(url('direktori.php')) ?>">Direktori</a><a href="<?= e(url('hubungi.php')) ?>">Hubungi & FAQ</a><a href="https://www.upnm.edu.my/" target="_blank" rel="noopener noreferrer">Portal UPNM <?= icon('external-link') ?></a></div>
   <div class="footer-last"><h3>Komuniti Tuah</h3><p><?= e(site_setting('site_tagline')) ?></p><span class="footer-monogram">T<span>.</span></span></div>
  </div>
  <div class="footer-bottom"><span>© <?= date('Y') ?> <?= e(site_setting('site_name')) ?>. Hak cipta terpelihara.</span><span>Direka untuk masa depan komuniti Tuah <?= icon('heart') ?></span><a href="#main-content" class="back-top">Kembali ke atas <?= icon('arrow-up') ?></a></div>
 </div>
</footer>
</body>
</html>
