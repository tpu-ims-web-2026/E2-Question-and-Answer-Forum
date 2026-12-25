<?php
require __DIR__.'/includes/bootstrap.php';
member();
check_post();
$record = id($_POST,'id');
switch (val($_POST,'action')) {
case 'delete_question':
    $q = db('SELECT user_id,image_path FROM questions WHERE id=?',[$record])->fetch();
    if (!$q) fail(404,'Soru bulunamadı.');
    if (!allowed($q['user_id'])) fail(403,'Bu soruyu silme yetkin yok.');
    $pdo->beginTransaction();
    try {
        // Clear the accepted pointer before deleting its answers through the cascade.
        db('UPDATE questions SET accepted_answer_id=NULL WHERE id=?',[$record]);
        db('DELETE FROM questions WHERE id=?',[$record]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        fail(409,'Soru silinemedi.');
    }
    remove_image($q['image_path']);
    flash('Soru silindi.');
    redirect('questions.php');
case 'delete_answer':
    $a = db('SELECT user_id,question_id FROM answers WHERE id=?',[$record])->fetch();
    if (!$a) fail(404,'Cevap bulunamadı.');
    if (!allowed($a['user_id'])) fail(403,'Bu cevabı silme yetkin yok.');
    db('DELETE FROM answers WHERE id=?',[$record]);
    flash('Cevap silindi.');
    redirect('question.php?id='.(int)$a['question_id'].'#answers');
default:
    fail(400,'Geçersiz işlem.');
}
