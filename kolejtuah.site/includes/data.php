<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

// MySQL is the ONLY source of public editorial content. Drafts are never displayed.
// No PHP mock-content fallback exists, even when tables contain zero published rows.
$conn = db_or_fail();
try {
    $settings = $conn->query('SELECT setting_key, setting_value FROM settings')
        ->fetchAll(PDO::FETCH_KEY_PAIR);
    $programs = $conn->query('SELECT slug,title,category,date,end_date,time,venue,poster,summary,description FROM programs WHERE published=1 ORDER BY (date < CURRENT_DATE()) ASC,date ASC,id DESC')->fetchAll();
    $news = $conn->query('SELECT slug,title,category,date,poster,summary,body FROM news WHERE published=1 ORDER BY date DESC,id DESC')->fetchAll();
    $faqs = $conn->query('SELECT question,answer FROM faqs WHERE published=1 ORDER BY sort_order,id')->fetchAll();
    $directory = $conn->query('SELECT icon,category,name,description,href,external FROM directory_links WHERE published=1 ORDER BY sort_order,id')->fetchAll();
    $gallery = $conn->query('SELECT title,category,alt_text,image_path FROM gallery_images WHERE published=1 ORDER BY sort_order,id DESC')->fetchAll();
    $orgRoles = $conn->query('SELECT role_name,role_group,description FROM org_roles WHERE published=1 ORDER BY sort_order,id')->fetchAll();
} catch (Throwable $e) {
    error_log('MTKT public content query failed: ' . $e->getMessage());
    http_response_code(503);
    echo 'Portal sedang diselenggara. Semak schema MySQL dan jalankan import SQL Fasa 2.';
    exit;
}
foreach ($programs as &$program) $program['description'] = paragraphs($program['description']);
unset($program);
foreach ($news as &$post) $post['body'] = paragraphs($post['body']);
unset($post);

function paragraphs(?string $text): array {
    $text = trim((string)$text);
    return $text === '' ? [] : (preg_split('/\R\s*\R/u', $text) ?: [$text]);
}
function site_setting(string $key, string $fallback = ''): string {
    global $settings;
    return (string)($settings[$key] ?? $fallback);
}
