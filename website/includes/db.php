<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function db_or_fail(): PDO {
    try { return db(); }
    catch (Throwable $e) {
        error_log('MTKT database connection failed: ' . $e->getMessage());
        http_response_code(503);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><html lang="ms"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Portal MTKT</title><body style="font-family:system-ui;padding:3rem;max-width:680px;margin:auto"><h1>Portal sedang diselenggara</h1><p>Sambungan pangkalan data belum tersedia. Sila semak konfigurasi MySQL atau cuba semula kemudian.</p></body></html>';
        exit;
    }
}
