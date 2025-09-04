<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';

// Ensure sane runtime limits even if .htaccess is ignored
@ini_set('upload_max_filesize','20M');
@ini_set('post_max_size','20M');
@ini_set('memory_limit','256M');

if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: '.base_url('admin/batches/schools')); exit; }
verify_csrf();
$action = $_POST['action'] ?? '';

function save_pdf_upload($prefix){
	global $UPLOAD_DIR;
	if(!isset($_FILES['pdf'])) return [null,'Hakuna faili lililowasilishwa.'];
	$err = (int)($_FILES['pdf']['error'] ?? 0);
	if($err !== UPLOAD_ERR_OK){
		$map = [
			UPLOAD_ERR_INI_SIZE=>'Faili ni kubwa kuliko kuruhusiwa (ini_size).',
			UPLOAD_ERR_FORM_SIZE=>'Faili ni kubwa kuliko kuruhusiwa (form_size).',
			UPLOAD_ERR_PARTIAL=>'Faili haijapakiwa kikamilifu.',
			UPLOAD_ERR_NO_FILE=>'Hakuna faili lililochaguliwa.',
			UPLOAD_ERR_NO_TMP_DIR=>'Hakuna tmp dir kwenye server.',
			UPLOAD_ERR_CANT_WRITE=>'Imeshindikana kuandika kwenye diski.',
			UPLOAD_ERR_EXTENSION=>'IMEZUIWA na extension.',
		];
		return [null, ($map[$err] ?? 'Hitilafu ya kupakia faili.')];
	}
	$tmp = $_FILES['pdf']['tmp_name'] ?? '';
	$size = (int)($_FILES['pdf']['size'] ?? 0);
	if(!$tmp || !is_uploaded_file($tmp)) return [null,'Faili halali haijapatikana.'];
	if($size <= 0 || $size > 20*1024*1024) return [null,'Faili liwe PDF chini ya 20MB.'];
	// MIME check
	$finfo = new finfo(FILEINFO_MIME_TYPE);
	$mime = $finfo->file($tmp);
	if($mime !== 'application/pdf') return [null,'Aina ya faili si PDF.'];
	// Prepare directory
	if(!is_dir($UPLOAD_DIR)){
		@mkdir($UPLOAD_DIR, 0775, true);
	}
	if(!is_dir($UPLOAD_DIR)) return [null,'Imeshindikana kuunda folda ya uploads.'];
	@chmod($UPLOAD_DIR, 0775);
	$filename = $prefix.'_'.time().'.pdf';
	$full = rtrim($UPLOAD_DIR,'/').'/'.$filename;
	if(!@move_uploaded_file($tmp, $full)) return [null,'Imeshindikana kuhifadhi faili (ruhusa ya kuandika?).'];
	@chmod($full, 0664);
	return ['/public/uploads/'.$filename, null];
}

if($action==='add_school'){
	$name = trim($_POST['name'] ?? '');
	$code = trim($_POST['code'] ?? '');
	if(!$name || !$code){ $_SESSION['error']='Weka jina na code.'; header('Location: '.base_url('admin/batches/schools')); exit; }
	q_run('INSERT INTO schools (name,code) VALUES (?,?)', [$name,$code]);
	$_SESSION['success']='Shule imeongezwa.';
	header('Location: '.base_url('admin/batches/schools'));
	exit;
}

if($action==='upload_summary'){
	$batchId = (int)($_POST['batch_id'] ?? 0);
	[$dest,$why] = save_pdf_upload('summary');
	if(!$batchId){ $_SESSION['error']='Chagua batch kwanza.'; header('Location: '.base_url('admin/batches/schools?batch='.$batchId)); exit; }
	if(!$dest){ $_SESSION['error']='Imeshindikana kupakia PDF: '.$why; header('Location: '.base_url('admin/batches/schools?batch='.$batchId)); exit; }
	q_run('UPDATE results_batches SET summary_pdf_path=? WHERE id=?', [$dest,$batchId]);
	$_SESSION['success']='Muhtasari umehifadhiwa.';
	header('Location: '.base_url('admin/batches/schools?batch='.$batchId));
	exit;
}

if($action==='upload_school_pdf'){
	$batchId = (int)($_POST['batch_id'] ?? 0);
	$schoolId = (int)($_POST['school_id'] ?? 0);
	[$dest,$why] = save_pdf_upload('school');
	if(!$batchId || !$schoolId){ $_SESSION['error']='Chagua batch na shule.'; header('Location: '.base_url('admin/batches/schools?batch='.$batchId)); exit; }
	if(!$dest){ $_SESSION['error']='Imeshindikana kupakia PDF: '.$why; header('Location: '.base_url('admin/batches/schools?batch='.$batchId)); exit; }
	q_run('INSERT INTO school_results (batch_id,school_id,pdf_path) VALUES (?,?,?)', [$batchId,$schoolId,$dest]);
	$_SESSION['success']='PDF ya shule imehifadhiwa.';
	header('Location: '.base_url('admin/batches/schools?batch='.$batchId));
	exit;
}

if($action==='replace_school_pdf'){
	$rowId = (int)($_POST['row_id'] ?? 0);
	$batchId = (int)($_POST['batch_id'] ?? 0);
	[$dest,$why] = save_pdf_upload('school');
	if(!$rowId){ $_SESSION['error']='Rekodi haijapatikana.'; header('Location: '.base_url('admin/batches/schools?batch='.$batchId)); exit; }
	if(!$dest){ $_SESSION['error']='Imeshindikana kupakia PDF: '.$why; header('Location: '.base_url('admin/batches/schools?batch='.$batchId)); exit; }
	q_run('UPDATE school_results SET pdf_path=? WHERE id=?', [$dest,$rowId]);
	$_SESSION['success']='PDF imebadilishwa.';
	header('Location: '.base_url('admin/batches/schools?batch='.$batchId));
	exit;
}

$_SESSION['error']='Kitendo hakijatambuliwa.';
header('Location: '.base_url('admin/batches/schools')); 