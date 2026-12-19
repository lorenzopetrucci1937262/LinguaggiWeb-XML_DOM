<?php
require_once __DIR__ . '/connection.php';

$esito = '';
$errore = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = apriConnessione(false);
        try {
            $db->select_db($db_name);
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1049) throw $e;
            // Per il nome del database MySQL richiede un identificatore SQL.
            $nomeSql = '`' . str_replace('`', '``', $db_name) . '`';
            $db->query("CREATE DATABASE IF NOT EXISTS $nomeSql CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $db->select_db($db_name);
        }
        $schema = file_get_contents(__DIR__ . '/Lorenzo.Petrucci.XML-DOM.sql');
        if ($schema === false) throw new RuntimeException('File Lorenzo.Petrucci.XML-DOM.sql illeggibile.');
        foreach (explode(';', $schema) as $istruzione) {
            if (trim($istruzione) !== '') $db->query($istruzione);
        }
        $esito = 'Installazione completata. Le tabelle utenti e prenotazioni sono pronte.';
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        $errore = 'Installazione non riuscita. Verificare che l’utente abbia accesso al database configurato e possa creare le tabelle. Per creare un database assente serve anche il relativo permesso.';
    } catch (RuntimeException $e) {
        http_response_code(503);
        $errore = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="it">
<head><meta charset="UTF-8"><title>Installazione · Cinema Artemis</title>
<link rel="stylesheet" href="artemis.css"></head>
<body><main>
<h1>Installazione di Cinema Artemis</h1>
<?php if ($esito): ?>
<p><?=htmlspecialchars($esito, ENT_QUOTES, 'UTF-8')?></p><a href="index.php">Apri il sito</a>
<?php else: ?>
<p>Verificare i parametri in <code>dati_generali.php</code>, poi creare le tabelle nel database configurato.</p>
<?php if ($errore): ?><p role="alert"><?=htmlspecialchars($errore, ENT_QUOTES, 'UTF-8')?></p><?php endif; ?>
<form method="post"><button>Installa</button></form>
<?php endif; ?>
</main></body></html>
