<?php
require 'db.php';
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
            <h2>Eintrag bearbeiten</h2>

            <a
                href="index.php#<?= e($tables[$table]['anchor']) ?>"
                class="btn-cancel"
            >
                Abbrechen
            </a>
        </section>

    </main>

    <footer>
        <p>Arth | Datenbankverwaltung</p>
        <p>LBV M290</p>
        <p>Leona Thürig | Angelina Hunziker | Julie Grimm</p>
    </footer>

</body>
</html>
