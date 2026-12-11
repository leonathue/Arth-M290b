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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arth Datenbankverwaltung</title>
    <link rel="icon" type="image/svg+xml" href="images/arth_logo_favicon.svg">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <img src="images/arth_logo.svg" alt="Arth Logo">
        <p>Datenbankverwaltung</p>
    </header>

    <nav>
        <a href="#kategorien">Kategorien</a>
        <a href="#unterkategorien">Unterkategorien</a>
        <a href="#produkte">Produkte</a>
        <a href="#kunden">Kunden</a>
        <a href="#warenkoerbe">Warenkörbe</a>
        <a href="#warenkorb-artikel">Warenkorb-Artikel</a>
        <a href="#bestellungen">Bestellungen</a>
        <a href="#bestell-artikel">Bestell-Artikel</a>
    </nav>

    <main>

        <!-- Kategorien -->
        <section id="kategorien">
            <h2>Kategorien</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($categories as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Unterkategorien -->
        <section id="unterkategorien">
            <h2>Unterkategorien</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Kategorie-ID</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($undercategories as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['category_id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Produkte -->
        <section id="produkte">
            <h2>Produkte</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Unterkategorie-ID</th>
                        <th>Preis</th>
                        <th>Lagerbestand</th>
                        <th>Bild</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($products as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['undercategory_id']) ?></td>
                            <td>CHF <?= htmlspecialchars($row['price']) ?></td>
                            <td><?= htmlspecialchars($row['stock']) ?></td>
                            <td><?= htmlspecialchars($row['image']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Kunden -->
        <section id="kunden">
            <h2>Kunden</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Vorname</th>
                        <th>Nachname</th>
                        <th>E-Mail</th>
                        <th>Telefon</th>
                        <th>Strasse</th>
                        <th>Hausnummer</th>
                        <th>PLZ</th>
                        <th>Ort</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($clients as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['prename']) ?></td>
                            <td><?= htmlspecialchars($row['lastname']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone_number'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['street']) ?></td>
                            <td><?= htmlspecialchars($row['house_number']) ?></td>
                            <td><?= htmlspecialchars($row['postal_code']) ?></td>
                            <td><?= htmlspecialchars($row['city']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Warenkörbe -->
        <section id="warenkoerbe">
            <h2>Warenkörbe</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kunden-ID</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($carts as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['client_id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Warenkorb-Artikel -->
        <section id="warenkorb-artikel">
            <h2>Warenkorb-Artikel</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Warenkorb-ID</th>
                        <th>Produkt-ID</th>
                        <th>Menge</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($cartItems as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['cart_id']) ?></td>
                            <td><?= htmlspecialchars($row['product_id']) ?></td>
                            <td><?= htmlspecialchars($row['quantity']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Bestellungen -->
        <section id="bestellungen">
            <h2>Bestellungen</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kunden-ID</th>
                        <th>AI-Label</th>
                        <th>Datum</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($orders as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['client_id']) ?></td>
                            <td><?= $row['ai_label'] ? 'Ja' : 'Nein' ?></td>
                            <td><?= htmlspecialchars($row['date']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Bestell-Artikel -->
        <section id="bestell-artikel">
            <h2>Bestell-Artikel</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bestell-ID</th>
                        <th>Produkt-ID</th>
                        <th>Menge</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($orderItems as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['order_id']) ?></td>
                            <td><?= htmlspecialchars($row['product_id']) ?></td>
                            <td><?= htmlspecialchars($row['quantity']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

    </main>

    <footer>
        <p>Arth | Datenbankverwaltung</p>
    </footer>

</body>
</html>
