<?php
require __DIR__.'/includes/bootstrap.php';
$title = 'Sorular';
$search = val($_GET,'q');
if (length($search) > 100) $search = '';
$category = id($_GET,'category');
$unanswered = val($_GET,'unanswered') === '1';
$page = min(id($_GET,'page') ?: 1, 100000);
$conditions = [];
$args = [];
if ($search !== '') {
    $conditions[] = '(LOCATE(?,q.title)>0 OR LOCATE(?,q.body)>0)';
    array_push($args,$search,$search);
}
if ($category) { $conditions[]='q.category_id=?'; $args[]=$category; }
if ($unanswered) $conditions[]='NOT EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id)';
$where = $conditions ? ' WHERE '.implode(' AND ',$conditions) : '';
$from = ' FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id';
$total = (int)db('SELECT COUNT(*)'.$from.$where,$args)->fetchColumn();
$pages = max(1,(int)ceil($total/12));
$page = min($page,$pages);
$offset = ($page-1)*12;
$rows = db('SELECT q.id,q.title,q.created_at,q.accepted_answer_id,c.name category,u.name author,
    (SELECT COUNT(*) FROM answers a WHERE a.question_id=q.id) answer_count'.$from.$where.
    " ORDER BY q.created_at DESC,q.id DESC LIMIT 12 OFFSET $offset",$args)->fetchAll();
$cats = categories();
require __DIR__.'/includes/header.php';
?>
<div class="row"><h1>Sorular</h1><a class="button" href="question-edit.php">Soru sor</a></div>
<form class="panel filters" method="get">
<label>Ara <input type="search" name="q" maxlength="100" value="<?= e($search) ?>" placeholder="Örn. PDO"></label>
<label>Kategori <select name="category"><option value="">Tümü</option>
<?php foreach ($cats as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= $category===(int)$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select></label>
<label class="check"><input type="checkbox" name="unanswered" value="1" <?= $unanswered?'checked':'' ?>> Yalnızca cevapsız</label>
<button type="submit">Filtrele</button><a href="questions.php">Temizle</a>
</form>
<p class="muted"><?= $total ?> sonuç</p>
<?php require __DIR__.'/includes/cards.php'; ?>
<?php if ($pages>1): ?><nav class="row" aria-label="Sayfalar">
<?php foreach ([$page-1=>'Önceki',$page+1=>'Sonraki'] as $n=>$label): if ($n>=1 && $n<=$pages): ?>
<a href="?<?= e(http_build_query(['q'=>$search,'category'=>$category,'unanswered'=>(int)$unanswered,'page'=>$n])) ?>"><?= e($label) ?></a>
<?php endif; endforeach; ?><span><?= $page ?> / <?= $pages ?></span></nav><?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
