<?php
$titolo = 'Circuiti · Kart Arena';
$descrizione = 'I circuiti di Kart Arena: ambientazione, livello, cilindrata, lunghezza e numero di curve di ogni tracciato, con prenotazione online.';
$keywords = 'circuiti kart, tracciati, Kart Arena, kartodromo Padova, prenotazione kart';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "circuiti.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
