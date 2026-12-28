<?php
require_once __DIR__ . '/php/sessione.php';
require_once __DIR__ . '/php/funzioni/utenti.php';

$username = '';
$messaggio = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $utente = verificaCredenziali($username, $_POST['password'] ?? '');

    if ($utente !== null) {
        login($utente);
    } else {
        $messaggio = '<p class="messaggioErrore" role="alert">Nome utente o password non corretti.</p>';
    }
}

// Vale sia per chi è appena entrato sia per chi era già collegato
if (utenteCorrente() !== null) {
    header('Location: ' . paginaDopoLogin());
    exit;
}

$titolo = 'Accedi · Kart Arena';
$descrizione = 'Accedi alla tua area pilota su Kart Arena per gestire le prenotazioni e consultare i tuoi tempi sul giro.';
$keywords = 'Kart Arena, accedi, login pilota, area utente';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo strtr(file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "accedi.html"), [
    '<!-- [messaggioAccesso] -->' => $messaggio,
    '[username]' => htmlspecialchars($username, ENT_QUOTES, 'UTF-8'),
]);
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
