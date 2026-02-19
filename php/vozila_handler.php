<?php
// Obrada dodavanja novog vozila
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dodaj_vozilo'])) {

    $newId = max(array_keys($mockVozila)) + 1;

    $mockVozila[$newId] = [
        'ID_VOZILA' => $newId,
        'MARKA' => $_POST['marka'],
        'MODEL' => $_POST['model'],
        'REGISTRACIJA' => $_POST['registracija'],
        'KILOMETRAZA' => (float)$_POST['kilometraza'],
        'STATUS' => $_POST['status']
    ];
    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
}

//Brisanje vozila
if (isset($_GET['obrisi'])) {

    $id = $_GET['obrisi'];

    if (isset($mockVozila[$id])) {
        unset($mockVozila[$id]);
    }

    header("Location: vozila.php");
    exit;
}
?>