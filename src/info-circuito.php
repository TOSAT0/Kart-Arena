<?php
$titolo = '[Nome circuito] · Circuiti · Kart Arena';
$descrizione = '[Nome circuito] a Kart Arena: lunghezza, curve, difficoltà, settori del tracciato e classifica dei tempi migliori.';
$keywords = '[Nome circuito], circuito kart, tracciato, tempi migliori, Kart Arena';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "info-circuito.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
