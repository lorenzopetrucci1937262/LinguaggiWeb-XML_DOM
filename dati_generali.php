<?php
// Impostare qui i valori del proprio server, oppure usare le variabili ARTEMIS_DB_*.
// Un valore fornito dall'ambiente ha la precedenza, anche per una password vuota.
function parametroDatabase($variabile, $valoreLocale) {
    $valore = getenv($variabile);
    return $valore === false ? $valoreLocale : $valore;
}

$db_host = parametroDatabase('ARTEMIS_DB_HOST', 'localhost');
$db_port = (int)parametroDatabase('ARTEMIS_DB_PORT', '3306');
$db_name = parametroDatabase('ARTEMIS_DB_NAME', 'Lorenzo.Petrucci.XML-DOM');
$db_user = parametroDatabase('ARTEMIS_DB_USER', ''); // Inserire il proprio utente MySQL.
$db_pass = parametroDatabase('ARTEMIS_DB_PASS', ''); // Inserire la relativa password.
