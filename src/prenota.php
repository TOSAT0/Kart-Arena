<?php
$titolo = 'Prenota · Kart Arena';
$descrizione = 'Prenota online una sessione da 25 minuti su Kart Arena: scegli circuito, data, fascia oraria e numero di piloti.';
$keywords = 'prenotazione kart, prenota sessione, Kart Arena, kartodromo Padova, fascia oraria';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "prenota.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
