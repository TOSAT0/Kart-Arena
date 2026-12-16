<?php
$titolo = 'Assegna piloti · Area admin · Kart Arena';
$descrizione = 'Assegna i nomi in pista, collega gli account registrati e registra posizione e giro veloce dei partecipanti della prenotazione.';
$keywords = 'Kart Arena, area admin, assegnazione piloti, tempi gara, gestione prenotazione';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "admin-piloti.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
