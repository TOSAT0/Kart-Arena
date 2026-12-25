<?php
/* Credenziali del database. In Docker arrivano dalle variabili d'ambiente;
   sul server UniPD da config.local.php (escluso da git), che restituisce un array con le stesse chiavi. */
$config = [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'utente' => getenv('MARIADB_USER') ?: '',
    'password' => getenv('MARIADB_PASSWORD') ?: '',
    'database' => getenv('MARIADB_DATABASE') ?: '',
];

$configLocale = __DIR__ . '/config.local.php';
if (is_file($configLocale)) {
    $config = array_merge($config, require $configLocale);
}

return $config;
