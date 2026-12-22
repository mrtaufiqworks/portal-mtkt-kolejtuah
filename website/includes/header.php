<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? site_setting('site_name');
$pageDescription = $pageDescription ?? 'Portal informasi umum Majlis Tertinggi Kolej Tuah.';
$activeNav = $activeNav ?? 'utama';
$navLinks = [
 ['key'=>'utama','label'=>'Utama','path'=>'index.php'],
 ['key'=>'korporat','label'=>'Korporat','path'=>'korporat.php'],
 ['key'=>'program','label'=>'Program','path'=>'program.php'],
 ['key'=>'berita','label'=>'Berita','path'=>'berita.php'],
 ['key'=>'galeri','label'=>'Galeri','path'=>'galeri.php'],
 ['key'=>'direktori','label'=>'Direktori','path'=>'direktori.php'],
 ['key'=>'hubungi','label'=>'Hubungi','path'=>'hubungi.php'],
];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#9f1239">
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="robots" content="noindex,nofollow"><!-- Tukar selepas pengesahan penerbitan awam -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($pageTitle) ?> | <?= e(site_setting('site_short_name')) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:locale" content="ms_MY">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/favicon.svg')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>?v=2.0.0">
  <script src="<?= e(asset('js/main.js')) ?>?v=2.0.0" defer></script>
  <title><?= e($pageTitle) ?> | <?= e(site_setting('site_short_name')) ?></title>
</head>
<body>
<a class="skip-link" href="#main-content">Langkau ke kandungan utama</a>
<div class="top-strip"><div class="container top-strip-inner"><span><?= icon('shield-check') ?> Portal Informasi Umum Kolej Tuah</span><span class="strip-right"><?= e(site_setting('site_tagline')) ?></span></div></div>
<header class="site-header" id="site-header">
  <div class="container header-inner">
    <a href="<?= e(url('index.php')) ?>" class="brand" aria-label="MTKT — ke laman utama">
      <img src="<?= e(asset('img/brand-mark.svg')) ?>" alt="" width="47" height="47">
      <span class="brand-copy"><strong><?= e(site_setting('site_short_name')) ?><span class="brand-dot">.</span></strong><small><?= e(site_setting('site_name')) ?></small></span>
    </a>
    <nav class="desktop-nav" aria-label="Navigasi utama">
      <?php foreach($navLinks as $nav): ?>
        <a href="<?= e(url($nav['path'])) ?>" <?= $activeNav === $nav['key'] ? 'aria-current="page" class="nav-active"' : '' ?>><?= e($nav['label']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="header-actions">
      <a href="<?= e(url('program.php')) ?>" class="header-cta">Terokai Program <?= icon('arrow-up-right') ?></a>
      <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-nav"><?= icon('menu') ?></button>
    </div>
  </div>
  <nav class="mobile-nav" id="mobile-nav" aria-label="Navigasi mudah alih" inert>
    <div class="container mobile-nav-content">
      <?php foreach($navLinks as $nav): ?>
        <a href="<?= e(url($nav['path'])) ?>" <?= $activeNav === $nav['key'] ? 'aria-current="page" class="mobile-active"' : '' ?>><?= e($nav['label']) ?><?= icon('arrow-up-right') ?></a>
      <?php endforeach; ?>
      <div class="mobile-nav-foot">SATU KOLEJ. SATU KOMUNITI.</div>
    </div>
  </nav>
</header>
<main id="main-content">
