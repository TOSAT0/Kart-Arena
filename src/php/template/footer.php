<?php
$footerPath = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'html' . DIRECTORY_SEPARATOR . 'template' . DIRECTORY_SEPARATOR . 'footer.html');
$footer = file_get_contents($footerPath);

$current_page = basename($_SERVER['PHP_SELF']);

/* Rimuove eventuali link circolari alla pagina corrente nel footer */
$footerLinks = [
    'circuiti.php'    => ['<li><a href="circuiti.php">Circuiti</a></li>', '<li>Circuiti</li>'],
    'kart.php'        => ['<li><a href="kart.php">Kart</a></li>', '<li>Kart</li>'],
    'prenota.php'     => ['<li><a href="prenota.php">Prenota</a></li>', '<li>Prenota</li>'],
    'mappa-sito.php'  => ['<li><a href="mappa-sito.php">Mappa del sito</a></li>', '<li>Mappa del sito</li>'],
    'area-utente.php' => ['<li><a href="area-utente.php">Area utente</a></li>', '<li>Area utente</li>'],
    'area-admin.php'  => ['<li><a href="area-admin.php">Area <span lang="en">admin</span></a></li>', '<li>Area <span lang="en">admin</span></li>'],
];

if (isset($footerLinks[$current_page])) {
    $footer = str_replace($footerLinks[$current_page][0], $footerLinks[$current_page][1], $footer);
}

echo $footer;
