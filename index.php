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

// HTML-Ausgaben absichern
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Links für Bearbeiten und Löschen erstellen
function actions($table, $id) {
    $params = http_build_query([
        'table' => $table,
        'id' => $id
    ]);

    return
        '<a href="update.php?' . e($params) . '" class="icon-btn" aria-label="Bearbeiten" title="Bearbeiten">
            <img src="images/stift.svg" alt="">
        </a>' .
        '<a href="delete.php?' . e($params) . '" class="icon-btn" aria-label="Löschen" title="Löschen">
            <img src="images/eimer.svg" alt="">
        </a>';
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

            <a href="insert.php?table=category"
               class="icon-btn add"
               aria-label="Neue Kategorie erfassen"
               title="Neue Kategorie erfassen">
                <img src="images/plus.svg" alt="">
            </a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($categories as $row): ?>
                        <tr>
                            <td><?= e($row['id']) ?></td>
                            <td><?= e($row['name']) ?></td>
                            <td><?= actions('category', $row['id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Unterkategorien -->
        <section id="unterkategorien">
            <h2>Unterkategorien</h2>

            <a href="insert.php?table=undercategory"
               class="icon-btn add"
               aria-label="Neue Unterkategorie erfassen"
               title="Neue Unterkategorie erfassen">
                <img src="images/plus.svg" alt="">
            </a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Kategorie-ID</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($undercategories as $row): ?>
                        <tr>
                            <td><?= e($row['id']) ?></td>
                            <td><?= e($row['name']) ?></td>
                            <td><?= e($row['category_id']) ?></td>
                            <td><?= actions('undercategory', $row['id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Produkte -->
        <section id="produkte">
            <h2>Produkte</h2>

            <a href="insert.php?table=product"
               class="icon-btn add"
               aria-label="Neues Produkt erfassen"
               title="Neues Produkt erfassen">
                <img src="images/plus.svg" alt="">
            </a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Unterkategorie-ID</th>
                        <th>Preis</th>
                        <th>Lagerbestand</th>
                        <th>Bild</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($products as $row): ?>
                        <tr>
                            <td><?= e($row['id']) ?></td>
                            <td><?= e($row['name']) ?></td>
                            <td><?= e($row['undercategory_id']) ?></td>
                            <td>CHF <?= e($row['price']) ?></td>
                            <td><?= e($row['stock']) ?></td>
                            <td><?= e($row['image']) ?></td>
                            <td><?= actions('product', $row['id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Kunden -->
        <section id="kunden">
            <h2>Kunden</h2>

            <a href="insert.php?table=client"
               class="icon-btn add"
               aria-label="Neuen Kunden erfassen"
               title="Neuen Kunden erfassen">
                <img src="images/plus.svg" alt="">
            </a>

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
                        <th>Aktionen</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($clients as $row): ?>
                        <tr>
                            <td><?= e($row['id']) ?></td>
                            <td><?= e($row['prename']) ?></td>
                            <td><?= e($row['lastname']) ?></td>
                            <td><?= e($row['email']) ?></td>
                            <td><?= e($row['phone_number'] ?? '') ?></td>
                            <td><?= e($row['street']) ?></td>
                            <td><?= e($row['house_number']) ?></td>
                            <td><?= e($row['postal_code']) ?></td>
                            <td><?= e($row['city']) ?></td>
                            <td><?= actions('client', $row['id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Warenkörbe -->
        <section id="warenkoerbe">
            <h2>Warenkörbe</h2>

            <a href="insert.php?table=cart"
               class="icon-btn add"
               aria-label="Neuen Warenkorb erfassen"
               title="Neuen Warenkorb erfassen">
                <img src="images/plus.svg" alt="">
            </a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kunden-ID</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($carts as $row): ?>
                        <tr>
                            <td><?= e($row['id']) ?></td>
                            <td><?= e($row['client_id']) ?></td>
                            <td><?= actions('cart', $row['id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Warenkorb-Artikel -->
        <section id="warenkorb-artikel">
            <h2>Warenkorb-Artikel</h2>

            <a href="insert.php?table=cart_item"
               class="icon-btn add"
               aria-label="Neuen Warenkorb-Artikel erfassen"
               title="Neuen Warenkorb-Artikel erfassen">
                <img src="images/plus.svg" alt="">
            </a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Warenkorb-ID</th>
                        <th>Produkt-ID</th>
                        <th>Menge</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($cartItems as $row): ?>
                        <tr>
                            <td><?= e($row['id']) ?></td>
                            <td><?= e($row['cart_id']) ?></td>
                            <td><?= e($row['product_id']) ?></td>
                            <td><?= e($row['quantity']) ?></td>
                            <td><?= actions('cart_item', $row['id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Bestellungen -->
        <section id="bestellungen">
            <h2>Bestellungen</h2>

            <a href="insert.php?table=orders"
               class="icon-btn add"
               aria-label="Neue Bestellung erfassen"
               title="Neue Bestellung erfassen">
                <img src="images/plus.svg" alt="">
            </a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kunden-ID</th>
                        <th>AI-Label</th>
                        <th>Datum</th>
                        <th>Status</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($orders as $row): ?>
                        <tr>
                            <td><?= e($row['id']) ?></td>
                            <td><?= e($row['client_id']) ?></td>
                            <td><?= $row['ai_label'] ? 'Ja' : 'Nein' ?></td>
                            <td><?= e($row['date']) ?></td>
                            <td><?= e($row['status']) ?></td>
                            <td><?= actions('orders', $row['id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>


        <!-- Bestell-Artikel -->
        <section id="bestell-artikel">
            <h2>Bestell-Artikel</h2>

            <a href="insert.php?table=order_item"
               class="icon-btn add"
               aria-label="Neuen Bestell-Artikel erfassen"
               title="Neuen Bestell-Artikel erfassen">
                <img src="images/plus.svg" alt="">
            </a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bestell-ID</th>
                        <th>Produkt-ID</th>
                        <th>Menge</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($orderItems as $row): ?>
                        <tr>
                            <td><?= e($row['id']) ?></td>
                            <td><?= e($row['order_id']) ?></td>
                            <td><?= e($row['product_id']) ?></td>
                            <td><?= e($row['quantity']) ?></td>
                            <td><?= actions('order_item', $row['id']) ?></td>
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
