<?php
require_once __DIR__ . '/php/sessione.php';
require_once __DIR__ . '/php/funzioni/utenti.php';
require_once __DIR__ . '/php/funzioni/prenotazioni.php';
require_once __DIR__ . '/php/funzioni/formati.php';

richiediLogin();

$utente = getUtente(utenteCorrente()['id']);

// L'account non esiste più nel database
if ($utente === null) {
    logout();
    header('Location: accedi.php');
    exit;
}

// Dopo l'annullamento si ricarica la pagina, così aggiornandola il form non viene inviato di nuovo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $annullata = annullaPrenotazione($_POST['codice'] ?? '', $utente['id']);
    header('Location: area-utente.php?annullata=' . ($annullata ? 'si' : 'no'));
    exit;
}

$messaggio = match ($_GET['annullata'] ?? '') {
    'si' => '<p class="messaggioSuccesso">Prenotazione annullata.</p>',
    'no' => '<p class="messaggioErrore">Non è stato possibile annullare la prenotazione: il turno è già iniziato o la prenotazione non è più attiva.</p>',
    default => '',
};

$perPagina = 10;
$statistiche = getStatisticheUtente($utente['id']);
$pagineTempi = max(1, (int) ceil($statistiche['gare'] / $perPagina));
$pagineStorico = max(1, (int) ceil(contaPrenotazioniUtente($utente['id'], 'storico') / $perPagina));

// Un numero di pagina fuori dai limiti diventa la prima o l'ultima pagina
$pagine = [
    'paginaTempi' => min(max(1, (int) ($_GET['paginaTempi'] ?? 1)), $pagineTempi),
    'paginaStorico' => min(max(1, (int) ($_GET['paginaStorico'] ?? 1)), $pagineStorico),
];

$giroVeloce = $statistiche['giro_veloce_ms'] === null ? 'Nessuno' : formattaTempo($statistiche['giro_veloce_ms']);
$riepilogo = '<dl>'
    . '<div><dt>Gare corse</dt><dd>' . $statistiche['gare'] . '</dd></div>'
    . '<div><dt>Vittorie</dt><dd>' . $statistiche['vittorie'] . '</dd></div>'
    . '<div><dt>Podi</dt><dd>' . $statistiche['podi'] . '</dd></div>'
    . '<div><dt>Giro più veloce</dt><dd>' . $giroVeloce . '</dd></div>'
    . '</dl>';

$righeTempi = '';
foreach (getTempiUtente($utente['id'], $pagine['paginaTempi'], $perPagina) as $gara) {
    $righeTempi .= '<tr>'
        . '<th scope="row" data-title="Data">' . formattaData($gara['data_sessione']) . '</th>'
        . '<td data-title="Circuito">' . htmlspecialchars($gara['circuito'], ENT_QUOTES, 'UTF-8') . '</td>'
        . '<td data-title="Nome in pista">' . htmlspecialchars($gara['nome_in_pista'], ENT_QUOTES, 'UTF-8') . '</td>'
        . '<td data-title="Posizione">' . ($gara['posizione'] ?? 'Non disponibile') . '</td>'
        . '<td data-title="Giro veloce">' . ($gara['giro_veloce_ms'] === null ? 'Non disponibile' : formattaTempo($gara['giro_veloce_ms'])) . '</td>'
        . "</tr>\n";
}

$righeAttive = '';
foreach (getPrenotazioniUtente($utente['id'], 'attive') as $prenotazione) {
    // prenota.php mette nell'indirizzo il codice della prenotazione appena creata
    if ($prenotazione['codice'] === ($_GET['prenotata'] ?? '')) {
        $messaggio = '<p class="messaggioSuccesso">Prenotazione confermata. Codice: <strong>' . $prenotazione['codice']
            . '</strong>. Totale da saldare al box: ' . $prenotazione['num_piloti'] * PREZZO_PILOTA . ' €.</p>';
    }

    $righeAttive .= '<tr>'
        . '<th scope="row" data-title="Data">' . formattaData($prenotazione['data_sessione']) . '</th>'
        . '<td data-title="Turno">' . substr($prenotazione['turno'], 0, 5) . '</td>'
        . '<td data-title="Circuito">' . htmlspecialchars($prenotazione['circuito'], ENT_QUOTES, 'UTF-8') . '</td>'
        . '<td data-title="Piloti">' . $prenotazione['num_piloti'] . '</td>'
        . '<td data-title="Azioni"><form action="area-utente.php" method="post">'
        . '<input type="hidden" name="codice" value="' . htmlspecialchars($prenotazione['codice'], ENT_QUOTES, 'UTF-8') . '" />'
        . '<button type="submit" class="btnElimina">Annulla</button></form></td>'
        . "</tr>\n";
}

$righeStorico = '';
foreach (getPrenotazioniUtente($utente['id'], 'storico', $pagine['paginaStorico'], $perPagina) as $prenotazione) {
    $azione = $prenotazione['attivo']
        ? '<a class="btnSecondario" href="prenota.php?circuito=' . urlencode($prenotazione['slug']) . '">Prenota di nuovo</a>'
        : 'Circuito non più disponibile';
    $righeStorico .= '<tr>'
        . '<th scope="row" data-title="Data">' . formattaData($prenotazione['data_sessione']) . '</th>'
        . '<td data-title="Turno">' . substr($prenotazione['turno'], 0, 5) . '</td>'
        . '<td data-title="Circuito">' . htmlspecialchars($prenotazione['circuito'], ENT_QUOTES, 'UTF-8') . '</td>'
        . '<td data-title="Piloti">' . $prenotazione['num_piloti'] . '</td>'
        . '<td data-title="Azioni">' . $azione . '</td>'
        . "</tr>\n";
}

$titolo = 'Area utente · Kart Arena';
$descrizione = 'Area utente Kart Arena: consulta le tue statistiche, gestisci le prenotazioni attive e controlla i tuoi tempi sul giro.';
$keywords = 'Kart Arena, area utente, prenotazioni kart, tempi sul giro, storico sessioni';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo strtr(file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "area-utente.html"), [
    '[username]' => htmlspecialchars($utente['username'], ENT_QUOTES, 'UTF-8'),
    '<!-- [messaggioUtente] -->' => $messaggio,
    '<!-- [riepilogoStatistiche] -->' => $riepilogo,
    '<!-- [righeTempi] -->' => $righeTempi ?: '<tr><td colspan="5">Non hai ancora corso nessuna gara.</td></tr>',
    '<!-- [paginazioneTempi] -->' => paginazione($pagine, 'paginaTempi', $pagineTempi, 'tempiPilota'),
    '<!-- [righePrenotazioniAttive] -->' => $righeAttive ?: '<tr><td colspan="5">Non hai prenotazioni in programma.</td></tr>',
    '<!-- [righeStorico] -->' => $righeStorico ?: '<tr><td colspan="5">Non hai ancora prenotazioni passate.</td></tr>',
    '<!-- [paginazioneStorico] -->' => paginazione($pagine, 'paginaStorico', $pagineStorico, 'storicoPrenotazioni'),
]);
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
