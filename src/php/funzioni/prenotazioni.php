<?php
require_once __DIR__ . '/../db.php';

const TURNI = ['18:00', '18:30', '19:00', '19:30', '20:00', '20:30', '21:00', '21:30', '22:00', '22:30'];
const POSTI_TURNO = 12;
const PREZZO_PILOTA = 25;

// Restituisce il motivo per cui in una data non si può prenotare, null se la data va bene
function erroreData(string $data): ?string {
    $giorno = DateTime::createFromFormat('!Y-m-d', $data);

    if (!$giorno || $giorno->format('Y-m-d') !== $data) {
        return 'Scegli una data valida.';
    }

    if ($data < date('Y-m-d')) {
        return 'La data scelta è già passata.';
    }

    return $giorno->format('N') === '1' ? 'Il lunedì siamo chiusi: scegli un altro giorno.' : null;
}

// Restituisce i posti già prenotati per turno: ['18:00' => 5, ...]. I turni senza prenotazioni non compaiono
function getPostiOccupati(int $circuitoId, string $data): array {
    $righe = dbSelect(
        "SELECT TIME_FORMAT(turno, '%H:%i') AS orario, SUM(num_piloti) AS posti
         FROM prenotazioni
         WHERE circuito_id = ? AND data_sessione = ? AND stato = 'attiva'
         GROUP BY turno",
        'is',
        [$circuitoId, $data]
    );

    return array_column($righe, 'posti', 'orario');
}

// Restituisce i posti liberi dei turni non ancora iniziati: ['18:00' => 7, ...]
function getPostiLiberi(int $circuitoId, string $data): array {
    $occupati = getPostiOccupati($circuitoId, $data);
    $liberi = [];

    foreach (TURNI as $turno) {
        if ("$data $turno" > date('Y-m-d H:i')) {
            $liberi[$turno] = max(0, POSTI_TURNO - ($occupati[$turno] ?? 0));
        }
    }

    return $liberi;
}

// Restituisce il codice della prenotazione, null se nel turno non ci sono abbastanza posti
function creaPrenotazione(int $utenteId, int $circuitoId, string $data, string $turno, int $piloti, ?string $note): ?string {
    return dbTransazione(function () use ($utenteId, $circuitoId, $data, $turno, $piloti, $note) {
        // Chi prenota lo stesso circuito aspetta qui: due persone insieme non possono prendere gli stessi posti
        dbSelectUno('SELECT id FROM circuiti WHERE id = ? FOR UPDATE', 'i', [$circuitoId]);

        if ($piloti > (getPostiLiberi($circuitoId, $data)[$turno] ?? 0)) {
            return null;
        }

        $codice = strtoupper(bin2hex(random_bytes(4)));
        dbEsegui(
            'INSERT INTO prenotazioni (codice, utente_id, circuito_id, data_sessione, turno, num_piloti, note) VALUES (?, ?, ?, ?, ?, ?, ?)',
            'siissis',
            [$codice, $utenteId, $circuitoId, $data, $turno, $piloti, $note]
        );

        return $codice;
    });
}
