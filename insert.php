<?php
session_start();
require 'db.php';

// Alle Tabellen und Formularfelder
$tables = [

    'category' => [
        'title' => 'Kategorie',
        'anchor' => 'kategorien',
        'fields' => [
            'name' => [
                'label' => 'Name',
                'type' => 'category_name'
            ]
        ]
    ],

    'undercategory' => [
        'title' => 'Unterkategorie',
        'anchor' => 'unterkategorien',
        'fields' => [
            'name' => [
                'label' => 'Name',
                'type' => 'undercategory_name'
            ],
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
            'name' => [
                'label' => 'Produktname',
                'type' => 'product_name'
            ],
            'undercategory_id' => [
                'label' => 'Unterkategorie',
                'type' => 'select',
                'table' => 'undercategory'
            ],
            'price' => [
                'label' => 'Preis (CHF)',
                'type' => 'decimal'
            ],
            'stock' => [
                'label' => 'Lagerbestand',
                'type' => 'number'
            ],
            'image' => [
                'label' => 'Bildpfad',
                'type' => 'text'
            ]
        ]
    ],

    'client' => [
        'title' => 'Kunde',
        'anchor' => 'kunden',
        'fields' => [
            'prename' => [
                'label' => 'Vorname',
                'type' => 'prename'
            ],
            'lastname' => [
                'label' => 'Nachname',
                'type' => 'lastname'
            ],
            'email' => [
                'label' => 'E-Mail',
                'type' => 'email'
            ],
            'phone_number' => [
                'label' => 'Telefon (optional)',
                'type' => 'phone',
                'optional' => true
            ],
            'street' => [
                'label' => 'Strasse',
                'type' => 'street'
            ],
            'house_number' => [
                'label' => 'Hausnummer',
                'type' => 'house_number'
            ],
            'postal_code' => [
                'label' => 'PLZ',
                'type' => 'postal_code'
            ],
            'city' => [
                'label' => 'Ort',
                'type' => 'city'
            ]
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
            'quantity' => [
                'label' => 'Menge',
                'type' => 'quantity'
            ]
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
            'ai_label' => [
                'label' => 'AI-Label',
                'type' => 'boolean'
            ],
            'date' => [
                'label' => 'Datum',
                'type' => 'date'
            ],
            'status' => [
                'label' => 'Bestellstatus',
                'type' => 'status'
            ]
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
            'quantity' => [
                'label' => 'Menge',
                'type' => 'quantity'
            ]
        ]
    ]

];

// Verfügbare Bestellstatus
$statuses = [
    'Bestätigt',
    'In Bearbeitung',
    'Versandbereit',
    'Versendet',
    'Zugestellt',
    'Abgeschlossen',
    'Storniert',
    'Retourniert'
];

// HTML-Ausgaben absichern
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Zeichen zählen, auch bei Umlauten
function textLength($value) {
    return preg_match_all('/./us', $value);
}

// Prüfen, ob mindestens ein Buchstabe enthalten ist
function containsLetter($value) {
    return preg_match('/\p{L}/u', $value) === 1;
}

// Tabelle auswählen
$table = $_GET['table'] ?? 'product';

if (!is_string($table) || !array_key_exists($table, $tables)) {
    exit('Ungültige Tabelle.');
}

$fields = $tables[$table]['fields'];

$errors = [];
$values = [];
$generalError = '';

// CSRF-Schutz
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Auswahlmöglichkeiten laden
$options = [];

