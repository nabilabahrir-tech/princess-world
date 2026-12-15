<?php
/**
 * Konfigurasi aplikasi.
 * Default di bawah cocok untuk XAMPP / Laragon (user root tanpa password).
 * Kalau MySQL-mu beda, ubah di sini saja.
 */
define('DB_HOST', getenv('PW_DB_HOST') ?: 'localhost');
define('DB_USER', getenv('PW_DB_USER') ?: 'root');
define('DB_PASS', getenv('PW_DB_PASS') !== false ? getenv('PW_DB_PASS') : '');
define('DB_NAME', getenv('PW_DB_NAME') ?: 'princess_world');

define('APP_NAME', 'Princess World');
define('APP_DEBUG', false);              // true = tampilkan error PHP (hanya saat belajar)

define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
define('MAX_UPLOAD', 2 * 1024 * 1024);   // 2 MB
define('SESSION_IDLE', 30 * 60);         // admin otomatis logout setelah 30 menit tidak aktif

// BASE_URL dihitung otomatis, jadi project bisa ditaruh di htdocs/princess-world
// maupun dijalankan dengan `php -S localhost:8000`.
$__doc = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$__app = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
define('BASE_URL', rtrim(str_replace($__doc, '', $__app), '/'));
unset($__doc, $__app);
