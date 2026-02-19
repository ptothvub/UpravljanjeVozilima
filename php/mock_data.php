<?php
$mockKorisnici = [
    1 => ['ID_KORISNIKA' => 1, 'IME' => 'Marko', 'PREZIME' => 'Marić', 'EMAIL' => 'marko.maric@firma.hr', 'LOZINKA' => 'wgerw354r3', 'ULOGA' => 'ADMIN'],
    2 => ['ID_KORISNIKA' => 2, 'IME' => 'Ana', 'PREZIME' => 'Anić', 'EMAIL' => 'ana.anic@firma.hr', 'LOZINKA' => 'g97q324gftbKSJDB', 'ULOGA' => 'ZAPOSLENIK'],
    3 => ['ID_KORISNIKA' => 3, 'IME' => 'Ivan', 'PREZIME' => 'Ivić', 'EMAIL' => 'ivan.ivic@firma.hr', 'LOZINKA' => 'g978ad37N8N', 'ULOGA' => 'ZAPOSLENIK'],
    4 => ['ID_KORISNIKA' => 4, 'IME' => 'Petra', 'PREZIME' => 'Petrić', 'EMAIL' => 'petra.p@firma.hr', 'LOZINKA' => '2F983RYNJNN9', 'ULOGA' => 'ADMIN'],
    5 => ['ID_KORISNIKA' => 5, 'IME' => 'Ivan', 'PREZIME' => 'Horvat', 'EMAIL' => 'ivan.h@firma.hr', 'LOZINKA' => 'eas98777tfty', 'ULOGA' => 'ZAPOSLENIK'],
    6 => ['ID_KORISNIKA' => 6, 'IME' => 'Ana', 'PREZIME' => 'Kovačević', 'EMAIL' => 'ana.k@firma.hr', 'LOZINKA' => 'asfuhugk30o1', 'ULOGA' => 'ADMIN'],
    7 => ['ID_KORISNIKA' => 7, 'IME' => 'Marko', 'PREZIME' => 'Babić', 'EMAIL' => 'marko.b@firma.hr', 'LOZINKA' => 'afvdihouoh23', 'ULOGA' => 'ZAPOSLENIK'],
    8 => ['ID_KORISNIKA' => 8, 'IME' => 'Lucija', 'PREZIME' => 'Marić', 'EMAIL' => 'lucija.m@firma.hr', 'LOZINKA' => '213r8979udf', 'ULOGA' => 'ZAPOSLENIK'],
    9 => ['ID_KORISNIKA' => 9, 'IME' => 'Tomislav', 'PREZIME' => 'Novak', 'EMAIL' => 'tomislav.n@firma.hr', 'LOZINKA' => 'aqw4reg234', 'ULOGA' => 'ADMIN'],
    10 => ['ID_KORISNIKA' => 10, 'IME' => 'Ema', 'PREZIME' => 'Jurić', 'EMAIL' => 'ema.j@firma.hr', 'LOZINKA' => 'WFER23R324r', 'ULOGA' => 'ZAPOSLENIK'],
    11 => ['ID_KORISNIKA' => 11, 'IME' => 'Ivan', 'PREZIME' => 'Horvat', 'EMAIL' => 'ihorvat@gmail.com', 'LOZINKA' => 'admin', 'ULOGA' => 'ADMIN']
];

