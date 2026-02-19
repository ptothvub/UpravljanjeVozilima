<?php
// Obrada dodavanja novog korisnika za 
//ako je metoda post i dodaj korisnika je popunjen, napravim novi id
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dodaj_korisnika'])) {

    $newId = max(array_keys($mockKorisnici)) + 1;

    $mockKorisnici[$newId] = [
        'ID_KORISNIKA' => $newId,
        'IME' => $_POST['ime'],
        'PREZIME' => $_POST['prezime'],
        'EMAIL' => $_POST['email'],
        'ULOGA' => $_POST['uloga']
    ];
    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
}

//Brisanje korisnika
if (isset($_GET['obrisi_korisnika'])) {

    $id = $_GET['obrisi_korisnika'];

    if (isset($mockKorisnici[$id])) {
        unset($mockKorisnici[$id]);
    }

    header("Location: korisnici.php");
    exit;
}
?>