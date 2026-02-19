<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dodaj_rezervaciju'])) {
    //dohvati id iz forme, generiraj novi id
    $newId = max(array_keys($mockRezervacije)) + 1;
    
    //dohvati pocetnu kilometrazu vozila na danasnji dan
    $pocetniKm = isset($mockVozila[$_POST['id_vozila']]) ? $mockVozila[$_POST['id_vozila']]['KILOMETRAZA'] : 0;
    
    //dodam novu rezervaciju u mock  
    $mockRezervacije[$newId] = [
        'ID_REZERVACIJE' => $newId,
        'ID_KORISNIKA' => $_POST['id_korisnika'],
        'ID_VOZILA' => $_POST['id_vozila'],
        'DATUM_PREUZIMANJA' => $_POST['datum_preuzimanja'],
        'DATUM_POVRATKA' => $_POST['datum_povratka'],
        'POCETNI_KM' => (float)$pocetniKm,
        'ZAVRSNI_KM' => null
    ];
    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
} elseif (isset($_GET['obrisi'])) {
    $id = $_GET['obrisi'];
    if (isset($mockRezervacije[$id])) {
        unset($mockRezervacije[$id]);
    }
    header("Location: rezervacije.php");
    exit;
}
?>