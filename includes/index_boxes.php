<?php
include '../php/mock_data.php';

//ovo se odnosi naboxove koji su na index.php

$brojVozila = count($mockVozila);
$brojKorisnika = count($mockKorisnici);
$brojTekucihRezervacija = 0;
$danas = date('Y-m-d');

foreach ($mockRezervacije as $rez) {
    if (empty($rez['DATUM_POVRATKA']) || $rez['DATUM_POVRATKA'] > $danas) {
        $brojTekucihRezervacija++;
    }
}
?>