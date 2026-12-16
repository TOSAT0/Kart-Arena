<?php
$titolo = 'Accedi · Kart Arena';
$descrizione = 'Accedi alla tua area pilota su Kart Arena per gestire le prenotazioni e consultare i tuoi tempi sul giro.';
$keywords = 'Kart Arena, accedi, login pilota, area utente';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "accedi.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
