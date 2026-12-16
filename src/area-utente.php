<?php
$titolo = 'Area utente · Kart Arena';
$descrizione = 'Area utente Kart Arena: consulta le tue statistiche, gestisci le prenotazioni attive e controlla i tuoi tempi sul giro.';
$keywords = 'Kart Arena, area utente, prenotazioni kart, tempi sul giro, storico sessioni';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "area-utente.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
