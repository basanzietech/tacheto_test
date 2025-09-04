image.png<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';

$stats = [
	'users' => (int)(q_one('SELECT COUNT(*) c FROM users')['c'] ?? 0),
	'batches' => (int)(q_one('SELECT COUNT(*) c FROM results_batches')['c'] ?? 0),
	'schools' => (int)(q_one('SELECT COUNT(*) c FROM schools')['c'] ?? 0),
	'files' => (int)(q_one('SELECT COUNT(*) c FROM school_results')['c'] ?? 0),
];

render('admin/dashboard', ['title' => 'Admin - Dashibodi', 'stats' => $stats]);