$mockVozila = [
    101 => ['ID_VOZILA' => 101, 'MARKA' => 'Volkswagen', 'MODEL' => 'Golf 8', 'REGISTRACIJA' => 'ZG-1001-AA', 'KILOMETRAZA' => 15200.50, 'STATUS' => 'DOSTUPAN'],
    102 => ['ID_VOZILA' => 102, 'MARKA' => 'Skoda', 'MODEL' => 'Octavia', 'REGISTRACIJA' => 'ZG-2002-BB', 'KILOMETRAZA' => 42000.00, 'STATUS' => 'NA PUTU'],
    103 => ['ID_VOZILA' => 103, 'MARKA' => 'Toyota', 'MODEL' => 'Corolla', 'REGISTRACIJA' => 'ST-3003-CC', 'KILOMETRAZA' => 8500.20, 'STATUS' => 'DOSTUPAN'],
    104 => ['ID_VOZILA' => 104, 'MARKA' => 'Volkswagen', 'MODEL' => 'Passat', 'REGISTRACIJA' => 'RI-4004-DD', 'KILOMETRAZA' => 125000.00, 'STATUS' => 'NA SERVISU'],
    105 => ['ID_VOZILA' => 105, 'MARKA' => 'Skoda', 'MODEL' => 'Superb', 'REGISTRACIJA' => 'ZD-5005-EE', 'KILOMETRAZA' => 31000.10, 'STATUS' => 'DOSTUPAN'],
    106 => ['ID_VOZILA' => 106, 'MARKA' => 'Toyota', 'MODEL' => 'Yaris', 'REGISTRACIJA' => 'ZG-6006-FF', 'KILOMETRAZA' => 5500.00, 'STATUS' => 'DOSTUPAN'],
    107 => ['ID_VOZILA' => 107, 'MARKA' => 'Skoda', 'MODEL' => 'Fabia', 'REGISTRACIJA' => 'ST-7007-GG', 'KILOMETRAZA' => 22000.40, 'STATUS' => 'NA PUTU'],
    108 => ['ID_VOZILA' => 108, 'MARKA' => 'Toyota', 'MODEL' => 'Corolla', 'REGISTRACIJA' => 'ZG-1234-AB', 'KILOMETRAZA' => 34000.50, 'STATUS' => 'DOSTUPAN'],
    109 => ['ID_VOZILA' => 109, 'MARKA' => 'Volkswagen', 'MODEL' => 'Tiguan', 'REGISTRACIJA' => 'RI-5678-CD', 'KILOMETRAZA' => 41000.20, 'STATUS' => 'NA PUTU'],
    110 => ['ID_VOZILA' => 110, 'MARKA' => 'Volkswagen', 'MODEL' => 'Golf', 'REGISTRACIJA' => 'ST-9012-EF', 'KILOMETRAZA' => 27500.75, 'STATUS' => 'NA SERVISU'],
    111 => ['ID_VOZILA' => 111, 'MARKA' => 'Toyota', 'MODEL' => 'RAV4', 'REGISTRACIJA' => 'DU-3456-GH', 'KILOMETRAZA' => 52000.10, 'STATUS' => 'DOSTUPAN'],
    112 => ['ID_VOZILA' => 112, 'MARKA' => 'Skoda', 'MODEL' => 'Kamiq', 'REGISTRACIJA' => 'ZG-7890-IJ', 'KILOMETRAZA' => 18000.60, 'STATUS' => 'NA PUTU'],
    113 => ['ID_VOZILA' => 113, 'MARKA' => 'Toyota', 'MODEL' => 'C-HR', 'REGISTRACIJA' => 'RI-2345-KL', 'KILOMETRAZA' => 33000.80, 'STATUS' => 'DOSTUPAN'],
    114 => ['ID_VOZILA' => 114, 'MARKA' => 'Mercedes', 'MODEL' => 'C200', 'REGISTRACIJA' => 'ST-6789-MN', 'KILOMETRAZA' => 47000.25, 'STATUS' => 'NA SERVISU'],
    115 => ['ID_VOZILA' => 115, 'MARKA' => 'Volkswagen', 'MODEL' => 'Polo', 'REGISTRACIJA' => 'DU-0123-OP', 'KILOMETRAZA' => 29000.90, 'STATUS' => 'DOSTUPAN'],
    116 => ['ID_VOZILA' => 116, 'MARKA' => 'Skoda', 'MODEL' => 'Karoq', 'REGISTRACIJA' => 'ZG-4567-QR', 'KILOMETRAZA' => 38000.15, 'STATUS' => 'NA PUTU'],
    117 => ['ID_VOZILA' => 117, 'MARKA' => 'Toyota', 'MODEL' => 'Aygo', 'REGISTRACIJA' => 'RI-8901-ST', 'KILOMETRAZA' => 26000.40, 'STATUS' => 'DOSTUPAN'],
    118 => ['ID_VOZILA' => 118, 'MARKA' => 'Skoda', 'MODEL' => 'Octavia', 'REGISTRACIJA' => 'ST-2345-UV', 'KILOMETRAZA' => 31000.00, 'STATUS' => 'NA SERVISU'],
    119 => ['ID_VOZILA' => 119, 'MARKA' => 'Volkswagen', 'MODEL' => 'Arteon', 'REGISTRACIJA' => 'DU-6789-WX', 'KILOMETRAZA' => 22000.85, 'STATUS' => 'DOSTUPAN'],
    120 => ['ID_VOZILA' => 120, 'MARKA' => 'Toyota', 'MODEL' => 'Camry', 'REGISTRACIJA' => 'ZG-0123-YZ', 'KILOMETRAZA' => 40000.50, 'STATUS' => 'NA PUTU'],
    121 => ['ID_VOZILA' => 121, 'MARKA' => 'Skoda', 'MODEL' => 'Scala', 'REGISTRACIJA' => 'RI-4567-AA', 'KILOMETRAZA' => 19500.35, 'STATUS' => 'DOSTUPAN'],
    122 => ['ID_VOZILA' => 122, 'MARKA' => 'Seat', 'MODEL' => 'Leon', 'REGISTRACIJA' => 'ST-8901-BB', 'KILOMETRAZA' => 36000.45, 'STATUS' => 'NA SERVISU'],
    123 => ['ID_VOZILA' => 123, 'MARKA' => 'Volkswagen', 'MODEL' => 'T-Roc', 'REGISTRACIJA' => 'DU-2345-CC', 'KILOMETRAZA' => 25000.20, 'STATUS' => 'DOSTUPAN'],
    124 => ['ID_VOZILA' => 124, 'MARKA' => 'Kia', 'MODEL' => 'Sportage', 'REGISTRACIJA' => 'ZG-6789-DD', 'KILOMETRAZA' => 33000.60, 'STATUS' => 'NA PUTU'],
    125 => ['ID_VOZILA' => 125, 'MARKA' => 'Skoda', 'MODEL' => 'Kodiaq', 'REGISTRACIJA' => 'RI-0123-EE', 'KILOMETRAZA' => 28000.75, 'STATUS' => 'DOSTUPAN']
];

