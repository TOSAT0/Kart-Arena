<?php
$titolo = 'Area admin · Kart Arena';
$descrizione = 'Pannello di amministrazione di Kart Arena per la gestione di prenotazioni, piloti e circuiti del catalogo.';
$keywords = 'Kart Arena, area admin, gestione prenotazioni, assegnazione piloti, gestione circuiti';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "area-admin.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
