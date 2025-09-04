<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';
 
$batches = q_all('SELECT * FROM results_batches ORDER BY year DESC, created_at DESC LIMIT 100');
render('admin/batches', ['title'=>'Admin - Batches', 'batches'=>$batches]); 