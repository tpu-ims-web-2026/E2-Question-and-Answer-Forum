<?php
require __DIR__.'/includes/bootstrap.php';
member();
if (!admin()) fail(403,'Bu sayfa yalnızca yöneticilere açık.');
$errors = [];
if (is_post()) {
    check_post();
    $action = val($_POST,'action');
    $cat = id($_POST,'id');
    $name = val($_POST,'name');
    if (in_array($action,['add','rename'],true) && (length($name)<2 || length($name)>80)) {
        $errors[]='Kategori adı 2–80 karakter olmalı.';
    }
    if (!$errors) {
        try {
            if ($action==='add') db('INSERT INTO categories(name) VALUES(?)',[$name]);
            elseif ($action==='rename' && $cat) db('UPDATE categories SET name=? WHERE id=?',[$name,$cat]);
            elseif ($action==='delete' && $cat) db('DELETE FROM categories WHERE id=?',[$cat]);
            else fail(400,'Geçersiz kategori işlemi.');
            flash('Kategori listesi güncellendi.');
            redirect('admin.php');
        } catch (PDOException $e) {
            $errors[]=$action==='delete'?'Bu kategoride soru var. Önce soruları taşı veya kaldır.':'Kategori kaydedilemedi. Aynı adda kategori olabilir.';
        }
    }
}
$title = 'Yönetim';
$cats = categories();
require __DIR__.'/includes/header.php';
?>
<h1>Yönetim</h1>
<p>Buradan kategorileri yönet. Soru veya cevap silmek için <a href="questions.php">soru listesine</a> geç ve ilgili sayfayı aç.</p>
<?php error_list($errors); ?>
<form class="panel form" method="post"><?php csrf_field(); ?>
<input type="hidden" name="action" value="add"><label for="new-category">Yeni kategori</label>
<input id="new-category" name="name" required minlength="2" maxlength="80"><button type="submit">Kategori ekle</button></form>
<h2>Mevcut kategoriler</h2>
<?php foreach ($cats as $c): ?><div class="panel row">
<form class="row" method="post"><?php csrf_field(); ?><input type="hidden" name="action" value="rename"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
<label for="category-<?= (int)$c['id'] ?>">Kategori adı</label><input id="category-<?= (int)$c['id'] ?>" name="name" required minlength="2" maxlength="80" value="<?= e($c['name']) ?>"><button type="submit">Güncelle</button></form>
<form method="post" data-confirm="Kategori silinsin mi?"><?php csrf_field(); ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button type="submit" class="danger">Sil</button></form>
</div><?php endforeach; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
