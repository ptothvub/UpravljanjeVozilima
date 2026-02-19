<!DOCTYPE html>
<html lang="hr">
<head>
	<?php
	include '../includes/head.php';
	include '../php/mock_data.php';
	include '../php/korisnici_handler.php';
	?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
	<?php include '../includes/navbar.php'; ?>
	<?php include '../includes/sidebar.php'; ?>

	<main class="app-main">
		<div class="app-content-header">
			<div class="container-fluid">
				<h3 class="mb-0">Pregled korisnika</h3>
			</div>
		</div>

		<div class="app-content">
    	<div class="container-fluid">
        <div class="card shadow-sm">
					<div class="card-header border-transparent">
						<div class="row align-items-center">
							<div class="col-md-6">
								<div class="input-group">
									<span class="input-group-text">
										<i class="bi bi-search"></i>
									</span>
									<input type="text" class="form-control table-search" data-target="#userTable" placeholder="Pretraži">
								</div>
							</div>
							<div class="col-md-6 text-end">
								<button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#userModal">
									<i class="bi bi-plus-circle me-1"></i> Dodaj korisnika
								</button>
							</div>
						</div>
					</div>

					<div class="card-body p-0">
						<div class="table-responsive">
							<table class="table table-hover mb-0" id="userTable">
								<thead>
									<tr>
										<th>ID</th>
										<th>Ime</th>
										<th>Prezime</th>
										<th>Email</th>
										<th>Uloga</th>
										<th class="text-end pe-3">Briši</th>
									</tr>
								</thead>
								<tbody>
								<!--dohvacanje korisnika iz mock-a loop-om bez komplikacija-->
									<?php foreach ($mockKorisnici as $korisnik): ?>
										<tr>
											<td class="ps-3"><?php echo $korisnik['ID_KORISNIKA']; ?></td>
											<td class="fw-bold"><?php echo $korisnik['IME']; ?></td>
											<td><?php echo $korisnik['PREZIME']; ?></td>
											<td><?php echo $korisnik['EMAIL']; ?></td>
											<td>
												<?php if ($korisnik['ULOGA'] === 'ADMIN'): ?>
													<span class="badge bg-danger">Admin</span>
												<?php else: ?>
													<span class="badge bg-info">Korisnik</span>
												<?php endif; ?>
											</td>
											<td class="text-end pe-3">
											
											<div class="btn-group">
												<a 
													href="korisnici.php?obrisi_korisnika=<?= $korisnik['ID_KORISNIKA']; ?>" 
													class="btn btn-outline-danger btn-sm"
													onclick="return confirm('Jeste li sigurni?');">
													<i class="bi bi-trash"></i>
												</a>
											</div>

											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>

	<?php
	include '../includes/footer.php'; 
	include '../includes/modals/modal_dodaj_korisnika.php';
	?>

</div>
</body>
</html>