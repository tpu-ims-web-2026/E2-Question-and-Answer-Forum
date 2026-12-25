<?php
require __DIR__.'/includes/bootstrap.php';
$qid = id($_GET,'id');
$q = db('SELECT q.*,c.name category,u.name author FROM questions q
    JOIN categories c ON c.id=q.category_id JOIN users u ON u.id=q.user_id WHERE q.id=?',[$qid])->fetch();
if (!$q) fail(404,'Soru bulunamadı.');
$answers = db('SELECT a.*,u.name author FROM answers a JOIN users u ON u.id=a.user_id
    WHERE a.question_id=? ORDER BY a.id',[$qid])->fetchAll();
$saved = me() && db('SELECT 1 FROM bookmarks WHERE user_id=? AND question_id=?',[me()['id'],$qid])->fetchColumn();
$title = $q['title'];
require __DIR__.'/includes/header.php';
?>
<p><a href="questions.php">← Sorular</a></p>
<article class="panel question">
<div class="row"><span class="pill"><?= e($q['category']) ?></span><small><?= e($q['author']) ?> · <?= e($q['created_at']) ?></small></div>
<h1><?= e($q['title']) ?></h1>
<p class="prose"><?= e($q['body']) ?></p>
<?php if ($q['image_path'] && image_filename($q['image_path'])): ?><img class="attachment" src="uploads/<?= e($q['image_path']) ?>" alt="Soruya eklenen görsel"><?php endif; ?>
<?php if (me()): ?>
<form method="post" action="bookmark.php">
<?php csrf_field(); ?><input type="hidden" name="question_id" value="<?= $qid ?>"><input type="hidden" name="action" value="<?= $saved?'remove':'add' ?>">
<button class="secondary" type="submit"><?= $saved?'Kaydı kaldır':'Soruyu kaydet' ?></button>
</form>
<?php endif; ?>
<?php if (allowed($q['user_id'])): ?>
<div class="row actions">
<a class="button secondary" href="question-edit.php?id=<?= $qid ?>">Düzenle</a>
<form method="post" action="moderate.php" data-confirm="Bu soru ve bütün cevapları silinsin mi?">
<?php csrf_field(); ?><input type="hidden" name="action" value="delete_question"><input type="hidden" name="id" value="<?= $qid ?>"><button type="submit" class="danger">Soruyu sil</button>
</form></div>
<?php endif; ?>
</article>
<section aria-labelledby="answers"><h2 id="answers">Cevaplar (<?= count($answers) ?>)</h2>
<?php if (!$answers): ?><p>Henüz cevap yok.</p><?php endif; ?>
<?php foreach ($answers as $a): $accepted = (int)$q['accepted_answer_id']===(int)$a['id']; ?>
<article class="panel answer<?= $accepted?' accepted':'' ?>" id="answer-<?= (int)$a['id'] ?>">
<div class="row"><strong><?= e($a['author']) ?></strong><small><?= e($a['created_at']) ?></small>
<?php if ($accepted): ?><span class="solved">✓ Kabul edilen cevap</span><?php endif; ?></div>
<p class="prose"><?= e($a['body']) ?></p>
<div class="row actions">
<?php if (me() && me()['id'] === (int)$q['user_id'] && !$accepted): ?>
<form method="post" action="accept.php"><?php csrf_field(); ?><input type="hidden" name="question_id" value="<?= $qid ?>"><input type="hidden" name="answer_id" value="<?= (int)$a['id'] ?>"><button type="submit" class="secondary">Kabul et</button></form>
<?php endif; ?>
<?php if (allowed($a['user_id'])): ?>
<form method="post" action="moderate.php" data-confirm="Bu cevap silinsin mi?"><?php csrf_field(); ?><input type="hidden" name="action" value="delete_answer"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button type="submit" class="danger">Cevabı sil</button></form>
<?php endif; ?>
</div>
</article>
<?php endforeach; ?>
</section>
<section aria-labelledby="write-answer"><h2 id="write-answer">Cevap yaz</h2>
<?php if (me()): ?>
<form class="panel form" method="post" action="answer.php">
<?php csrf_field(); ?><input type="hidden" name="question_id" value="<?= $qid ?>">
<label for="answer-body">Cevabın</label><textarea id="answer-body" name="body" required minlength="5" maxlength="8000" rows="4"></textarea>
<button type="submit">Cevap gönder</button>
</form>
<?php else: ?><p>Cevap yazmak için <a href="login.php">giriş yap</a>.</p><?php endif; ?>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
