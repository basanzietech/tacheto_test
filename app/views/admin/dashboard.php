<div class="row g-3">
	<div class="col-md-3">
		<div class="card p-3">
			<div class="text-muted small">Watumiaji</div>
			<div class="display-6 fw-bold"><?= (int)$stats['users'] ?></div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card p-3">
			<div class="text-muted small">Batches</div>
			<div class="display-6 fw-bold"><?= (int)$stats['batches'] ?></div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card p-3">
			<div class="text-muted small">Shule</div>
			<div class="display-6 fw-bold"><?= (int)$stats['schools'] ?></div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card p-3">
			<div class="text-muted small">PDFs</div>
			<div class="display-6 fw-bold"><?= (int)$stats['files'] ?></div>
		</div>
	</div>
</div>
<div class="card p-3 mt-3">
	<a class="btn btn-primary" href="<?= h(base_url('admin/batches')) ?>">Simamia Batches</a>
</div> 