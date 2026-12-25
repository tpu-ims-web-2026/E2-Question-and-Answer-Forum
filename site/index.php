<?php
require __DIR__.'/includes/bootstrap.php';
$title = 'Ana sayfa';
$rows = db('SELECT q.id,q.title,q.created_at,q.accepted_answer_id,c.name category,u.name author,
    (SELECT COUNT(*) FROM answers a WHERE a.question_id=q.id) answer_count
    FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id
    ORDER BY q.created_at DESC,q.id DESC LIMIT 3')->fetchAll();
require __DIR__.'/includes/header.php';
?>
<section class="hero">
<p class="eyebrow">KAMPÜS SORU–CEVAP FORUMU</p>
<h1>Ders soruları ve cevaplar</h1>
<p>Bir kategori seçip sorunu yaz. Sorunu çözen cevabı kabul edebilirsin.</p>
<div class="row actions"><a class="button" href="question-edit.php">Soru sor</a><a class="button secondary" href="questions.php?unanswered=1">Cevapsız sorular</a></div>
</section>
<h2>Son sorular</h2>
<?php require __DIR__.'/includes/cards.php'; require __DIR__.'/includes/footer.php'; ?>
