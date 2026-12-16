<?php
$titolo = 'Kart Arena · Kartodromo tematico';
$descrizione = 'Kart Arena: kartodromo tematico a Padova con otto circuiti originali, telaio KA-01 a quattro assetti automatici e prenotazione sessioni online.';
$keywords = 'Kart Arena, kartodromo Padova, go-kart tematico, circuiti kart, prenotazione kart, telemetria pilota';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "index.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
