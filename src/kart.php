<?php
$titolo = 'Kart · Kart Arena';
$descrizione = 'Il kart KA-01 di Kart Arena: un solo telaio con quattro assetti automatici, pista classica, antigravità, subacquea e deltaplano.';
$keywords = 'kart, telaio KA-01, assetti kart, antigravità, Kart Arena, kartodromo Padova';

include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "header.php";
echo file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . "html" . DIRECTORY_SEPARATOR . "pages" . DIRECTORY_SEPARATOR . "kart.html");
include __DIR__ . DIRECTORY_SEPARATOR . "php" . DIRECTORY_SEPARATOR . "template" . DIRECTORY_SEPARATOR . "footer.php";
