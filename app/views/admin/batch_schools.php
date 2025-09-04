<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 m-0">Matokeo ya Shule</h1>
	<form method="get" class="d-flex gap-2" action="<?= h(base_url('admin/batches/schools')) ?>">
		<select class="form-select" name="batch" onchange="this.form.submit()">
			<?php foreach($batches as $b): ?>
			<option value="<?= (int)$b['id'] ?>" <?= $batchId===(int)$b['id']?'selected':'' ?>><?= h($b['title']) ?> - <?= h($b['form_level']) ?> (<?= h($b['year']) ?>)</option>
			<?php endforeach; ?>
		</select>
	</form>
</div>
<?php if(!empty($_SESSION['error'])): ?><div class="alert alert-danger py-2 mb-3"><?= h($_SESSION['error']); unset($_SESSION['error']); ?></div><?php endif; ?>
<?php if(!empty($_SESSION['success'])): ?><div class="alert alert-success py-2 mb-3"><?= h($_SESSION['success']); unset($_SESSION['success']); ?></div><?php endif; ?>
<div class="row g-3">
	<div class="col-md-6">
		<div class="card p-3">
			<h2 class="h6">Muhtasari wa Batch</h2>
			<?php if($batch && !empty($batch['summary_pdf_path'])): ?>
			<p class="text-muted small mb-2">Umehifadhi: <a href="<?= h(base_url($batch['summary_pdf_path'])) ?>" target="_blank">Fungua</a></p>
			<form method="post" action="<?= h(base_url('admin/batches/schools/delete')) ?>">
				<?= csrf_field() ?>
				<input type="hidden" name="type" value="summary">
				<input type="hidden" name="batch_id" value="<?= (int)$batchId ?>">
				<button class="btn btn-sm btn-danger">Ondoa Muhtasari</button>
			</form>
			<hr>
			<?php endif; ?>
			<form method="post" enctype="multipart/form-data" action="<?= h(base_url('admin/batches/schools')) ?>" class="row g-2 align-items-end">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="upload_summary">
				<div class="col-md-6">
					<label class="form-label">Batch</label>
					<select class="form-select" name="batch_id" required>
						<?php foreach($batches as $b): ?><option value="<?= (int)$b['id'] ?>" <?= $batchId===(int)$b['id']?'selected':'' ?>><?= h($b['title']) ?> - <?= h($b['form_level']) ?> (<?= h($b['year']) ?>)</option><?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-6">
					<label class="form-label">Muhtasari (PDF)</label>
					<input class="form-control" type="file" name="pdf" accept="application/pdf" required>
				</div>
				<div class="col-12">
					<button class="btn btn-primary" type="submit">Pakia Muhtasari (PDF)</button>
				</div>
			</form>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card p-3">
			<h2 class="h6">Ongeza Shule</h2>
			<form method="post" action="<?= h(base_url('admin/batches/schools')) ?>" class="d-flex gap-2">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="add_school">
				<input class="form-control" type="text" name="name" placeholder="Jina la shule" required>
				<input class="form-control" type="text" name="code" placeholder="Code" required>
				<button class="btn btn-primary" type="submit">Ongeza</button>
			</form>
		</div>
	</div>
	<div class="col-12">
		<div class="card p-3">
			<h2 class="h6">PDF za Shule</h2>
			<form method="post" enctype="multipart/form-data" action="<?= h(base_url('admin/batches/schools')) ?>" class="row g-2 align-items-end">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="upload_school_pdf">
				<div class="col-md-4">
					<label class="form-label">Batch</label>
					<select class="form-select" name="batch_id" required>
						<?php foreach($batches as $b): ?><option value="<?= (int)$b['id'] ?>" <?= $batchId===(int)$b['id']?'selected':'' ?>><?= h($b['title']) ?> - <?= h($b['form_level']) ?> (<?= h($b['year']) ?>)</option><?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-4">
					<label class="form-label">Shule</label>
					<select class="form-select" name="school_id" required>
						<?php foreach($schools as $s): ?><option value="<?= (int)$s['id'] ?>"><?= h($s['name']) ?> (<?= h($s['code']) ?>)</option><?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-4">
					<label class="form-label">PDF</label>
					<input class="form-control" type="file" name="pdf" accept="application/pdf" required>
				</div>
				<div class="col-12">
					<button class="btn btn-primary" type="submit">Pakia</button>
				</div>
			</form>
			<div class="table-responsive mt-3">
				<table class="table align-middle mb-0">
					<thead><tr><th>Shule</th><th>Code</th><th class="text-end">Vitendo</th></tr></thead>
					<tbody>
						<?php if(!$rows): ?><tr><td colspan="3" class="text-muted">Bado hakuna PDF za shule.</td></tr><?php endif; ?>
						<?php foreach($rows as $r): ?>
						<tr>
							<td><?= h($r['school_name']) ?></td>
							<td><?= h($r['school_code']) ?></td>
							<td class="text-end">
								<a class="btn btn-sm btn-outline-light" href="<?= h(base_url($r['pdf_path'])) ?>" target="_blank">View</a>
								<a class="btn btn-sm btn-success" download href="<?= h(base_url($r['pdf_path'])) ?>">Download</a>
								<form method="post" enctype="multipart/form-data" action="<?= h(base_url('admin/batches/schools')) ?>" class="d-inline">
									<?= csrf_field() ?>
									<input type="hidden" name="action" value="replace_school_pdf">
									<input type="hidden" name="batch_id" value="<?= (int)$batchId ?>">
									<input type="hidden" name="row_id" value="<?= (int)$r['id'] ?>">
									<input type="file" name="pdf" accept="application/pdf" required>
									<button class="btn btn-sm btn-warning">Badilisha PDF</button>
								</form>
								<form method="post" action="<?= h(base_url('admin/batches/schools/delete')) ?>" class="d-inline" onsubmit="return confirm('Futa PDF hii?')">
									<?= csrf_field() ?>
									<input type="hidden" name="type" value="row">
									<input type="hidden" name="batch_id" value="<?= (int)$batchId ?>">
									<input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
									<button class="btn btn-sm btn-danger">Futa</button>
								</form>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div> 