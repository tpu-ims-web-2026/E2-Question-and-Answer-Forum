<?php
require __DIR__.'/includes/bootstrap.php';
check_post();
$_SESSION=[];
session_regenerate_id(true);
flash('Çıkış yapıldı.');
redirect('index.php');
