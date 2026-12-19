<?php
require_once __DIR__ . '/dati_generali.php';

function apriConnessione($selezionaDatabase = true) {
    global $db_host, $db_port, $db_name, $db_user, $db_pass;
    if ($db_user === '' || $db_name === '') {
        throw new RuntimeException('Impostare utente MySQL e nome del database in dati_generali.php.');
    }
    if (!class_exists('mysqli')) throw new RuntimeException('Attivare l’estensione PHP MySQLi.');
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $db = new mysqli($db_host, $db_user, $db_pass, $selezionaDatabase ? $db_name : null, $db_port);
        $db->set_charset('utf8mb4');
        return $db;
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1049) throw new RuntimeException('Database assente. Aprire install.php.');
        throw new RuntimeException('Connessione non riuscita. Controllare servizio MySQL, parametri e permessi in dati_generali.php.');
    }
}

function database() {
    static $db = null;
    if ($db === null) $db = apriConnessione();
    return $db;
}
