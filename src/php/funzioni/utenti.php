<?php
require_once __DIR__ . '/../db.php';

// Restituisce l'utente se nome utente e password sono giusti, altrimenti null
function verificaCredenziali(string $username, string $password): ?array {
    $utente = dbSelectUno('SELECT id, username, ruolo, password_hash FROM utenti WHERE username = ?', 's', [$username]);

    if ($utente === null || !password_verify($password, $utente['password_hash'])) {
        return null;
    }

    unset($utente['password_hash']);

    return $utente;
}

function esisteUsername(string $username): bool {
    return dbSelectUno('SELECT id FROM utenti WHERE username = ?', 's', [$username]) !== null;
}

function esisteEmail(string $email): bool {
    return dbSelectUno('SELECT id FROM utenti WHERE email = ?', 's', [$email]) !== null;
}

// Crea un pilota e restituisce il suo id. I dati vanno controllati prima di chiamarla
function creaUtente(string $username, string $email, string $password): int {
    dbEsegui(
        'INSERT INTO utenti (username, email, password_hash) VALUES (?, ?, ?)',
        'sss',
        [$username, $email, password_hash($password, PASSWORD_DEFAULT)]
    );

    return dbUltimoId();
}

function getUtente(int $id): ?array {
    return dbSelectUno('SELECT id, username, email, ruolo, creato_il FROM utenti WHERE id = ?', 'i', [$id]);
}

// Condizione SQL comune a getPrenotazioniUtente() e contaPrenotazioniUtente()
// attive = ancora da correre, storico = già passate (senza quelle annullate)
function condizionePrenotazioni(string $tipo): string {
    return match ($tipo) {
        'attive' => "p.stato = 'attiva' AND TIMESTAMP(p.data_sessione, p.turno) > NOW()",
        'storico' => "p.stato <> 'annullata' AND TIMESTAMP(p.data_sessione, p.turno) <= NOW()",
    };
}

// $tipo è 'attive' (dalla più vicina) o 'storico' (dalla più recente). Senza $perPagina le restituisce tutte
function getPrenotazioniUtente(int $utenteId, string $tipo, int $pagina = 1, int $perPagina = PHP_INT_MAX): array {
    $ordine = $tipo === 'attive' ? 'ASC' : 'DESC';

    return dbSelect(
        "SELECT p.codice, p.data_sessione, p.turno, p.num_piloti, c.nome AS circuito, c.slug, c.attivo
         FROM prenotazioni p
         JOIN circuiti c ON c.id = p.circuito_id
         WHERE p.utente_id = ? AND " . condizionePrenotazioni($tipo) . "
         ORDER BY p.data_sessione $ordine, p.turno $ordine, p.id
         LIMIT ? OFFSET ?",
        'iii',
        [$utenteId, $perPagina, ($pagina - 1) * $perPagina]
    );
}

function contaPrenotazioniUtente(int $utenteId, string $tipo): int {
    return dbSelectUno(
        'SELECT COUNT(*) AS totale FROM prenotazioni p WHERE p.utente_id = ? AND ' . condizionePrenotazioni($tipo),
        'i',
        [$utenteId]
    )['totale'];
}

// Annulla solo una prenotazione propria, attiva e non ancora iniziata: false se non è possibile
function annullaPrenotazione(string $codice, int $utenteId): bool {
    return dbEsegui(
        "UPDATE prenotazioni SET stato = 'annullata'
         WHERE codice = ? AND utente_id = ? AND stato = 'attiva' AND TIMESTAMP(data_sessione, turno) > NOW()",
        'si',
        [$codice, $utenteId]
    ) === 1;
}

// Gare corse dall'utente, dalla più recente, anche se prenotate da altri
function getTempiUtente(int $utenteId, int $pagina, int $perPagina): array {
    return dbSelect(
        "SELECT p.data_sessione, c.nome AS circuito, pa.nome_in_pista, pa.posizione, pa.giro_veloce_ms
         FROM partecipazioni pa
         JOIN prenotazioni p ON p.id = pa.prenotazione_id
         JOIN circuiti c ON c.id = p.circuito_id
         WHERE pa.utente_id = ? AND p.stato = 'attiva' AND TIMESTAMP(p.data_sessione, p.turno) <= NOW()
         ORDER BY p.data_sessione DESC, p.turno DESC, pa.id
         LIMIT ? OFFSET ?",
        'iii',
        [$utenteId, $perPagina, ($pagina - 1) * $perPagina]
    );
}

// Totali sulle stesse gare di getTempiUtente(). giro_veloce_ms è null se non c'è ancora nessun tempo
function getStatisticheUtente(int $utenteId): array {
    return dbSelectUno(
        "SELECT COUNT(*) AS gare,
                COUNT(IF(pa.posizione = 1, 1, NULL)) AS vittorie,
                COUNT(IF(pa.posizione <= 3, 1, NULL)) AS podi,
                MIN(pa.giro_veloce_ms) AS giro_veloce_ms
         FROM partecipazioni pa
         JOIN prenotazioni p ON p.id = pa.prenotazione_id
         WHERE pa.utente_id = ? AND p.stato = 'attiva' AND TIMESTAMP(p.data_sessione, p.turno) <= NOW()",
        'i',
        [$utenteId]
    );
}
