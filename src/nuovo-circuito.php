<?php
$titolo = 'Nuovo circuito · Area admin · Kart Arena';
$descrizione = 'Inserisci un nuovo circuito nel catalogo di Kart Arena con dati tecnici, immagini e suddivisione dei settori.';
$keywords = 'Kart Arena, area admin, nuovo circuito, gestione catalogo, settori circuito';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "nuovo-circuito.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
