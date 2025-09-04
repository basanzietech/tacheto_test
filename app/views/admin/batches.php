<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 m-0">Batches</h1>
	<form class="d-flex gap-2" method="post" action="<?= h(base_url('admin/batches')) ?>">
		<?= csrf_field() ?>
		<input class="form-control" style="min-width:140px" type="text" name="form_level" placeholder="Kidato" required>
		<input class="form-control" style="min-width:120px" type="number" name="year" placeholder="Mwaka" required>
		<input class="form-control" style="min-width:220px" type="text" name="title" placeholder="Kichwa" required>
		<button class="btn btn-primary" type="submit">Ongeza</button>
	</form>
</div>
<?php if(!empty($_SESSION['error'])): ?><div class="alert alert-danger py-2 mb-3"><?= h($_SESSION['error']); unset($_SESSION['error']); ?></div><?php endif; ?>
<?php if(!empty($_SESSION['success'])): ?><div class="alert alert-success py-2 mb-3"><?= h($_SESSION['success']); unset($_SESSION['success']); ?></div><?php endif; ?>
<div class="card p-0">
	<div class="table-responsive">
		<table class="table align-middle mb-0">
			<thead><tr><th>#</th><th>Kidato</th><th>Mwaka</th><th>Kichwa</th><th class="text-end">Vitendo</th></tr></thead>
			<tbody>
				<?php if(!$batches): ?>
				<tr><td colspan="5" class="text-muted">Hakuna data.</td></tr>
				<?php endif; ?>
				<?php foreach($batches as $b): ?>
				<tr>
					<td><?= (int)$b['id'] ?></td>
					<td><?= h($b['form_level']) ?></td>
					<td><?= h($b['year']) ?></td>
					<td><?= h($b['title']) ?></td>
					<td class="text-end">
						<form method="post" action="<?= h(base_url('admin/batches/delete')) ?>" onsubmit="return confirm('Futa batch hii?')">
							<?= csrf_field() ?>
							<input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
							<button class="btn btn-sm btn-danger">Futa</button>
						</form>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div> 