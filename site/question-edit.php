<?php
require __DIR__.'/includes/bootstrap.php';
$user = member();
$qid = id($_GET,'id');
$q = $qid ? db('SELECT * FROM questions WHERE id=?',[$qid])->fetch() : ['title'=>'','body'=>'','category_id'=>0,'image_path'=>null];
if (!$q) fail(404,'Soru bulunamadı.');
if ($qid && !allowed($q['user_id'])) fail(403,'Bu soruyu düzenleme yetkin yok.');
$errors = [];
$cats = categories();
$oldImage = $q['image_path'];
if (is_post()) {
    // A request above the server's POST limit arrives without fields.
    if (!$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 1048576) fail(413,'Yükleme, sunucunun izin verdiği boyutu aşıyor.');
    check_post();
    $q['title'] = val($_POST,'title');
    $q['body'] = val($_POST,'body');
    $q['category_id'] = id($_POST,'category');
    if (length($q['title']) < 8 || length($q['title']) > 180) $errors[]='Başlık 8–180 karakter olmalı.';
    if (length($q['body']) < 15 || length($q['body']) > 10000) $errors[]='Soru metni 15–10.000 karakter olmalı.';
    if (!in_array($q['category_id'],array_map('intval',array_column($cats,'id')),true)) $errors[]='Geçerli bir kategori seç.';
    if (!$errors) {
        $new = null;
        try {
            $new = upload_image();
            $image = $new ?? (isset($_POST['remove_image']) ? null : $oldImage);
            if ($qid) {
                db('UPDATE questions SET category_id=?,title=?,body=?,image_path=? WHERE id=?',
                   [$q['category_id'],$q['title'],$q['body'],$image,$qid]);
            } else {
                db('INSERT INTO questions(user_id,category_id,title,body,image_path) VALUES(?,?,?,?,?)',
                   [$user['id'],$q['category_id'],$q['title'],$q['body'],$image]);
                $qid = (int)$pdo->lastInsertId();
            }
        } catch (PDOException $ex) {
            remove_image($new);
            $errors[]='Soru kaydedilemedi. Kategoriyi kontrol edip tekrar dene.';
        } catch (RuntimeException $ex) { $errors[]=$ex->getMessage(); }
        if (!$errors) {
            if ($oldImage !== $image) remove_image($oldImage);
            flash('Soru kaydedildi.');
            redirect('question.php?id='.$qid);
        }
    }
}
$title = $qid ? 'Soruyu düzenle' : 'Soru sor';
require __DIR__.'/includes/header.php';
?>
<h1><?= e($title) ?></h1>
<?php error_list($errors); ?>
<form class="panel form" method="post" enctype="multipart/form-data" data-question-form>
<?php csrf_field(); ?>
<label for="category">Kategori</label>
<select id="category" name="category" required><option value="">Seç</option>
<?php foreach ($cats as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (int)$q['category_id']===(int)$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option><?php endforeach; ?>
</select>
<label for="title">Başlık</label>
<input id="title" name="title" required minlength="8" maxlength="180" value="<?= e($q['title']) ?>">
<label for="body">Soru</label>
<textarea id="body" name="body" required minlength="15" maxlength="10000" rows="7" aria-describedby="counter"><?= e($q['body']) ?></textarea>
<small id="counter" class="muted"></small>
<label for="image">Görsel eki <span class="muted">(isteğe bağlı, en fazla 1 MB)</span></label>
<input type="file" name="image" id="image" accept="image/png,image/jpeg,image/webp">
<?php if ($oldImage): ?><label><input type="checkbox" name="remove_image" value="1"> Mevcut görseli kaldır</label><?php endif; ?>
<button type="submit">Kaydet</button>
</form>
<?php require __DIR__.'/includes/footer.php'; ?>
