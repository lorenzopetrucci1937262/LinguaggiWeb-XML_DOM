<?php
require_once __DIR__ . '/connection.php';

function registraUtente($nome, $password) {
    $db = database();
    $query = $db->prepare('INSERT INTO utenti (username, password_hash) VALUES (?, ?)');
    try {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $query->bind_param('ss', $nome, $hash);
        $query->execute();
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) throw new DomainException('Username già utilizzato.');
        throw new RuntimeException('Registrazione non riuscita.');
    }
    return $db->insert_id;
}

function accediUtente($nome, $password) {
    $query = database()->prepare('SELECT id, password_hash FROM utenti WHERE username = ?');
    $query->bind_param('s', $nome);
    $query->execute();
    $utente = $query->get_result()->fetch_assoc();
    if (!$utente || !password_verify($password, $utente['password_hash'])) {
        throw new DomainException('Credenziali errate.');
    }
    return $utente['id'];
}

// Anche le modifiche del cartellone usano questo blocco: sala e posti devono restare coerenti.
function conBlocco($operazione) {
    $db = database();
    $blocco = $db->query("SELECT GET_LOCK(SHA2(CONCAT(DATABASE(), '.cartellone'), 256), 10)");
    if ((int)$blocco->fetch_row()[0] !== 1) {
        throw new RuntimeException('Cartellone occupato. Riprova tra poco.');
    }
    try {
        return $operazione();
    } finally {
        $db->query("SELECT RELEASE_LOCK(SHA2(CONCAT(DATABASE(), '.cartellone'), 256))");
    }
}

function postiPerProiezione() {
    $risultato = database()->query('SELECT proiezione, SUM(posti) AS totale FROM prenotazioni GROUP BY proiezione');
    $posti = [];
    while ($riga = $risultato->fetch_assoc()) $posti[$riga['proiezione']] = (int)$riga['totale'];
    return $posti;
}

function postiPrenotati($id) {
    $query = database()->prepare('SELECT COALESCE(SUM(posti), 0) FROM prenotazioni WHERE proiezione = ?');
    $query->bind_param('s', $id);
    $query->execute();
    return (int)$query->get_result()->fetch_row()[0];
}

function prenotazioniUtente($utente) {
    $query = database()->prepare('SELECT id, proiezione, posti, riepilogo FROM prenotazioni WHERE utente = ? ORDER BY id');
    $query->bind_param('i', $utente);
    $query->execute();
    return $query->get_result()->fetch_all(MYSQLI_ASSOC);
}
