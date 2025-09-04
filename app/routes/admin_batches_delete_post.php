<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: '.base_url('admin/batches')); exit; }
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
if($id){ q_run('DELETE FROM results_batches WHERE id = ?', [$id]); $_SESSION['success']='Imefutwa.'; }
header('Location: '.base_url('admin/batches')); 