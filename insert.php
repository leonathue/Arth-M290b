<?php
session_start();
require 'db.php';

// Alle Tabellen
$tables = [

    'category' => [
        'title' => 'Kategorie',
        'anchor' => 'kategorien',
        'fields' => [
            'name' => ['label' => 'Name', 'type' => 'text']
        ]
    ],

    'undercategory' => [
        'title' => 'Unterkategorie',
        'anchor' => 'unterkategorien',
        'fields' => [
            'name' => ['label' => 'Name', 'type' => 'text'],
            'category_id' => [
                'label' => 'Kategorie',
                'type' => 'select',
                'table' => 'category'
            ]
        ]
    ],

    'product' => [
        'title' => 'Produkt',
        'anchor' => 'produkte',
        'fields' => [
            'name' => ['label' => 'Produktname', 'type' => 'text'],
            'undercategory_id' => [
                'label' => 'Unterkategorie',
                'type' => 'select',
                'table' => 'undercategory'
            ],
            'price' => ['label' => 'Preis (CHF)', 'type' => 'decimal'],
            'stock' => ['label' => 'Lagerbestand', 'type' => 'number'],
            'image' => ['label' => 'Bildpfad', 'type' => 'text']
        ]
    ],

    'client' => [
        'title' => 'Kunde',
        'anchor' => 'kunden',
        'fields' => [
            'prename' => ['label' => 'Vorname', 'type' => 'text'],
            'lastname' => ['label' => 'Nachname', 'type' => 'text'],
            'email' => ['label' => 'E-Mail', 'type' => 'email'],
            'phone_number' => [
                'label' => 'Telefon',
                'type' => 'text',
                'optional' => true
            ],
            'street' => ['label' => 'Strasse', 'type' => 'text'],
            'house_number' => ['label' => 'Hausnummer', 'type' => 'text'],
            'postal_code' => ['label' => 'PLZ', 'type' => 'text'],
            'city' => ['label' => 'Ort', 'type' => 'text']
        ]
    ],

    'cart' => [
        'title' => 'Warenkorb',
        'anchor' => 'warenkoerbe',
        'fields' => [
            'client_id' => [
                'label' => 'Kunde',
                'type' => 'select',
                'table' => 'client'
            ]
        ]
    ],

    'cart_item' => [
        'title' => 'Warenkorb-Artikel',
        'anchor' => 'warenkorb-artikel',
        'fields' => [
            'cart_id' => [
                'label' => 'Warenkorb',
                'type' => 'select',
                'table' => 'cart'
            ],
            'product_id' => [
                'label' => 'Produkt',
                'type' => 'select',
                'table' => 'product'
            ],
            'quantity' => ['label' => 'Menge', 'type' => 'quantity']
        ]
    ],

    'orders' => [
        'title' => 'Bestellung',
        'anchor' => 'bestellungen',
        'fields' => [
            'client_id' => [
                'label' => 'Kunde',
                'type' => 'select',
                'table' => 'client'
            ],
            'ai_label' => ['label' => 'AI-Label', 'type' => 'boolean'],
            'date' => ['label' => 'Datum', 'type' => 'date'],
            'status' => ['label' => 'Status', 'type' => 'text']
        ]
    ],

    'order_item' => [
        'title' => 'Bestell-Artikel',
        'anchor' => 'bestell-artikel',
        'fields' => [
            'order_id' => [
                'label' => 'Bestellung',
                'type' => 'select',
                'table' => 'orders'
            ],
            'product_id' => [
                'label' => 'Produkt',
                'type' => 'select',
                'table' => 'product'
            ],
            'quantity' => ['label' => 'Menge', 'type' => 'quantity']
        ]
    ]

];

// HTML-Ausgabe absichern
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Tabelle auswählen
$table = $_GET['table'] ?? 'product';

if (!array_key_exists($table, $tables)) {
    exit('Ungültige Tabelle.');
}

$fields = $tables[$table]['fields'];

$error = '';
$values = [];