try {

    foreach ($fields as $fieldName => $field) {

        if ($field['type'] !== 'select') {
            continue;
        }

        $referenceTable = $field['table'];

        if (!isset($tables[$referenceTable])) {
            throw new RuntimeException(
                'Ungültige Referenztabelle.'
            );
        }

        // Kunden nach Name oder ID suchen
        if ($referenceTable === 'client') {

            $sql = "
                SELECT
                    id,
                    CONCAT(prename, ' ', lastname) AS name,
                    CONCAT(prename, ' ', lastname, ' ', id) AS search_text
                FROM client
                ORDER BY lastname, prename
            ";

        // Warenkörbe nach ID oder Kundenname suchen
        } elseif ($referenceTable === 'cart') {

            $sql = "
                SELECT
                    cart.id,
                    CONCAT('Warenkorb ', cart.id) AS name,
                    CONCAT(
                        cart.id, ' ',
                        client.prename, ' ',
                        client.lastname
                    ) AS search_text
                FROM cart
                INNER JOIN client
                    ON cart.client_id = client.id
                ORDER BY cart.id
            ";

        // Bestellungen nach ID oder Kundenname suchen
        } elseif ($referenceTable === 'orders') {

            $sql = "
                SELECT
                    orders.id,
                    CONCAT('Bestellung ', orders.id) AS name,
                    CONCAT(
                        orders.id, ' ',
                        client.prename, ' ',
                        client.lastname
                    ) AS search_text
                FROM orders
                INNER JOIN client
                    ON orders.client_id = client.id
                ORDER BY orders.id
            ";

        // Produkte nach ID, Name und Kategorien suchen
        } elseif ($referenceTable === 'product') {

            $sql = "
                SELECT
                    product.id,
                    product.name,
                    CONCAT(
                        product.id, ' ',
                        product.name, ' ',
                        undercategory.name, ' ',
                        category.name
                    ) AS search_text
                FROM product
                INNER JOIN undercategory
                    ON product.undercategory_id = undercategory.id
                INNER JOIN category
                    ON undercategory.category_id = category.id
                ORDER BY product.name
            ";

        // Unterkategorien
        } elseif ($referenceTable === 'undercategory') {

            $sql = "
                SELECT
                    undercategory.id,
                    undercategory.name,
                    CONCAT(
                        undercategory.id, ' ',
                        undercategory.name, ' ',
                        category.name
                    ) AS search_text
                FROM undercategory
                INNER JOIN category
                    ON undercategory.category_id = category.id
                ORDER BY undercategory.name
            ";

        // Kategorien
        } elseif ($referenceTable === 'category') {

            $sql = "
                SELECT
                    id,
                    name,
                    CONCAT(id, ' ', name) AS search_text
                FROM category
                ORDER BY name
            ";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $options[$fieldName] = $stmt->fetchAll();
    }

} catch (PDOException $exception) {

    error_log($exception->getMessage());

    exit(
        'Auswahlmöglichkeiten konnten nicht geladen werden.'
    );
}

// Fehlermeldungen für Auswahlfelder
function selectionError($fieldName) {

    $messages = [
        'category_id' => 'Bitte wähle eine Kategorie aus.',
        'undercategory_id' => 'Bitte wähle eine Unterkategorie aus.',
        'client_id' => 'Bitte wähle einen Kunden aus.',
        'cart_id' => 'Bitte wähle einen Warenkorb aus.',
        'product_id' => 'Bitte wähle ein Produkt aus.',
        'order_id' => 'Bitte wähle eine Bestellung aus.'
    ];

    return $messages[$fieldName]
        ?? 'Bitte wähle einen Eintrag aus.';
}

// Eingaben überprüfen
function validateField(
    $fieldName,
    $field,
    $value,
    $options,
    $statuses
) {

    $type = $field['type'];

    // Pflichtfelder
    if ($value === '') {

        if ($field['optional'] ?? false) {
            return '';
        }

        if ($type === 'select') {
            return selectionError($fieldName);
        }

        if ($type === 'boolean') {
            return 'Bitte wähle Ja oder Nein aus. '
                 . 'Wurde das Produkt mit der AI-Suche ausgewählt?';
        }

        if ($type === 'status') {
            return 'Bitte wähle einen Status aus. '
                 . 'Welchen Bearbeitungsstand hat die Bestellung?';
        }

        return 'Bitte fülle dieses Pflichtfeld aus.';
    }

    // Kategoriename
    if ($type === 'category_name') {

        if (textLength($value) > 50 ||
            !containsLetter($value)) {

            return 'Der Kategoriename darf maximal 50 Zeichen '
                 . 'enthalten und muss mindestens einen '
                 . 'Buchstaben enthalten.';
        }
    }

    // Unterkategoriename
    if ($type === 'undercategory_name') {

        if (textLength($value) > 50 ||
            !containsLetter($value)) {

            return 'Der Unterkategoriename darf maximal 50 Zeichen '
                 . 'enthalten und muss mindestens einen '
                 . 'Buchstaben enthalten.';
        }
    }

    // Produktname
    if ($type === 'product_name') {

        if (textLength($value) > 80 ||
            !containsLetter($value)) {

            return 'Der Produktname darf maximal 80 Zeichen '
                 . 'enthalten und muss mindestens einen '
                 . 'Buchstaben enthalten.';
        }
    }

    // Vorname
    if ($type === 'prename') {

        if (textLength($value) > 50 ||
            !preg_match('/^\p{L}+$/u', $value)) {

            return 'Der Vorname darf nur aus Buchstaben bestehen '
                 . 'und maximal 50 Zeichen enthalten.';
        }
    }

    // Nachname
    if ($type === 'lastname') {

        if (textLength($value) > 80 ||
            !preg_match('/^\p{L}+$/u', $value)) {

            return 'Der Nachname darf nur aus Buchstaben bestehen '
                 . 'und maximal 80 Zeichen enthalten.';
        }
    }

    // Preis
    if ($type === 'decimal') {

        if (!preg_match('/^\d+(\.\d{1,2})?$/', $value) ||
            (float)$value > 500000) {

            return 'Der Preis muss zwischen 0 und 500000 CHF liegen '
                 . 'und darf maximal zwei Dezimalstellen enthalten. '
                 . 'Beispiel: 249.90';
        }
    }

    // Telefonnummer
    if ($type === 'phone') {

        $digits = preg_replace('/\D/', '', $value);

        if (!preg_match('/^\+?[0-9 ]+$/', $value) ||
            strlen($digits) < 7 ||
            strlen($digits) > 15) {

            return 'Die Telefonnummer muss 7 bis 15 Ziffern '
                 . 'enthalten. Leerzeichen sind erlaubt. '
                 . 'Beispiel: +41 79 123 45 67';
        }
    }

    // Strasse
    if ($type === 'street') {

        if (textLength($value) > 80 ||
            !containsLetter($value)) {

            return 'Die Strasse darf maximal 80 Zeichen enthalten '
                 . 'und muss mindestens einen Buchstaben enthalten. '
                 . 'Beispiel: Bahnhofstrasse';
        }
    }

    // Hausnummer
    if ($type === 'house_number') {

        if (textLength($value) > 20 ||
            !preg_match('/[0-9]/', $value)) {

            return 'Die Hausnummer darf maximal 20 Zeichen enthalten '
                 . 'und muss mindestens eine Ziffer enthalten. '
                 . 'Beispiel: 12';
        }
    }

    // Europäische Postleitzahlen
    if ($type === 'postal_code') {

        if (textLength($value) > 12 ||
            !preg_match('/^[A-Za-z0-9 -]{3,12}$/', $value) ||
            !preg_match('/[0-9]/', $value)) {

            return 'Bitte eine gültige europäische Postleitzahl '
                 . 'mit 3 bis 12 Zeichen eingeben. '
                 . 'Buchstaben, Zahlen, Leerzeichen und '
                 . 'Bindestriche sind erlaubt. '
                 . 'Beispiel: 6206 oder 10115';
        }
    }

    // Ort
    if ($type === 'city') {

        if (textLength($value) > 80 ||
            !containsLetter($value)) {

            return 'Der Ort darf maximal 80 Zeichen enthalten '
                 . 'und muss mindestens einen Buchstaben enthalten. '
                 . 'Beispiel: Neuenkirch';
        }
    }

    // E-Mail
    if ($type === 'email') {

        if (textLength($value) > 255 ||
            !filter_var($value, FILTER_VALIDATE_EMAIL)) {

            return 'Bitte eine gültige E-Mail-Adresse eingeben.';
        }
    }

    // Ganze Zahlen
    if ($type === 'number' || $type === 'quantity') {

        $minimum = $type === 'quantity' ? 1 : 0;

        if (filter_var($value, FILTER_VALIDATE_INT) === false ||
            (int)$value < $minimum ||
            (int)$value > 2147483647) {

            return $type === 'quantity'
                ? 'Bitte eine gültige Menge ab 1 eingeben.'
                : 'Bitte eine gültige ganze Zahl ab 0 eingeben.';
        }
    }

    // Datum
    if ($type === 'date') {

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value
        );

        if (!$date || $date->format('Y-m-d') !== $value) {

            return 'Bitte ein gültiges Datum eingeben.';
        }
    }

    // AI-Label
    if ($type === 'boolean') {

        if (!in_array($value, ['0', '1'], true)) {

            return 'Bitte wähle Ja oder Nein aus. '
                 . 'Wurde das Produkt mit der AI-Suche ausgewählt?';
        }
    }

    // Bestellstatus
    if ($type === 'status') {

        if (!in_array($value, $statuses, true)) {

            return 'Bitte wähle einen Status aus. '
                 . 'Welchen Bearbeitungsstand hat die Bestellung?';
        }
    }

    // Fremdschlüssel
    if ($type === 'select') {

        $validIds = array_map(
            'strval',
            array_column($options[$fieldName], 'id')
        );

        if (!in_array($value, $validIds, true)) {

            return selectionError($fieldName);
        }
    }

    // Bildpfad und andere Textfelder
    if ($type === 'text') {

        if (textLength($value) > 255) {

            return 'Der Text darf maximal 255 Zeichen enthalten.';
        }
    }

    return '';
}

