<?php 
include '../php/mock_data.php'; 
include '../includes/index_boxes.php';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <?php include '../includes/head.php'; ?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php include '../includes/navbar.php'; ?>
        <?php include '../includes/sidebar.php'; ?>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Upravljanje vozilima</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">    
                    <div class="row">
                        <div class="col-lg-4 col-6">
                            <div class="small-box bg-primary text-white" onclick="window.location.href='vozila.php'" style="cursor: pointer;">
                                <div class="inner">
                                    <h3><?= $brojVozila ?></h3>
                                    <p>Ukupno Vozila</p>
                                </div>
                                <div class="icon">
                                    <i class="bi bi-car-front-fill"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-6">
                            <div class="small-box bg-success text-white" onclick="window.location.href='korisnici.php'" style="cursor: pointer;">
                                <div class="inner">
                                    <h3><?= $brojKorisnika ?></h3>
                                    <p>Registrirani Korisnici</p>
                                </div>
                                <div class="icon">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-6">
                            <div class="small-box bg-warning text-dark" onclick="window.location.href='rezervacije.php'" style="cursor: pointer;">
                                <div class="inner">
                                    <h3><?= $brojTekucihRezervacija ?></h3>
                                    <p>Aktivne Rezervacije</p>
                                </div>
                                <div class="icon">
                                    <i class="bi bi-calendar-check-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>