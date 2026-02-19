<!DOCTYPE html>
<html lang="hr">
<head>
	<?php 
	include '../includes/head.php';
	include '../php/mock_data.php';
	include '../php/vozila_handler.php';
	?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
	<?php include '../includes/navbar.php'; ?>
	<?php include '../includes/sidebar.php'; ?>

	<main class="app-main">
		<div class="app-content-header">
			<div class="container-fluid">
				<h3 class="mb-0">Pregled vozila</h3>
			</div>
		</div>

		<div class="app-content">
			<div class="container-fluid">
				<div class="card shadow-sm">
					<div class="card-header border-transparent">
						<div class="d-flex justify-content-between align-items-center">
							<div class="input-group w-50">
								<span class="input-group-text">
									<i class="bi bi-search"></i>
								</span>
								<input type="text" id="globalSearch" 
									   class="form-control table-search" 
									   data-target="#vehiclesTable" 
									   placeholder="Pretraži">
							</div>
							<button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
								<i class="bi bi-plus-circle me-1"></i> Dodaj vozilo
							</button>
						</div>
					</div>

					<div class="card-body p-0">
						<div class="table-responsive">
							<table class="table table-hover mb-0" id="vehiclesTable">
								<thead class="table bg-light text-dark dark:bg-dark dark:text-light">
									<tr>
										<th>ID</th>
										<th>Marka</th>
										<th>Model</th>
										<th>Registracija</th>
										<th>Kilometraža</th>
										<th>Status</th>
										<th class="text-end pe-3">Briši</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($mockVozila as $vozilo): ?>
										<tr>
											<td class="ps-3"><?php echo $vozilo['ID_VOZILA']; ?></td>
											<td class="fw-bold"><?php echo $vozilo['MARKA']; ?></td>
											<td><?php echo $vozilo['MODEL']; ?></td>
											<td><?php echo $vozilo['REGISTRACIJA']; ?></td>
											<td><?php echo $vozilo['KILOMETRAZA']; ?></td>
											<td><?php 
												if ($vozilo['STATUS'] === 'DOSTUPAN'): ?>
													<span class="badge bg-success">DOSTUPAN</span>
												<?php elseif ($vozilo['STATUS'] === 'NA PUTU'): ?>
													<span class="badge bg-warning text-dark">NA PUTU</span>
												<?php else: ?>
													<span class="badge bg-primary">NA SERVISU</span>
												<?php endif; ?>
											</td>
											
											<td class="text-end pe-3">
												<div class="btn-group">
													<button 
														class="btn btn-outline-primary btn-sm editBtn"
														data-id="<?= $vozilo['ID_VOZILA']; ?>"
														data-marka="<?= $vozilo['MARKA']; ?>"
														data-model="<?= $vozilo['MODEL']; ?>"
														data-registracija="<?= $vozilo['REGISTRACIJA']; ?>"
														data-km="<?= $vozilo['KILOMETRAZA']; ?>"
														data-status="<?= $vozilo['STATUS']; ?>"
														data-bs-toggle="modal"
														data-bs-target="#editVehicleModal">
														<i class="bi bi-pencil"></i>
													</button>

													<a 
														href="vozila.php?obrisi=<?= $vozilo['ID_VOZILA']; ?>" 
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
	include '../includes/modals/modal_dodaj_vozilo.php';
	?>
</div>
</body>
</html>
