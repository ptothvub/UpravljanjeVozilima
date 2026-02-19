<!DOCTYPE html>
<html lang="hr">
<head>
	<?php
	include '../includes/head.php';
	include '../php/mock_data.php';
	include '../php/rezervacije_handler.php';
	?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
	<div class="app-wrapper">
		<?php include '../includes/navbar.php'; ?>
		<?php include '../includes/sidebar.php'; ?>

		<main class="app-main">
			<div class="app-content-header">
				<div class="container-fluid">
					<h3 class="mb-0">Pregled rezervacija</h3>
				</div>
			</div>

			<div class="app-content">
				<div class="container-fluid">
					<div class="card shadow-sm">
						<div class="card-header border-transparent">
							<div class="row align-items-center">
								<div class="col-md-6">
									<div class="input-group">
										<span class="input-group-text bg-body"><i class="bi bi-search"></i></span>
										<input type="text" class="form-control table-search bg-body text-body" data-target="#rezervacijeTable" placeholder="Pretraži">
									</div>
								</div>
								<div class="col-md-6 text-end">
									<button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addReservationModal">
										<i class="bi bi-plus-circle me-1"></i> Dodaj rezervaciju
									</button>
								</div>
							</div>
						</div>

						<div class="card-body p-0">
							<div class="table-responsive">
								<table class="table table-hover align-middle mb-0" id="rezervacijeTable">
									<thead class="table bg-light text-dark dark:bg-dark dark:text-light">
										<tr>
											<th class="ps-3">Korisnik</th>
											<th>Vozilo</th>
											<th>Termin (Od - Do)</th>
											<th>Kilometraža</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($mockRezervacije as $rez):
											$korisnik = $mockKorisnici[$rez['ID_KORISNIKA']];
											$vozilo = $mockVozila[$rez['ID_VOZILA']];
										?>
										<tr>
											<td class="ps-3">
												<div class="fw-bold"><?= $korisnik['IME'] . " " . $korisnik['PREZIME'] ?></div>
												<div class="text-muted small"><?= $korisnik['EMAIL'] ?></div>
											</td>
											<td>
												<div><?= $vozilo['MARKA'] . " " . $vozilo['MODEL'] ?></div>
												<span class="badge border fw-normal text-body"><?= $vozilo['REGISTRACIJA'] ?></span>
											</td>
											<td>
												<div class="small">
													<i class="bi bi-calendar-event text-primary"></i> <?= $rez['DATUM_PREUZIMANJA'] ?> <br>
													<i class="bi bi-calendar-check text-success"></i> <?= $rez['DATUM_POVRATKA'] ?? 'U tijeku...' ?>
												</div>
											</td>
											<td>
												<div class="small">
													Start: <?= number_format($rez['POCETNI_KM'], 2) ?> km <br>
													Kraj: <?= $rez['ZAVRSNI_KM'] ? number_format($rez['ZAVRSNI_KM'], 2) . " km" : "---" ?>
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
		include '../includes/modals/modal_dodaj_rezervaciju.php';
		?>
	</div>
</body>
</html>
