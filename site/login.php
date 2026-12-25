<?php
require __DIR__.'/includes/bootstrap.php';
if (me()) redirect('questions.php');
$title = 'Giriş';
$email = '';
$errors = [];
if (is_post()) {
    check_post();
    $email = val($_POST,'email');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $account = filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($email)<=254
        ? db('SELECT id,name,email,password_hash,role FROM users WHERE email=?',[$email])->fetch()
        : false;
    if ($account && strlen($password)<=72 && password_verify($password,$account['password_hash'])
        && ($allowDemoLogin || (!in_array($account['email'],['uye@example.test','yonetici@example.test'],true)
             || !in_array($password,['ForumUye!2026','ForumYonetici!2026'],true)))) {
        session_regenerate_id(true);
        unset($_SESSION['csrf']);
        $_SESSION['user']=['id'=>(int)$account['id'],'name'=>$account['name'],'role'=>$account['role']];
        flash('Hoş geldin, '.$account['name'].'.');
        redirect('questions.php');
    }
    $errors[]='E-posta veya parola hatalı.';
}
require __DIR__.'/includes/header.php';
?>
<h1>Giriş yap</h1><?php error_list($errors); ?>
<form class="panel form" method="post">
<?php csrf_field(); ?><label for="email">E-posta</label><input id="email" type="email" name="email" maxlength="254" required autocomplete="username" value="<?= e($email) ?>">
<label for="password">Parola</label><input id="password" type="password" name="password" required maxlength="72" autocomplete="current-password">
<button type="submit">Giriş yap</button><a href="register.php">Hesabın yok mu? Kayıt ol</a></form>
<?php require __DIR__.'/includes/footer.php'; ?>
