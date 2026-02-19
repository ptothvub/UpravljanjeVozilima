<?php
session_start();
require_once '../php/mock_data.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_input = $_POST['email'] ?? '';
    $password_input = $_POST['password'] ?? '';

    $pronaden_korisnik = null;

    foreach ($mockKorisnici as $korisnik) {
        if ($korisnik['EMAIL'] === $email_input && $korisnik['LOZINKA'] === $password_input) {
            $pronaden_korisnik = $korisnik;
            break;
        }
    }

    if ($pronaden_korisnik) {
        $_SESSION['prijavljen'] = true;
        $_SESSION['id_korisnika'] = $pronaden_korisnik['ID_KORISNIKA'];
        $_SESSION['ime'] = $pronaden_korisnik['IME'];
        $_SESSION['prezime'] = $pronaden_korisnik['PREZIME'];
        $_SESSION['uloga'] = $pronaden_korisnik['ULOGA'];

        header("Location: /UpravljanjeVozilima/pages/index.php");
        exit();
    } else {
        header("Location: /UpravljanjeVozilima/pages/login.php?error=1");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}