<?php

$host = 'localhost'; 
$dbname = 'angelina-hunziker_';
$user = 'Arth';
$pass = 'ZuhGDrqcq54hm&*8';
$charset = 'utf8mb4';



$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Bei Fehlern Exceptions werfen
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Zeilen als assoziative Arrays
    PDO::ATTR_EMULATE_PREPARES => false, // Echte Prepared Statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Verbindung fehlgeschlagen. Bitte Host, Datenbankname, Benutzer und Passwort pruefen.');
}