$mockRezervacije = [
    501 => ['ID_REZERVACIJE' => 501, 'ID_KORISNIKA' => 2, 'ID_VOZILA' => 102, 'DATUM_PREUZIMANJA' => '2026-02-15', 'DATUM_POVRATKA' => null, 'POCETNI_KM' => 41500.00, 'ZAVRSNI_KM' => null],
    502 => ['ID_REZERVACIJE' => 502, 'ID_KORISNIKA' => 3, 'ID_VOZILA' => 107, 'DATUM_PREUZIMANJA' => '2026-02-18', 'DATUM_POVRATKA' => null, 'POCETNI_KM' => 21800.00, 'ZAVRSNI_KM' => null],
    503 => ['ID_REZERVACIJE' => 503, 'ID_KORISNIKA' => 4, 'ID_VOZILA' => 101, 'DATUM_PREUZIMANJA' => '2026-02-19', 'DATUM_POVRATKA' => null, 'POCETNI_KM' => 15200.50, 'ZAVRSNI_KM' => null],
    504 => ['ID_REZERVACIJE' => 504, 'ID_KORISNIKA' => 2, 'ID_VOZILA' => 106, 'DATUM_PREUZIMANJA' => '2026-02-10', 'DATUM_POVRATKA' => '2026-02-12', 'POCETNI_KM' => 5200.00, 'ZAVRSNI_KM' => 5500.00],
    505 => ['ID_REZERVACIJE' => 505, 'ID_KORISNIKA' => 2, 'ID_VOZILA' => 108, 'DATUM_PREUZIMANJA' => '2026-02-15', 'DATUM_POVRATKA' => '2026-02-18', 'POCETNI_KM' => 34000.50, 'ZAVRSNI_KM' => 34350.70],
    506 => ['ID_REZERVACIJE' => 506, 'ID_KORISNIKA' => 3, 'ID_VOZILA' => 109, 'DATUM_PREUZIMANJA' => '2026-02-16', 'DATUM_POVRATKA' => '2026-02-19', 'POCETNI_KM' => 41000.20, 'ZAVRSNI_KM' => 41320.60],
    507 => ['ID_REZERVACIJE' => 507, 'ID_KORISNIKA' => 5, 'ID_VOZILA' => 110, 'DATUM_PREUZIMANJA' => '2026-02-17', 'DATUM_POVRATKA' => '2026-02-20', 'POCETNI_KM' => 27500.75, 'ZAVRSNI_KM' => 27840.25],
    508 => ['ID_REZERVACIJE' => 508, 'ID_KORISNIKA' => 8, 'ID_VOZILA' => 111, 'DATUM_PREUZIMANJA' => '2026-01-18', 'DATUM_POVRATKA' => '2026-01-21', 'POCETNI_KM' => 52000.10, 'ZAVRSNI_KM' => 52360.40],
    509 => ['ID_REZERVACIJE' => 509, 'ID_KORISNIKA' => 1, 'ID_VOZILA' => 112, 'DATUM_PREUZIMANJA' => '2026-01-19', 'DATUM_POVRATKA' => '2026-01-22', 'POCETNI_KM' => 18000.60, 'ZAVRSNI_KM' => 18340.10],
    510 => ['ID_REZERVACIJE' => 510, 'ID_KORISNIKA' => 4, 'ID_VOZILA' => 113, 'DATUM_PREUZIMANJA' => '2026-01-20', 'DATUM_POVRATKA' => '2026-01-23', 'POCETNI_KM' => 33000.80, 'ZAVRSNI_KM' => 33350.50],
    511 => ['ID_REZERVACIJE' => 511, 'ID_KORISNIKA' => 7, 'ID_VOZILA' => 114, 'DATUM_PREUZIMANJA' => '2026-01-21', 'DATUM_POVRATKA' => '2026-01-24', 'POCETNI_KM' => 47000.25, 'ZAVRSNI_KM' => 47350.80],
    512 => ['ID_REZERVACIJE' => 512, 'ID_KORISNIKA' => 6, 'ID_VOZILA' => 115, 'DATUM_PREUZIMANJA' => '2026-01-22', 'DATUM_POVRATKA' => '2026-01-25', 'POCETNI_KM' => 29000.90, 'ZAVRSNI_KM' => 29340.30],
    513 => ['ID_REZERVACIJE' => 513, 'ID_KORISNIKA' => 9, 'ID_VOZILA' => 116, 'DATUM_PREUZIMANJA' => '2026-01-23', 'DATUM_POVRATKA' => '2026-01-26', 'POCETNI_KM' => 38000.15, 'ZAVRSNI_KM' => 38350.50],
    514 => ['ID_REZERVACIJE' => 514, 'ID_KORISNIKA' => 10,'ID_VOZILA' => 117, 'DATUM_PREUZIMANJA' => '2026-02-01', 'DATUM_POVRATKA' => '2026-02-04', 'POCETNI_KM' => 26000.40, 'ZAVRSNI_KM' => 26340.00]
];
