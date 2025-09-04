<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: '.base_url('admin/batches/schools')); exit; }
verify_csrf();
$batchId = (int)($_POST['batch_id'] ?? 0);
$type = $_POST['type'] ?? '';
if($type==='summary'){
	q_run('UPDATE results_batches SET summary_pdf_path=NULL WHERE id=?', [$batchId]);
	$_SESSION['success']='Muhtasari umeondolewa.';
	header('Location: '.base_url('admin/batches/schools?batch='.$batchId));
	exit;
}
if($type==='row'){
	$id = (int)($_POST['id'] ?? 0);
	if($id){ q_run('DELETE FROM school_results WHERE id=?', [$id]); }
	$_SESSION['success']='Imekuondolewa.';
	header('Location: '.base_url('admin/batches/schools?batch='.$batchId));
	exit;
}
$_SESSION['error']='Haijafanikiwa.';
header('Location: '.base_url('admin/batches/schools')); 