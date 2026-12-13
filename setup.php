
<?php

require 'baza.php';

$pdo->exec("
CREATE TABLE IF NOT EXISTS uslugi (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nazwa TEXT NOT NULL,
    opis TEXT NOT NULL,
    cena INTEGER NOT NULL
)");

$pdo->exec("
CREATE TABLE IF NOT EXISTS uzytkownicy (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    login TEXT NOT NULL UNIQUE,
    haslo_hash TEXT NOT NULL
)");

$liczba = $pdo->query("SELECT COUNT(*) FROM uslugi")->fetchColumn();

if ($liczba == 0) {
    $z = $pdo->prepare("
        INSERT INTO uslugi (nazwa, opis, cena)
        VALUES (:nazwa, :opis, :cena)
    ");

    $uslugi = [
        ['Przegląd roweru', 'Kontrola hamulców i przerzutek.', 120],
        ['Serwis kompleksowy', 'Pełna kontrola i regulacja.', 250],
        ['Naprawa kół', 'Centrowanie i kontrola obręczy.', 80],
        ['Wymiana dętki', 'Wymiana uszkodzonej dętki.', 40]
    ];

    foreach ($uslugi as $usluga) {
        $z->execute([
            'nazwa' => $usluga[0],
            'opis' => $usluga[1],
            'cena' => $usluga[2]
        ]);
    }
}

$liczbaAdminow = $pdo->query("SELECT COUNT(*) FROM uzytkownicy")->fetchColumn();

if ($liczbaAdminow == 0) {
    $z = $pdo->prepare("
        INSERT INTO uzytkownicy (login, haslo_hash)
        VALUES (:login, :hash)
    ");

    $z->execute([
        'login' => 'admin',
        'hash' => password_hash('Szprycha!2026', PASSWORD_DEFAULT)
    ]);
}

echo "Baza gotowa.";
