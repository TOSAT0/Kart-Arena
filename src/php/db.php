<?php
require_once __DIR__ . '/errori.php';

// Apre la connessione alla prima chiamata e poi riusa sempre la stessa
function db(): mysqli {
    static $connessione = null;

    if ($connessione === null) {
        $config = require __DIR__ . '/config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $connessione = new mysqli($config['host'], $config['utente'], $config['password'], $config['database']);
        $connessione->set_charset('utf8mb4');
        // Stesso fuso orario del PHP, altrimenti NOW() può dare un'ora diversa
        $connessione->query("SET time_zone = '" . date('P') . "'");
    }

    return $connessione;
}

// Prepara ed esegue una query
function dbPrepara(string $sql, string $tipi, array $parametri): mysqli_stmt {
    $stmt = db()->prepare($sql);

    if ($parametri !== []) {
        $stmt->bind_param($tipi, ...$parametri);
    }

    $stmt->execute();

    return $stmt;
}

// SELECT: restituisce tutte le righe, o un array vuoto se non ce ne sono
// $tipi ha una lettera per parametro: i = intero, d = decimale, s = testo o data
function dbSelect(string $sql, string $tipi = '', array $parametri = []): array {
    return dbPrepara($sql, $tipi, $parametri)->get_result()->fetch_all(MYSQLI_ASSOC);
}

// SELECT di una sola riga: null se non esiste
function dbSelectUno(string $sql, string $tipi = '', array $parametri = []): ?array {
    return dbPrepara($sql, $tipi, $parametri)->get_result()->fetch_assoc();
}

// INSERT, UPDATE o DELETE: restituisce il numero di righe modificate
function dbEsegui(string $sql, string $tipi = '', array $parametri = []): int {
    return dbPrepara($sql, $tipi, $parametri)->affected_rows;
}

// Id generato dall'ultima INSERT
function dbUltimoId(): int {
    return db()->insert_id;
}

// Esegue tutte le query di $fn: se una fallisce le annulla tutte e rilancia l'errore
function dbTransazione(callable $fn): mixed {
    db()->begin_transaction();

    try {
        $risultato = $fn();
        db()->commit();

        return $risultato;
    } catch (Throwable $errore) {
        db()->rollback();
        throw $errore;
    }
}
