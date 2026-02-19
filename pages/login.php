<!DOCTYPE html>
<html lang="hr">
<head>
	<?php include '../includes/head.php'; ?>
</head>
<body class="login-page bg-body-secondary">
	<div class="login-box">
		<div class="login-logo">
			<a href="#"><b>Upravljanje vozilima</b></a>
		</div>

		<div class="card card-outline card-primary">
			<div class="card-body login-card-body">
				<p class="login-box-msg">Prijava u sustav</p>

				<form action="/UpravljanjeVozilima/php/proces_login.php" method="post">
					<div class="input-group mb-3">
						<input type="email" name="email" class="form-control" placeholder="E-mail" required>
						
						<div class="input-group-text">
							<span class="bi bi-envelope"></span>
						</div>
					</div>

					<div class="input-group mb-3">
						<input type="password" name="password" class="form-control" placeholder="Lozinka" required>
						<div class="input-group-text">
							<span class="bi bi-lock-fill"></span>
						</div>
					</div>

					<div class="row">
						<div class="col-12">
							<div class="d-grid gap-2">
								<button type="submit" class="btn btn-primary">Prijava</button>
							</div>
						</div>
					</div>
				</form>

			</div>
		</div>
	</div>

	<?php
		$is_login = true;
		include '../includes/footer.php';
	?>
</body>
</html>