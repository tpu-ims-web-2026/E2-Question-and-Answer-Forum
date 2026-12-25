<?php
require __DIR__.'/includes/bootstrap.php';
$user = member();
check_post();
$qid = id($_POST,'question_id');
if (!db('SELECT id FROM questions WHERE id=?',[$qid])->fetch()) fail(404,'Soru bulunamadı.');
$body = val($_POST,'body');
if (length($body)<5 || length($body)>8000) {
    flash('Cevap 5–8.000 karakter olmalı.');
    redirect('question.php?id='.$qid.'#write-answer');
}
try { db('INSERT INTO answers(question_id,user_id,body) VALUES(?,?,?)',[$qid,$user['id'],$body]); }
catch (PDOException $e) { fail(409,'Cevap kaydedilemedi. Soru kaldırılmış olabilir.'); }
$aid = (int)$pdo->lastInsertId();
flash('Cevap eklendi.');
redirect('question.php?id='.$qid.'#answer-'.$aid);
