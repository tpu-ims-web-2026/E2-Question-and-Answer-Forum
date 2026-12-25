<?php
declare(strict_types=1);

// Set hosted values only in the uploaded copy, never in the repository or ZIP.
$local = PHP_SAPI === 'cli-server' || in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost','127.0.0.1'], true);
$host = $local ? '127.0.0.1' : '***';
$name = $local ? 'e2_forum' : '***';
$user = $local ? 'root' : '***';
$pass = $local ? '' : '***';
$host = getenv('E2_DB_HOST') ?: $host;
$name = getenv('E2_DB_NAME') ?: $name;
$user = getenv('E2_DB_USER') ?: $user;
$pass = getenv('E2_DB_PASS') !== false ? getenv('E2_DB_PASS') : $pass;
$allowDemoLogin = $local || getenv('E2_ALLOW_DEMO_LOGIN') === '1';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log('E2 database connection failed.');
    http_response_code(503);
    exit('Veritabanı bağlantısı kurulamadı. Kurulum rehberindeki ayarları kontrol et.');
}
