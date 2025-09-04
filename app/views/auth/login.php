<div class="row justify-content-center align-items-center" style="min-height:70vh">
	<div class="col-md-5">
		<div class="card p-4 p-md-5">
			<h1 class="h4 mb-3">Ingia</h1>
			<p class="text-muted small mb-4">Tumia akaunti ya admin kuingia kwenye dashibodi.</p>
			<?php if(!empty($_SESSION['error'])): ?><div class="alert alert-danger py-2"><?= h($_SESSION['error']); unset($_SESSION['error']); ?></div><?php endif; ?>
			<form method="post" action="<?= h(base_url('auth/login')) ?>" class="vstack gap-3">
				<?= csrf_field() ?>
				<div>
					<label class="form-label">Barua pepe</label>
					<input class="form-control" type="email" name="email" placeholder="jina@example.com" required>
				</div>
				<div>
					<label class="form-label">Neno siri</label>
					<input class="form-control" type="password" name="password" placeholder="••••••••" required>
				</div>
				<button class="btn btn-primary w-100" type="submit">Ingia</button>
			</form>
		</div>
	</div>
</div> 