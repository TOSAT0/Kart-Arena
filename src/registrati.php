<?php
require_once __DIR__ . '/php/sessione.php';
require_once __DIR__ . '/php/funzioni/utenti.php';

$username = '';
$email = '';
$messaggio = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $errori = [];

    if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
        $errori[] = 'Il nome utente deve avere da 3 a 20 caratteri: lettere, numeri e trattino basso (_).';
    } elseif (esisteUsername($username)) {
        $errori[] = 'Questo nome utente è già in uso: scegline un altro.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errori[] = 'L\'indirizzo email non è valido.';
    } elseif (esisteEmail($email)) {
        $errori[] = 'Esiste già un account con questa email.';
    }

    if (mb_strlen($password) < 8) {
        $errori[] = 'La password deve avere almeno 8 caratteri.';
    } elseif ($password !== ($_POST['confermaPassword'] ?? '')) {
        $errori[] = 'Le due password non coincidono.';
    }

    if ($errori === []) {
        login(getUtente(creaUtente($username, $email, $password)));
    } else {
        $messaggio = '<div class="messaggioErrore" role="alert"><p>Controlla i dati inseriti:</p><ul><li>'
            . implode('</li><li>', $errori) . '</li></ul></div>';
    }
}

// Vale sia per chi si è appena registrato sia per chi era già collegato
if (utenteCorrente() !== null) {
    header('Location: ' . paginaDopoLogin());
    exit;
}

$titolo = 'Registrati · Kart Arena';
$descrizione = 'Crea il tuo account pilota su Kart Arena per prenotare sessioni online e salvare i tuoi tempi in pista.';
$keywords = 'Kart Arena, registrati, nuovo account pilota, iscrizione';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo strtr(file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "registrati.html"), [
    '<!-- [messaggioRegistrazione] -->' => $messaggio,
    '[username]' => htmlspecialchars($username, ENT_QUOTES, 'UTF-8'),
    '[email]' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
]);
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
