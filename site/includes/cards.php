<?php if (!$rows): ?>
<p class="panel">Bu ölçütlere uyan soru bulunamadı.</p>
<?php else: foreach ($rows as $r): ?>
<article class="panel card">
<div class="row"><span class="pill"><?= e($r['category']) ?></span><small><?= e($r['answer_count']) ?> cevap</small></div>
<h2><a href="question.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a></h2>
<p class="muted"><?= e($r['author']) ?> · <?= e($r['created_at']) ?></p>
<?php if ($r['accepted_answer_id']): ?><span class="solved">✓ Kabul edilen cevap var</span><?php endif; ?>
</article>
<?php endforeach; endif; ?>
