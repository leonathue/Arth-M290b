<?php
require 'db.php';

// Erlaubte Tabellen und ihre Anker
$tables = [
    'category' => 'kategorien',
    'undercategory' => 'unterkategorien',
    'product' => 'produkte',
    'client' => 'kunden',
    'cart' => 'warenkoerbe',
    'cart_item' => 'warenkorb-artikel',
    'orders' => 'bestellungen',
    'order_item' => 'bestell-artikel'
];

// Tabelle und ID aus der URL lesen
$table = $_GET['table'] ?? '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Prüfen, ob Tabelle und ID gültig sind
if (!isset($tables[$table]) || !$id || $id < 1) {
    exit("Ungültiger Eintrag.");
}

// HTML-Ausgaben absichern
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Eintrag nur nach Bestätigung löschen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $stmt = $pdo->prepare("DELETE FROM `$table` WHERE id = :id");
        $stmt->execute(['id' => $id]);

        header("Location: index.php#" . $tables[$table]);
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = "Der Eintrag konnte nicht gelöscht werden. Möglicherweise wird er noch in einer anderen Tabelle verwendet.";
    }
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
        <a href="index.php#kategorien">Kategorien</a>
        <a href="index.php#unterkategorien">Unterkategorien</a>
        <a href="index.php#produkte">Produkte</a>
        <a href="index.php#kunden">Kunden</a>
        <a href="index.php#warenkoerbe">Warenkörbe</a>
        <a href="index.php#warenkorb-artikel">Warenkorb-Artikel</a>
        <a href="index.php#bestellungen">Bestellungen</a>
        <a href="index.php#bestell-artikel">Bestell-Artikel</a>
    </nav>

    <main>

    <section>
        <h2>Eintrag löschen</h2>

        <p>Möchtest du diesen Eintrag wirklich löschen?</p>

        <?php if (isset($error)): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="post"
              action="delete.php?<?= e(http_build_query(['table' => $table, 'id' => $id])) ?>">

            <button type="submit" class="btn-delete">
                Eintrag löschen
            </button>

            <a
                href="index.php#<?= e($tables[$table]) ?>"
                class="btn-cancel"
            >
                Abbrechen
            </a>

        </form>

    </section>

</main>
    <footer>
        <p>Arth | Datenbankverwaltung</p>
        <p>LBV M290</p>
        <p>Leona Thürig | Angelina Hunziker | Julie Grimm</p>
    </footer>

</body>
</html>
