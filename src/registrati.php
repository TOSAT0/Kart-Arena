<?php
$titolo = 'Registrati · Kart Arena';
$descrizione = 'Crea il tuo account pilota su Kart Arena per prenotare sessioni online e salvare i tuoi tempi in pista.';
$keywords = 'Kart Arena, registrati, nuovo account pilota, iscrizione';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "registrati.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
