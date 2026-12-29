<?php
require_once __DIR__ . '/php/sessione.php';
require_once __DIR__ . '/php/funzioni/circuiti.php';
require_once __DIR__ . '/php/funzioni/prenotazioni.php';

header('Content-Type: application/json');

// Qui non si usa richiediLogin(): il JavaScript riceverebbe la pagina di accesso al posto dei dati
if (utenteCorrente() === null) {
    http_response_code(401);
    echo json_encode(['errore' => 'La sessione è scaduta: accedi di nuovo per prenotare.']);
    exit;
}

$circuiti = array_column(getCircuiti(), 'id', 'slug');
$circuito = $_GET['circuito'] ?? '';
$data = $_GET['data'] ?? '';
$errore = isset($circuiti[$circuito]) ? erroreData($data) : 'Scegli un circuito dall\'elenco.';

if ($errore !== null) {
    http_response_code(400);
    echo json_encode(['errore' => $errore]);
    exit;
}

echo json_encode(getPostiLiberi($circuiti[$circuito], $data));
