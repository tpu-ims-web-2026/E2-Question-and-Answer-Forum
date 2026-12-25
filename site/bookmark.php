<?php
require __DIR__.'/includes/bootstrap.php';
$user = member();
check_post();
$qid = id($_POST,'question_id');
if (!db('SELECT id FROM questions WHERE id=?',[$qid])->fetch()) fail(404,'Soru bulunamadı.');
$action = val($_POST,'action');
if ($action==='add') {
    db('INSERT INTO bookmarks(user_id,question_id) VALUES(?,?) ON DUPLICATE KEY UPDATE user_id=user_id',[$user['id'],$qid]);
    flash('Soru kaydedildi.');
} elseif ($action==='remove') {
    db('DELETE FROM bookmarks WHERE user_id=? AND question_id=?',[$user['id'],$qid]);
    flash('Soru kaydedilenlerden çıkarıldı.');
} else fail(400,'Geçersiz kayıt işlemi.');
redirect('question.php?id='.$qid);
