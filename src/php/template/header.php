<?php
require_once __DIR__ . '/../sessione.php';
avviaSessione();

$headerPath = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'html' . DIRECTORY_SEPARATOR . 'template' . DIRECTORY_SEPARATOR . 'header.html');
$header = file_get_contents($headerPath);

$titolo = $titolo ?? 'Kart Arena · Kartodromo tematico';
$descrizione = $descrizione ?? '';
$keywords = $keywords ?? '';

$header = str_replace(
    '<title></title>',
    '<title>' . htmlspecialchars($titolo, ENT_QUOTES, 'UTF-8') . '</title>',
    $header
);
$header = str_replace(
    '<meta name="description" content="" />',
    '<meta name="description" content="' . htmlspecialchars($descrizione, ENT_QUOTES, 'UTF-8') . '" />',
    $header
);
$header = str_replace(
    '<meta name="keywords" content="" />',
    '<meta name="keywords" content="' . htmlspecialchars($keywords, ENT_QUOTES, 'UTF-8') . '" />',
    $header
);

if (!empty($robots)) {
    $header = str_replace(
        '<!-- <meta-robots> -->',
        '<meta name="robots" content="' . htmlspecialchars($robots, ENT_QUOTES, 'UTF-8') . '" />',
        $header
    );
} else {
    $header = str_replace("    <!-- <meta-robots> -->\n", '', $header);
}

$current_page = $current_page ?? basename($_SERVER['PHP_SELF']);

// Apache mostra le pagine di errore a qualsiasi indirizzo, anche in una sottocartella: con base i link relativi funzionano lo stesso
if (str_starts_with(basename($_SERVER['PHP_SELF']), 'error-')) {
    $header = str_replace('<title>', '<base href="' . htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . '" />' . "\n    " . '<title>', $header);
}

/* Costruzione dinamica di #userMenu in base allo stato di autenticazione */
$isAdmin = isset($_SESSION['ruolo']) && $_SESSION['ruolo'] === 'admin';
$isLogged = isset($_SESSION['username']) && $_SESSION['username'] !== '';

if ($isAdmin) {
    $adminItem = ($current_page === 'area-admin.php')
        ? '<li id="currentLink">Area <span lang="en">admin</span></li>'
        : '<li><a href="area-admin.php">Area <span lang="en">admin</span></a></li>';

    $userMenu = '<nav id="userMenu">' . "\n"
        . "            <ul>\n"
        . '                ' . $adminItem . "\n"
        . '                <li><a href="logout.php">Esci</a></li>' . "\n"
        . "            </ul>\n"
        . '        </nav>';
} elseif ($isLogged) {
    $usernameEsc = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
    $userItem = ($current_page === 'area-utente.php')
        ? '<li id="currentLink">' . $usernameEsc . '</li>'
        : '<li><a href="area-utente.php">' . $usernameEsc . '</a></li>';

    $userMenu = '<nav id="userMenu">' . "\n"
        . "            <ul>\n"
        . '                ' . $userItem . "\n"
        . '                <li><a href="logout.php">Esci</a></li>' . "\n"
        . "            </ul>\n"
        . '        </nav>';
} else {
    $accediItem = ($current_page === 'accedi.php')
        ? '<li id="currentLink">Accedi</li>'
        : '<li><a href="accedi.php">Accedi</a></li>';
    $registratiItem = ($current_page === 'registrati.php')
        ? '<li id="currentLink">Registrati</li>'
        : '<li><a href="registrati.php">Registrati</a></li>';

    $userMenu = '<nav id="userMenu">' . "\n"
        . "            <ul>\n"
        . '                ' . $accediItem . "\n"
        . '                ' . $registratiItem . "\n"
        . "            </ul>\n"
        . '        </nav>';
}

$header = str_replace('<!-- <user-menu> -->', $userMenu, $header);

/* Gestione voce corrente nel menu principale, logo e breadcrumb */
$bcPlaceholder = '<!-- <breadcrumb> -->';
$bcPrefix = '<nav id="breadcrumb">' . "\n"
    . '        <p>Ti trovi in: ';
$bcHomeLink = '<a href="index.php" lang="en">Home</a> &gt; ';
$bcSuffix = "</p>\n    </nav>";

