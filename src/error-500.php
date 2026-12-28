<?php
http_response_code(500);
$current_page = 'error-500.php';
$titolo = 'Errore 500 · Problema interno del server · Kart Arena';
$descrizione = 'Errore interno temporaneo del server di Kart Arena. Torna alla Home o riprova tra qualche minuto.';
$keywords = 'Kart Arena, errore 500, errore interno server';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "error-500.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
