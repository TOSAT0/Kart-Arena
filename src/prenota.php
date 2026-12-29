<?php
require_once __DIR__ . '/php/sessione.php';
require_once __DIR__ . '/php/funzioni/circuiti.php';
require_once __DIR__ . '/php/funzioni/prenotazioni.php';

richiediLogin();

$circuiti = array_column(getCircuiti(), null, 'slug');
$circuito = $_GET['circuito'] ?? '';
$data = '';
$turno = '';
$piloti = '';
$note = '';
$messaggio = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $circuito = $_POST['circuito'] ?? '';
    $data = $_POST['data'] ?? '';
    $turno = $_POST['turno'] ?? '';
    $piloti = $_POST['piloti'] ?? '';
    // Il browser invia ogni "a capo" come due caratteri: contandone uno il limite è lo stesso del form
    $note = str_replace("\r\n", "\n", trim($_POST['note'] ?? ''));
    $errori = [];

    if (!isset($circuiti[$circuito])) {
        $errori[] = 'Scegli un circuito dall\'elenco.';
    }

    if (erroreData($data) !== null) {
        $errori[] = erroreData($data);
    }

    if (!in_array($turno, TURNI, true)) {
        $errori[] = 'Scegli una fascia oraria.';
    }

    if (filter_var($piloti, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => POSTI_TURNO]]) === false) {
        $errori[] = 'Il numero di piloti deve essere compreso tra 1 e ' . POSTI_TURNO . '.';
    }

    if (mb_strlen($note) > 500) {
        $errori[] = 'Le note possono avere al massimo 500 caratteri.';
    }

    if ($errori === []) {
        $codice = creaPrenotazione(utenteCorrente()['id'], $circuiti[$circuito]['id'], $data, $turno, (int) $piloti, $note === '' ? null : $note);

        if ($codice !== null) {
            header('Location: area-utente.php?prenotata=' . $codice);
            exit;
        }

        $errori[] = 'Il turno delle ' . $turno . ' è già iniziato o non ha abbastanza posti liberi: scegline un altro o riduci il numero di piloti.';
    }

    $messaggio = '<div class="messaggioErrore" role="alert"><p>Controlla i dati inseriti:</p><ul><li>'
        . implode('</li><li>', $errori) . '</li></ul></div>';
}

$opzioni = '';
foreach ($circuiti as $slug => $riga) {
    $opzioni .= '<option value="' . htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') . '"' . ($slug === $circuito ? ' selected="selected"' : '') . '>'
        . htmlspecialchars($riga['nome'], ENT_QUOTES, 'UTF-8') . "</option>\n";
}

$titolo = 'Prenota · Kart Arena';
$descrizione = 'Prenota online una sessione da 25 minuti su Kart Arena: scegli circuito, data, fascia oraria e numero di piloti.';
$keywords = 'prenotazione kart, prenota sessione, Kart Arena, kartodromo Padova, fascia oraria';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo strtr(file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "prenota.html"), [
    '<!-- [messaggioPrenotazione] -->' => $messaggio,
    '<!-- [opzioniCircuiti] -->' => $opzioni,
    '[oggi]' => date('Y-m-d'),
    '[data]' => htmlspecialchars($data, ENT_QUOTES, 'UTF-8'),
    '[turno]' => htmlspecialchars($turno, ENT_QUOTES, 'UTF-8'),
    '[piloti]' => htmlspecialchars($piloti, ENT_QUOTES, 'UTF-8'),
    '[note]' => htmlspecialchars($note, ENT_QUOTES, 'UTF-8'),
]);
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
