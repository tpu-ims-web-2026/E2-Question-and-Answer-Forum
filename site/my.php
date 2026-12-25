<?php
require __DIR__.'/includes/bootstrap.php';
$user = member();
$title = 'Sorularım';
$rows = db('SELECT q.id,q.title,q.created_at,q.accepted_answer_id,c.name category,u.name author,
    (SELECT COUNT(*) FROM answers a WHERE a.question_id=q.id) answer_count
    FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id
    WHERE q.user_id=? ORDER BY q.created_at DESC,q.id DESC',[$user['id']])->fetchAll();
$savedRows = db('SELECT q.id,q.title,q.created_at,q.accepted_answer_id,c.name category,u.name author,
    (SELECT COUNT(*) FROM answers a WHERE a.question_id=q.id) answer_count
    FROM bookmarks b JOIN questions q ON q.id=b.question_id JOIN users u ON u.id=q.user_id
    JOIN categories c ON c.id=q.category_id WHERE b.user_id=? ORDER BY q.created_at DESC,q.id DESC',[$user['id']])->fetchAll();
require __DIR__.'/includes/header.php';
?>
<div class="row"><h1>Sorularım</h1><a class="button" href="question-edit.php">Yeni soru</a></div>
<?php require __DIR__.'/includes/cards.php'; ?>
<h2>Kaydettiğim sorular</h2>
<?php $rows=$savedRows; require __DIR__.'/includes/cards.php'; require __DIR__.'/includes/footer.php'; ?>
