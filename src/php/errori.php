<?php
// Se una pagina va in errore mostra la pagina 500 al posto di quella incompleta
// ob_start() trattiene quello che la pagina ha già scritto, così si può scartare
ob_start();

set_exception_handler(function (Throwable $errore): void {
    error_log($errore);

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    include __DIR__ . '/../error-500.php';

    // In Docker gli errori sono visibili, sul server UniPD no
    if (ini_get('display_errors')) {
        echo '<pre>' . htmlspecialchars($errore) . '</pre>';
    }
});
