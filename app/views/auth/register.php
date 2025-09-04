<div class="row justify-content-center align-items-center" style="min-height:70vh">
	<div class="col-md-5">
		<div class="card p-4 p-md-5">
			<h1 class="h4 mb-3">Sajili akaunti</h1>
			<p class="text-muted small mb-4">Unda akaunti ya admin kwa mara ya kwanza.</p>
			<?php if(!empty($_SESSION['error'])): ?><div class="alert alert-danger py-2"><?= h($_SESSION['error']); unset($_SESSION['error']); ?></div><?php endif; ?>
			<form method="post" action="<?= h(base_url('auth/register')) ?>" class="vstack gap-3">
				<?= csrf_field() ?>
				<div>
					<label class="form-label">Barua pepe</label>
					<input class="form-control" type="email" name="email" placeholder="jina@example.com" required>
				</div>
				<div>
					<label class="form-label">Neno siri</label>
					<input class="form-control" type="password" name="password" placeholder="••••••••" required>
				</div>
				<div>
					<label class="form-label">Rudia neno siri</label>
					<input class="form-control" type="password" name="confirm" placeholder="••••••••" required>
				</div>
				<button class="btn btn-primary w-100" type="submit">Sajili</button>
			</form>
			<div class="text-center mt-3"><a href="<?= h(base_url('auth/login')) ?>">Tayari una akaunti? Ingia</a></div>
		</div>
	</div>
</div> 