// Schutz für das Formular
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Auswahlmöglichkeiten für Fremdschlüssel
$options = [];

try {
    foreach ($fields as $fieldName => $field) {

        if ($field['type'] === 'select') {

            $referenceTable = $field['table'];

            if (!isset($tables[$referenceTable])) {
                throw new RuntimeException('Ungültige Referenztabelle.');
            }

            if ($referenceTable === 'client') {
                $sql = "SELECT id,
                        CONCAT(prename, ' ', lastname) AS name
                        FROM client ORDER BY lastname, prename";

            } elseif ($referenceTable === 'cart') {
                $sql = "SELECT id,
                        CONCAT('Warenkorb ', id) AS name
                        FROM cart ORDER BY id";

            } elseif ($referenceTable === 'orders') {
                $sql = "SELECT id,
                        CONCAT('Bestellung ', id) AS name
                        FROM orders ORDER BY id";

            } else {
                $sql = "SELECT id, name
                        FROM `$referenceTable`
                        ORDER BY name";
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            $options[$fieldName] = $stmt->fetchAll();
        }
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Auswahlmöglichkeiten konnten nicht geladen werden.');
}

// Formular abschicken
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        exit('Ungültige Formularanfrage.');
    }

    $data = [];

    // Eingaben kontrollieren
    foreach ($fields as $fieldName => $field) {

        $value = trim((string)($_POST[$fieldName] ?? ''));
        $values[$fieldName] = $value;

        $optional = $field['optional'] ?? false;

        if ($value === '') {

            if ($optional) {
                $data[$fieldName] = null;
                continue;
            }

            $error = 'Bitte alle Pflichtfelder ausfüllen.';
            break;
        }

        // Ganze Zahlen überprüfen
        if ($field['type'] === 'number' ||
            $field['type'] === 'quantity') {

            if (filter_var($value, FILTER_VALIDATE_INT) === false ||
                (int)$value < ($field['type'] === 'quantity' ? 1 : 0)) {

                $error = 'Bitte eine gültige ganze Zahl eingeben.';
                break;
            }
        }

        // Preis überprüfen
        if ($field['type'] === 'decimal') {

            if (!is_numeric($value) ||
                !is_finite((float)$value) ||
                (float)$value < 0 ||
                (float)$value > 99999999.99 ||
                !preg_match('/^\d+(\.\d{1,2})?$/', $value)) {

                $error = 'Bitte einen gültigen Preis eingeben.';
                break;
            }
        }

        // E-Mail überprüfen
        if ($field['type'] === 'email') {

            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $error = 'Bitte eine gültige E-Mail-Adresse eingeben.';
                break;
            }
        }

        // Datum überprüfen
        if ($field['type'] === 'date') {

            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

            if (!$date || $date->format('Y-m-d') !== $value) {
                $error = 'Bitte ein gültiges Datum eingeben.';
                break;
            }
        }

        // Ja/Nein überprüfen
        if ($field['type'] === 'boolean') {

            if (!in_array($value, ['0', '1'], true)) {
                $error = 'Bitte Ja oder Nein auswählen.';
                break;
            }
        }

        // Fremdschlüssel überprüfen
        if ($field['type'] === 'select') {

            $validIds = array_map(
                'strval',
                array_column($options[$fieldName], 'id')
            );

            if (!in_array($value, $validIds, true)) {
                $error = 'Bitte einen gültigen Eintrag auswählen.';
                break;
            }
        }

        $data[$fieldName] = $value;
    }

    // INSERT ausführen
    if ($error === '') {

        try {

            $columns = array_keys($data);

            $columnNames = implode(
                ', ',
                array_map(
                    fn($column) => "`$column`",
                    $columns
                )
            );

            $placeholders = implode(
                ', ',
                array_fill(0, count($columns), '?')
            );

            $sql = "INSERT INTO `$table` ($columnNames)
                    VALUES ($placeholders)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute(array_values($data));

            // Nach dem Speichern zur Übersicht zurückkehren
            header(
                'Location: index.php#' . $tables[$table]['anchor']
            );
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            if ($e->getCode() === '23000') {
                $error = 'Der Eintrag verletzt eine Datenbankregel. '
                       . 'Möglicherweise existiert er bereits.';
            } else {
                $error = 'Der Eintrag konnte nicht gespeichert werden.';
            }
        }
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

            <h1>Neuen Eintrag erfassen</h1>

            <!-- Tabelle auswählen -->
            <form action="insert.php" method="GET" class="table-select-form">

                <div class="form-group">

                    <label for="table">Tabelle auswählen:</label>

                    <select id="table" name="table">

                        <?php foreach ($tables as $key => $info): ?>

                            <option
                                value="<?= e($key) ?>"
                                <?= $table === $key ? 'selected' : '' ?>
                            >
                                <?= e($info['title']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-actions">
                    <button type="submit">Auswählen</button>
                </div>

            </form>

            <h2><?= e($tables[$table]['title']) ?> erfassen</h2>

            <!-- Fehlermeldung -->
            <?php if ($error !== ''): ?>

                <p role="alert"><?= e($error) ?></p>

            <?php endif; ?>

            <!-- INSERT-Formular -->
            <form
                action="insert.php?table=<?= e($table) ?>"
                method="POST"
                class="insert-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>"
                >

                <?php foreach ($fields as $fieldName => $field): ?>

                    <div class="form-group">

                        <label for="<?= e($fieldName) ?>">
                            <?= e($field['label']) ?>:
                        </label>

                        <?php if ($field['type'] === 'select'): ?>

                            <select
                                id="<?= e($fieldName) ?>"
                                name="<?= e($fieldName) ?>"
                                required
                            >

                                <option value="">Bitte auswählen</option>

                                <?php foreach ($options[$fieldName] as $option): ?>

                                    <option
                                        value="<?= e($option['id']) ?>"
                                        <?= ($values[$fieldName] ?? '') == $option['id']
                                            ? 'selected' : '' ?>
                                    >
                                        <?= e($option['name']) ?>
                                        (ID: <?= e($option['id']) ?>)
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        <?php elseif ($field['type'] === 'boolean'): ?>

                            <select
                                id="<?= e($fieldName) ?>"
                                name="<?= e($fieldName) ?>"
                                required
                            >

                                <option
                                    value="0"
                                    <?= ($values[$fieldName] ?? '0') === '0'
                                        ? 'selected' : '' ?>
                                >
                                    Nein
                                </option>

                                <option
                                    value="1"
                                    <?= ($values[$fieldName] ?? '') === '1'
                                        ? 'selected' : '' ?>
                                >
                                    Ja
                                </option>

                            </select>

                        <?php else: ?>

                            <input
                                id="<?= e($fieldName) ?>"
                                name="<?= e($fieldName) ?>"

                                type="<?= in_array(
                                    $field['type'],
                                    ['number', 'quantity', 'decimal']
                                ) ? 'number' : e($field['type']) ?>"

                                <?php if ($field['type'] === 'decimal'): ?>
                                    step="0.01" min="0" max="99999999.99"
                                <?php elseif ($field['type'] === 'quantity'): ?>
                                    step="1" min="1"
                                <?php elseif ($field['type'] === 'number'): ?>
                                    step="1" min="0"
                                <?php endif; ?>

                                value="<?= e($values[$fieldName] ?? '') ?>"

                                <?= ($field['optional'] ?? false)
                                    ? '' : 'required' ?>
                            >

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <div class="form-actions">

                    <button type="submit">
                        Eintrag speichern
                    </button>

                    <a href="index.php#<?= e($tables[$table]['anchor']) ?>"
                       class="btn-cancel">
                        Abbrechen
                    </a>

                </div>

            </form>

        </section>

    </main>

    <footer>
        <p>Arth | Datenbankverwaltung</p>
    </footer>

</body>
</html>
