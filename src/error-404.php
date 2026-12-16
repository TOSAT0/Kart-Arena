<?php
http_response_code(404);
$titolo = 'Errore 404 · Pagina non trovata · Kart Arena';
$descrizione = 'Pagina non trovata su Kart Arena. Torna alla Home, esplora i circuiti o consulta la mappa del sito.';
$keywords = 'Kart Arena, errore 404, pagina non trovata';
$robots = 'noindex, nofollow';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "error-404.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
