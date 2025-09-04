<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: '.base_url('admin/batches')); exit; }
verify_csrf();
$form = trim($_POST['form_level'] ?? '');
$year = (int)($_POST['year'] ?? 0);
$title = trim($_POST['title'] ?? '');
if(!$form || !$year || !$title){ $_SESSION['error']='Jaza taarifa zote.'; header('Location: '.base_url('admin/batches')); exit; }
q_run('INSERT INTO results_batches (form_level,year,title) VALUES (?,?,?)', [$form,$year,$title]);
$_SESSION['success']='Batch imeongezwa.';
header('Location: '.base_url('admin/batches')); 