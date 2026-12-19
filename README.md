# Cinema Artemis · Homework di Linguaggi per il Web — XML e DOM

## Autore

Lorenzo Petrucci, matricola 1937262

## Repository di GitHub

LinguaggiWeb-XML_DOM su GitHub: https://github.com/lorenzopetrucci1937262/LinguaggiWeb-XML_DOM

## Credenziali di accesso amministratore

- **Username:** `admin`
- **Password:** `Artemis2026!`

Il collegamento **Area Riservata Admin** si trova in fondo a ogni pagina. Per provare il sito come spettatore si può creare un account dall’area personale o direttamente durante la prenotazione.

## Installazione sul proprio server

1. Copiare la cartella del progetto nel server web. Con XAMPP si usa `htdocs` e si avviano Apache e MySQL. Servono PHP 7.4 o successivo con DOM e MySQLi (mysqlnd), e MySQL o MariaDB.
2. In `dati_generali.php` impostare `$db_host`, `$db_port`, `$db_name`, `$db_user` e `$db_pass` con i dati assegnati dal proprio server. In alternativa PHP legge le variabili di ambiente `ARTEMIS_DB_HOST`, `ARTEMIS_DB_PORT`, `ARTEMIS_DB_NAME`, `ARTEMIS_DB_USER` e `ARTEMIS_DB_PASS`, che hanno precedenza sui valori del file. Tenere le credenziali reali fuori dalla repository pubblica.
3. Aprire `install.php` dal browser e premere **Installa**. Con XAMPP e il nome di cartella incluso, l’indirizzo è [localhost/LinguaggiWeb-XML_DOM/install.php](http://localhost/LinguaggiWeb-XML_DOM/install.php). Se il database è stato assegnato lo script lo seleziona e crea le tabelle mancanti. Se manca il database, prova a crearlo con il nome configurato.
4. Scegliere **Apri il sito**. Per l’installazione occorre poter creare le tabelle. Durante l’uso ordinario l’applicazione legge, inserisce, aggiorna e cancella righe. Per salvare il cartellone XML l’utente del server web deve poter scrivere in `cartellone/`.

## Tecniche del sito

Per questa versione di Cinema Artemis ho organizzato la programmazione in XML. Ogni film contiene le proprie proiezioni, ciascuna con un identificativo, una data, un orario e una sala. In PHP uso `DOMDocument` per leggere questi dati e modificare il cartellone dal pannello di gestione. Prima di salvare controllo che il documento rispetti `programmazione.xsd`. Le informazioni sulle sale, sulle capienze e sui prezzi si trovano in `cinema.xml`, accompagnato dalla DTD.

Per utenti e prenotazioni uso MySQL. Ogni prenotazione contiene l’identificativo dello spettatore e quello della proiezione XML. Alla registrazione PHP genera l’hash della password con `password_hash()`. Al login recupera l’hash con una query preparata e verifica la password con `password_verify()`. Dopo l’accesso, la sessione PHP permette allo spettatore di ritrovare le proprie prenotazioni.

## Funzione del sito

Chi visita il sito può vedere i film della settimana, consultare il catalogo con locandine, trame e trailer, oppure partire da un giorno preciso e scegliere uno spettacolo in base alla sala e all’orario. Dalla scheda di un film o dalla programmazione si possono prenotare uno o più posti. Il codice di conferma compare anche nell’area personale.

L’amministratore può inserire una scheda, aggiungere o spostare uno spettacolo e rimuovere le proiezioni concluse. Quando cambia un orario, sia la scheda del film sia la programmazione giornaliera mostrano il dato aggiornato.

## Organizzazione dei file

| File o cartella | Contenuto |
|---|---|
| `cinema.xml` e `cinema.dtd` | Dati del cinema, sale, capienze, tariffe e abbonamenti, con la relativa DTD. |
| `cartellone/programmazione.xml` | Cartellone utilizzato dal sito. È qui che vengono salvate le modifiche dell’amministratore. |
| `programmazione.xml` | Copia di partenza nella cartella principale, letta se manca il file dentro `cartellone/`. |
| `nuove_schede.xml` e `programmazione.xsd` | Schede importabili dal pannello di gestione e schema usato sia per le schede sia per il cartellone. |
| `dati_generali.php` | Host, porta, nome del database, utente e password del server. |
| `connection.php` | Apertura della connessione MySQLi. |
| `install.php` e `Lorenzo.Petrucci.XML-DOM.sql` | Installazione iniziale e definizione delle due tabelle. |
| `database.php` | Operazioni su utenti e prenotazioni. |
| `catalogo.php`, `operazioni.php` e `archivi.php` | Funzioni PHP per gestire le schede, modificare le proiezioni e salvare i dati. |
| `artemis.css`, `locandine/` e `trailer.php` | Foglio di stile, locandine e riferimenti ai video presenti nelle schede. |

## Nuove funzionalità dinamiche

- **Programmazione per giorno e sala.** La scheda di un film raccoglie i suoi spettacoli. Nella pagina Programmazione gli stessi nodi XML vengono raggruppati per data e per sala, con il numero di posti ancora disponibili.
- **Prenotazioni e storico.** Dopo la conferma lo spettatore riceve un codice formato dall’ID della proiezione e dal numero della prenotazione. Se annulla, i posti tornano disponibili. Quando l’amministratore rimuove uno spettacolo concluso, nell’area personale resta il riepilogo con film, sala e orario.
- **Gestione del cartellone.** Prima di confermare una modifica, il sito controlla anche la durata del film per evitare sovrapposizioni nella stessa sala. Il cartellone di esempio copre il periodo dal **17 al 30 dicembre 2026**. Le durate mancanti per i titoli di dicembre sono stime dimostrative usate per distanziare gli spettacoli. Per provare una prenotazione dopo quelle date basta aggiungere dal pannello admin uno spettacolo futuro. Se cade entro la domenica della settimana corrente, il film compare anche nella home.

## Note di sviluppo

### Primo avvio e conservazione dei dati

Ho separato i parametri del server dalla connessione e dalle operazioni sui dati. La creazione delle tabelle avviene solo premendo **Installa**. Le istruzioni `CREATE TABLE IF NOT EXISTS` permettono di ripetere l’installazione conservando gli account e le prenotazioni già registrati.

### Due richieste per gli ultimi posti

Può capitare che due persone vedano contemporaneamente lo stesso posto libero. Prima di registrare la prenotazione, il sito acquisisce un blocco MySQL con `GET_LOCK()` e riconta i posti occupati. La seconda richiesta attende la prima e trova la disponibilità aggiornata.

### Salvataggio del cartellone XML

Il pannello admin salva il documento aggiornato in un file temporaneo dentro `cartellone/` e poi lo rinomina. Per questo Apache deve poter scrivere nella cartella. Su macOS, se XAMPP è installato nel percorso standard e il pannello segnala «Apache non può scrivere nella cartella cartellone», aprire il terminale nella cartella che contiene `index.php` ed eseguire:

```bash
gruppo_apache=$(awk '$1 == "Group" {print $2; exit}' /Applications/XAMPP/xamppfiles/etc/httpd.conf)
test -n "$gruppo_apache" && sudo chgrp "$gruppo_apache" ./cartellone && sudo chmod g+rwx ./cartellone
```

### Gestione del `$db_user`
Per installare il database il sistema richiede di modificare il file `dati_generali.php` con `$db_user` e `$db_pass` locali che sono lasciati vuoti. Precedentemente erano inseriti quelli di default di sistema ostacolando la corretta istallazione su macchine diverse.