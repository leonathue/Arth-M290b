<?php
require 'db.php';

// Kategorien
try {
    $stmt = $pdo->prepare("SELECT * FROM category");
    $stmt->execute();
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Abfrage der Kategorien fehlgeschlagen.");
}

// Unterkategorien
try {
    $stmt = $pdo->prepare("SELECT * FROM undercategory");
    $stmt->execute();
    $undercategories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Abfrage der Unterkategorien fehlgeschlagen.");
}

// Produkte
try {
    $stmt = $pdo->prepare("SELECT * FROM product");
    $stmt->execute();
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Abfrage der Produkte fehlgeschlagen.");
}

// Kunden
try {
    $stmt = $pdo->prepare("SELECT * FROM client");
    $stmt->execute();
    $clients = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Abfrage der Kunden fehlgeschlagen.");
}

// Warenkörbe
try {
    $stmt = $pdo->prepare("SELECT * FROM cart");
    $stmt->execute();
    $carts = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Abfrage der Warenkörbe fehlgeschlagen.");
}

// Warenkorb-Artikel
try {
    $stmt = $pdo->prepare("SELECT * FROM cart_item");
    $stmt->execute();
    $cartItems = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Abfrage der Warenkorb-Artikel fehlgeschlagen.");
}

// Bestellungen
try {
    $stmt = $pdo->prepare("SELECT * FROM orders");
    $stmt->execute();
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Abfrage der Bestellungen fehlgeschlagen.");
}

// Bestell-Artikel
try {
    $stmt = $pdo->prepare("SELECT * FROM order_item");
    $stmt->execute();
    $orderItems = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Abfrage der Bestell-Artikel fehlgeschlagen.");
}
?>


<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <title>Meine Datenbank</title>
</head>

<body>

    <h1>Meine Datenbank</h1>

    <!-- 1. Kategorien -->
    <h2>Kategorien</h2>

    <?php foreach ($categories as $row): ?>
        <pre><?= htmlspecialchars(print_r($row, true)) ?></pre>
    <?php endforeach; ?>


    <!-- 2. Unterkategorien -->
    <h2>Unterkategorien</h2>

    <?php foreach ($undercategories as $row): ?>
        <pre><?= htmlspecialchars(print_r($row, true)) ?></pre>
    <?php endforeach; ?>


    <!-- 3. Produkte -->
    <h2>Produkte</h2>

    <?php foreach ($products as $row): ?>
        <pre><?= htmlspecialchars(print_r($row, true)) ?></pre>
    <?php endforeach; ?>


    <!-- 4. Kunden -->
    <h2>Kunden</h2>

    <?php foreach ($clients as $row): ?>
        <pre><?= htmlspecialchars(print_r($row, true)) ?></pre>
    <?php endforeach; ?>


    <!-- 5. Warenkörbe -->
    <h2>Warenkörbe</h2>

    <?php foreach ($carts as $row): ?>
        <pre><?= htmlspecialchars(print_r($row, true)) ?></pre>
    <?php endforeach; ?>


    <!-- 6. Warenkorb-Artikel -->
    <h2>Warenkorb-Artikel</h2>

    <?php foreach ($cartItems as $row): ?>
        <pre><?= htmlspecialchars(print_r($row, true)) ?></pre>
    <?php endforeach; ?>


    <!-- 7. Bestellungen -->
    <h2>Bestellungen</h2>

    <?php foreach ($orders as $row): ?>
        <pre><?= htmlspecialchars(print_r($row, true)) ?></pre>
    <?php endforeach; ?>


    <!-- 8. Bestell-Artikel -->
    <h2>Bestell-Artikel</h2>

    <?php foreach ($orderItems as $row): ?>
        <pre><?= htmlspecialchars(print_r($row, true)) ?></pre>
    <?php endforeach; ?>

</body>
</html>