// Formular abschicken
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!is_string($submittedToken) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $submittedToken
        )) {

        exit('Ungültige Formularanfrage.');
    }

    $data = [];

    // Alle Felder überprüfen
    foreach ($fields as $fieldName => $field) {

        $rawValue = $_POST[$fieldName] ?? '';

        $value = is_string($rawValue)
            ? trim($rawValue)
            : '';

        $message = validateField(
            $fieldName,
            $field,
            $value,
            $options,
            $statuses
        );

        if ($message !== '') {

            // Fehler speichern
            $errors[$fieldName] = $message;

            // Fehlerhaftes Feld leeren
            $values[$fieldName] = '';

        } else {

            // Gültigen Wert behalten
            $values[$fieldName] = $value;

            // Optionales leeres Feld als NULL speichern
            $data[$fieldName] =
                ($value === '' && ($field['optional'] ?? false))
                ? null
                : $value;
        }
    }

    // Nur speichern, wenn keine Fehler vorhanden sind
    if (empty($errors)) {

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

            // CSRF-Token erneuern
            $_SESSION['csrf_token'] = bin2hex(
                random_bytes(32)
            );

            // Zur passenden Tabelle zurückkehren
            header(
                'Location: index.php#' .
                $tables[$table]['anchor']
            );

            exit;

        } catch (PDOException $exception) {

            error_log($exception->getMessage());

            if ($exception->getCode() === '23000') {

                $generalError =
                    'Der Eintrag verletzt eine Datenbankregel. '
                  . 'Möglicherweise existiert er bereits.';

            } else {

                $generalError =
                    'Der Eintrag konnte nicht gespeichert werden.';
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

    <link
        rel="icon"
        type="image/svg+xml"
        href="images/arth_logo_favicon.svg"
    >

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
            <form
                action="insert.php"
                method="GET"
                class="table-select-form"
            >

                <div class="form-group">

                    <label for="table">
                        Tabelle auswählen:
                    </label>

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

                <!-- Button erscheint erst bei einer Änderung -->
                <div
                    class="form-actions"
                    id="table-select-actions"
                    hidden
                >
                    <button type="submit">
                        Auswählen
                    </button>
                </div>

            </form>

            <h2>
                <?= e($tables[$table]['title']) ?> erfassen
            </h2>

            <!-- Allgemeine Fehlermeldung -->
            <?php if ($generalError !== ''): ?>

                <p role="alert">
                    <?= e($generalError) ?>
                </p>

            <?php endif; ?>

            <!-- INSERT-Formular -->
            <form
                action="insert.php?table=<?= e($table) ?>"
                method="POST"
                class="insert-form"
                novalidate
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

                            <!-- Suchfeld ausser bei Kategorie -->
                            <?php if ($fieldName !== 'category_id'): ?>

                                <input
                                    type="search"
                                    class="select-search"
                                    data-target="<?= e($fieldName) ?>"
                                    placeholder="Nach Name oder ID suchen"
                                    aria-label="<?= e($field['label']) ?> suchen"
                                >

                            <?php endif; ?>

                            <!-- Auswahlliste -->
                            <select
                                id="<?= e($fieldName) ?>"
                                name="<?= e($fieldName) ?>"
                                aria-invalid="<?= isset($errors[$fieldName]) ? 'true' : 'false' ?>"
                                <?= isset($errors[$fieldName]) ? 'aria-describedby="error-' . e($fieldName) . '"' : '' ?>
                            >

                                <option value="">
                                    Bitte auswählen
                                </option>

                                <?php foreach ($options[$fieldName] as $option): ?>

                                    <option
                                        value="<?= e($option['id']) ?>"
                                        data-search="<?= e($option['search_text']) ?>"
                                        <?= ($values[$fieldName] ?? '') === (string)$option['id']
                                            ? 'selected' : '' ?>
                                    >
                                        <?= e($option['name']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        <?php elseif ($field['type'] === 'boolean'): ?>

                            <select
                                id="<?= e($fieldName) ?>"
                                name="<?= e($fieldName) ?>"
                                aria-invalid="<?= isset($errors[$fieldName]) ? 'true' : 'false' ?>"
                                <?= isset($errors[$fieldName]) ? 'aria-describedby="error-' . e($fieldName) . '"' : '' ?>
                            >

                                <option value="">
                                    Bitte auswählen
                                </option>

                                <option
                                    value="0"
                                    <?= ($values[$fieldName] ?? '') === '0'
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

                        <?php elseif ($field['type'] === 'status'): ?>

                            <select
                                id="<?= e($fieldName) ?>"
                                name="<?= e($fieldName) ?>"
                                aria-invalid="<?= isset($errors[$fieldName]) ? 'true' : 'false' ?>"
                                <?= isset($errors[$fieldName]) ? 'aria-describedby="error-' . e($fieldName) . '"' : '' ?>
                            >

                                <option value="">
                                    Bitte auswählen
                                </option>

                                <?php foreach ($statuses as $status): ?>

                                    <option
                                        value="<?= e($status) ?>"
                                        <?= ($values[$fieldName] ?? '') === $status
                                            ? 'selected' : '' ?>
                                    >
                                        <?= e($status) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        <?php else: ?>

                            <?php
                            $type = $field['type'];

                            $inputType = match ($type) {
                                'email' => 'email',
                                'date' => 'date',
                                'number', 'quantity', 'decimal' => 'number',
                                default => 'text'
                            };

                            $maxLength = match ($type) {
                                'category_name',
                                'undercategory_name',
                                'prename' => 50,

                                'product_name',
                                'lastname',
                                'street',
                                'city' => 80,

                                'house_number' => 20,
                                'postal_code' => 12,
                                'email' => 255,
                                'text' => 255,

                                default => null
                            };
                            ?>

                            <input
                                id="<?= e($fieldName) ?>"
                                name="<?= e($fieldName) ?>"
                                type="<?= e($inputType) ?>"

                                <?php if ($maxLength !== null): ?>
                                    maxlength="<?= e($maxLength) ?>"
                                <?php endif; ?>

                                <?php if ($type === 'decimal'): ?>
                                    step="0.01"
                                    min="0"
                                    max="500000"
                                <?php elseif ($type === 'quantity'): ?>
                                    step="1"
                                    min="1"
                                <?php elseif ($type === 'number'): ?>
                                    step="1"
                                    min="0"
                                <?php endif; ?>

                                <?php if ($type === 'phone'): ?>
                                    inputmode="tel"
                                <?php endif; ?>

                                value="<?= e($values[$fieldName] ?? '') ?>"

                                aria-invalid="<?= isset($errors[$fieldName]) ? 'true' : 'false' ?>"

                                <?= isset($errors[$fieldName])
                                    ? 'aria-describedby="error-' . e($fieldName) . '"'
                                    : '' ?>
                            >

                        <?php endif; ?>

                        <!-- Fehlermeldung direkt unter dem Feld -->
                        <?php if (isset($errors[$fieldName])): ?>

                            <p
                                id="error-<?= e($fieldName) ?>"
                                class="field-error"
                                role="alert"
                            >
                                <?= e($errors[$fieldName]) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <div class="form-actions">

                    <button type="submit">
                        Eintrag speichern
                    </button>

                    <a
                        href="index.php#<?= e($tables[$table]['anchor']) ?>"
                        class="btn-cancel"
                    >
                        Abbrechen
                    </a>

                </div>

            </form>

        </section>

    </main>

    <footer>
        <p>Arth | Datenbankverwaltung</p>
        <p>LBV M290</p>
        <p>Leona Thürig | Angelina Hunziker | Julie Grimm</p>
    </footer>

    <!-- Suchfunktion für Auswahlfelder -->
    <script>
        document.querySelectorAll('.select-search').forEach(searchInput => {

            const targetId = searchInput.dataset.target;
            const select = document.getElementById(targetId);

            if (!select) {
                return;
            }

            // Originale Auswahlmöglichkeiten speichern
            const originalOptions = Array.from(select.options).map(option => ({
                value: option.value,
                text: option.textContent.trim(),
                search: option.dataset.search || option.textContent.trim()
            }));

            // Aktuelle Auswahl speichern
            let selectedValue = select.value;

            // Auswahländerungen merken
            select.addEventListener('change', function () {
                selectedValue = select.value;
            });

            // Suchfunktion
            searchInput.addEventListener('input', function () {

                const searchValue = this.value
                    .trim()
                    .toLocaleLowerCase('de');

                // Auswahlliste leeren
                select.replaceChildren();

                // Passende Einträge suchen
                const matchingOptions = originalOptions.filter(optionData => {

                    if (optionData.value === '') {
                        return false;
                    }

                    const searchText = optionData.search
                        .toLocaleLowerCase('de');

                    return searchText.includes(searchValue);
                });

                // Platzhalter erstellen
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = 'Bitte auswählen';

                select.appendChild(placeholder);

                // Passende Einträge hinzufügen
                matchingOptions.forEach(optionData => {

                    const option = document.createElement('option');

                    option.value = optionData.value;
                    option.textContent = optionData.text;

                    select.appendChild(option);
                });

                // Bisherige Auswahl nur behalten,
                // wenn sie weiterhin in der Liste vorhanden ist
                const selectionExists = matchingOptions.some(
                    optionData => optionData.value === selectedValue
                );

                if (selectionExists) {
                    select.value = selectedValue;
                } else {
                    select.value = '';
                    selectedValue = '';
                }

                // Meldung, wenn keine Treffer vorhanden sind
                if (matchingOptions.length === 0) {

                    const noResult = document.createElement('option');

                    noResult.value = '';
                    noResult.textContent = 'Keine Treffer gefunden';
                    noResult.disabled = true;

                    select.appendChild(noResult);
                }

            });

        });
    </script>

    <!-- Auswählen-Button nur bei Tabellenwechsel anzeigen -->
    <script>
        const tableSelect = document.getElementById('table');
        const selectActions = document.getElementById('table-select-actions');

        const originalTable = tableSelect.value;

        function updateSelectButton() {
            selectActions.hidden = tableSelect.value === originalTable;
        }

        tableSelect.addEventListener('change', updateSelectButton);

        updateSelectButton();
    </script>

</body>
</html>
