<?php

$host = 'localhost'; 
$port = 3306;
$dbname = 'angelina-hunziker_';
$user = 'Arth';
$pass = 'ZuhGDrqcq54hm&*8';
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Verbindung fehlgeschlagen.');
}

?>
