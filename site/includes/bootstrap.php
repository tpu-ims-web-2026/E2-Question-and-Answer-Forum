<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Istanbul');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: DENY');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
require __DIR__.'/../config.php';

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function db(string $sql, array $args = []): PDOStatement {
    global $pdo;
    $st = $pdo->prepare($sql);
    $st->execute($args);
    return $st;
}
function val(array $data, string $key): string { return is_string($data[$key] ?? null) ? trim($data[$key]) : ''; }
function id(array $data, string $key): int {
    return filter_var(val($data, $key), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
}
function length(string $text): int { return preg_match_all('/./us', $text) ?: 0; }
function me(): ?array { return $_SESSION['user'] ?? null; }
function admin(): bool { return (me()['role'] ?? '') === 'admin'; }
function allowed($owner): bool { return me() !== null && (admin() || me()['id'] === (int)$owner); }
function redirect(string $url): void { header('Location: '.$url, true, 303); exit; }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function fail(int $status, string $message): void {
    http_response_code($status);
    $title = $status === 404 ? 'Sayfa bulunamadı' : 'İşlem tamamlanamadı';
    require __DIR__.'/header.php';
    echo '<p class="notice">'.e($message).'</p><a href="questions.php">Sorulara dön</a>';
    require __DIR__.'/footer.php';
    exit;
}
function member(): array { if (!me()) { flash('Devam etmek için giriş yap.'); redirect('login.php'); } return me(); }
function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): void { echo '<input type="hidden" name="csrf" value="'.e(token()).'">'; }
function is_post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'; }
function check_post(): void {
    if (!is_post()) { header('Allow: POST'); fail(405,'Bu işlem yalnızca formla yapılabilir.'); }
    if (!hash_equals(token(), val($_POST,'csrf'))) fail(403,'Form doğrulanamadı. Sayfayı yenileyip tekrar dene.');
}
function categories(): array { return db('SELECT id,name FROM categories ORDER BY name')->fetchAll(); }
function error_list(array $errors): void {
    if (!$errors) return;
    echo '<div class="notice error" role="alert"><ul>';
    foreach ($errors as $error) echo '<li>'.e($error).'</li>';
    echo '</ul></div>';
}
function image_filename(string $name): bool { return preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/D', $name) === 1; }
function remove_image(?string $name): void {
    if ($name && image_filename($name) && is_file(__DIR__.'/../uploads/'.$name)) {
        unlink(__DIR__.'/../uploads/'.$name);
    }
}
function upload_image(): ?string {
    $file = $_FILES['image'] ?? [];
    $status = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($status === UPLOAD_ERR_NO_FILE) return null;
    if ($status !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Görsel yüklenemedi. En fazla 1 MB olan bir dosya seç.');
    }
    $size = filesize($file['tmp_name']);
    if (!$size || $size > 1048576) throw new RuntimeException('Görsel en fazla 1 MB olabilir.');
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $shape = @getimagesize($file['tmp_name']);
    $extensions = ['image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp'];
    if (!isset($extensions[$type]) || !$shape || $shape['mime'] !== $type || $shape[0] > 5000 || $shape[1] > 5000) {
        throw new RuntimeException('En fazla 5000 × 5000 boyutunda bir JPEG, PNG veya WebP seç.');
    }
    $name = bin2hex(random_bytes(16)).'.'.$extensions[$type];
    if (!move_uploaded_file($file['tmp_name'], __DIR__.'/../uploads/'.$name)) throw new RuntimeException('Görsel kaydedilemedi.');
    return $name;
}
