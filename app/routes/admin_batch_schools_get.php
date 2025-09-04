<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';

$batches = q_all('SELECT * FROM results_batches ORDER BY year DESC, created_at DESC');
$batchId = (int)($_GET['batch'] ?? ($batches[0]['id'] ?? 0));
$batch = $batchId ? q_one('SELECT * FROM results_batches WHERE id=?', [$batchId]) : null;
$schools = q_all('SELECT * FROM schools ORDER BY name ASC');
$rows = $batchId ? q_all('SELECT sr.*, s.name as school_name, s.code as school_code FROM school_results sr JOIN schools s ON s.id=sr.school_id WHERE sr.batch_id=? ORDER BY s.name ASC', [$batchId]) : [];

render('admin/batch_schools', [
	'title' => 'Admin - Matokeo ya Shule',
	'batches' => $batches,
	'batch' => $batch,
	'batchId' => $batchId,
	'schools' => $schools,
	'rows' => $rows,
]); 