switch ($current_page) {
    case 'index.php':
        $header = str_replace(
            '<a id="logo" href="index.php" lang="en">Kart Arena</a>',
            '<span id="logo" lang="en">Kart Arena</span>',
            $header
        );
        $header = str_replace(
            '<li><a href="index.php" lang="en">Home</a></li>',
            '<li id="currentLink"><span lang="en">Home</span></li>',
            $header
        );
        $header = str_replace($bcPlaceholder, $bcPrefix . '<span lang="en">Home</span>' . $bcSuffix, $header);
        break;

    case 'circuiti.php':
        $header = str_replace(
            '<li><a href="circuiti.php">Circuiti</a></li>',
            '<li id="currentLink">Circuiti</li>',
            $header
        );
        $header = str_replace($bcPlaceholder, $bcPrefix . $bcHomeLink . 'Circuiti' . $bcSuffix, $header);
        break;

    case 'info-circuito.php':
        $labelCircuito = !empty($nomeCircuito)
            ? htmlspecialchars($nomeCircuito, ENT_QUOTES, 'UTF-8')
            : 'Dettaglio circuito';
        $header = str_replace(
            $bcPlaceholder,
            $bcPrefix . $bcHomeLink . '<a href="circuiti.php">Circuiti</a> &gt; ' . $labelCircuito . $bcSuffix,
            $header
        );
        break;

    case 'kart.php':
        $header = str_replace(
            '<li><a href="kart.php">Kart</a></li>',
            '<li id="currentLink">Kart</li>',
            $header
        );
        $header = str_replace($bcPlaceholder, $bcPrefix . $bcHomeLink . 'Kart' . $bcSuffix, $header);
        break;

    case 'prenota.php':
        $header = str_replace(
            '<li><a href="prenota.php">Prenota</a></li>',
            '<li id="currentLink">Prenota</li>',
            $header
        );
        $header = str_replace($bcPlaceholder, $bcPrefix . $bcHomeLink . 'Prenota' . $bcSuffix, $header);
        break;

    case 'accedi.php':
        $header = str_replace($bcPlaceholder, $bcPrefix . $bcHomeLink . 'Accedi' . $bcSuffix, $header);
        break;

    case 'registrati.php':
        $header = str_replace($bcPlaceholder, $bcPrefix . $bcHomeLink . 'Registrati' . $bcSuffix, $header);
        break;

    case 'area-utente.php':
        $header = str_replace($bcPlaceholder, $bcPrefix . $bcHomeLink . 'Area utente' . $bcSuffix, $header);
        break;

    case 'area-admin.php':
        $header = str_replace(
            $bcPlaceholder,
            $bcPrefix . $bcHomeLink . 'Area <span lang="en">admin</span>' . $bcSuffix,
            $header
        );
        break;

    case 'admin-piloti.php':
        $labelPrenotazione = !empty($codicePrenotazione)
            ? htmlspecialchars($codicePrenotazione, ENT_QUOTES, 'UTF-8')
            : 'Dettaglio prenotazione';
        $header = str_replace(
            $bcPlaceholder,
            $bcPrefix . $bcHomeLink
                . '<a href="area-admin.php">Area <span lang="en">admin</span></a> &gt; '
                . '<a href="area-admin.php#gestionePrenotazioni">Prenotazioni</a> &gt; '
                . $labelPrenotazione . $bcSuffix,
            $header
        );
        break;

    case 'nuovo-circuito.php':
        $header = str_replace(
            $bcPlaceholder,
            $bcPrefix . $bcHomeLink
                . '<a href="area-admin.php">Area <span lang="en">admin</span></a> &gt; '
                . '<a href="area-admin.php#circuitiCatalogo">Circuiti</a> &gt; '
                . 'Nuovo circuito' . $bcSuffix,
            $header
        );
        break;

    case 'mappa-sito.php':
        $header = str_replace($bcPlaceholder, $bcPrefix . $bcHomeLink . 'Mappa del sito' . $bcSuffix, $header);
        break;

    case 'error-404.php':
        $header = str_replace($bcPlaceholder, $bcPrefix . $bcHomeLink . 'Errore 404' . $bcSuffix, $header);
        break;

    case 'error-500.php':
        $header = str_replace($bcPlaceholder, $bcPrefix . $bcHomeLink . 'Errore 500' . $bcSuffix, $header);
        break;

    default:
        $header = str_replace("    <!-- <breadcrumb> -->\n", '', $header);
        break;
}

echo $header;
