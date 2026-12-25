<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · Soru Meydanı</title>
<link rel="stylesheet" href="assets/style.css">
<script src="assets/forum.js" defer></script>
</head>
<body>
<a class="skip" href="#icerik">İçeriğe geç</a>
<header class="top"><div class="wrap topline">
<a class="brand" href="index.php"><span class="logo" aria-hidden="true">?</span> Soru Meydanı</a>
<nav aria-label="Ana menü">
<a href="questions.php">Soruları keşfet</a>
<?php if (me()): ?>
<a href="my.php">Sorularım</a>
<?php if (admin()): ?><a href="admin.php">Yönetim</a><?php endif; ?>
<form method="post" action="logout.php"><?php csrf_field(); ?><button class="quiet" type="submit">Çıkış</button></form>
<?php else: ?><a href="login.php">Giriş</a><a href="register.php">Kayıt ol</a><?php endif; ?>
</nav></div></header>
<main id="icerik" class="wrap">
<?php if (isset($_SESSION['flash'])): ?><p class="notice" role="status"><?= e($_SESSION['flash']) ?></p><?php unset($_SESSION['flash']); endif; ?>
