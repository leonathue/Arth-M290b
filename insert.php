<?php
require 'db.php';

// Unterkategorien aus Datenbank laden
try {
    $stmt = $pdo->prepare("SELECT * FROM undercategory");
    $stmt->execute();
    $undercategories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Abfrage der Unterkategorien fehlgeschlagen.");
}
?>


// HTML
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neues Produkt erfassen</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main>
        <h1>Neues Produkt erfassen</h1>

        <form action="insert.php" method="POST">

            <label for="name">Produktname:</label>
            <input type="text" id="name" name="name" required>

            <label for="undercategory_id">Unterkategorie:</label>
            <select id="undercategory_id" name="undercategory_id" required>
                <option value="">Bitte auswählen</option>

                <?php foreach ($undercategories as $row): ?>
                    <option value="<?= htmlspecialchars($row['id']) ?>">
                        <?= htmlspecialchars($row['name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label for="price">Preis (CHF):</label>
            <input type="number" id="price" name="price"
                   step="0.01" min="0" required>

            <label for="stock">Lagerbestand:</label>
            <input type="number" id="stock" name="stock"
                   min="0" required>

            <label for="image">Bildpfad:</label>
            <input type="text" id="image" name="image" required>

            <button type="submit">Produkt speichern</button>

        </form>

        <a href="index.php">Zurück zur Übersicht</a>
    </main>

</body>
</html>
