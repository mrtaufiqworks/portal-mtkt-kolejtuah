<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
if (PHP_SAPI !== 'cli') header('Cache-Control: no-store, max-age=0');

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string { return SITE_BASE_PATH . '/' . ltrim($path, '/'); }
function asset(string $path): string { return url('assets/' . ltrim($path, '/')); }
function media_url(?string $path, string $fallback = 'assets/img/poster-news.svg'): string {
    $path = trim((string)$path);
    if ($path === '') $path = $fallback;
    if (!preg_match('~^(assets/img/[a-zA-Z0-9._/-]+|uploads/[a-f0-9]{32}\.(?:jpg|png|webp))$~', $path) || str_contains($path, '..')) {
        $path = $fallback;
    }
    return url($path);
}
function icon(string $name, string $class = ''): string {
    if (!preg_match('/^[a-z0-9-]+$/', $name)) return '';
    $class = preg_replace('/[^a-zA-Z0-9 _-]/', '', $class) ?? '';
    return '<svg class="icon ' . e($class) . '" aria-hidden="true" focusable="false"><use href="' . e(asset('img/icons.svg')) . '#' . e($name) . '"></use></svg>';
}
function display_date(string $iso): string {
    $months = [1=>'Jan',2=>'Feb',3=>'Mac',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Ogos',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Dis'];
    try {
        $dt = new DateTimeImmutable($iso);
        return $dt->format('j') . ' ' . $months[(int)$dt->format('n')] . ' ' . $dt->format('Y');
    } catch (Exception $ex) { return ''; }
}
function event_status(array $event): array {
    try {
        $today = new DateTimeImmutable('today');
        $start = new DateTimeImmutable((string)$event['date']);
        $end = new DateTimeImmutable((string)($event['end_date'] ?: $event['date']));
        if ($today < $start) return ['Akan Datang', 'upcoming'];
        if ($today > $end) return ['Selesai', 'done'];
        return ['Sedang Berlangsung', 'ongoing'];
    } catch (Exception $e) { return ['Tidak Ditetapkan', 'done']; }
}
function excerpt(string $value, int $limit = 135): string {
    return function_exists('mb_strlen') && mb_strlen($value,'UTF-8') > $limit
        ? mb_substr($value,0,$limit,'UTF-8') . '…'
        : (strlen($value)>$limit && !function_exists('mb_strlen') ? substr($value,0,$limit).'…' : $value);
}
function program_link(array $program): string { return url('program-detail.php?slug=' . rawurlencode($program['slug'])); }
function news_link(array $post): string { return url('berita-detail.php?slug=' . rawurlencode($post['slug'])); }
function find_by_slug(array $items, string $slug): ?array {
    if (!preg_match('/^[a-z0-9-]{1,80}$/', $slug)) return null;
    foreach ($items as $item) if ($item['slug'] === $slug) return $item;
    return null;
}
function page_hero(string $eyebrow, string $title, string $subtitle, string $current): void { ?>
    <section class="inner-hero" aria-labelledby="page-heading">
      <div class="hero-glow" aria-hidden="true"></div>
      <div class="container inner-hero-content">
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= e(url('index.php')) ?>">Utama</a><?= icon('chevron-right') ?><span aria-current="page"><?= e($current) ?></span></nav>
        <p class="eyebrow eyebrow-light"><span class="eyebrow-dash"></span><?= e($eyebrow) ?></p>
        <h1 id="page-heading"><?= e($title) ?></h1>
        <p class="inner-lead"><?= e($subtitle) ?></p>
      </div><div class="inner-hero-orbit" aria-hidden="true"></div>
    </section>
<?php }
function section_heading(string $tag, string $title, string $desc = ''): void {
    echo '<div class="section-heading"><div><p class="eyebrow"><span class="eyebrow-dash"></span>' . e($tag) . '</p><h2>' . e($title) . '</h2>';
    if ($desc !== '') echo '<p class="section-lead">' . e($desc) . '</p>';
    echo '</div></div>';
}
