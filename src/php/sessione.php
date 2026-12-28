<?php
require_once __DIR__ . '/errori.php';

// Avvia la sessione, se non è già attiva
// Il nome del cookie è diverso da quello predefinito perché sul server UniPD ci sono anche i siti degli altri gruppi
function avviaSessione(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'name' => 'kart_arena',
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
        ]);
    }
}

// Salva in sessione l'utente che ha fatto l'accesso
function login(array $utente): void {
    avviaSessione();
    session_regenerate_id(true);

    $_SESSION['id'] = $utente['id'];
    $_SESSION['username'] = $utente['username'];
    $_SESSION['ruolo'] = $utente['ruolo'];
}

// Cancella tutti i dati della sessione
function logout(): void {
    avviaSessione();
    $_SESSION = [];
    session_destroy();
}

// Restituisce id, username e ruolo dell'utente collegato, null se è un ospite
function utenteCorrente(): ?array {
    avviaSessione();

    if (!isset($_SESSION['id'])) {
        return null;
    }

    return [
        'id' => $_SESSION['id'],
        'username' => $_SESSION['username'],
        'ruolo' => $_SESSION['ruolo'],
    ];
}

// Manda gli ospiti ad accedi.php e ricorda la pagina richiesta
// Va chiamata prima di includere header.php, come richiediAdmin()
function richiediLogin(): void {
    if (utenteCorrente() !== null) {
        return;
    }

    $parametri = $_SERVER['QUERY_STRING'] ?? '';
    $_SESSION['ritorno'] = basename($_SERVER['SCRIPT_NAME']) . ($parametri !== '' ? '?' . $parametri : '');

    header('Location: accedi.php');
    exit;
}

// Come richiediLogin(), ma manda anche i piloti alla loro area
function richiediAdmin(): void {
    richiediLogin();

    if (utenteCorrente()['ruolo'] !== 'admin') {
        header('Location: area-utente.php');
        exit;
    }
}

// Pagina da aprire dopo l'accesso: quella richiesta prima, altrimenti l'area dell'utente
function paginaDopoLogin(): string {
    $area = utenteCorrente()['ruolo'] === 'admin' ? 'area-admin.php' : 'area-utente.php';
    $pagina = $_SESSION['ritorno'] ?? $area;
    unset($_SESSION['ritorno']);

    return $pagina;
}
