<?php
require __DIR__.'/includes/bootstrap.php';
if (me()) redirect('questions.php');
$title = 'Kayıt';
$name = $email = '';
$errors = [];
if (is_post()) {
    check_post();
    $name = val($_POST,'name'); $email = strtolower(val($_POST,'email'));
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (length($name)<2 || length($name)>80) $errors[]='Görünen ad 2–80 karakter olmalı.';
    if (strlen($email)>254 || !filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Geçerli bir e-posta yaz.';
    if (strlen($password)<8 || strlen($password)>72 || str_contains($password,chr(0))) $errors[]='Parola 8–72 bayt olmalı.';
    if (!$errors) {
        try {
            db('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,\'member\')',
               [$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            flash('Hesap açıldı. Giriş yapabilirsin.');
            redirect('login.php');
        } catch (PDOException $ex) { $errors[]='Bu e-posta kullanılıyor veya hesap kaydedilemedi.'; }
    }
}
require __DIR__.'/includes/header.php';
?>
<h1>Kayıt ol</h1><?php error_list($errors); ?>
<form class="panel form" method="post">
<?php csrf_field(); ?><label for="name">Görünen ad</label><input id="name" name="name" required minlength="2" maxlength="80" value="<?= e($name) ?>">
<label for="email">E-posta</label><input id="email" type="email" name="email" maxlength="254" required autocomplete="username" value="<?= e($email) ?>">
<label for="password">Parola</label><input id="password" type="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password">
<button type="submit">Hesap aç</button></form>
<?php require __DIR__.'/includes/footer.php'; ?>
