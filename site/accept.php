<?php
require __DIR__.'/includes/bootstrap.php';
$user = member();
check_post();
$qid = id($_POST,'question_id');
$aid = id($_POST,'answer_id');
$q = db('SELECT user_id FROM questions WHERE id=?',[$qid])->fetch();
if (!$q) fail(404,'Soru bulunamadı.');
if ((int)$q['user_id'] !== $user['id']) fail(403,'Bu sorunun cevabını yalnızca soru sahibi kabul edebilir.');
if (!db('SELECT id FROM answers WHERE id=? AND question_id=?',[$aid,$qid])->fetch()) fail(400,'Cevap bu soruya ait değil.');
// Atomic guard: ownership and answer-to-question membership are rechecked at write time.
$changed = db('UPDATE questions q JOIN answers a ON a.question_id=q.id AND a.id=?
    SET q.accepted_answer_id=a.id WHERE q.id=? AND q.user_id=?',[$aid,$qid,$user['id']])->rowCount();
flash($changed ? 'Cevap kabul edildi.' : 'Kabul durumu değişmedi.');
redirect('question.php?id='.$qid.'#answers');
